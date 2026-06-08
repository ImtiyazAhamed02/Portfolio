<?php
/**
 * Admin — Homepage Sections Control
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'includes/layout.php';

Auth::require();
$pdo = db();
$ok  = $err = '';

// Default structure for sections
$sections = [
    'about' => [
        'name' => 'About Section',
        'defaults' => ['icon' => 'fas fa-user', 'badge' => 'About Me', 'title' => 'Who I', 'title_gradient' => 'Am', 'subtitle' => 'Passionate developer. Pixel-perfect designer. Problem solver.']
    ],
    'skills' => [
        'name' => 'Skills Section',
        'defaults' => ['icon' => 'fas fa-bolt', 'badge' => 'My Expertise', 'title' => 'Skills &', 'title_gradient' => 'Technologies', 'subtitle' => 'A comprehensive overview of my technical proficiency across the full stack.']
    ],
    'services' => [
        'name' => 'Services Section',
        'defaults' => ['icon' => 'fas fa-tools', 'badge' => 'What I Offer', 'title' => 'Services &', 'title_gradient' => 'Expertise', 'subtitle' => 'Professional solutions tailored to bring your digital vision to life.']
    ],
    'projects' => [
        'name' => 'Projects Section',
        'defaults' => ['icon' => 'fas fa-star', 'badge' => 'Featured Work', 'title' => 'My', 'title_gradient' => 'Best Projects', 'subtitle' => 'A curated selection of projects that showcase my skills and expertise.']
    ],
    'testimonials' => [
        'name' => 'Testimonials Section',
        'defaults' => ['icon' => 'fas fa-quote-left', 'badge' => 'Testimonials', 'title' => 'Client', 'title_gradient' => 'Feedback', 'subtitle' => 'What people say about working with me.']
    ],
    'blogs' => [
        'name' => 'Blogs Section',
        'defaults' => ['icon' => 'fas fa-pen-nib', 'badge' => 'Latest News', 'title' => 'Recent', 'title_gradient' => 'Articles', 'subtitle' => 'Insights and thoughts from my developer journey.']
    ],
    'contact' => [
        'name' => 'Contact Section',
        'defaults' => ['icon' => 'fas fa-paper-plane', 'badge' => 'Get in touch', 'title' => 'Let\'s', 'title_gradient' => 'Work Together', 'subtitle' => 'Have a project in mind? I\'m currently available for freelance work.']
    ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_abort();
    
    foreach ($sections as $key => $info) {
        $data = [
            'icon' => sanitize_input($_POST[$key . '_icon'] ?? $info['defaults']['icon']),
            'badge' => sanitize_input($_POST[$key . '_badge'] ?? $info['defaults']['badge']),
            'title' => sanitize_input($_POST[$key . '_title'] ?? $info['defaults']['title']),
            'title_gradient' => sanitize_input($_POST[$key . '_title_gradient'] ?? $info['defaults']['title_gradient']),
            'subtitle' => sanitize_input($_POST[$key . '_subtitle'] ?? $info['defaults']['subtitle'])
        ];
        
        $json_val = json_encode($data);
        $db_key = 'section_' . $key;
        $pdo->prepare("INSERT INTO site_settings(`key`,value) VALUES(?,?) ON DUPLICATE KEY UPDATE value=?")->execute([$db_key, $json_val, $json_val]);
    }
    
    $ok = 'Homepage section headers updated successfully!';
}

// Load current settings
$settings_raw = $pdo->query("SELECT `key`,value FROM site_settings WHERE `key` LIKE 'section_%'")->fetchAll();
$current_settings = [];
foreach ($settings_raw as $s) {
    $current_settings[$s['key']] = json_decode($s['value'], true) ?: [];
}

admin_header('Homepage Sections', 'sections');
?>

<?php if ($ok): ?><div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i><?= e($ok) ?></div><?php endif; ?>
<?php if ($err): ?><div class="adm-alert adm-alert-error"><i class="fas fa-exclamation-circle"></i><?= e($err) ?></div><?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
  <p style="color:var(--text-secondary);font-size:0.95rem;">Customize the headers, badges, and subtitles for every section on the main homepage.</p>
</div>

<form method="POST" action="sections.php">
  <?= csrf_field() ?>
  
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <?php foreach ($sections as $key => $info): 
        $db_key = 'section_' . $key;
        $val = $current_settings[$db_key] ?? $info['defaults'];
    ?>
    <div class="admin-card">
      <div class="admin-card-body">
        <h3 style="margin-bottom:18px;font-size:1.1rem;color:var(--accent-primary);"><i class="<?= e($val['icon'] ?? $info['defaults']['icon']) ?>"></i> <?= e($info['name']) ?></h3>
        
        <div class="adm-row">
          <div class="adm-form-group">
            <label>Badge Icon (FontAwesome class)</label>
            <input type="text" name="<?= $key ?>_icon" class="adm-control" value="<?= e($val['icon'] ?? $info['defaults']['icon']) ?>">
          </div>
          <div class="adm-form-group">
            <label>Badge Text</label>
            <input type="text" name="<?= $key ?>_badge" class="adm-control" value="<?= e($val['badge'] ?? $info['defaults']['badge']) ?>">
          </div>
        </div>

        <div class="adm-row">
          <div class="adm-form-group">
            <label>Title (Normal Text)</label>
            <input type="text" name="<?= $key ?>_title" class="adm-control" value="<?= e($val['title'] ?? $info['defaults']['title']) ?>">
          </div>
          <div class="adm-form-group">
            <label>Title (Gradient Highlight)</label>
            <input type="text" name="<?= $key ?>_title_gradient" class="adm-control" value="<?= e($val['title_gradient'] ?? $info['defaults']['title_gradient']) ?>">
          </div>
        </div>

        <div class="adm-form-group" style="margin-bottom:0;">
          <label>Subtitle / Description</label>
          <textarea name="<?= $key ?>_subtitle" class="adm-control" rows="2"><?= e($val['subtitle'] ?? $info['defaults']['subtitle']) ?></textarea>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="margin-top:20px;background:var(--bg-card);padding:20px;border-radius:var(--radius-md);border:1px solid var(--border-color);display:flex;justify-content:flex-end;">
    <button type="submit" class="btn-a btn-primary-a" style="padding:14px 28px;font-size:1rem;"><i class="fas fa-save"></i> Save All Sections</button>
  </div>
</form>

<?php admin_footer(); ?>
