<?php
/**
 * AL TAIYAR UPVC & ALUMINIUM — Site configuration
 *
 * IMPORTANT: database details are NOT stored in this file. Copy
 * includes/config.local.example.php to includes/config.local.php and fill in
 * your hosting account's MySQL details (create the database first in
 * cPanel > MySQL Databases). config.local.php is kept out of version control.
 * Everything else on the site reads from the `settings` table in the
 * database, so you rarely need to touch this file after setup.
 */

// ---- Production error handling (keep this ABOVE everything else) ----
// Errors are LOGGED (to the server's error log) but never DISPLAYED to visitors,
// so file paths, query details, or stack traces can't leak. This is set FIRST,
// before the local configuration file is loaded: if config.local.php ever
// contains a typo, PHP's error message (which can quote part of the offending
// line, such as the database password) would otherwise be printed on screen on
// hosts that default to display_errors=On. Errors are not suppressed - check
// your hosting error log when troubleshooting.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// ---- Database connection ----
// The database name, user and password are NOT stored in this file. They live in
// includes/config.local.php, which is kept out of version control (.gitignore).
// This file (config.php) holds only application logic and no secrets, so it is
// safe to keep in Git. If the local file is missing or incomplete the site stops
// with the same generic message as a database outage; the real reason is written
// to the server error log only (never shown to visitors).
$configLocalFile = __DIR__ . '/config.local.php';
if (is_file($configLocalFile)) {
    require_once $configLocalFile;
}
unset($configLocalFile);
foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $requiredDbConstant) {
    if (!defined($requiredDbConstant)) {
        error_log('AL TAIYAR: database settings are missing. Copy includes/config.local.example.php to includes/config.local.php and fill in the database details.');
        http_response_code(500);
        exit('Sorry, the site is temporarily unavailable. Please try again shortly.');
    }
}
unset($requiredDbConstant);

// ---- Paths / URLs ----
// BASE_URL should be the folder the site lives in, with NO trailing slash.
// Examples:
//   Site at domain root:        define('BASE_URL', '');
//   Site in a subfolder:        define('BASE_URL', '/altaiyar');
define('BASE_URL', '');

define('UPLOAD_DIR_PRODUCTS', __DIR__ . '/../uploads/products/');
define('UPLOAD_DIR_GALLERY', __DIR__ . '/../uploads/gallery/');
define('UPLOAD_URL_PRODUCTS', BASE_URL . '/uploads/products/');
define('UPLOAD_URL_GALLERY', BASE_URL . '/uploads/gallery/');

// ---- Reverse proxy / CDN setting ----
// Leave this false unless the site sits behind a proxy or CDN you control
// (e.g. Cloudflare). When false, visitor IPs come only from REMOTE_ADDR, which
// the visitor cannot fake. When true, X-Forwarded-For / CF-Connecting-IP are
// trusted for the login-throttling IP check — only safe behind a real proxy.
define('TRUST_PROXY_HEADERS', false);

// ---- Misc ----
date_default_timezone_set('Asia/Karachi');

// ---- Session cookie hardening ----
// HttpOnly: JavaScript can't read the session cookie.
// SameSite=Lax: cookie isn't sent on cross-site POSTs (extra CSRF defence).
// Secure: only turned on when the request really is HTTPS, so local HTTP
// development (and HTTP-only hosting) keeps working.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443)
    || (TRUST_PROXY_HEADERS && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'secure'   => $isHttps,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
