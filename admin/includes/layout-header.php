<?php
/**
 * Shared admin layout — sidebar + topbar.
 * Expects $pageTitle and $activeNav to be set before include.
 * Expects $pdo to be available and admin to already be authenticated
 * (call require_admin() before including this file).
 */
$siteName = get_setting($pdo, 'site_name', 'AL TAIYAR UPVC & ALUMINIUM');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($pageTitle ?? 'Admin') ?> — AL TAIYAR Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="brand">
      <img src="<?= BASE_URL ?>/assets/images/logo/logo.jpg" alt="<?= h($siteName) ?> logo"<?= image_size_attrs('assets/images/logo/logo.jpg') ?>>
      <span>AL TAIYAR Admin</span>
    </div>
    <nav class="admin-nav">
      <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
      <a href="<?= BASE_URL ?>/admin/quotes.php" class="<?= ($activeNav ?? '') === 'quotes' ? 'active' : '' ?>">Quote Requests</a>
      <a href="<?= BASE_URL ?>/admin/products.php" class="<?= ($activeNav ?? '') === 'products' ? 'active' : '' ?>">Products</a>
      <a href="<?= BASE_URL ?>/admin/gallery.php" class="<?= ($activeNav ?? '') === 'gallery' ? 'active' : '' ?>">Gallery</a>
      <a href="<?= BASE_URL ?>/admin/settings.php" class="<?= ($activeNav ?? '') === 'settings' ? 'active' : '' ?>">Site Settings</a>
    </nav>
    <div class="sidebar-footer">
      <a href="<?= BASE_URL ?>/index.php" target="_blank">&larr; View Live Site</a><br><br>
      <a href="<?= BASE_URL ?>/admin/logout.php">Log Out</a>
    </div>
  </aside>
  <main class="admin-main">
