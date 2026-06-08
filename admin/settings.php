<?php
/**
 * Admin — Site Settings
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once '../includes/mailer.php';
require_once 'includes/layout.php';

Auth::require();
$pdo = db();
$ok  = $err = '';

// Save settings
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['form']??'')==='settings') {
    csrf_abort();
    $keys = ['maintenance_mode','google_analytics_id','google_maps_embed','recaptcha_site_key',
             'recaptcha_secret_key','footer_text','whatsapp_number','availability_status'];
    foreach ($keys as $k) {
        $val = sanitize_input($_POST[$k] ?? '');
        $pdo->prepare("INSERT INTO site_settings(`key`,value) VALUES(?,?) ON DUPLICATE KEY UPDATE value=?")->execute([$k,$val,$val]);
    }
    $ok = 'Settings saved successfully!';
}

// Change admin password
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['form']??'')==='password') {
    csrf_abort();
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    $admin = $pdo->prepare('SELECT password_hash FROM admin_users WHERE id=?');
    $admin->execute([$_SESSION['admin_id']]);
    $hash = $admin->fetchColumn();

    if (!password_verify($current, $hash)) { $err = 'Current password is incorrect.'; }
    elseif (strlen($new) < 8) { $err = 'New password must be at least 8 characters.'; }
    elseif ($new !== $confirm) { $err = 'Passwords do not match.'; }
    else { 
        $pdo->prepare('UPDATE admin_users SET password_hash=? WHERE id=?')->execute([password_hash($new,PASSWORD_BCRYPT,['cost'=>12]),$_SESSION['admin_id']]); 
        $ok='Password changed successfully!'; 
    }
}

// Test SMTP
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['form']??'')==='smtp_test') {
    csrf_abort();
    $test_email = filter_var($_POST['test_email']??'',FILTER_VALIDATE_EMAIL);
    if (!$test_email) { $err='Please enter a valid email address.'; }
    else {
        $result = Mailer::sendContactNotification(['name'=>'SMTP Test','email'=>$test_email,'subject'=>'SMTP Test Email','message'=>'This is a test email from your Luxora Portfolio admin panel SMTP configuration. If you received this, your email setup is working correctly!']);
        $ok = $result ? 'Test email sent successfully to '.$test_email : 'SMTP test failed. Check your SMTP config.php settings.';
    }
}

// Load settings
$settings_raw = $pdo->query("SELECT `key`,value FROM site_settings")->fetchAll();
$settings     = [];
foreach ($settings_raw as $s) $settings[$s['key']] = $s['value'];

admin_header('Site Settings','settings');
?>
<?php if ($ok): ?><div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i><?= e($ok) ?></div><?php endif; ?>
<?php if ($err): ?><div class="adm-alert adm-alert-error"><i class="fas fa-exclamation-circle"></i><?= e($err) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

  <!-- Main Settings -->
  <div style="display:flex;flex-direction:column;gap:20px;">
    <div class="admin-card"><div class="admin-card-body">
      <h3 style="margin-bottom:18px;font-size:1rem;"><i class="fas fa-globe" style="color:#6C63FF;"></i> General Settings</h3>
      <form method="POST" action="settings.php">
        <?= csrf_field() ?>
        <input type="hidden" name="form" value="settings">
        <div class="adm-form-group">
          <label>Footer Text</label>
          <input type="text" name="footer_text" class="adm-control" value="<?= e($settings['footer_text'] ?? '© '.date('Y').' Imtiyaz Ahamed. All rights reserved.') ?>">
        </div>
        <div class="adm-form-group">
          <label>Google Analytics ID</label>
          <input type="text" name="google_analytics_id" class="adm-control" placeholder="G-XXXXXXXXXX" value="<?= e($settings['google_analytics_id'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <label>Google Maps Embed URL</label>
          <input type="url" name="google_maps_embed" class="adm-control" placeholder="https://www.google.com/maps/embed?..." value="<?= e($settings['google_maps_embed'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <label>WhatsApp Number (with country code)</label>
          <input type="text" name="whatsapp_number" class="adm-control" placeholder="+919876543210" value="<?= e($settings['whatsapp_number'] ?? '') ?>">
        </div>
        <div class="adm-row">
          <div class="adm-form-group">
            <label>reCAPTCHA Site Key</label>
            <input type="text" name="recaptcha_site_key" class="adm-control" value="<?= e($settings['recaptcha_site_key'] ?? '') ?>">
          </div>
          <div class="adm-form-group">
            <label>reCAPTCHA Secret Key</label>
            <input type="text" name="recaptcha_secret_key" class="adm-control" value="<?= e($settings['recaptcha_secret_key'] ?? '') ?>">
          </div>
        </div>
        <div style="display:flex;gap:24px;margin-bottom:20px;">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:.9rem;">
            <input type="checkbox" name="maintenance_mode" value="1" <?= ($settings['maintenance_mode']??0)?'checked':'' ?>>
            🚧 Maintenance Mode
          </label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:.9rem;">
            <input type="checkbox" name="availability_status" value="1" <?= ($settings['availability_status']??1)?'checked':'' ?>>
            ✅ Available for Hire
          </label>
        </div>
        <button type="submit" class="btn-a btn-primary-a"><i class="fas fa-save"></i> Save Settings</button>
      </form>
    </div></div>

    <!-- Change Password -->
    <div class="admin-card"><div class="admin-card-body">
      <h3 style="margin-bottom:18px;font-size:1rem;"><i class="fas fa-lock" style="color:#f59e0b;"></i> Change Admin Password</h3>
      <form method="POST" action="settings.php">
        <?= csrf_field() ?>
        <input type="hidden" name="form" value="password">
        <div class="adm-form-group"><label>Current Password</label><input type="password" name="current_password" class="adm-control" required></div>
        <div class="adm-row">
          <div class="adm-form-group"><label>New Password</label><input type="password" name="new_password" class="adm-control" required minlength="8" autocomplete="new-password"></div>
          <div class="adm-form-group"><label>Confirm Password</label><input type="password" name="confirm_password" class="adm-control" required autocomplete="new-password"></div>
        </div>
        <button type="submit" class="btn-a btn-primary-a"><i class="fas fa-save"></i> Change Password</button>
      </form>
    </div></div>
  </div>

  <!-- Right Column -->
  <div style="display:flex;flex-direction:column;gap:20px;">
    <!-- SMTP Test -->
    <div class="admin-card"><div class="admin-card-body">
      <h3 style="margin-bottom:14px;font-size:1rem;"><i class="fas fa-envelope" style="color:#38bdf8;"></i> Test Email (SMTP)</h3>
      <p style="font-size:.83rem;color:#64748B;margin-bottom:14px;">Send a test email to verify your SMTP configuration is working correctly.</p>
      <form method="POST" action="settings.php">
        <?= csrf_field() ?>
        <input type="hidden" name="form" value="smtp_test">
        <div class="adm-form-group"><label>Test Email Address</label><input type="email" name="test_email" class="adm-control" placeholder="your@email.com" required></div>
        <button type="submit" class="btn-a btn-ghost-a" style="width:100%;justify-content:center;"><i class="fas fa-paper-plane"></i> Send Test Email</button>
      </form>
    </div></div>

    <!-- Info -->
    <div class="admin-card"><div class="admin-card-body">
      <h3 style="margin-bottom:14px;font-size:1rem;"><i class="fas fa-info-circle" style="color:#10b981;"></i> System Info</h3>
      <div style="display:flex;flex-direction:column;gap:8px;font-size:.85rem;">
        <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.05);"><span style="color:#64748B;">PHP Version</span><span><?= PHP_VERSION ?></span></div>
        <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.05);"><span style="color:#64748B;">MySQL</span><span><?= $pdo->query('SELECT VERSION()')->fetchColumn() ?></span></div>
        <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.05);"><span style="color:#64748B;">Server</span><span><?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></span></div>
        <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.05);"><span style="color:#64748B;">Timezone</span><span><?= date_default_timezone_get() ?></span></div>
        <div style="display:flex;justify-content:space-between;padding:6px 0;"><span style="color:#64748B;">Environment</span><span class="badge-a <?= APP_ENV==='production'?'badge-success':'badge-warning' ?>"><?= APP_ENV ?></span></div>
      </div>
    </div></div>

    <!-- Quick Links -->
    <div class="admin-card"><div class="admin-card-body">
      <h3 style="margin-bottom:14px;font-size:1rem;"><i class="fas fa-link" style="color:#a855f7;"></i> Quick Links</h3>
      <div style="display:flex;flex-direction:column;gap:8px;">
        <a href="<?= BASE_URL ?>/index.php"    target="_blank" class="btn-a btn-ghost-a" style="justify-content:flex-start;font-size:.85rem;"><i class="fas fa-home"></i> Home Page</a>
        <a href="<?= BASE_URL ?>/about.php"    target="_blank" class="btn-a btn-ghost-a" style="justify-content:flex-start;font-size:.85rem;"><i class="fas fa-user"></i> About Page</a>
        <a href="<?= BASE_URL ?>/projects.php" target="_blank" class="btn-a btn-ghost-a" style="justify-content:flex-start;font-size:.85rem;"><i class="fas fa-layer-group"></i> Projects</a>
        <a href="<?= BASE_URL ?>/contact.php"  target="_blank" class="btn-a btn-ghost-a" style="justify-content:flex-start;font-size:.85rem;"><i class="fas fa-envelope"></i> Contact</a>
      </div>
    </div></div>
  </div>
</div>

<?php admin_footer(); ?>
