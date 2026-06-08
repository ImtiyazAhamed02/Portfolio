<?php
/**
 * Luxora Portfolio - Main Configuration
 * Owner: Imtiyaz Ahamed
 */

// ─── Auto-Detect Environment & BASE_URL ──────────────────────────────────────
// Detects localhost vs production automatically — no manual editing needed.
// You can still override below if auto-detection fails.

(function () {
    $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $isLocal  = in_array($host, ['localhost', '127.0.0.1', '::1'])
                || str_ends_with($host, '.local')
                || str_ends_with($host, '.test');

    // Detect HTTPS
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
              || ($_SERVER['SERVER_PORT'] ?? 80) == 443
              || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
              ? 'https' : 'http';

    // Detect subfolder (e.g. /portfolio-AntiG or /portfolio)
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    // Walk up from the script directory to find the project root
    // We keep the folder if there IS a subfolder, strip if at root
    $basePath  = rtrim($scriptDir === '/' ? '' : $scriptDir, '/');
    // If the script is inside /admin, go one level up
    if (str_ends_with($basePath, '/admin')) {
        $basePath = dirname($basePath);
        if ($basePath === '.') $basePath = '';
    }

    // Encode spaces in basePath for valid URLs
    $encodedPathParts = array_map('rawurlencode', explode('/', $basePath));
    $encodedBasePath = implode('/', $encodedPathParts);
    $baseUrl = $scheme . '://' . $host . $encodedBasePath;

    define('APP_ENV', $isLocal ? 'development' : 'production');
    define('BASE_URL', rtrim($baseUrl, '/'));
})();

// ─── Database ─────────────────────────────────────────────────────────────────
// ⚠️ CHANGE THESE on production — use your cPanel MySQL credentials
define('DB_HOST', 'localhost');                    // keep as localhost on cPanel
define('DB_NAME', 'your_cpanel_db_name');          // e.g. john_portfolio_db
define('DB_USER', 'your_cpanel_db_user');          // e.g. john_portfolio_user
define('DB_PASS', 'your_cpanel_db_password');      // strong password
define('DB_CHARSET', 'utf8mb4');

// ─── SMTP (PHPMailer) ─────────────────────────────────────────────────────────
// ⚠️ CHANGE THESE — use Gmail App Password (NOT your regular Gmail password)
define('SMTP_HOST',       'smtp.gmail.com');
define('SMTP_PORT',       587);
define('SMTP_USER',       'imtiyazahamed@gmail.com');    // ← your Gmail
define('SMTP_PASS',       'xxxx xxxx xxxx xxxx');        // ← Gmail App Password
define('SMTP_FROM_NAME',  'Imtiyaz Ahamed Portfolio');
define('SMTP_FROM_EMAIL', 'imtiyazahamed@gmail.com');    // ← same Gmail
define('ADMIN_EMAIL',     'imtiyazahamed@gmail.com');    // ← where form emails go

// ─── Paths ────────────────────────────────────────────────────────────────────
define('ROOT_PATH', __DIR__);
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('ASSETS_URL', BASE_URL . '/assets');

// ─── Security ─────────────────────────────────────────────────────────────────
define('SESSION_NAME', 'luxora_portfolio_session');
define('SESSION_LIFETIME', 3600); // 1 hour
define('CSRF_TOKEN_LENGTH', 32);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes in seconds

// ─── File Upload ──────────────────────────────────────────────────────────────
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES', ['application/pdf']);

// ─── Site Info ────────────────────────────────────────────────────────────────
define('SITE_NAME', 'Luxora Portfolio');
define('SITE_OWNER', 'Imtiyaz Ahamed');
define('SITE_TAGLINE', 'Full Stack Developer & Creative Technologist');

// ─── Error Handling ───────────────────────────────────────────────────────────
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ─── Timezone ─────────────────────────────────────────────────────────────────
date_default_timezone_set('Asia/Kolkata');

// ─── Session Configuration ────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => (APP_ENV === 'production'),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}
