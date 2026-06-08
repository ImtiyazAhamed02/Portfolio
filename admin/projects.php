<?php
/**
 * Admin — Projects CRUD (with Details Page quick-view)
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'includes/layout.php';

Auth::require();
$pdo    = db();
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$msg    = '';
$err    = '';

// ─── DELETE ─────────────────────────────────────────────────────────────────
if ($action === 'delete' && $id) {
    csrf_abort();
    $proj = $pdo->prepare('SELECT image FROM projects WHERE id=?');
    $proj->execute([$id]);
    $row  = $proj->fetch();
    if ($row && $row['image']) {
        $file = UPLOADS_PATH . '/projects/' . $row['image'];
        if (file_exists($file)) unlink($file);
    }
    $pdo->prepare('DELETE FROM projects WHERE id=?')->execute([$id]);
    set_flash('success', 'Project deleted successfully.');
    redirect(BASE_URL . '/admin/projects.php');
}

// ─── TOGGLE FEATURED ─────────────────────────────────────────────────────────
if ($action === 'toggle_featured' && $id) {
    csrf_abort();
    $pdo->prepare('UPDATE projects SET featured = NOT featured WHERE id=?')->execute([$id]);
    redirect(BASE_URL . '/admin/projects.php');
}

// ─── TOGGLE STATUS ────────────────────────────────────────────────────────────
if ($action === 'toggle_status' && $id) {
    csrf_abort();
    $pdo->prepare('UPDATE projects SET status = NOT status WHERE id=?')->execute([$id]);
    redirect(BASE_URL . '/admin/projects.php');
}

// ─── SAVE (ADD or EDIT) ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add','edit'])) {
    csrf_abort();
    $title      = sanitize_input($_POST['title']       ?? '');
    $desc       = sanitize_input($_POST['description'] ?? '');
    $long_desc  = sanitize_input($_POST['long_desc']   ?? '');
    $category   = sanitize_input($_POST['category']    ?? 'web');
    $tech_raw   = sanitize_input($_POST['tech_stack']  ?? '');
    $demo_url   = filter_var($_POST['demo_url'] ?? '', FILTER_VALIDATE_URL) ? $_POST['demo_url'] : null;
    $github_url = filter_var($_POST['github_url'] ?? '', FILTER_VALIDATE_URL) ? $_POST['github_url'] : null;
    $featured   = isset($_POST['featured']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status     = isset($_POST['status']) ? 1 : 0;

    // Build the JSON string for chapters
    $story_data = [
        'challenge' => trim($_POST['story_challenge'] ?? ''),
        'approach'  => trim($_POST['story_approach'] ?? ''),
        'technical' => trim($_POST['story_technical'] ?? ''),
        'build'     => trim($_POST['story_build'] ?? ''),
        'result'    => trim($_POST['story_result'] ?? '')
    ];
    // If all are totally empty, save an empty string, otherwise save JSON
    $empty = true;
    foreach($story_data as $v) { if($v !== '') $empty = false; }
    $long_desc = $empty ? '' : json_encode($story_data);

    // Convert comma-separated tech to JSON
    $tech_arr  = array_map('trim', explode(',', $tech_raw));
    $tech_json = json_encode(array_filter($tech_arr));

    if (!$title || !$desc) {
        $err = 'Title and description are required.';
    } else {
        $slug  = slugify($title);
        $image = null;

        // Image upload
        if (!empty($_FILES['image']['name'])) {
            $uploaded = upload_file($_FILES['image'], 'projects', ALLOWED_IMAGE_TYPES);
            if ($uploaded) $image = $uploaded;
            else $err = 'Image upload failed. Check file type and size (max 5MB).';
        }

        if (!$err) {
            if ($action === 'add') {
                $stmt = $pdo->prepare('INSERT INTO projects(title,slug,description,long_desc,category,tech_stack,image,demo_url,github_url,featured,sort_order,status)VALUES(?,?,?,?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$title,$slug,$desc,$long_desc,$category,$tech_json,$image,$demo_url,$github_url,$featured,$sort_order,$status]);
                set_flash('success', 'Project added successfully!');
            } else {
                $existing = $pdo->prepare('SELECT image FROM projects WHERE id=?');
                $existing->execute([$id]);
                $old = $existing->fetch();
                if (!$image) $image = $old['image'] ?? null;

                $stmt = $pdo->prepare('UPDATE projects SET title=?,slug=?,description=?,long_desc=?,category=?,tech_stack=?,image=?,demo_url=?,github_url=?,featured=?,sort_order=?,status=? WHERE id=?');
                $stmt->execute([$title,$slug,$desc,$long_desc,$category,$tech_json,$image,$demo_url,$github_url,$featured,$sort_order,$status,$id]);
                set_flash('success', 'Project updated successfully!');
            }
            redirect(BASE_URL . '/admin/projects.php');
        }
    }
}

// ─── Load for edit ────────────────────────────────────────────────────────────
$project = [];
$story   = [];
if ($action === 'edit' && $id) {
    $s = $pdo->prepare('SELECT * FROM projects WHERE id=?');
    $s->execute([$id]);
    $project = $s->fetch();
    if (!$project) redirect(BASE_URL . '/admin/projects.php');
    
    $raw_desc = $project['long_desc'] ?? '';
    if (str_starts_with(trim($raw_desc), '{')) {
        $story = json_decode($raw_desc, true) ?: [];
    }
}

// ─── List ─────────────────────────────────────────────────────────────────────
$projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC')->fetchAll();
$flash    = get_flash();

admin_header('Projects', 'projects');
?>

<style>
/* ── Field-to-section labels ── */
.field-maps-to {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: .72rem; font-weight: 700; letter-spacing: .04em;
  color: var(--admin-accent); opacity: .8;
  margin-top: 5px;
}
.field-maps-to i { font-size: .68rem; }
.adm-label-row {
  display: flex; align-items: baseline; justify-content: space-between; gap: 8px;
  margin-bottom: 6px;
}
.adm-label-row label { margin-bottom: 0; }
.section-divider {
  display: flex; align-items: center; gap: 12px;
  margin: 28px 0 18px;
  font-size: .7rem; font-weight: 800; text-transform: uppercase;
  letter-spacing: .14em; color: var(--admin-accent);
}
.section-divider::after {
  content: ''; flex: 1; height: 1px; background: var(--admin-border);
}
</style>

<?php if ($flash): ?>
<div class="adm-alert adm-alert-<?= $flash['type']==='success'?'success':'error' ?>">
  <i class="fas fa-<?= $flash['type']==='success'?'check-circle':'exclamation-circle' ?>"></i>
  <?= e($flash['message']) ?>
</div>
<?php endif; ?>

<?php if (in_array($action, ['add','edit'])): ?>
<!-- ═══ ADD / EDIT FORM ══════════════════════════════════════════════ -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
  <h2 style="font-size:1.2rem;"><?= $action==='add'?'Add New':'Edit' ?> Project</h2>
  <div style="display:flex;gap:8px;align-items:center;">
    <?php if ($action==='edit' && $id): ?>
    <a href="<?= BASE_URL ?>/project_details.php?id=<?= $id ?>"
       target="_blank"
       class="btn-a btn-ghost-a btn-sm-a"
       style="color:var(--admin-accent);">
      <i class="fas fa-eye"></i> View Details Page
    </a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/admin/projects.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back to List</a>
  </div>
</div>

<?php if ($err): ?><div class="adm-alert adm-alert-error"><i class="fas fa-exclamation-circle"></i><?= e($err) ?></div><?php endif; ?>

<div class="admin-card">
  <div class="admin-card-body">
    <form method="POST" action="projects.php?action=<?= $action ?>&id=<?= $id ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <!-- ══ HERO SECTION FIELDS ══════════════════════════════════════ -->
      <div class="section-divider"><i class="fas fa-image"></i> Hero Section</div>

      <div class="adm-row">
        <div class="adm-form-group">
          <div class="adm-label-row">
            <label>Project Title *</label>
            <span class="field-maps-to"><i class="fas fa-arrow-right"></i> Hero headline on details page</span>
          </div>
          <input type="text" name="title" class="adm-control" placeholder="My Awesome Project" required
                 value="<?= e($project['title'] ?? $_POST['title'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <div class="adm-label-row">
            <label>Category</label>
            <span class="field-maps-to"><i class="fas fa-arrow-right"></i> Category badge &amp; metrics ticker</span>
          </div>
          <select name="category" class="adm-control">
            <?php foreach (['web','ecommerce','tool','app','portfolio','api','other'] as $cat): ?>
            <option value="<?= $cat ?>" <?= ($project['category']??'web')===$cat?'selected':'' ?>><?= ucfirst($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="adm-form-group">
        <div class="adm-label-row">
          <label>Short Description *</label>
          <span class="field-maps-to"><i class="fas fa-arrow-right"></i> Hero tagline + intro quote block on details page</span>
        </div>
        <textarea name="description" class="adm-control" rows="3" required><?= e($project['description'] ?? '') ?></textarea>
      </div>

      <div class="adm-row">
        <div class="adm-form-group">
          <div class="adm-label-row">
            <label>Demo URL</label>
            <span class="field-maps-to"><i class="fas fa-arrow-right"></i> "Live Demo" button &amp; sidebar link</span>
          </div>
          <input type="url" name="demo_url" class="adm-control" placeholder="https://example.com"
                 value="<?= e($project['demo_url'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <div class="adm-label-row">
            <label>GitHub URL</label>
            <span class="field-maps-to"><i class="fas fa-arrow-right"></i> "Source Code" button &amp; sidebar link</span>
          </div>
          <input type="url" name="github_url" class="adm-control" placeholder="https://github.com/..."
                 value="<?= e($project['github_url'] ?? '') ?>">
        </div>
      </div>

      <div class="adm-form-group">
        <div class="adm-label-row">
          <label>Project Image <span style="font-weight:400;font-size:.8rem;">(JPG/PNG/WebP, max 5MB)</span></label>
          <span class="field-maps-to"><i class="fas fa-arrow-right"></i> Hero floating image (right side)</span>
        </div>
        <?php if (!empty($project['image'])): ?>
          <img src="<?= BASE_URL ?>/uploads/projects/<?= e($project['image']) ?>"
               alt="Current"
               style="height:80px;border-radius:8px;margin-bottom:8px;object-fit:cover;display:block;">
        <?php endif; ?>
        <input type="file" name="image" class="adm-control" accept="image/*">
      </div>

      <!-- ══ STORY / CONTENT SECTION ═════════════════════════════════ -->
      <div class="section-divider"><i class="fas fa-book-open"></i> Story Sections (Text only)</div>

      <div style="margin-bottom:16px;padding:12px 16px;background:rgba(var(--admin-accent-rgb,108,99,255),.06);border:1px solid rgba(var(--admin-accent-rgb,108,99,255),.15);border-radius:8px;font-size:.8rem;color:var(--admin-text);line-height:1.6;">
        <i class="fas fa-info-circle" style="color:var(--admin-accent);margin-right:6px;"></i> The HTML layout is fully handled by the details page. Just enter your text for each stage below. To create two paragraphs, simply press Enter twice safely.
      </div>

      <div class="adm-form-group">
        <div class="adm-label-row"><label>1. The Challenge</label></div>
        <textarea name="story_challenge" class="adm-control" rows="3" placeholder="What was the problem?"><?= e($story['challenge'] ?? '') ?></textarea>
      </div>
      <div class="adm-form-group">
        <div class="adm-label-row"><label>2. The Approach</label></div>
        <textarea name="story_approach" class="adm-control" rows="3" placeholder="How did you plan to solve it?"><?= e($story['approach'] ?? '') ?></textarea>
      </div>
      <div class="adm-form-group">
        <div class="adm-label-row"><label>3. Technical Decisions</label></div>
        <textarea name="story_technical" class="adm-control" rows="3" placeholder="Why did you choose this stack?"><?= e($story['technical'] ?? '') ?></textarea>
      </div>
      <div class="adm-form-group">
        <div class="adm-label-row"><label>4. The Build</label></div>
        <textarea name="story_build" class="adm-control" rows="3" placeholder="What was development like?"><?= e($story['build'] ?? '') ?></textarea>
      </div>
      <div class="adm-form-group">
        <div class="adm-label-row"><label>5. The Result</label></div>
        <textarea name="story_result" class="adm-control" rows="3" placeholder="What was the outcome?"><?= e($story['result'] ?? '') ?></textarea>
      </div>

      <!-- ══ TECH STACK ═══════════════════════════════════════════════ -->
      <div class="section-divider"><i class="fas fa-layer-group"></i> Tech Stack</div>

      <div class="adm-form-group">
        <div class="adm-label-row">
          <label>Tech Stack <span style="font-weight:400;font-size:.8rem;">(comma-separated)</span></label>
          <span class="field-maps-to"><i class="fas fa-arrow-right"></i> "Built With" pills + metrics ticker count + sidebar</span>
        </div>
        <input type="text" name="tech_stack" class="adm-control" placeholder="PHP, MySQL, React, CSS3"
               value="<?= e(implode(', ', json_decode($project['tech_stack'] ?? '[]', true) ?? [])) ?>">
      </div>

      <!-- ══ SETTINGS ═════════════════════════════════════════════════ -->
      <div class="section-divider"><i class="fas fa-sliders-h"></i> Settings</div>

      <div class="adm-row">
        <div class="adm-form-group">
          <label>Sort Order</label>
          <input type="number" name="sort_order" class="adm-control"
                 value="<?= (int)($project['sort_order']??0) ?>" min="0">
          <div style="font-size:.75rem;color:var(--admin-muted);margin-top:4px;">Lower = shown first in projects list</div>
        </div>
        <div class="adm-form-group" style="display:flex;align-items:center;">
          <div style="display:flex;flex-direction:column;gap:16px;margin-top:8px;">
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.9rem;">
              <input type="checkbox" name="featured" value="1"
                     <?= ($project['featured']??0)?'checked':'' ?>>
              ⭐ Featured
              <span class="field-maps-to" style="margin-top:0;"><i class="fas fa-arrow-right"></i> shows in metrics ticker</span>
            </label>
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.9rem;">
              <input type="checkbox" name="status" value="1"
                     <?= ($project['status']??1)?'checked':'' ?>>
              ✅ Published
              <span class="field-maps-to" style="margin-top:0;"><i class="fas fa-arrow-right"></i> visible on site</span>
            </label>
          </div>
        </div>
      </div>

      <!-- Action buttons -->
      <div style="display:flex;gap:10px;margin-top:28px;padding-top:20px;border-top:1px solid var(--admin-border);flex-wrap:wrap;">
        <button type="submit" class="btn-a btn-primary-a"><i class="fas fa-save"></i> Save Project</button>
        <a href="<?= BASE_URL ?>/admin/projects.php" class="btn-a btn-ghost-a">Cancel</a>
        <?php if ($action==='edit' && $id): ?>
        <a href="<?= BASE_URL ?>/project_details.php?id=<?= $id ?>"
           target="_blank"
           class="btn-a btn-ghost-a"
           style="margin-left:auto;color:var(--admin-accent);">
          <i class="fas fa-external-link-alt"></i> View Details Page
        </a>
        <?php endif; ?>
      </div>

      <?php if ($action==='edit' && $id): ?>
      <!-- Danger Zone -->
      <div style="margin-top:24px;padding:16px 20px;border:1px solid rgba(239,68,68,.25);border-radius:10px;background:rgba(239,68,68,.04);">
        <div style="font-size:.85rem;font-weight:700;color:#ef4444;margin-bottom:10px;"><i class="fas fa-exclamation-triangle"></i> Danger Zone</div>
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
          <div style="font-size:.82rem;color:var(--admin-muted);">Permanently delete this project and its image. Cannot be undone.</div>
          <a href="projects.php?action=delete&id=<?= $id ?>&csrf_token=<?= csrf_token() ?>"
             class="btn-a btn-danger-a btn-sm-a"
             onclick="return confirm('DELETE this project permanently?')">
            <i class="fas fa-trash"></i> Delete Project
          </a>
        </div>
      </div>
      <?php endif; ?>

    </form>
  </div>
</div>

<?php else: ?>
<!-- ═══ LIST VIEW ════════════════════════════════════════════════════ -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
  <h2 style="font-size:1.2rem;">All Projects <span style="font-size:.85rem;color:#64748B;font-weight:400;">(<?= count($projects) ?> total)</span></h2>
  <a href="<?= BASE_URL ?>/admin/projects.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> Add Project</a>
</div>

<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr>
        <th>Image</th>
        <th>Title</th>
        <th>Category</th>
        <th>Featured</th>
        <th>Status</th>
        <th>Sort</th>
        <th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach ($projects as $p): ?>
        <tr>
          <td>
            <?php if ($p['image']): ?>
              <img src="<?= BASE_URL ?>/uploads/projects/<?= e($p['image']) ?>" class="table-thumb" alt="<?= e($p['title']) ?>">
            <?php else: ?>
              <div style="width:50px;height:40px;background:rgba(255,255,255,.05);border-radius:6px;display:flex;align-items:center;justify-content:center;color:#64748B;font-size:.9rem;"><i class="fas fa-image"></i></div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= e($p['title']) ?></strong>
            <div style="font-size:.78rem;color:#64748B;margin-top:2px;"><?= e(substr($p['description'],0,60)) ?>…</div>
          </td>
          <td><span class="badge-a badge-info"><?= e(ucfirst($p['category'])) ?></span></td>
          <td>
            <a href="projects.php?action=toggle_featured&id=<?= $p['id'] ?>&csrf_token=<?= csrf_token() ?>" style="text-decoration:none;">
              <?= $p['featured'] ? '⭐' : '<span style="opacity:.3;">☆</span>' ?>
            </a>
          </td>
          <td>
            <a href="projects.php?action=toggle_status&id=<?= $p['id'] ?>&csrf_token=<?= csrf_token() ?>">
              <?= $p['status'] ? '<span class="badge-a badge-success">Live</span>' : '<span class="badge-a badge-danger">Hidden</span>' ?>
            </a>
          </td>
          <td style="color:#64748B;"><?= (int)$p['sort_order'] ?></td>
          <td>
            <div class="tbl-actions">
              <a href="projects.php?action=edit&id=<?= $p['id'] ?>"
                 class="btn-a btn-ghost-a btn-sm-a" title="Edit">
                <i class="fas fa-edit"></i>
              </a>
              <a href="<?= BASE_URL ?>/project_details.php?id=<?= $p['id'] ?>"
                 target="_blank"
                 class="btn-a btn-ghost-a btn-sm-a"
                 title="View Details Page"
                 style="color:var(--admin-accent);">
                <i class="fas fa-eye"></i>
              </a>
              <a href="projects.php?action=delete&id=<?= $p['id'] ?>&csrf_token=<?= csrf_token() ?>"
                 class="btn-a btn-danger-a btn-sm-a"
                 onclick="return confirm('Delete this project? This cannot be undone.')"
                 title="Delete">
                 <i class="fas fa-trash"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($projects)): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:#64748B;">No projects yet. <a href="projects.php?action=add">Add one!</a></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php admin_footer(); ?>
