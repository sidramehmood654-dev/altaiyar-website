<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();

$editableKeys = [
    'site_name'        => 'Site Name',
    'tagline'          => 'Tagline',
    'key_message'      => 'Key Message',
    'phone_1'          => 'Phone 1',
    'phone_2'          => 'Phone 2',
    'phone_3'          => 'Phone 3',
    'whatsapp'         => 'WhatsApp Number (digits only, with country code, e.g. 923285124710)',
    'email'            => 'Email',
    'address'          => 'Address',
    'areas_served'     => 'Areas Served',
    'google_maps_link' => 'Google Maps Link',
    'year_established' => 'Year Established',
];

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    if (!csrf_verify()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($editableKeys as $key => $label) {
            $stmt->execute([$key, trim($_POST[$key] ?? '')]);
        }
        redirect('/admin/settings.php?saved=1');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    if (!csrf_verify()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($current, $admin['password_hash'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $error = 'New password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $error = 'New password and confirmation do not match.';
        } else {
            $hash = password_hash($new, PASSWORD_BCRYPT);
            $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')->execute([$hash, $admin['id']]);
            redirect('/admin/settings.php?pwsaved=1');
        }
    }
}

$stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitle = 'Site Settings';
$activeNav = 'settings';
require_once __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-topbar"><h1>Site Settings</h1></div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Settings updated.</div><?php endif; ?>
<?php if (isset($_GET['pwsaved'])): ?><div class="alert alert-success">Password changed.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0; font-family:'Cinzel',serif; font-size:16px;">Business Information</h3>
  <p style="font-size:13px; color:var(--a-muted); margin-top:-8px;">These values are used across the whole public site (header, footer, contact page).</p>
  <form method="post" class="admin-form">
    <?= csrf_field() ?>
    <div class="form-row">
      <?php foreach ($editableKeys as $key => $label): ?>
        <div class="form-field">
          <label for="<?= h($key) ?>"><?= h($label) ?></label>
          <input type="text" id="<?= h($key) ?>" name="<?= h($key) ?>" value="<?= h($settings[$key] ?? '') ?>">
        </div>
      <?php endforeach; ?>
    </div>
    <button type="submit" name="save_settings" value="1" class="btn btn-primary">Save Settings</button>
  </form>
</div>

<div class="admin-card">
  <h3 style="margin-top:0; font-family:'Cinzel',serif; font-size:16px;">Change Admin Password</h3>
  <form method="post" class="admin-form">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-field">
        <label for="current_password">Current Password</label>
        <input type="password" id="current_password" name="current_password" required>
      </div>
      <div class="form-field"></div>
      <div class="form-field">
        <label for="new_password">New Password</label>
        <input type="password" id="new_password" name="new_password" required minlength="8">
      </div>
      <div class="form-field">
        <label for="confirm_password">Confirm New Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
      </div>
    </div>
    <button type="submit" name="change_password" value="1" class="btn btn-primary">Change Password</button>
  </form>
</div>

<?php require_once __DIR__ . '/includes/layout-footer.php'; ?>
