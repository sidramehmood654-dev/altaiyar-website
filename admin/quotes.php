<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (csrf_verify()) {
        $id = (int) $_POST['id'];
        $status = $_POST['status'];
        if (in_array($status, ['new', 'contacted', 'quoted', 'closed'], true)) {
            $stmt = $pdo->prepare('UPDATE quote_requests SET status = ? WHERE id = ?');
            $stmt->execute([$status, $id]);
        }
    }
    redirect('/admin/quotes.php');
}

// Delete
if (isset($_GET['delete']) && csrf_verify_get()) {
    $pdo->prepare('DELETE FROM quote_requests WHERE id = ?')->execute([(int) $_GET['delete']]);
    redirect('/admin/quotes.php?deleted=1');
}

$statusFilter = $_GET['status'] ?? '';
$sql = 'SELECT q.*, c.name AS category_name FROM quote_requests q LEFT JOIN categories c ON c.id = q.category_id';
$params = [];
if ($statusFilter && in_array($statusFilter, ['new', 'contacted', 'quoted', 'closed'], true)) {
    $sql .= ' WHERE q.status = ?';
    $params[] = $statusFilter;
}
$sql .= ' ORDER BY q.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$quotes = $stmt->fetchAll();

$pageTitle = 'Quote Requests';
$activeNav = 'quotes';
require_once __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-topbar">
  <h1>Quote Requests</h1>
</div>

<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Request deleted.</div><?php endif; ?>

<div class="admin-card">
  <div class="status-filters">
    <a href="<?= BASE_URL ?>/admin/quotes.php" class="btn btn-sm <?= !$statusFilter ? 'btn-primary' : 'btn-ghost' ?>">All</a>
    <a href="<?= BASE_URL ?>/admin/quotes.php?status=new" class="btn btn-sm <?= $statusFilter === 'new' ? 'btn-primary' : 'btn-ghost' ?>">New</a>
    <a href="<?= BASE_URL ?>/admin/quotes.php?status=contacted" class="btn btn-sm <?= $statusFilter === 'contacted' ? 'btn-primary' : 'btn-ghost' ?>">Contacted</a>
    <a href="<?= BASE_URL ?>/admin/quotes.php?status=quoted" class="btn btn-sm <?= $statusFilter === 'quoted' ? 'btn-primary' : 'btn-ghost' ?>">Quoted</a>
    <a href="<?= BASE_URL ?>/admin/quotes.php?status=closed" class="btn btn-sm <?= $statusFilter === 'closed' ? 'btn-primary' : 'btn-ghost' ?>">Closed</a>
  </div>

  <table class="admin-table">
    <thead><tr><th>Name</th><th>Phone</th><th>City</th><th>Category</th><th>Message</th><th>Status</th><th>Received</th><th></th></tr></thead>
    <tbody>
      <?php if (!$quotes): ?>
        <tr class="empty-row"><td colspan="8">No quote requests<?= $statusFilter ? ' with this status' : '' ?> yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($quotes as $q): ?>
        <tr>
          <td><?= h($q['full_name']) ?></td>
          <td>
            <a href="tel:<?= h(preg_replace('/\D/', '', $q['phone'])) ?>"><?= h($q['phone']) ?></a><br>
            <a href="<?= h(whatsapp_link($q['phone'])) ?>" target="_blank" style="font-size:12px; color:#2f7a4d;">WhatsApp</a>
          </td>
          <td><?= h($q['city'] ?? '—') ?></td>
          <td><?= h($q['category_name'] ?? '—') ?></td>
          <td style="max-width:220px; white-space:normal;"><?= h(mb_strimwidth($q['message'], 0, 90, '…')) ?></td>
          <td>
            <form method="post" style="display:inline;">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
              <input type="hidden" name="update_status" value="1">
              <select name="status" onchange="this.form.submit()" style="font-size:12px; padding:4px 6px;">
                <?php foreach (['new','contacted','quoted','closed'] as $s): ?>
                  <option value="<?= $s ?>" <?= $q['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
          <td><?= format_date($q['created_at']) ?></td>
          <td><a href="<?= BASE_URL ?>/admin/quotes.php?delete=<?= (int)$q['id'] ?>&csrf=<?= h(csrf_token()) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this request?');">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/layout-footer.php'; ?>
