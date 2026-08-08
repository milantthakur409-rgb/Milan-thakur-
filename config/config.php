<?php
/**
 * Local/dev config. In production, override every value via environment
 * variables (see config.sample.php). This file ships with safe empty
 * secrets so the site runs read-only without payment keys.
 *
 * >>> Do NOT put real Razorpay secrets in this committed file. <<<
 * Set them through environment variables or an untracked config override.
 */
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'darsales');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

define('SITE_URL', getenv('SITE_URL') ?: 'https://darsales.shop');
define('SITE_ENV', getenv('SITE_ENV') ?: 'production');

define('RAZORPAY_KEY_ID',     getenv('RAZORPAY_KEY_ID')     ?: '');
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: '');
define('RAZORPAY_WEBHOOK_SECRET', getenv('RAZORPAY_WEBHOOK_SECRET') ?: '');

define('APP_SECRET', getenv('APP_SECRET') ?: 'dev-secret-change-me-'.__DIR__);
