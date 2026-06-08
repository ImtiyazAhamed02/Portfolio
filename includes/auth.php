<?php
/**
 * Authentication & Session Management
 * TEMPORARY FIX: Rate limiting completely DISABLED for debugging.
 */

require_once dirname(__DIR__) . '/config.php';
require_once __DIR__ . '/db.php';

class Auth {

    // ─── Login ────────────────────────────────────────────────────────────────

    public static function login(string $username, string $password): bool {
        $pdo  = db();
        $stmt = $pdo->prepare(
            'SELECT id, username, password_hash, email FROM admin_users
             WHERE username = ? AND is_active = 1 LIMIT 1'
        );
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Success
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id']        = $user['id'];
            $_SESSION['admin_username']  = $user['username'];
            $_SESSION['admin_email']     = $user['email'];
            $_SESSION['login_time']      = time();

            // Clear any old session lockout cookies just to be safe
            unset($_SESSION['login_attempts_' . self::getIP()]);

            $pdo->prepare('UPDATE admin_users SET last_login = NOW() WHERE id = ?')
                ->execute([$user['id']]);

            return true;
        }

        return false;
    }

    // ─── Logout ───────────────────────────────────────────────────────────────

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    // ─── Check & Require ──────────────────────────────────────────────────────

    public static function check(): bool {
        return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    public static function require(): void {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/admin/login.php');
            exit;
        }
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > SESSION_LIFETIME) {
            self::logout();
            header('Location: ' . BASE_URL . '/admin/login.php?reason=timeout');
            exit;
        }
        $_SESSION['login_time'] = time();
    }

    // ─── Rate Limiting (DISABLED TEMPORARILY) ─────────────────────────────────

    private static function getIP(): string {
        return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // Always return false (not locked out)
    public static function isLockedOut(string $ip = ''): bool {
        return false;
    }

    // Always return 0 seconds remaining
    public static function getRemainingLockoutTime(): int {
        return 0;
    }
}
