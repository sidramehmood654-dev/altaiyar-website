<?php
require_once __DIR__ . '/../includes/config.php';

if (is_admin_logged_in()) {
    redirect('/admin/dashboard.php');
}

// Housekeeping — keep the login_attempts table from growing forever. Cheap and
// safe to run on every page load; only removes attempts older than a day.
prune_old_login_attempts($pdo);

$error = null;
$username = trim($_POST['username'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check for a brute-force lockout BEFORE looking at credentials at all. This
    // runs the same way whether or not $username is a real admin account, so it
    // never reveals which usernames exist.
    $lockoutMinutes = login_lockout_minutes_remaining($pdo, $username);

    if ($lockoutMinutes > 0) {
        $error = "Too many failed attempts. Please try again in {$lockoutMinutes} minute"
            . ($lockoutMinutes === 1 ? '' : 's') . '.';
    } elseif (!csrf_verify()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        $loginOk = $admin && password_verify($password, $admin['password_hash']);
        record_login_attempt($pdo, $username, (bool) $loginOk);

        if ($loginOk) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'] ?: $admin['username'];
            redirect('/admin/dashboard.php');
        } else {
            // Same generic message whether the username doesn't exist or the
            // password was wrong — never reveals which one it was.
            $error = 'Incorrect username or password.';
        }
    }
}

$siteName = get_setting($pdo, 'site_name', 'AL TAIYAR UPVC & ALUMINIUM');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — <?= h($siteName) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
<div class="login-wrap">
  <div class="login-card">
    <div class="brand">
      <img src="<?= BASE_URL ?>/assets/images/logo/logo.jpg" alt="<?= h($siteName) ?> logo"<?= image_size_attrs('assets/images/logo/logo.jpg') ?>>
    </div>
    <h1>Admin Login</h1>
    <p class="sub">AL TAIYAR UPVC &amp; Aluminium</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" class="admin-form">
      <?= csrf_field() ?>
      <div class="form-field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus>
      </div>
      <div class="form-field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px;">Log In</button>
    </form>
  </div>
</div>
</body>
</html>
