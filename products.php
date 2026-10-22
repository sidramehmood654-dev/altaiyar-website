<?php
require_once __DIR__ . '/includes/config.php';

$categories = get_categories($pdo);
$activeSlug = $_GET['category'] ?? '';
$activeCategory = $activeSlug ? get_category_by_slug($pdo, $activeSlug) : null;

if ($activeCategory) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE is_active = 1 AND category_id = ? ORDER BY sort_order ASC, id DESC');
    $stmt->execute([$activeCategory['id']]);
} else {
    $stmt = $pdo->query('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p JOIN categories c ON c.id = p.category_id WHERE p.is_active = 1 ORDER BY p.sort_order ASC, p.id DESC');
}
$products = $stmt->fetchAll();

// Stand-in photos for products that have no usable uploaded image. Only
// categories that have a genuinely matching real photo in the project are
// listed; every other category gets the neutral site logo instead of a
// misleading photo of the wrong kind of product. Paths are relative to the
// site root.
$categoryFallbackImages = [
    'upvc-windows' => 'assets/images/gallery/upvc-windows/win17.jpg',
    'upvc-doors'   => 'assets/images/gallery/upvc-doors/door10.jpg',
];
$neutralFallbackImage = 'assets/images/logo/logo.jpg';

// The first cards are inside the first viewport, so those images load normally;
// images further down are lazy-loaded. Lazy-loading on-screen images delays them
// (measured), but extra eager images compete for bandwidth on slow phone
// connections, so the count is a compromise: 2 matched the desktop optimum
// (3-wide grid) while costing little on a phone.
$eagerImages = 2;

$pageTitle = $activeCategory ? h($activeCategory['name']) . ' — AL TAIYAR' : 'Products — AL TAIYAR UPVC & Aluminium';
$pageDescription = 'Browse UPVC windows, UPVC doors, aluminium windows, aluminium doors, sliding systems, and glass work from AL TAIYAR.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <div class="eyebrow">Products</div>
    <h1><?= $activeCategory ? h($activeCategory['name']) : 'Our Product Range' ?></h1>
    <p>Every product is built to your specification — dimensions, profile system, glass type, and finish all depend on your project. <a href="<?= BASE_URL ?>/contact.php" style="color:var(--gold); text-decoration:underline;">Request a quote</a> for pricing.</p>
  </div>
</section>

<section class="section" style="padding-top:60px;">
  <div class="container">
    <div class="gallery-filters">
      <a href="<?= BASE_URL ?>/products.php" class="<?= !$activeCategory ? 'active' : '' ?>">All Products</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= BASE_URL ?>/products.php?category=<?= h($cat['slug']) ?>" class="<?= ($activeCategory && $activeCategory['id'] === $cat['id']) ? 'active' : '' ?>"><?= h($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (!$products): ?>
      <div class="empty-state">
        <h3 style="margin-bottom:10px;">Product details coming soon</h3>
        <p style="margin-bottom:18px;">We're adding detailed listings for this category. In the meantime, get in touch and we'll walk you through the options for your project.</p>
        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold">Request a Quote</a>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $idx => $p): ?>
          <?php
          // 1) Use the product's own uploaded photo ONLY if the stored value is a plain
          //    filename (no folders, no URLs) with an image extension AND it is a real,
          //    readable image file in uploads/products/. Anything else — empty, missing
          //    file, a path or URL, a non-image — counts as "no usable image".
          $imagePath = null;
          $sizeAttrs = '';
          $storedName = trim((string) ($p['image'] ?? ''));
          if ($storedName !== '' && preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,150}\.(?:jpe?g|png|webp)$/i', $storedName)) {
              $sizeAttrs = image_size_attrs('uploads/products/' . $storedName);
              if ($sizeAttrs !== '') {
                  $imagePath = 'uploads/products/' . $storedName;
              }
          }
          // 2) Otherwise show the stand-in for the product's category (or the neutral
          //    logo). In the filtered view the rows have no category_slug, so use the
          //    active category's slug there.
          $isFallback = ($imagePath === null);
          if ($isFallback) {
              $slug = $activeCategory['slug'] ?? ($p['category_slug'] ?? '');
              $imagePath = $categoryFallbackImages[$slug] ?? $neutralFallbackImage;
              $sizeAttrs = image_size_attrs($imagePath);
          }
          ?>
          <div class="product-card">
            <div class="product-thumb">
              <?php /* A stand-in photo isn't a picture of this product, so it gets empty alt text (the product name is right below it); a real product photo gets the name. */ ?>
              <img src="<?= h(BASE_URL . '/' . $imagePath) ?>" alt="<?= $isFallback ? '' : h($p['name']) ?>"<?= $sizeAttrs ?><?= $idx < $eagerImages ? '' : ' loading="lazy"' ?>>
            </div>
            <div class="product-body">
              <?php if (!$activeCategory && !empty($p['category_name'])): ?>
                <span class="product-meta"><?= h($p['category_name']) ?></span>
              <?php endif; ?>
              <h3><?= h($p['name']) ?></h3>
              <?php if (!empty($p['description'])): ?>
                <p><?= h($p['description']) ?></p>
              <?php endif; ?>
              <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline-dark">Request a Quote</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
