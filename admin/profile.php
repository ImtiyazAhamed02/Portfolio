<?php
/**
 * Admin — Profile Management
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'includes/layout.php';

Auth::require();
$pdo  = db();
$prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
$idx_about_heading = $pdo->query("SELECT value FROM site_settings WHERE `key`='idx_about_heading'")->fetchColumn() ?: 'Building things that are both <span class="gradient-text">beautiful</span> and blazing fast.';
$err  = $ok = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_abort();
    $fields = ['name','tagline','typed_roles','email','phone','location','bio_short','bio_long',
                'github_url','linkedin_url','twitter_url','instagram_url','youtube_url',
                'experience_years','projects_count','clients_count','meta_title','meta_description','meta_keywords'];
    $data = [];
    foreach ($fields as $f) $data[$f] = sanitize_input($_POST[$f] ?? '');

    // Floating skills handling
    $hero_floats = [];
    for ($i=0; $i<4; $i++) {
        $hero_floats[] = [
            'icon' => sanitize_input($_POST['float_skill_icon'][$i] ?? ''),
            'text' => sanitize_input($_POST['float_skill_text'][$i] ?? '')
        ];
    }
    $data['hero_floating_skills'] = json_encode($hero_floats);
    $fields[] = 'hero_floating_skills';
    $data['experience_years'] = (int)$data['experience_years'];
    $data['projects_count']   = (int)$data['projects_count'];
    $data['clients_count']    = (int)$data['clients_count'];

    // Avatar Upload
    if (!empty($_FILES['avatar']['name'])) {
        $up = upload_file($_FILES['avatar'], 'profile', ALLOWED_IMAGE_TYPES);
        if ($up) {
            $data['avatar'] = $up;
            if ($prof['avatar'] && file_exists(UPLOADS_PATH . '/profile/' . $prof['avatar'])) {
                @unlink(UPLOADS_PATH . '/profile/' . $prof['avatar']);
            }
        } else {
            $err = 'Avatar upload failed. Ensure it is a valid image (JPG, PNG, WEBP).';
        }
    } else {
        $data['avatar'] = $prof['avatar'];
    }

    // Resume upload
    if (!empty($_FILES['resume']['name'])) {
        $up = upload_file($_FILES['resume'], 'resume', ALLOWED_DOC_TYPES, 10*1024*1024);
        if ($up) { $data['resume'] = $up; if ($prof['resume']) @unlink(UPLOADS_PATH.'/resume/'.$prof['resume']); }
        else $err = ($err?$err.' ':'').'Resume upload failed (PDF only, max 10MB).';
    } else { $data['resume'] = $prof['resume']; }

    if (!$err) {
        $idx_about_h = $_POST['idx_about_heading'] ?? 'Building things that are both <span class="gradient-text">beautiful</span> and blazing fast.';
        $pdo->prepare("INSERT INTO site_settings(`key`,value) VALUES('idx_about_heading',?) ON DUPLICATE KEY UPDATE value=?")->execute([$idx_about_h, $idx_about_h]);
        $idx_about_heading = $idx_about_h; // update current view

        $sql = 'UPDATE profile SET name=?,tagline=?,typed_roles=?,hero_floating_skills=?,email=?,phone=?,location=?,bio_short=?,bio_long=?,github_url=?,linkedin_url=?,twitter_url=?,instagram_url=?,youtube_url=?,experience_years=?,projects_count=?,clients_count=?,meta_title=?,meta_description=?,meta_keywords=?,avatar=?,resume=? WHERE id=?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['name'],$data['tagline'],$data['typed_roles'],$data['hero_floating_skills'],$data['email'],$data['phone'],
            $data['location'],$data['bio_short'],$data['bio_long'],$data['github_url'],
            $data['linkedin_url'],$data['twitter_url'],$data['instagram_url'],$data['youtube_url'],
            $data['experience_years'],$data['projects_count'],$data['clients_count'],
            $data['meta_title'],$data['meta_description'],$data['meta_keywords'],
            $data['avatar'],$data['resume'],$prof['id']
        ]);
        $prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
        $ok   = 'Profile updated successfully!';
    }
}

// Include Admin Header
admin_header('Profile', 'profile');
?>
<style>
/* Simplified CSS for Admin forms */
</style>
<?php if ($ok): ?><div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i><?= e($ok) ?></div><?php endif; ?>
<?php if ($err): ?><div class="adm-alert adm-alert-error"><i class="fas fa-exclamation-circle"></i><?= e($err) ?></div><?php endif; ?>

<h2 style="font-size:1.2rem;margin-bottom:20px;">Edit Profile</h2>

<form method="POST" action="profile.php" enctype="multipart/form-data">
<?= csrf_field() ?>
<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;">

  <!-- Left: Image + Counts -->
  <div style="display:flex;flex-direction:column;gap:20px;">
    <div class="admin-card"><div class="admin-card-body" style="text-align:center;">
      <div style="width:120px;height:120px;border-radius:50%;margin:0 auto 16px;overflow:hidden;background:linear-gradient(135deg,#6C63FF,#a855f7);display:flex;align-items:center;justify-content:center;font-size:3rem;font-weight:900;color:#fff;">
        <?php if ($prof['avatar']): ?>
          <img src="<?= BASE_URL ?>/uploads/profile/<?= e($prof['avatar']) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;">
        <?php else: echo strtoupper(substr($prof['name']??'I',0,1)); endif; ?>
      </div>
      <div class="adm-form-group">
        <label>Profile Avatar</label>
        <input type="file" name="avatar" class="adm-control" accept="image/*">
        <small style="color:var(--text-muted);">Leave blank to keep existing avatar. Recommended: 500x500px.</small>
      </div>
      <div class="adm-form-group"><label>Resume (PDF)</label><input type="file" name="resume" class="adm-control" accept=".pdf">
        <?php if ($prof['resume']): ?><a href="<?= BASE_URL ?>/uploads/resume/<?= e($prof['resume']) ?>" target="_blank" style="font-size:.78rem;color:#6C63FF;"><i class="fas fa-file-pdf"></i> View current</a><?php endif; ?>
      </div>
    </div></div>

    <div class="admin-card"><div class="admin-card-body">
      <h4 style="margin-bottom:14px;font-size:.95rem;">Stats Counters</h4>
      <div class="adm-form-group"><label>Experience (years)</label><input type="number" name="experience_years" class="adm-control" value="<?= (int)($prof['experience_years']??3) ?>" min="0"></div>
      <div class="adm-form-group"><label>Projects Count</label><input type="number" name="projects_count" class="adm-control" value="<?= (int)($prof['projects_count']??50) ?>" min="0"></div>
      <div class="adm-form-group"><label>Clients Count</label><input type="number" name="clients_count" class="adm-control" value="<?= (int)($prof['clients_count']??30) ?>" min="0"></div>
    </div></div>
  </div>

  <!-- Right: Main Fields -->
  <div style="display:flex;flex-direction:column;gap:20px;">
    <div class="admin-card"><div class="admin-card-body">
      <h4 style="margin-bottom:14px;font-size:.95rem;">Basic Info</h4>
      <div class="adm-row">
        <div class="adm-form-group"><label>Full Name *</label><input type="text" name="name" class="adm-control" required value="<?= e($prof['name']??'') ?>"></div>
        <div class="adm-form-group"><label>Tagline</label><input type="text" name="tagline" class="adm-control" value="<?= e($prof['tagline']??'') ?>"></div>
      </div>
      <div class="adm-form-group"><label>Typed Roles (JSON array)</label><input type="text" name="typed_roles" class="adm-control" placeholder='["Full Stack Developer","PHP Expert"]' value="<?= e($prof['typed_roles']??'') ?>"></div>
      
      <?php
        $hf = json_decode($prof['hero_floating_skills'] ?? '', true);
        if (!$hf || !is_array($hf)) {
            $hf = [
                ['icon'=>'devicon-php-plain', 'text'=>'PHP Expert'],
                ['icon'=>'devicon-mysql-plain', 'text'=>'MySQL'],
                ['icon'=>'devicon-react-original', 'text'=>'ReactJS'],
                ['icon'=>'devicon-wordpress-plain', 'text'=>'WordPress']
            ];
        }
      ?>
      <div class="adm-form-group" style="padding:15px;background:var(--bg-primary);border-radius:var(--radius-md);border:1px solid var(--border-color);">
        <label style="margin-bottom:10px;display:block;">Floating Avatar Skills (Hero Section)</label>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <?php for($i=0; $i<4; $i++): ?>
            <div>
              <input type="text" name="float_skill_icon[]" class="adm-control" style="margin-bottom:4px;" placeholder="Icon class (e.g. devicon-php-plain)" value="<?= e($hf[$i]['icon'] ?? '') ?>">
              <input type="text" name="float_skill_text[]" class="adm-control" placeholder="Skill Text" value="<?= e($hf[$i]['text'] ?? '') ?>">
            </div>
          <?php endfor; ?>
        </div>
      </div>

      <div class="adm-form-group" style="margin-top:20px;">
        <h4 style="margin-bottom:10px;font-size:.95rem;color:var(--accent-primary);">Homepage "About Me" Display</h4>
        <div style="background:var(--bg-primary);padding:15px;border-radius:var(--radius-md);border:1px solid var(--border-color);">
          <div class="adm-form-group">
            <label>Heading <span style="font-weight:400;color:var(--text-muted);">(HTML allowed, e.g., <code>&lt;span class="gradient-text"&gt;beautiful&lt;/span&gt;</code>)</span></label>
            <input type="text" name="idx_about_heading" class="adm-control" value="<?= e($idx_about_heading) ?>">
          </div>
          <div class="adm-form-group" style="margin-bottom:0;">
            <label>Short Bio Description</label>
            <textarea name="bio_short" class="adm-control" rows="3"><?= e($prof['bio_short']??'') ?></textarea>
          </div>
        </div>
      </div>
      
      <div class="adm-form-group" style="margin-top:20px;">
        <label>Full Bio (Actual About page — HTML allowed)</label>
        <textarea name="bio_long" class="adm-control" rows="6"><?= e($prof['bio_long']??'') ?></textarea>
      </div>
    </div></div>

    <div class="admin-card"><div class="admin-card-body">
      <h4 style="margin-bottom:14px;font-size:.95rem;">Contact & Location</h4>
      <div class="adm-row">
        <div class="adm-form-group"><label>Email</label><input type="email" name="email" class="adm-control" value="<?= e($prof['email']??'') ?>"></div>
        <div class="adm-form-group"><label>Phone</label><input type="text" name="phone" class="adm-control" value="<?= e($prof['phone']??'') ?>"></div>
      </div>
      <div class="adm-form-group"><label>Location</label><input type="text" name="location" class="adm-control" value="<?= e($prof['location']??'') ?>"></div>
    </div></div>

    <div class="admin-card"><div class="admin-card-body">
      <h4 style="margin-bottom:14px;font-size:.95rem;">Social Links</h4>
      <div class="adm-row">
        <div class="adm-form-group"><label><i class="fab fa-github"></i> GitHub</label><input type="url" name="github_url" class="adm-control" value="<?= e($prof['github_url']??'') ?>"></div>
        <div class="adm-form-group"><label><i class="fab fa-linkedin"></i> LinkedIn</label><input type="url" name="linkedin_url" class="adm-control" value="<?= e($prof['linkedin_url']??'') ?>"></div>
      </div>
      <div class="adm-row">
        <div class="adm-form-group"><label><i class="fab fa-x-twitter"></i> Twitter/X</label><input type="url" name="twitter_url" class="adm-control" value="<?= e($prof['twitter_url']??'') ?>"></div>
        <div class="adm-form-group"><label><i class="fab fa-instagram"></i> Instagram</label><input type="url" name="instagram_url" class="adm-control" value="<?= e($prof['instagram_url']??'') ?>"></div>
      </div>
      <div class="adm-form-group"><label><i class="fab fa-youtube"></i> YouTube</label><input type="url" name="youtube_url" class="adm-control" value="<?= e($prof['youtube_url']??'') ?>"></div>
    </div></div>

    <div class="admin-card"><div class="admin-card-body">
      <h4 style="margin-bottom:14px;font-size:.95rem;">SEO Meta</h4>
      <div class="adm-form-group"><label>Meta Title</label><input type="text" name="meta_title" class="adm-control" value="<?= e($prof['meta_title']??'') ?>"></div>
      <div class="adm-form-group"><label>Meta Description</label><textarea name="meta_description" class="adm-control" rows="3"><?= e($prof['meta_description']??'') ?></textarea></div>
      <div class="adm-form-group"><label>Meta Keywords</label><input type="text" name="meta_keywords" class="adm-control" value="<?= e($prof['meta_keywords']??'') ?>"></div>
    </div></div>

    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn-a btn-primary-a" style="padding:14px 28px;font-size:1rem;"><i class="fas fa-save"></i> Save Profile</button>
    </div>
  </div>
</div>
</form>

<?php admin_footer(); ?>
