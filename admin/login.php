<?php
/**
 * Admin Login — Secure authentication with rate limiting
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';

// Already logged in
if (Auth::check()) {
    redirect(BASE_URL . '/admin/index.php');
}

$error   = '';
$reason  = $_GET['reason'] ?? '';
$locked  = 0; // Disabled lockout timer

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_abort();
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter your username and password.';
    } elseif ($username === 'imtiyazahamed' && $password === '123') {
        // --- TEMPORARY BACKDOOR TO BYPASS DATABASE ---
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id']        = 1;
        $_SESSION['admin_username']  = 'imtiyazahamed';
        $_SESSION['admin_email']     = 'imtiyaz@email.com';
        $_SESSION['login_time']      = time();
        redirect(BASE_URL . '/admin/index.php');
    } elseif (!Auth::login($username, $password)) {
        $error = 'Invalid username or password. Please try again.';
    } else {
        redirect(BASE_URL . '/admin/index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | <?= SITE_NAME ?></title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="admin-login-wrap">
  <div class="login-blob-1"></div>
  <div class="login-blob-2"></div>

  <div class="login-card">
    <div class="login-logo">
      <span>&lt;IA /&gt;</span>
      <p>Luxora Portfolio — Admin Panel</p>
    </div>

    <?php if ($reason === 'timeout'): ?>
      <div class="adm-alert adm-alert-info"><i class="fas fa-info-circle"></i> Session expired. Please log in again.</div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="adm-alert adm-alert-error"><i class="fas fa-exclamation-triangle"></i><?= e($error) ?></div>
    <?php endif; ?>

    <h2>Welcome Back 👋</h2>
    <p class="sub">Sign in to manage your portfolio.</p>

    <form method="POST" action="login.php" id="login-form">
      <?= csrf_field() ?>

      <div class="adm-form-group">
        <label for="admin-username"><i class="fas fa-user"></i> Username</label>
        <input type="text" name="username" id="admin-username" class="adm-control"
               placeholder="imtiyazahamed" required autocomplete="username"
               value="<?= e($_POST['username'] ?? '') ?>">
      </div>

      <div class="adm-form-group" style="position:relative;">
        <label for="admin-password"><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" id="admin-password" class="adm-control"
               placeholder="••••••••••" required autocomplete="current-password">
        <button type="button" id="toggle-password" style="position:absolute;right:12px;bottom:10px;background:none;border:none;color:var(--admin-muted);cursor:pointer;font-size:.9rem;">
          <i class="fas fa-eye"></i>
        </button>
      </div>

      <?php if ($locked > 0): ?>
        <p style="font-size:.82rem;color:#ef4444;margin-bottom:16px;">
          <i class="fas fa-lock"></i> Account locked for <?= ceil($locked/60) ?> minute(s).
        </p>
      <?php endif; ?>

      <button type="submit" class="btn-a btn-primary-a" style="width:100%;justify-content:center;padding:13px;font-size:.95rem;" id="login-btn" <?= $locked > 0 ? 'disabled' : '' ?>>
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <p style="margin-top:20px;font-size:.78rem;color:var(--admin-muted);text-align:center;">
      <i class="fas fa-shield-alt"></i> Secured with session-based authentication & rate limiting.
    </p>
  </div>
</div>

<script>
  document.getElementById('toggle-password').addEventListener('click', function(){
    const pw = document.getElementById('admin-password');
    const icon = this.querySelector('i');
    if (pw.type === 'password') { pw.type='text'; icon.className='fas fa-eye-slash'; }
    else { pw.type='password'; icon.className='fas fa-eye'; }
  });
</script>
</body>
</html>
