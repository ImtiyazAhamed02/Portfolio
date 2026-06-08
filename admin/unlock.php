<?php
/**
 * EMERGENCY ADMIN UNLOCK + PASSWORD RESET + DEBUGGER
 * 
 * HOW TO USE:
 *   1. Upload this file to your server at: /admin/unlock.php
 *   2. Visit: https://yourdomain.com/admin/unlock.php?key=luxora_unlock_2025
 */

define('UNLOCK_SECRET', 'luxora_unlock_2025');

if (($_GET['key'] ?? '') !== UNLOCK_SECRET) {
    http_response_code(403);
    die('<h2 style="font-family:sans-serif;color:red;">403 Forbidden — Wrong or missing key.<br><small>Add ?key=' . UNLOCK_SECRET . ' to the URL.</small></h2>');
}

require_once '../config.php';
require_once '../includes/db.php';

$pdo = db();
$debug = [];

// 1. Check what users actually exist in the database
try {
    $users = $pdo->query('SELECT id, username, email, is_active FROM admin_users')->fetchAll(PDO::FETCH_ASSOC);
    $debug['users_found'] = $users;
} catch (Exception $e) {
    $debug['db_error'] = $e->getMessage();
}

$newPass = 'Admin@1234';
$hash    = password_hash($newPass, PASSWORD_BCRYPT, ['cost' => 10]);

// 2. Try to update the password for 'imtiyazahamed'
$updated = 0;
try {
    $stmt = $pdo->prepare('UPDATE admin_users SET password_hash = ?, is_active = 1 WHERE username = ?');
    $stmt->execute([$hash, 'imtiyazahamed']);
    $updated = $stmt->rowCount();
    $debug['rows_updated'] = $updated;
} catch (Exception $e) {
    $debug['update_error'] = $e->getMessage();
}

// 3. Clear rate limiting tables
try {
    $pdo->exec('DELETE FROM login_attempts');
    $debug['cleared_login_attempts'] = true;
} catch (Exception $e) {
    $debug['cleared_login_attempts'] = false;
}

// 4. Destroy active sessions completely
session_name('luxora_portfolio_session');
session_start();
$_SESSION = [];
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Unlock / Debugger</title>
<style>
  body{font-family:system-ui,sans-serif;background:#0a0f1e;padding:40px;color:#e2e8f0;line-height:1.6;}
  .card{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:40px;max-width:600px;margin:auto;}
  h1{color:#10b981;margin-bottom:12px;}
  table {width: 100%; border-collapse: collapse; margin: 20px 0;}
  table, th, td {border: 1px solid rgba(255,255,255,0.2);}
  th, td {padding: 10px; text-align: left;}
  .error {color: #ef4444; background: rgba(239,68,68,0.1); padding: 10px; border-radius: 5px; margin: 10px 0;}
</style>
</head>
<body>
<div class="card">
  <h1>🛠️ Unlock & Diagnostic Tool</h1>
  
  <?php if ($updated > 0): ?>
    <h3 style="color:#10b981;">✅ Password Reset Successful!</h3>
    <p>Password for <b>imtiyazahamed</b> is now: <code>Admin@1234</code></p>
  <?php else: ?>
    <div class="error">
      ❌ <strong>Password Reset FAILED.</strong><br>
      The username "imtiyazahamed" was NOT found in your database. See the user list below.
    </div>
  <?php endif; ?>

  <h3 style="margin-top:30px;">📋 Users in Database:</h3>
  <?php if (!empty($debug['users_found'])): ?>
    <table>
      <tr><th>ID</th><th>Username</th><th>Email</th><th>Active?</th></tr>
      <?php foreach ($debug['users_found'] as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['id']) ?></td>
          <td><b><?= htmlspecialchars($u['username']) ?></b></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= $u['is_active'] ? '✅ Yes' : '❌ No' ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p style="font-size: 0.9em; color: #94a3b8;">* If the username above is different, you must use THAT username to log in.</p>
  <?php else: ?>
    <div class="error">No users found in database! The table might be empty or missing.</div>
  <?php endif; ?>

  <?php if (isset($debug['db_error'])): ?>
    <div class="error">Database Error: <?= htmlspecialchars($debug['db_error']) ?></div>
  <?php endif; ?>

  <a href="<?= BASE_URL ?>/admin/login.php" style="display:inline-block;margin-top:20px;padding:12px 28px;background:linear-gradient(135deg,#6C63FF,#a855f7);color:#fff;text-decoration:none;border-radius:8px;">Go to Login</a>
</div>
</body>
</html>
