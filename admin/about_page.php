<?php
/**
 * Admin — About Page Content
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'includes/layout.php';

Auth::require();
$pdo = db();
$ok = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_abort();
    
    // Save standard fields
    $fields = [
        'about_hero_title'     => $_POST['about_hero_title'] ?? 'The Story <span class="gradient-text">Behind the Code</span>',
        'about_hero_subtitle'  => sanitize_input($_POST['about_hero_subtitle'] ?? 'Passionate developer. Creative problem solver. Lifelong learner.'),
        'about_content_badge'  => sanitize_input($_POST['about_content_badge'] ?? 'Full Stack Developer'),
        'about_content_title'  => $_POST['about_content_title'] ?? 'Crafting Digital <span class="gradient-text">Experiences</span> with Passion',
    ];
    
    foreach ($fields as $k => $v) {
        $pdo->prepare("INSERT INTO site_settings(`key`,value) VALUES(?,?) ON DUPLICATE KEY UPDATE value=?")->execute([$k, $v, $v]);
    }

    // Save Work Experience
    $experience = [];
    if (isset($_POST['exp_date']) && is_array($_POST['exp_date'])) {
        foreach ($_POST['exp_date'] as $i => $date) {
            $date = sanitize_input($date);
            if (!$date) continue; // skip empty
            $experience[] = [
                'date' => $date,
                'title' => sanitize_input($_POST['exp_title'][$i] ?? ''),
                'sub' => sanitize_input($_POST['exp_sub'][$i] ?? ''),
                'desc' => sanitize_input($_POST['exp_desc'][$i] ?? '')
            ];
        }
    }
    $exp_json = json_encode($experience);
    $pdo->prepare("INSERT INTO site_settings(`key`,value) VALUES('about_experience',?) ON DUPLICATE KEY UPDATE value=?")->execute([$exp_json, $exp_json]);

    // Save Education
    $education = [];
    if (isset($_POST['edu_date']) && is_array($_POST['edu_date'])) {
        foreach ($_POST['edu_date'] as $i => $date) {
            $date = sanitize_input($date);
            if (!$date) continue; // skip empty
            $education[] = [
                'date' => $date,
                'title' => sanitize_input($_POST['edu_title'][$i] ?? ''),
                'sub' => sanitize_input($_POST['edu_sub'][$i] ?? ''),
                'desc' => sanitize_input($_POST['edu_desc'][$i] ?? '')
            ];
        }
    }
    $edu_json = json_encode($education);
    $pdo->prepare("INSERT INTO site_settings(`key`,value) VALUES('about_education',?) ON DUPLICATE KEY UPDATE value=?")->execute([$edu_json, $edu_json]);

    $ok = 'About Page Content saved successfully!';
}

// Load Current Settings
$s_raw = $pdo->query("SELECT `key`, value FROM site_settings WHERE `key` LIKE 'about_%'")->fetchAll(PDO::FETCH_KEY_PAIR);

$hero_title = $s_raw['about_hero_title'] ?? 'The Story <span class="gradient-text">Behind the Code</span>';
$hero_subtitle = $s_raw['about_hero_subtitle'] ?? 'Passionate developer. Creative problem solver. Lifelong learner.';
$content_badge = $s_raw['about_content_badge'] ?? 'Full Stack Developer';
$content_title = $s_raw['about_content_title'] ?? 'Crafting Digital <span class="gradient-text">Experiences</span> with Passion';

// Default experience if empty
$exp_data = [];
if (!empty($s_raw['about_experience'])) {
    $exp_data = json_decode($s_raw['about_experience'], true) ?: [];
}
if (empty($exp_data)) {
    $exp_data = [
        ['date'=>'2023 – Present', 'title'=>'Freelance Web Developer', 'sub'=>'Self-Employed / Remote', 'desc'=>'Built custom portfolios, landing pages, and web applications for local clients.'],
        ['date'=>'Jun 2023 – Dec 2023', 'title'=>'Web Development Intern', 'sub'=>'Tech Startup / Agency', 'desc'=>'Assisted in developing dynamic front-end interfaces and RESTful APIs.']
    ];
}

// Default education if empty
$edu_data = [];
if (!empty($s_raw['about_education'])) {
    $edu_data = json_decode($s_raw['about_education'], true) ?: [];
}
if (empty($edu_data)) {
    $edu_data = [
        ['date'=>'2020 – 2024', 'title'=>'B.E. Computer Science & Engineering', 'sub'=>'Your University Name, City', 'desc'=>'Focused on software engineering, data structures, and modern web technologies.'],
        ['date'=>'2018 – 2020', 'title'=>'Higher Secondary Education', 'sub'=>'Your School Name, City', 'desc'=>'Graduated with distinction. Core subjects: Mathematics, Physics, and Computer Science.']
    ];
}

admin_header('About Page Content', 'about_page');
?>

<?php if ($ok): ?><div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i><?= e($ok) ?></div><?php endif; ?>

<form method="POST" action="about_page.php">
  <?= csrf_field() ?>

  <!-- Page Headers -->
  <div class="admin-card" style="margin-bottom:24px;">
    <div class="admin-card-header"><h3><i class="fas fa-heading" style="margin-right:8px;"></i> Page Headers</h3></div>
    <div class="admin-card-body">
      <div class="adm-row">
        <div class="adm-form-group">
          <label>Hero Title <span style="font-weight:400;color:var(--text-muted);">(HTML allowed)</span></label>
          <input type="text" name="about_hero_title" class="adm-control" value="<?= e($hero_title) ?>">
        </div>
        <div class="adm-form-group">
          <label>Hero Subtitle</label>
          <input type="text" name="about_hero_subtitle" class="adm-control" value="<?= e($hero_subtitle) ?>">
        </div>
      </div>
      
      <div class="adm-row">
        <div class="adm-form-group">
          <label>Bio Section Badge</label>
          <input type="text" name="about_content_badge" class="adm-control" value="<?= e($content_badge) ?>">
        </div>
        <div class="adm-form-group">
          <label>Bio Section Title <span style="font-weight:400;color:var(--text-muted);">(HTML allowed)</span></label>
          <input type="text" name="about_content_title" class="adm-control" value="<?= e($content_title) ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- Work Experience -->
  <div class="admin-card" style="margin-bottom:24px;">
    <div class="admin-card-header" style="display:flex;justify-content:space-between;align-items:center;">
      <h3><i class="fas fa-briefcase" style="margin-right:8px;"></i> Work Experience</h3>
      <button type="button" class="btn-a btn-ghost-a btn-sm-a" onclick="addTimelineItem('exp-container', 'exp')"><i class="fas fa-plus"></i> Add Job</button>
    </div>
    <div class="admin-card-body">
      <div id="exp-container" style="display:flex;flex-direction:column;gap:16px;">
        <?php foreach($exp_data as $i => $item): ?>
        <div class="timeline-admin-item" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:16px;position:relative;">
          <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:12px;right:12px;background:none;border:none;color:var(--accent-danger);cursor:pointer;"><i class="fas fa-trash"></i></button>
          <div class="adm-row">
            <div class="adm-form-group"><label>Date / Duration</label><input type="text" name="exp_date[]" class="adm-control" placeholder="e.g. 2023 - Present" value="<?= e($item['date']) ?>"></div>
            <div class="adm-form-group"><label>Job Title</label><input type="text" name="exp_title[]" class="adm-control" placeholder="e.g. Web Developer" value="<?= e($item['title']) ?>"></div>
            <div class="adm-form-group"><label>Company / Subtitle</label><input type="text" name="exp_sub[]" class="adm-control" placeholder="e.g. Acme Corp" value="<?= e($item['sub']) ?>"></div>
          </div>
          <div class="adm-form-group" style="margin-bottom:0;"><label>Description</label><textarea name="exp_desc[]" class="adm-control" rows="2"><?= e($item['desc']) ?></textarea></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Academic Background -->
  <div class="admin-card" style="margin-bottom:24px;">
    <div class="admin-card-header" style="display:flex;justify-content:space-between;align-items:center;">
      <h3><i class="fas fa-graduation-cap" style="margin-right:8px;"></i> Academic Background</h3>
      <button type="button" class="btn-a btn-ghost-a btn-sm-a" onclick="addTimelineItem('edu-container', 'edu')"><i class="fas fa-plus"></i> Add Education</button>
    </div>
    <div class="admin-card-body">
      <div id="edu-container" style="display:flex;flex-direction:column;gap:16px;">
        <?php foreach($edu_data as $i => $item): ?>
        <div class="timeline-admin-item" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:16px;position:relative;">
          <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:12px;right:12px;background:none;border:none;color:var(--accent-danger);cursor:pointer;"><i class="fas fa-trash"></i></button>
          <div class="adm-row">
            <div class="adm-form-group"><label>Date / Duration</label><input type="text" name="edu_date[]" class="adm-control" placeholder="e.g. 2020 - 2024" value="<?= e($item['date']) ?>"></div>
            <div class="adm-form-group"><label>Degree / Certificate</label><input type="text" name="edu_title[]" class="adm-control" placeholder="e.g. B.E. Computer Science" value="<?= e($item['title']) ?>"></div>
            <div class="adm-form-group"><label>Institution</label><input type="text" name="edu_sub[]" class="adm-control" placeholder="e.g. University Name" value="<?= e($item['sub']) ?>"></div>
          </div>
          <div class="adm-form-group" style="margin-bottom:0;"><label>Description</label><textarea name="edu_desc[]" class="adm-control" rows="2"><?= e($item['desc']) ?></textarea></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div style="text-align:right; margin-bottom: 40px;">
    <button type="submit" class="btn-a btn-primary-a" style="padding:14px 28px;font-size:1rem;"><i class="fas fa-save"></i> Save About Page Content</button>
  </div>
</form>

<template id="timeline-template">
  <div class="timeline-admin-item" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:16px;position:relative;">
    <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:12px;right:12px;background:none;border:none;color:var(--accent-danger);cursor:pointer;"><i class="fas fa-trash"></i></button>
    <div class="adm-row">
      <div class="adm-form-group"><label>Date / Duration</label><input type="text" name="PREFIX_date[]" class="adm-control" placeholder="e.g. 2023 - Present" value=""></div>
      <div class="adm-form-group"><label>Title</label><input type="text" name="PREFIX_title[]" class="adm-control" placeholder="" value=""></div>
      <div class="adm-form-group"><label>Subtitle</label><input type="text" name="PREFIX_sub[]" class="adm-control" placeholder="" value=""></div>
    </div>
    <div class="adm-form-group" style="margin-bottom:0;"><label>Description</label><textarea name="PREFIX_desc[]" class="adm-control" rows="2"></textarea></div>
  </div>
</template>

<script>
function addTimelineItem(containerId, prefix) {
  const container = document.getElementById(containerId);
  const tpl = document.getElementById('timeline-template').innerHTML;
  const html = tpl.replace(/PREFIX_/g, prefix + '_');
  const div = document.createElement('div');
  div.innerHTML = html;
  container.appendChild(div.firstElementChild);
}
</script>

<?php admin_footer(); ?>
