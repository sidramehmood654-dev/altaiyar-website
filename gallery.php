<?php
require_once __DIR__ . '/includes/config.php';

$categories = get_categories($pdo);
$stmt = $pdo->query('SELECT g.*, c.slug AS category_slug, c.name AS category_name FROM gallery g LEFT JOIN categories c ON c.id = g.category_id WHERE g.is_active = 1 ORDER BY g.sort_order ASC, g.id DESC');
$items = $stmt->fetchAll();

$pageTitle = 'Our Work — AL TAIYAR UPVC & Aluminium';
$pageDescription = 'A gallery of UPVC and aluminium window, door, and glass installations by AL TAIYAR in Islamabad and Rawalpindi.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <div class="eyebrow">Our Work</div>
    <h1>Project Gallery</h1>
    <p>A look at recent UPVC and aluminium window, door, and glass installations.</p>
  </div>
</section>

<section class="section" style="padding-top:60px;">
  <div class="container">
    <div class="gallery-filters">
      <a href="#" data-filter="all" class="active">All</a>
      <?php foreach ($categories as $cat): ?>
        <a href="#" data-filter="<?= h($cat['slug']) ?>"><?= h($cat['name']) ?></a>
      <?php endforeach; ?>
      <a href="#" data-filter="residential">Residential</a>
    </div>

    <?php if (!$items): ?>
      <div class="empty-state">
        <h3 style="margin-bottom:10px;">Gallery coming soon</h3>
        <p>Project photos are being added. Check back shortly, or ask us on WhatsApp to see recent work.</p>
      </div>
    <?php else: ?>
      <?php
      // The first images of the grid are inside the first viewport, so they load
      // normally; everything further down is lazy-loaded. Lazy-loading images that
      // are on screen delays them (measured), but each extra eager image competes
      // for bandwidth on slow mobile connections, so the count is a compromise:
      // 3 was best on desktop, 2 on a phone.
      $eagerImages = 3;
      ?>
      <div class="gallery-grid">
        <?php foreach ($items as $idx => $g): ?>
          <div class="gallery-item" data-category="<?= h($g['category_slug'] ?: 'residential') ?>">
            <img src="<?= BASE_URL ?>/<?= h($g['image']) ?>" alt="<?= h($g['label'] ?: ($g['category_name'] ?? 'AL TAIYAR project')) ?>"<?= image_size_attrs((string) $g['image']) ?><?= $idx < $eagerImages ? '' : ' loading="lazy"' ?>>
            <?php if (!empty($g['category_name'])): ?><span class="tag"><?= h($g['category_name']) ?></span><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Like What You See?</h2>
    <p>Tell us about your space and we'll put together a quote to match.</p>
    <div class="btn-row">
      <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold">Request a Quote</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
