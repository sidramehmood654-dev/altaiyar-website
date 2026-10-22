<?php
/**
 * PDO database connection, shared by the public site and the admin panel.
 */

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    // Keep MySQL's own NOW()/CURRENT_TIMESTAMP in Pakistan Standard Time,
    // matching date_default_timezone_set('Asia/Karachi') in config.php. Without
    // this, created_at values are written in the DB server's own timezone
    // (often UTC on shared hosting), so quote request times shown in the admin
    // panel would look hours off. This only affects timestamps written from now
    // on; it does not rewrite any values already stored.
    $pdo->exec("SET time_zone = '+05:00'");
} catch (PDOException $e) {
    // Don't leak connection details to visitors — show a friendly message,
    // log the real error for the site owner instead.
    error_log('AL TAIYAR DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Sorry, the site is temporarily unavailable. Please try again shortly, or reach us directly on WhatsApp.');
}
