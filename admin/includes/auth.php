<?php
/**
 * Admin authentication + guard. Include at the top of every admin page.
 */
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
boot_session();

const ADMIN_IDLE_TIMEOUT = 3600; // 1 hour

function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function admin_logged_in(): bool
{
    if (empty($_SESSION['admin'])) {
        return false;
    }
    // idle timeout
    if (isset($_SESSION['admin_last']) && (time() - (int)$_SESSION['admin_last']) > ADMIN_IDLE_TIMEOUT) {
        admin_logout();
        return false;
    }
    $_SESSION['admin_last'] = time();
    return true;
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        redirect('login.php');
    }
}

function admin_login(string $username, string $password): bool
{
    $row = db_one('SELECT * FROM admins WHERE username = ? LIMIT 1', [$username]);
    if (!$row || !password_verify($password, $row['password_hash'])) {
        return false;
    }
    // rehash if needed
    if (password_needs_rehash($row['password_hash'], PASSWORD_BCRYPT)) {
        db_exec('UPDATE admins SET password_hash=? WHERE id=?',
            [password_hash($password, PASSWORD_BCRYPT), $row['id']]);
    }
    session_regenerate_id(true);
    $_SESSION['admin'] = ['id' => (int)$row['id'], 'username' => $row['username'], 'email' => $row['email']];
    $_SESSION['admin_last'] = time();
    db_exec('UPDATE admins SET last_login=NOW() WHERE id=?', [$row['id']]);
    return true;
}

function admin_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** Simple flash message helper. */
function flash(?string $msg = null, string $type = 'ok')
{
    boot_session();
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
