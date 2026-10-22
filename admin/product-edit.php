<?php
require_once __DIR__ . '/../includes/config.php';
require_admin();

$categories = get_categories($pdo);
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$product = null;
$error = null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        redirect('/admin/products.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $profileSystem = trim($_POST['profile_system'] ?? '');
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $categoryId === 0) {
            $error = 'Name and category are required.';
        } else {
            try {
                $imageName = handle_image_upload('image', UPLOAD_DIR_PRODUCTS);
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }

            if (!$error) {
                if ($id) {
                    if ($imageName) {
                        if (!empty($product['image']) && file_exists(UPLOAD_DIR_PRODUCTS . $product['image'])) {
                            @unlink(UPLOAD_DIR_PRODUCTS . $product['image']);
                        }
                        $stmt = $pdo->prepare('UPDATE products SET category_id=?, name=?, description=?, profile_system=?, image=?, is_featured=?, is_active=? WHERE id=?');
                        $stmt->execute([$categoryId, $name, $description, $profileSystem ?: null, $imageName, $isFeatured, $isActive, $id]);
                    } else {
                        $stmt = $pdo->prepare('UPDATE products SET category_id=?, name=?, description=?, profile_system=?, is_featured=?, is_active=? WHERE id=?');
                        $stmt->execute([$categoryId, $name, $description, $profileSystem ?: null, $isFeatured, $isActive, $id]);
                    }
                } else {
                    $stmt = $pdo->prepare('INSERT INTO products (category_id, name, description, profile_system, image, is_featured, is_active) VALUES (?,?,?,?,?,?,?)');
                    $stmt->execute([$categoryId, $name, $description, $profileSystem ?: null, $imageName, $isFeatured, $isActive]);
                }
                redirect('/admin/products.php?saved=1');
            }
        }
    }
}

$pageTitle = $id ? 'Edit Product' : 'Add Product';
$activeNav = 'products';
require_once __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-topbar">
  <h1><?= $id ? 'Edit Product' : 'Add Product' ?></h1>
  <a href="<?= BASE_URL ?>/admin/products.php" class="btn btn-ghost">&larr; Back to Products</a>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

<div class="admin-card">
  <form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-field">
        <label for="name">Product Name *</label>
        <input type="text" id="name" name="name" required value="<?= h($product['name'] ?? '') ?>" placeholder="e.g. UPVC Sliding Windows">
      </div>
      <div class="form-field">
        <label for="category_id">Category *</label>
        <select id="category_id" name="category_id" required>
          <option value="">Select a category</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= (($product['category_id'] ?? null) == $cat['id']) ? 'selected' : '' ?>><?= h($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-field">
      <label for="description">Description</label>
      <textarea id="description" name="description" placeholder="Short, factual description. No pricing — use Get a Quote instead."><?= h($product['description'] ?? '') ?></textarea>
    </div>

    <div class="form-field">
      <label for="profile_system">Profile / Brand System (optional)</label>
      <input type="text" id="profile_system" name="profile_system" value="<?= h($product['profile_system'] ?? '') ?>" placeholder="e.g. Buraq Profiles — only if actually used for this product">
    </div>

    <div class="form-field">
      <label for="image">Product Photo</label>
      <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
      <p class="hint">JPG, PNG, or WEBP, up to 8MB.</p>
      <?php if (!empty($product['image'])): ?>
        <img class="thumb" style="width:120px; height:90px;" src="<?= BASE_URL . UPLOAD_URL_PRODUCTS . h($product['image']) ?>" alt="Current photo: <?= h($product['name']) ?>"<?= image_size_attrs('uploads/products/' . $product['image']) ?>>
      <?php endif; ?>
    </div>

    <div class="form-row">
      <label style="display:flex; align-items:center; gap:8px; font-weight:600; font-size:14px; text-transform:none;">
        <input type="checkbox" name="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?> style="width:auto;"> Feature on homepage
      </label>
      <label style="display:flex; align-items:center; gap:8px; font-weight:600; font-size:14px; text-transform:none;">
        <input type="checkbox" name="is_active" value="1" <?= ($product === null || !empty($product['is_active'])) ? 'checked' : '' ?> style="width:auto;"> Visible on website
      </label>
    </div>

    <button type="submit" class="btn btn-primary">Save Product</button>
  </form>
</div>

<?php require_once __DIR__ . '/includes/layout-footer.php'; ?>
