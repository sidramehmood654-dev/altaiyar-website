<?php
/**
 * Shared helper functions for the public site and admin panel.
 */

/** Escape a string for safe HTML output. */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Fetch a single setting value from the settings table, with a fallback. */
function get_setting(PDO $pdo, string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
        foreach ($stmt->fetchAll() as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

/** Return all active categories, ordered for display. */
function get_categories(PDO $pdo): array
{
    static $categories = null;
    if ($categories === null) {
        $stmt = $pdo->query('SELECT * FROM categories ORDER BY sort_order ASC, name ASC');
        $categories = $stmt->fetchAll();
    }
    return $categories;
}

/** Look up a single category by its slug. */
function get_category_by_slug(PDO $pdo, string $slug): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Build a WhatsApp click-to-chat link from a stored phone number (digits only, country code first). */
function whatsapp_link(string $number, string $message = ''): string
{
    $digits = preg_replace('/\D/', '', $number);
    $url = "https://wa.me/{$digits}";
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

/**
 * Real width/height of a local image, as ' width="W" height="H"' ready to drop
 * into an <img> tag (note the leading space). Giving the browser the image's
 * true dimensions lets it reserve the right amount of space before the image
 * loads, so the page doesn't jump around (layout shift).
 *
 * $relativePath is relative to the site root, e.g. 'assets/images/logo/logo.jpg'
 * or 'uploads/gallery/abc123.jpg'. The numbers always come from the actual file
 * — never a guess. Returns '' (so the tag simply has no size attributes) when
 * the file is missing, isn't a readable JPEG/PNG/WEBP/GIF, or the path isn't
 * inside assets/images/ or uploads/. Paths with "..", a scheme (http:, data:,
 * javascript:), backslashes or NUL bytes are rejected outright, and the
 * resolved real path must still sit inside those two folders (so a database
 * value can never make this read an arbitrary file).
 */
function image_size_attrs(string $relativePath): string
{
    static $cache = [];
    if (isset($cache[$relativePath])) {
        return $cache[$relativePath];
    }
    $cache[$relativePath] = '';

    if ($relativePath === ''
        || strpos($relativePath, '..') !== false
        || strpos($relativePath, '\\') !== false
        || strpos($relativePath, "\0") !== false
        || strpos($relativePath, ':') !== false) {
        return '';
    }

    $root = realpath(__DIR__ . '/..');
    $full = $root ? realpath($root . '/' . ltrim($relativePath, '/')) : false;
    if ($full === false || !is_file($full)) {
        return '';
    }
    $allowed = [$root . '/assets/images/', $root . '/uploads/'];
    $inside = false;
    foreach ($allowed as $dir) {
        if (strpos($full, $dir) === 0) {
            $inside = true;
            break;
        }
    }
    if (!$inside) {
        return '';
    }

    $info = @getimagesize($full);
    if ($info === false || (int) $info[0] < 1 || (int) $info[1] < 1) {
        return '';
    }
    if (!in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
        return '';
    }

    return $cache[$relativePath] = ' width="' . (int) $info[0] . '" height="' . (int) $info[1] . '"';
}

/** Simple CSRF token helpers, shared by every form (public + admin). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/** Same check, for simple GET-based action links (e.g. delete buttons) that carry ?csrf=... */
function csrf_verify_get(): bool
{
    return isset($_GET['csrf'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_GET['csrf']);
}

/** Redirect helper. */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Is an admin currently logged in? */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

/** Require admin login or redirect to the login page. Call at the top of every protected admin page. */
function require_admin(): void
{
    if (!is_admin_logged_in()) {
        redirect('/admin/index.php');
    }
}

// ---------------------------------------------------------
// Admin login brute-force protection
// ---------------------------------------------------------

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCKOUT_MINUTES = 15;

/**
 * Best-effort client IP. By default only REMOTE_ADDR is used, because the
 * forwarding headers can be forged by any visitor. Set TRUST_PROXY_HEADERS to
 * true in config.php ONLY when the site really sits behind a proxy/CDN you
 * control (otherwise every visitor would share the proxy's IP).
 */
function get_client_ip(): string
{
    $keys = ['REMOTE_ADDR'];
    if (defined('TRUST_PROXY_HEADERS') && TRUST_PROXY_HEADERS) {
        $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    }
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

/** Record a login attempt (success or failure) for brute-force tracking. */
function record_login_attempt(PDO $pdo, string $username, bool $success): void
{
    $stmt = $pdo->prepare('INSERT INTO login_attempts (username, ip_address, success) VALUES (?, ?, ?)');
    $stmt->execute([substr($username, 0, 50), get_client_ip(), $success ? 1 : 0]);
}

/**
 * Whether login is currently locked out for this username/IP because of too
 * many recent failed attempts. Returns 0 if not locked, otherwise the whole
 * number of minutes remaining.
 *
 * The same check runs whether or not $username matches a real admin account,
 * so failed attempts against a nonexistent username look identical to failed
 * attempts against a real one — this never reveals whether an account exists.
 * The lockout is temporary and self-clearing (rolling time window), so the
 * real administrator is never locked out permanently.
 */
function login_lockout_minutes_remaining(PDO $pdo, string $username): int
{
    $ip = get_client_ip();
    $limit = LOGIN_MAX_ATTEMPTS;
    $window = LOGIN_LOCKOUT_MINUTES;

    // $limit and $window are fixed integer constants defined above, never user
    // input, so inlining them is safe and avoids LIMIT/INTERVAL placeholder
    // quirks on some MySQL builds.
    $sql = "SELECT attempted_at FROM login_attempts
            WHERE success = 0
              AND (username = ? OR ip_address = ?)
              AND attempted_at > (NOW() - INTERVAL {$window} MINUTE)
            ORDER BY attempted_at DESC
            LIMIT {$limit}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([substr($username, 0, 50), $ip]);
    $recentFailures = $stmt->fetchAll();

    if (count($recentFailures) < LOGIN_MAX_ATTEMPTS) {
        return 0;
    }

    $oldest = end($recentFailures)['attempted_at'];
    $unlockAt = strtotime($oldest) + (LOGIN_LOCKOUT_MINUTES * 60);
    $remainingSeconds = $unlockAt - time();

    return $remainingSeconds > 0 ? (int) ceil($remainingSeconds / 60) : 0;
}

/** Keep the login_attempts table small. Cheap and safe to call on every login page load. */
function prune_old_login_attempts(PDO $pdo): void
{
    $pdo->exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
}

// ---------------------------------------------------------
// Image upload handling
// ---------------------------------------------------------

/**
 * Handle an uploaded image: validate type/size/content, move it into
 * $targetDir with a safe generated filename, optimize it, and return the
 * stored filename (not the full path). Returns null if no file was uploaded.
 * Throws RuntimeException on invalid upload.
 */
function handle_image_upload(string $fieldName, string $targetDir): ?string
{
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . $file['error'] . ').');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    // Never trust the client-supplied MIME type — inspect the actual file content.
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, or WEBP images are allowed.');
    }

    $maxBytes = 8 * 1024 * 1024; // 8MB
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('Image is too large (max 8MB).');
    }

    // Second check on top of the MIME check: confirm this is really a decodable
    // image (dimensions readable), not just a file whose first bytes happen to
    // look like a JPEG/PNG/WEBP header.
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new RuntimeException('This file does not appear to be a valid image.');
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // The stored name and extension are generated here from the verified type;
    // nothing from the visitor's original filename is ever used.
    $filename = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $destination = $targetDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }

    // Best effort: shrink oversized images. This never blocks or fails the
    // upload — if GD isn't available or anything looks unexpected, the original
    // (already validated) file is simply left as it is.
    optimize_uploaded_image($destination, $mime, (int) $imageInfo[0], (int) $imageInfo[1]);

    return $filename;
}

/**
 * Resize an uploaded image down to a sensible maximum dimension and re-compress
 * it in place using the GD extension. Intentionally forgiving: if GD isn't
 * loaded, the source can't be read, or saving fails, this just returns and the
 * original upload is left exactly as it was.
 */
function optimize_uploaded_image(string $path, string $mime, int $width, int $height): void
{
    $maxDimension = 1600;
    if ($width <= 0 || $height <= 0 || ($width <= $maxDimension && $height <= $maxDimension)) {
        return; // already a sensible size (or dimensions unreadable)
    }

    if (!extension_loaded('gd')) {
        return; // no GD on this host — keep the original, already-valid upload
    }

    try {
        $source = false;
        if ($mime === 'image/jpeg') {
            $source = @imagecreatefromjpeg($path);
        } elseif ($mime === 'image/png') {
            $source = @imagecreatefrompng($path);
        } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
            $source = @imagecreatefromwebp($path);
        }
        if (!$source) {
            return;
        }

        $ratio = min($maxDimension / $width, $maxDimension / $height);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $resized = imagecreatetruecolor($newWidth, $newHeight);

        // Keep transparency for PNG/WEBP instead of flattening it to black.
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $ok = false;
        if ($mime === 'image/jpeg') {
            $ok = imagejpeg($resized, $path, 82);
        } elseif ($mime === 'image/png') {
            $ok = imagepng($resized, $path, 6);
        } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
            $ok = imagewebp($resized, $path, 82);
        }

        imagedestroy($source);
        imagedestroy($resized);

        if (!$ok) {
            error_log('AL TAIYAR image optimization: failed to save resized image at ' . $path);
        }
    } catch (Throwable $e) {
        // Never let an optimization failure break the upload.
        error_log('AL TAIYAR image optimization error: ' . $e->getMessage());
    }
}

/** Format a MySQL datetime as a friendly string. */
function format_date(string $datetime): string
{
    return date('d M Y, h:i A', strtotime($datetime));
}
