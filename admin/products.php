<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();

// Handle delete
if (isset($_GET['delete']) && csrf_verify_get()) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->execute([$id]);
    if ($row = $stmt->fetch()) {
        if (!empty($row['image']) && file_exists(UPLOAD_DIR_PRODUCTS . $row['image'])) {
            @unlink(UPLOAD_DIR_PRODUCTS . $row['image']);
        }
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    }
    redirect('/admin/products.php?deleted=1');
}

$products = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC')->fetchAll();

$pageTitle = 'Products';
$activeNav = 'products';
require_once __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-topbar">
  <h1>Products</h1>
  <a href="<?= BASE_URL ?>/admin/product-edit.php" class="btn btn-primary">+ Add Product</a>
</div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Product saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Product deleted.</div><?php endif; ?>

<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Photo</th><th>Name</th><th>Category</th><th>Status</th><th>Featured</th><th></th></tr></thead>
    <tbody>
      <?php if (!$products): ?>
        <tr class="empty-row"><td colspan="6">No products yet. Add your first product to show it on the public site.</td></tr>
      <?php endif; ?>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?php if ($p['image']): ?><img class="thumb" src="<?= BASE_URL . UPLOAD_URL_PRODUCTS . h($p['image']) ?>" alt=""<?= image_size_attrs('uploads/products/' . $p['image']) ?> loading="lazy"><?php else: ?>—<?php endif; ?></td>
          <td><?= h($p['name']) ?></td>
          <td><?= h($p['category_name']) ?></td>
          <td><?= $p['is_active'] ? '<span class="badge badge-contacted">Active</span>' : '<span class="badge badge-closed">Hidden</span>' ?></td>
          <td><?= $p['is_featured'] ? 'Yes' : '—' ?></td>
          <td>
            <a href="<?= BASE_URL ?>/admin/product-edit.php?id=<?= (int)$p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="<?= BASE_URL ?>/admin/products.php?delete=<?= (int)$p['id'] ?>&csrf=<?= h(csrf_token()) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/layout-footer.php'; ?>
