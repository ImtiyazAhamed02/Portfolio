<?php
/**
 * Admin — Blog Posts CRUD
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

// ─── Auto-create table if missing ────────────────────────────────────────────
$pdo->exec("CREATE TABLE IF NOT EXISTS `blogs` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(255) NOT NULL,
  `slug`        VARCHAR(255) NOT NULL,
  `excerpt`     TEXT,
  `content`     LONGTEXT,
  `cover_image` VARCHAR(255) DEFAULT NULL,
  `category`    VARCHAR(100) DEFAULT 'General',
  `tags`        TEXT DEFAULT NULL,
  `status`      TINYINT(1) NOT NULL DEFAULT 0,
  `featured`    TINYINT(1) NOT NULL DEFAULT 0,
  `read_time`   TINYINT UNSIGNED DEFAULT 5,
  `views`       INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// ─── ACTIONS ─────────────────────────────────────────────────────────────────
if ($action === 'delete' && $id) {
    csrf_abort();
    $row = $pdo->prepare('SELECT cover_image FROM blogs WHERE id=?');
    $row->execute([$id]);
    $b = $row->fetch();
    if ($b && $b['cover_image']) {
        $f = UPLOADS_PATH . '/blog/' . $b['cover_image'];
        if (file_exists($f)) unlink($f);
    }
    $pdo->prepare('DELETE FROM blogs WHERE id=?')->execute([$id]);
    set_flash('success', 'Post deleted.');
    redirect(BASE_URL . '/admin/blogs.php');
}

if ($action === 'toggle_status' && $id) {
    csrf_abort();
    $pdo->prepare('UPDATE blogs SET status = NOT status WHERE id=?')->execute([$id]);
    redirect(BASE_URL . '/admin/blogs.php');
}

if ($action === 'toggle_featured' && $id) {
    csrf_abort();
    $pdo->prepare('UPDATE blogs SET featured = NOT featured WHERE id=?')->execute([$id]);
    redirect(BASE_URL . '/admin/blogs.php');
}

// ─── SAVE ────────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['add', 'edit'])) {
    csrf_abort();

    $title     = sanitize_input($_POST['title']    ?? '');
    $excerpt   = sanitize_input($_POST['excerpt']  ?? '');
    $content   = $_POST['content'] ?? '';
    $category  = sanitize_input($_POST['category'] ?? 'General');
    $tags_raw  = sanitize_input($_POST['tags']     ?? '');
    $status    = isset($_POST['status'])   ? 1 : 0;
    $featured  = isset($_POST['featured']) ? 1 : 0;
    $read_time = max(1, (int)($_POST['read_time'] ?? 5));

    if (!$title) { set_flash('error', 'Title is required.'); redirect(BASE_URL . '/admin/blogs.php?action=' . $action . ($id ? '&id=' . $id : '')); }

    $slug = slugify($title);
    $slug_check = $pdo->prepare('SELECT id FROM blogs WHERE slug=? AND id!=?');
    $slug_check->execute([$slug, $id ?: 0]);
    if ($slug_check->fetch()) $slug .= '-' . substr((string)time(), -4);

    $tags_arr  = array_values(array_filter(array_map('trim', explode(',', $tags_raw))));
    $tags_json = json_encode($tags_arr);

    // Resolve existing cover
    $cover_image = null;
    if ($action === 'edit') {
        $cover_image = $pdo->prepare('SELECT cover_image FROM blogs WHERE id=?');
        $cover_image->execute([$id]);
        $cover_image = $cover_image->fetchColumn();
    }

    // Handle upload
    if (!empty($_FILES['cover_image']['name'])) {
        $uploaded = upload_file($_FILES['cover_image'], 'blog', ALLOWED_IMAGE_TYPES);
        if ($uploaded) {
            if ($cover_image && file_exists(UPLOADS_PATH . '/blog/' . $cover_image)) unlink(UPLOADS_PATH . '/blog/' . $cover_image);
            $cover_image = $uploaded;
        }
    }

    if ($action === 'add') {
        $pdo->prepare('INSERT INTO blogs (title,slug,excerpt,content,cover_image,category,tags,status,featured,read_time) VALUES (?,?,?,?,?,?,?,?,?,?)')
            ->execute([$title,$slug,$excerpt,$content,$cover_image,$category,$tags_json,$status,$featured,$read_time]);
        set_flash('success', '"' . $title . '" created successfully.');
    } else {
        $pdo->prepare('UPDATE blogs SET title=?,slug=?,excerpt=?,content=?,cover_image=?,category=?,tags=?,status=?,featured=?,read_time=? WHERE id=?')
            ->execute([$title,$slug,$excerpt,$content,$cover_image,$category,$tags_json,$status,$featured,$read_time,$id]);
        set_flash('success', 'Post updated.');
    }
    redirect(BASE_URL . '/admin/blogs.php');
}

// ─── LOAD edit row ────────────────────────────────────────────────────────────
$edit_post = null;
if ($action === 'edit' && $id) {
    $s = $pdo->prepare('SELECT * FROM blogs WHERE id=?');
    $s->execute([$id]);
    $edit_post = $s->fetch();
    if (!$edit_post) { set_flash('error', 'Post not found.'); redirect(BASE_URL . '/admin/blogs.php'); }
}

// ─── LIST data ────────────────────────────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? '';

$where  = ['1=1']; $params = [];
if ($filter !== '')  { $where[] = 'status=?'; $params[] = (int)$filter; }
if ($search)         { $where[] = '(title LIKE ? OR excerpt LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
$where_sql = implode(' AND ', $where);

$list_stmt = $pdo->prepare("SELECT * FROM blogs WHERE $where_sql ORDER BY created_at DESC");
$list_stmt->execute($params);
$posts = $list_stmt->fetchAll();

$all_cats        = $pdo->query('SELECT DISTINCT category FROM blogs ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$stats_published = (int)$pdo->query('SELECT COUNT(*) FROM blogs WHERE status=1')->fetchColumn();
$stats_total     = (int)$pdo->query('SELECT COUNT(*) FROM blogs')->fetchColumn();
$stats_views     = (int)$pdo->query('SELECT COALESCE(SUM(views),0) FROM blogs')->fetchColumn();

$flash     = get_flash();
$page_title = match($action) { 'add' => 'New Blog Post', 'edit' => 'Edit Post', default => 'Blog Posts' };

admin_header($page_title, 'blogs');
?>

<?php if ($flash): ?>
<div class="adm-alert adm-alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
  <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
  <?= e($flash['message']) ?>
</div>
<?php endif; ?>

<?php if (in_array($action, ['add', 'edit'])): ?>
<!-- ══════════════════════════════ FORM ══════════════════════════════════════ -->
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
  <a href="<?= BASE_URL ?>/admin/blogs.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back</a>
  <h2 style="font-size:1.2rem;margin:0;"><?= $action === 'add' ? '✍️ New Blog Post' : '✏️ Edit: ' . e(mb_substr($edit_post['title'], 0, 50)) ?></h2>
</div>

<form method="POST" enctype="multipart/form-data"
  action="<?= BASE_URL ?>/admin/blogs.php?action=<?= $action ?><?= $id ? '&id='.$id : '' ?>">
  <?= csrf_field() ?>

  <div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;">

    <!-- LEFT: Content -->
    <div>
      <!-- Title -->
      <div class="admin-card" style="margin-bottom:20px;">
        <div class="admin-card-header"><h3><i class="fas fa-heading" style="margin-right:8px;"></i>Post Title</h3></div>
        <div class="admin-card-body">
          <div class="adm-form-group">
            <input type="text" name="title" id="blog-title" class="adm-control"
              placeholder="Write a compelling, specific title…" required
              value="<?= e($edit_post['title'] ?? '') ?>" style="font-size:1.1rem;font-weight:600;">
          </div>
          <div style="font-size:.8rem;color:#64748b;">
            Slug: <code id="slug-preview" style="color:#6C63FF;"><?= e($edit_post['slug'] ?? '') ?></code>
          </div>
        </div>
      </div>

      <!-- Excerpt -->
      <div class="admin-card" style="margin-bottom:20px;">
        <div class="admin-card-header"><h3><i class="fas fa-align-left" style="margin-right:8px;"></i>Excerpt / Hook</h3></div>
        <div class="admin-card-body">
          <div class="adm-form-group">
            <textarea name="excerpt" class="adm-control" rows="3"
              placeholder="One or two sentences that hook the reader. This also appears as SEO description."><?= e($edit_post['excerpt'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="admin-card" style="margin-bottom:20px;">
        <div class="admin-card-header" style="display:flex;justify-content:space-between;align-items:center;">
          <h3><i class="fas fa-code" style="margin-right:8px;"></i>Post Content <span style="font-size:.78rem;font-weight:400;color:#64748b;">(HTML)</span></h3>
          <span id="word-count-badge" style="font-size:.75rem;background:rgba(108,99,255,.15);color:#6C63FF;padding:3px 10px;border-radius:99px;font-weight:600;">0 words</span>
        </div>
        <div class="admin-card-body" style="padding:0;">
          <!-- Toolbar -->
          <div style="padding:10px 16px;border-bottom:1px solid rgba(255,255,255,.06);display:flex;gap:6px;flex-wrap:wrap;background:rgba(255,255,255,.02);">
            <?php
            $btns = [
              ['B','<strong>','</strong>','Bold'],
              ['I','<em>','</em>','Italic'],
              ['H2','<h2>','</h2>','Heading 2'],
              ['H3','<h3>','</h3>','Heading 3'],
              ['P','<p>','</p>','Paragraph'],
              ['❝','<blockquote>','</blockquote>','Blockquote'],
              ['</>','<pre><code>','</code></pre>','Code Block'],
              ['UL','<ul>'."\n".'  <li>','</li>'."\n".'</ul>','List'],
              ['LI','<li>','</li>','List Item'],
              ['🔗','<a href="">','</a>','Link'],
            ];
            foreach ($btns as $b):
            ?>
            <button type="button" class="btn-a btn-ghost-a" style="padding:5px 10px;font-size:.78rem;"
              data-open="<?= htmlspecialchars($b[1]) ?>" data-close="<?= htmlspecialchars($b[2]) ?>"
              title="<?= e($b[3]) ?>"><?= $b[0] ?></button>
            <?php endforeach; ?>
          </div>
          <textarea name="content" id="blog-content" class="adm-control"
            style="border-radius:0;border:none;font-family:monospace;font-size:.88rem;min-height:420px;resize:vertical;padding:16px;"
            placeholder="Write your full article in HTML. Use <h2> for sections, <p> for paragraphs, <blockquote> for quotes, <pre><code> for code blocks..."><?= htmlspecialchars($edit_post['content'] ?? '', ENT_QUOTES) ?></textarea>
        </div>
      </div>
    </div>

    <!-- RIGHT: Settings sidebar -->
    <div style="display:flex;flex-direction:column;gap:20px;">

      <!-- Publish -->
      <div class="admin-card">
        <div class="admin-card-header"><h3><i class="fas fa-rocket" style="margin-right:8px;"></i>Publish</h3></div>
        <div class="admin-card-body">
          <label style="display:flex;align-items:center;justify-content:space-between;gap:10px;cursor:pointer;padding:12px;border-radius:8px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);margin-bottom:10px;">
            <div>
              <div style="font-size:.85rem;font-weight:600;">Published</div>
              <div style="font-size:.75rem;color:#64748b;">Visible on public blog</div>
            </div>
            <input type="checkbox" name="status" style="width:18px;height:18px;accent-color:#6C63FF;" <?= ($edit_post['status'] ?? 0) ? 'checked' : '' ?>>
          </label>
          <label style="display:flex;align-items:center;justify-content:space-between;gap:10px;cursor:pointer;padding:12px;border-radius:8px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);margin-bottom:10px;">
            <div>
              <div style="font-size:.85rem;font-weight:600;">⭐ Featured</div>
              <div style="font-size:.75rem;color:#64748b;">Show in hero banner</div>
            </div>
            <input type="checkbox" name="featured" style="width:18px;height:18px;accent-color:#f5a623;" <?= ($edit_post['featured'] ?? 0) ? 'checked' : '' ?>>
          </label>
          <div class="adm-form-group" style="margin-top:14px;">
            <label>Read Time (minutes)</label>
            <input type="number" name="read_time" class="adm-control" min="1" max="120"
              value="<?= (int)($edit_post['read_time'] ?? 5) ?>">
          </div>
          <div style="display:flex;flex-direction:column;gap:8px;margin-top:4px;">
            <button type="submit" class="btn-a btn-primary-a" style="width:100%;justify-content:center;">
              <i class="fas fa-save"></i> <?= $action === 'add' ? 'Publish Post' : 'Update Post' ?>
            </button>
            <a href="<?= BASE_URL ?>/admin/blogs.php" class="btn-a btn-ghost-a" style="width:100%;justify-content:center;">Cancel</a>
          </div>
        </div>
      </div>

      <!-- Cover Image -->
      <div class="admin-card">
        <div class="admin-card-header"><h3><i class="fas fa-image" style="margin-right:8px;"></i>Cover Image</h3></div>
        <div class="admin-card-body">
          <div id="cover-preview-wrap" style="height:130px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.04);border-radius:8px;border:2px dashed rgba(255,255,255,.12);margin-bottom:12px;overflow:hidden;">
            <?php if (!empty($edit_post['cover_image'])): ?>
              <img id="cover-preview" src="<?= BASE_URL ?>/uploads/blog/<?= e($edit_post['cover_image']) ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
              <span id="cover-preview-placeholder" style="color:#64748b;font-size:.82rem;"><i class="fas fa-image" style="margin-right:6px;"></i>No cover yet</span>
              <img id="cover-preview" src="" style="display:none;width:100%;height:100%;object-fit:cover;">
            <?php endif; ?>
          </div>
          <input type="file" name="cover_image" id="cover-upload" class="adm-control" accept="image/*" style="font-size:.82rem;">
          <div style="font-size:.75rem;color:#64748b;margin-top:6px;">JPG, PNG or WebP. Max 5MB.</div>
        </div>
      </div>

      <!-- Taxonomy -->
      <div class="admin-card">
        <div class="admin-card-header"><h3><i class="fas fa-tags" style="margin-right:8px;"></i>Category & Tags</h3></div>
        <div class="admin-card-body">
          <div class="adm-form-group">
            <label>Category</label>
            <input type="text" name="category" class="adm-control" list="cat-list"
              placeholder="Engineering, Career, Frontend…"
              value="<?= e($edit_post['category'] ?? 'General') ?>">
            <datalist id="cat-list">
              <?php foreach ($all_cats as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?>
              <option value="Engineering"><option value="Frontend"><option value="Backend">
              <option value="Career"><option value="Tutorial"><option value="DevOps"><option value="General">
            </datalist>
          </div>
          <div class="adm-form-group">
            <label>Tags <span style="font-weight:400;">(comma separated)</span></label>
            <?php
            $tags_for_edit = [];
            if (!empty($edit_post['tags'])) $tags_for_edit = json_decode($edit_post['tags'], true) ?: [];
            ?>
            <input type="text" name="tags" class="adm-control"
              placeholder="php, system design, beginner…"
              value="<?= e(implode(', ', $tags_for_edit)) ?>">
          </div>
        </div>
      </div>

      <?php if ($action === 'edit' && $edit_post['status']): ?>
      <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($edit_post['slug']) ?>" target="_blank"
         class="btn-a" style="background:rgba(56,189,248,.12);color:#38bdf8;border:1px solid rgba(56,189,248,.25);width:100%;justify-content:center;">
        <i class="fas fa-external-link-alt"></i> Preview Live Post
      </a>
      <?php endif; ?>
    </div>
  </div>
</form>

<script>
// Auto slug
document.getElementById('blog-title')?.addEventListener('input', e => {
  const slug = e.target.value.toLowerCase().trim()
    .replace(/[^a-z0-9\s-]/g,'').replace(/[\s-]+/g,'-').replace(/^-|-$/g,'');
  const el = document.getElementById('slug-preview');
  if (el) el.textContent = slug || '…';
});

// Format toolbar
document.querySelectorAll('button[data-open]').forEach(btn => {
  btn.addEventListener('click', () => {
    const ta = document.getElementById('blog-content');
    const s = ta.selectionStart, e = ta.selectionEnd;
    const selected = ta.value.substring(s, e);
    const open = btn.dataset.open, close = btn.dataset.close;
    ta.value = ta.value.substring(0, s) + open + selected + close + ta.value.substring(e);
    ta.focus();
    ta.setSelectionRange(s + open.length, s + open.length + selected.length);
    updateWordCount();
  });
});

// Word count
function updateWordCount() {
  const text = document.getElementById('blog-content')?.value || '';
  const words = text.replace(/<[^>]+>/g,'').split(/\s+/).filter(w=>w).length;
  const badge = document.getElementById('word-count-badge');
  if (badge) badge.textContent = words.toLocaleString() + ' words  (~' + Math.max(1,Math.round(words/200)) + ' min)';
}
document.getElementById('blog-content')?.addEventListener('input', updateWordCount);
updateWordCount();

// Cover image preview
document.getElementById('cover-upload')?.addEventListener('change', e => {
  const file = e.target.files[0]; if(!file) return;
  const reader = new FileReader();
  reader.onload = ev => {
    const img = document.getElementById('cover-preview');
    const ph = document.getElementById('cover-preview-placeholder');
    if(img) { img.src = ev.target.result; img.style.display = 'block'; }
    if(ph) ph.style.display = 'none';
  };
  reader.readAsDataURL(file);
});
</script>

<?php else: ?>
<!-- ══════════════════════════════ LIST ══════════════════════════════════════ -->

<!-- Stats Row -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
  <?php
  $stat_items = [
    ['Total Posts',   $stats_total,              'fas fa-file-alt',   '#6c63ff'],
    ['Published',     $stats_published,          'fas fa-globe',      '#10b981'],
    ['Drafts',        $stats_total-$stats_published, 'fas fa-pencil-alt','#f5a623'],
    ['Total Views',   number_format($stats_views),'fas fa-eye',       '#38bdf8'],
  ];
  foreach ($stat_items as [$label, $value, $icon, $color]):
  ?>
  <div class="admin-card">
    <div class="admin-card-body" style="display:flex;align-items:center;gap:14px;padding:16px;">
      <div style="width:44px;height:44px;border-radius:12px;background:<?= $color ?>22;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="<?= $icon ?>" style="color:<?= $color ?>;font-size:1.15rem;"></i>
      </div>
      <div>
        <div style="font-size:1.55rem;font-weight:900;line-height:1;"><?= $value ?></div>
        <div style="font-size:.75rem;color:#64748b;margin-top:2px;"><?= $label ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Toolbar -->
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
  <h2 style="font-size:1.15rem;margin:0;">Blog Posts</h2>
  <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
    <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
      <input type="search" name="q" value="<?= e($search) ?>" class="adm-control" style="padding:8px 14px;font-size:.85rem;width:200px;" placeholder="Search posts…">
      <select name="status" class="adm-control" style="padding:8px 12px;font-size:.85rem;width:140px;">
        <option value="">All Status</option>
        <option value="1" <?= $filter === '1' ? 'selected' : '' ?>>Published</option>
        <option value="0" <?= $filter === '0' ? 'selected' : '' ?>>Draft</option>
      </select>
      <button type="submit" class="btn-a btn-ghost-a"><i class="fas fa-search"></i></button>
      <?php if ($search || $filter !== ''): ?>
      <a href="<?= BASE_URL ?>/admin/blogs.php" class="btn-a" style="background:rgba(239,68,68,.12);color:#ef4444;border:1px solid rgba(239,68,68,.2);">Clear</a>
      <?php endif; ?>
    </form>
    <a href="<?= BASE_URL ?>/admin/blogs.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> New Post</a>
  </div>
</div>

<?php if (empty($posts)): ?>
<div class="admin-card">
  <div class="admin-card-body" style="text-align:center;padding:60px 20px;">
    <i class="fas fa-pen-nib" style="font-size:3rem;color:#334155;margin-bottom:16px;"></i>
    <h3 style="color:#64748b;font-size:1rem;">No blog posts yet</h3>
    <p style="color:#475569;font-size:.88rem;margin:8px 0 20px;">Write your first post and share your knowledge with the world.</p>
    <a href="<?= BASE_URL ?>/admin/blogs.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> Write First Post</a>
  </div>
</div>

<?php else: ?>
<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width:40px;">#</th>
          <th>Title</th>
          <th style="width:100px;">Category</th>
          <th style="width:85px;">Status</th>
          <th style="width:70px;">Featured</th>
          <th style="width:75px;">Views</th>
          <th style="width:95px;">Date</th>
          <th style="width:120px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($posts as $post): ?>
        <tr>
          <td style="color:#475569;font-size:.78rem;"><?= $post['id'] ?></td>
          <td>
            <div style="font-weight:700;font-size:.9rem;margin-bottom:3px;"><?= e($post['title']) ?></div>
            <div style="font-size:.72rem;color:#334155;font-family:monospace;">/blog_post.php?slug=<?= e($post['slug']) ?></div>
          </td>
          <td><span class="badge-a badge-info"><?= e($post['category']) ?></span></td>
          <td>
            <a href="<?= BASE_URL ?>/admin/blogs.php?action=toggle_status&id=<?= $post['id'] ?>&csrf_token=<?= csrf_token() ?>"
               class="badge-a <?= $post['status'] ? 'badge-success' : 'badge-danger' ?>"
               style="text-decoration:none;cursor:pointer;" title="Click to toggle">
              <?= $post['status'] ? 'Live' : 'Draft' ?>
            </a>
          </td>
          <td style="text-align:center;">
            <a href="<?= BASE_URL ?>/admin/blogs.php?action=toggle_featured&id=<?= $post['id'] ?>&csrf_token=<?= csrf_token() ?>"
               style="text-decoration:none;" title="Toggle featured">
              <i class="fas fa-star" style="font-size:1.15rem;color:<?= $post['featured'] ? '#f5a623' : 'rgba(255,255,255,.15)' ?>;"></i>
            </a>
          </td>
          <td style="font-size:.85rem;font-weight:600;"><?= number_format((int)$post['views']) ?></td>
          <td style="font-size:.78rem;color:#64748b;"><?= date('M j, Y', strtotime($post['created_at'])) ?></td>
          <td>
            <div class="tbl-actions">
              <?php if ($post['status']): ?>
              <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($post['slug']) ?>" target="_blank"
                 class="btn-a btn-ghost-a btn-sm-a" title="View live post"><i class="fas fa-external-link-alt"></i></a>
              <?php endif; ?>
              <a href="<?= BASE_URL ?>/admin/blogs.php?action=edit&id=<?= $post['id'] ?>"
                 class="btn-a btn-ghost-a btn-sm-a" title="Edit"><i class="fas fa-edit"></i></a>
              <a href="<?= BASE_URL ?>/admin/blogs.php?action=delete&id=<?= $post['id'] ?>&csrf_token=<?= csrf_token() ?>"
                 class="btn-a btn-danger-a btn-sm-a" title="Delete"
                 onclick="return confirm('Permanently delete this post?')"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div style="padding:12px 20px;font-size:.8rem;color:#475569;border-top:1px solid rgba(255,255,255,.06);">
    Showing <?= count($posts) ?> of <?= $stats_total ?> posts
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<?php admin_footer(); ?>
