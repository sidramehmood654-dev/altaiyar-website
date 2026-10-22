<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();

$totalQuotes = (int) $pdo->query("SELECT COUNT(*) FROM quote_requests")->fetchColumn();
$newQuotes   = (int) $pdo->query("SELECT COUNT(*) FROM quote_requests WHERE status = 'new'")->fetchColumn();
$totalProducts = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$totalGallery  = (int) $pdo->query("SELECT COUNT(*) FROM gallery WHERE is_active = 1")->fetchColumn();

$recentQuotes = $pdo->query("SELECT q.*, c.name AS category_name FROM quote_requests q LEFT JOIN categories c ON c.id = q.category_id ORDER BY q.created_at DESC LIMIT 6")->fetchAll();

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require_once __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-topbar">
  <h1>Welcome back, <?= h($_SESSION['admin_name'] ?? 'Admin') ?></h1>
  <a href="<?= BASE_URL ?>/index.php" target="_blank" class="view-site">View Live Site &rarr;</a>
</div>

<div class="admin-stats">
  <div class="stat-card"><strong><?= $totalQuotes ?></strong><span>Total Quote Requests</span></div>
  <div class="stat-card"><strong><?= $newQuotes ?></strong><span>New / Unread</span></div>
  <div class="stat-card"><strong><?= $totalProducts ?></strong><span>Active Products</span></div>
  <div class="stat-card"><strong><?= $totalGallery ?></strong><span>Gallery Photos</span></div>
</div>

<div class="admin-card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <h3 style="margin:0; font-family:'Cinzel',serif; font-size:16px;">Recent Quote Requests</h3>
    <a href="<?= BASE_URL ?>/admin/quotes.php" class="btn btn-ghost btn-sm">View All</a>
  </div>
  <table class="admin-table">
    <thead><tr><th>Name</th><th>Phone</th><th>Category</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
      <?php if (!$recentQuotes): ?>
        <tr class="empty-row"><td colspan="5">No quote requests yet. New submissions from the website will appear here.</td></tr>
      <?php endif; ?>
      <?php foreach ($recentQuotes as $q): ?>
        <tr>
          <td><a href="<?= BASE_URL ?>/admin/quotes.php?id=<?= (int)$q['id'] ?>"><?= h($q['full_name']) ?></a></td>
          <td><?= h($q['phone']) ?></td>
          <td><?= h($q['category_name'] ?? '—') ?></td>
          <td><span class="badge badge-<?= h($q['status']) ?>"><?= h($q['status']) ?></span></td>
          <td><?= format_date($q['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/layout-footer.php'; ?>
