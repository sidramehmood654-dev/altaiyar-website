<?php
// Must run before any output so Apache serves this page with a real 404 status
// (not 200) — important so search engines don't index missing pages.
http_response_code(404);

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Page Not Found — AL TAIYAR UPVC & Aluminium';
$pageDescription = 'The page you were looking for could not be found. Return to the AL TAIYAR UPVC & Aluminium homepage or browse our products.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <div class="eyebrow">404</div>
    <h1>Page Not Found</h1>
    <p>Sorry, the page you're looking for doesn't exist or may have been moved.</p>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Let's Get You Back on Track</h2>
    <p>Head back to the homepage, browse our product range, or take a look at recent installations.</p>
    <div class="btn-row">
      <a href="<?= BASE_URL ?>/index.php" class="btn btn-gold">Back to Home</a>
      <a href="<?= BASE_URL ?>/products.php" class="btn btn-outline">View Products</a>
      <a href="<?= BASE_URL ?>/gallery.php" class="btn btn-outline">See Our Work</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
