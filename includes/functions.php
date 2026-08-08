<?php
/**
 * Shared helpers: security (CSRF/XSS), settings, formatting, WhatsApp, SEO.
 */
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/* ---------------- Session ---------------- */
function boot_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ---------------- XSS ---------------- */
/** Escape for safe HTML output. Use everywhere untrusted data is printed. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/* ---------------- CSRF ---------------- */
function csrf_token(): string
{
    boot_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    boot_session();
    $sent = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

/** Abort with 403 if CSRF fails (for POST handlers). */
function csrf_require(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !csrf_check()) {
        http_response_code(403);
        exit('Invalid or expired form token. Please refresh and try again.');
    }
}

/* ---------------- Settings ---------------- */
function settings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    foreach (db_all('SELECT skey, sval FROM settings') as $row) {
        $cache[$row['skey']] = $row['sval'];
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $s = settings();
    return $s[$key] ?? $default;
}

/* ---------------- Formatting ---------------- */
function money($amount): string
{
    return '₹' . number_format((float)$amount, 2);
}

function money0($amount): string
{
    return '₹' . number_format((float)$amount, 0);
}

/** GST amount for a price using the product's ACTUAL stored rate (never invented). */
function gst_amount($price, $rate): float
{
    return round(((float)$price) * ((float)$rate) / 100, 2);
}

function price_incl_gst($price, $rate): float
{
    return round((float)$price + gst_amount($price, $rate), 2);
}

/** Format a GST rate for display: 5.00 -> "5", 12.50 -> "12.5", 0 -> "0". */
function gst_fmt($rate): string
{
    $s = rtrim(rtrim(number_format((float)$rate, 2, '.', ''), '0'), '.');
    return $s === '' ? '0' : $s;
}

/* ---------------- Time-based greeting ---------------- */
/** Good Morning / Afternoon / Evening in Asia/Kolkata. */
function time_greeting(?int $ts = null): string
{
    $tz  = new DateTimeZone('Asia/Kolkata');
    $now = (new DateTime('now', $tz));
    if ($ts !== null) {
        $now->setTimestamp($ts);
    }
    $h = (int)$now->format('G');
    if ($h < 12)  return 'Good Morning';
    if ($h < 17)  return 'Good Afternoon';
    return 'Good Evening';
}

/* ---------------- WhatsApp ---------------- */
function whatsapp_number(): string
{
    // digits only, country code, no + or spaces
    return preg_replace('/\D+/', '', setting('whatsapp', '919622253436'));
}

function whatsapp_link(string $message): string
{
    return 'https://wa.me/' . whatsapp_number() . '?text=' . rawurlencode($message);
}

/* ---------------- Misc ---------------- */
function slugify(string $s): string
{
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}

/** Product image URL with graceful fallback to an inline placeholder. */
function product_image(array $p): string
{
    if (!empty($p['image'])) {
        return 'uploads/products/' . e($p['image']);
    }
    return 'assets/images/placeholder.svg';
}
