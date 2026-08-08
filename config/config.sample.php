<?php
/**
 * DAR SALES — Configuration sample.
 * Copy this file to  config/config.php  and fill in real values.
 * NEVER commit config/config.php or any secret keys to git.
 *
 * Prefer environment variables in production (getenv) so secrets stay
 * out of the codebase entirely — the fallbacks below are for local dev.
 */

// ---- Database (PDO / MySQL) ----
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'darsales');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// ---- Site ----
define('SITE_URL',  getenv('SITE_URL')  ?: 'https://darsales.shop'); // no trailing slash
define('SITE_ENV',  getenv('SITE_ENV')  ?: 'production');            // production | development

// ---- Razorpay (server-side).  Get keys from https://dashboard.razorpay.com ----
// The KEY_ID is public (sent to browser). The KEY_SECRET is PRIVATE — server only.
define('RAZORPAY_KEY_ID',     getenv('RAZORPAY_KEY_ID')     ?: '');
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: ''); // NEVER expose to the browser
define('RAZORPAY_WEBHOOK_SECRET', getenv('RAZORPAY_WEBHOOK_SECRET') ?: '');

// ---- Security ----
// Long random string used for CSRF token entropy. Generate once, keep secret.
define('APP_SECRET', getenv('APP_SECRET') ?: 'change-this-to-a-long-random-string');
