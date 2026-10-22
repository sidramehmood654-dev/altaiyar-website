<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();

$categories = get_categories($pdo);
$error = null;

// Handle delete
if (isset($_GET['delete']) && csrf_verify_get()) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('SELECT image FROM gallery WHERE id = ?');
    $stmt->execute([$id]);
    if ($row = $stmt->fetch()) {
        // Only delete the physical file if it lives in the uploads folder (not the seeded assets/images files).
        // Uses strpos() instead of str_starts_with() so this also works on PHP 7.x hosting.
        if (strpos($row['image'], 'uploads/') === 0 && file_exists(__DIR__ . '/../' . $row['image'])) {
            @unlink(__DIR__ . '/../' . $row['image']);
        }
        $pdo->prepare('DELETE FROM gallery WHERE id = ?')->execute([$id]);
    }
    redirect('/admin/gallery.php?deleted=1');
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $categoryId = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $label = trim($_POST['label'] ?? '');
        try {
            $imageName = handle_image_upload('image', UPLOAD_DIR_GALLERY);
            if (!$imageName) {
                $error = 'Please choose a photo to upload.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO gallery (category_id, label, image) VALUES (?, ?, ?)');
                $stmt->execute([$categoryId, $label ?: null, 'uploads/gallery/' . $imageName]);
                redirect('/admin/gallery.php?saved=1');
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }
}

$items = $pdo->query('SELECT g.*, c.name AS category_name FROM gallery g LEFT JOIN categories c ON c.id = g.category_id ORDER BY g.created_at DESC')->fetchAll();

$pageTitle = 'Gallery';
$activeNav = 'gallery';
require_once __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-topbar">
  <h1>Gallery</h1>
</div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Photo added.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Photo deleted.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

<div class="admin-card">
  <h3 style="margin-top:0; font-family:'Cinzel',serif; font-size:16px;">Add a Photo</h3>
  <form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-field">
        <label for="category_id">Category (optional)</label>
        <select id="category_id" name="category_id">
          <option value="">General / Residential</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>"><?= h($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-field">
        <label for="label">Caption (optional)</label>
        <input type="text" id="label" name="label" placeholder="e.g. Residential Project — factual only, no invented details">
      </div>
    </div>
    <div class="form-field">
      <label for="image">Photo *</label>
      <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
    </div>
    <button type="submit" class="btn btn-primary">Upload Photo</button>
  </form>
</div>

<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Photo</th><th>Category</th><th>Caption</th><th></th></tr></thead>
    <tbody>
      <?php if (!$items): ?>
        <tr class="empty-row"><td colspan="4">No gallery photos yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($items as $g): ?>
        <tr>
          <td><img class="thumb" src="<?= BASE_URL ?>/<?= h($g['image']) ?>" alt=""<?= image_size_attrs((string) $g['image']) ?> loading="lazy"></td>
          <td><?= h($g['category_name'] ?? 'General / Residential') ?></td>
          <td><?= h($g['label'] ?? '—') ?></td>
          <td><a href="<?= BASE_URL ?>/admin/gallery.php?delete=<?= (int)$g['id'] ?>&csrf=<?= h(csrf_token()) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this photo?');">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/layout-footer.php'; ?>
