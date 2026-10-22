<?php
require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/contact.php');
}

if (!csrf_verify()) {
    redirect('/contact.php?error=session_expired');
}

// Honeypot — "website" is a hidden field real visitors never see or fill in
// (see contact.php). Bots that auto-fill every field often fill it. Respond
// exactly like a normal successful submission, without touching the database,
// so automated senders get no signal that they were caught.
if (trim($_POST['website'] ?? '') !== '') {
    redirect('/contact.php?sent=1');
}

// Reasonable rate limiting — stops rapid repeated automated submissions
// without affecting a genuine customer who submits once.
$cooldownSeconds = 30;
if (!empty($_SESSION['last_quote_submit_at']) && (time() - $_SESSION['last_quote_submit_at']) < $cooldownSeconds) {
    redirect('/contact.php?error=please_wait');
}

$fullName  = trim($_POST['full_name'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$email     = trim($_POST['email'] ?? '');
$city      = trim($_POST['city'] ?? '');
$categoryId = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
$message   = trim($_POST['message'] ?? '');

// Basic validation — required fields only, keep it forgiving for a lead-gen form.
if ($fullName === '' || $phone === '' || $message === '') {
    redirect('/contact.php?error=missing_fields');
}

// Reasonable phone validation: accept anything with a sensible number of
// digits, in any format — local (03XX-XXXXXXX), landline (051-XXXXXXX) or
// international (+92 3XX XXXXXXX). Deliberately NOT a strict Pakistan-only
// pattern, so a legitimate number is never rejected.
$phoneDigits = preg_replace('/\D/', '', $phone);
if (strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
    redirect('/contact.php?error=invalid_phone');
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = ''; // silently drop an invalid email rather than blocking the whole submission
}

$stmt = $pdo->prepare(
    'INSERT INTO quote_requests (full_name, phone, email, city, category_id, message) VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    substr($fullName, 0, 150),
    substr($phone, 0, 50),
    $email !== '' ? substr($email, 0, 150) : null,
    $city !== '' ? substr($city, 0, 100) : null,
    $categoryId,
    $message,
]);

$_SESSION['last_quote_submit_at'] = time();

redirect('/contact.php?sent=1');
