<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'AL TAIYAR UPVC & Aluminium — Windows, Doors & Glass Solutions in Islamabad';
$pageDescription = 'AL TAIYAR UPVC & Aluminium provides quality UPVC and aluminium windows, doors, and customised solutions for residential and commercial spaces in Islamabad and Rawalpindi.';

// The hero photo's path is defined ONCE here and used both for the CSS
// background below and for the <link rel="preload"> that header.php emits, so
// the two URLs can never drift apart (a mismatch would download it twice).
// $preloadHeroImage is only set on this page, so no other page preloads it.
$heroImageUrl = BASE_URL . '/assets/images/gallery/residential/house8.jpg';
$preloadHeroImage = $heroImageUrl;

$categories = get_categories($pdo);
$whatsapp   = get_setting($pdo, 'whatsapp');
$areasServed = get_setting($pdo, 'areas_served');

// A handful of gallery images for the homepage preview strip
$stmt = $pdo->query('SELECT g.*, c.name AS category_name FROM gallery g LEFT JOIN categories c ON c.id = g.category_id WHERE g.is_active = 1 ORDER BY g.sort_order ASC, g.id DESC LIMIT 8');
$previewGallery = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';

// ---------------------------------------------------------
// Structured data (JSON-LD): LocalBusiness — homepage only.
// Built ONLY from values already stored in the site settings / this page's own
// copy. Nothing is invented: no ratings, reviews, opening hours, prices, or
// social profiles, because none of those are confirmed anywhere in the project.
// Empty values are left out rather than emitted blank.
// ---------------------------------------------------------
$ldEmail   = (string) get_setting($pdo, 'email');
$ldAddress = (string) get_setting($pdo, 'address');

// Telephone: the WhatsApp setting holds the same number with its country code
// (92...). Use it as "+92..." ONLY if it demonstrably matches phone_1;
// otherwise fall back to phone_1 exactly as stored.
$ldPhone = (string) $phone1;
$ldPhoneNational = ltrim(preg_replace('/\D/', '', (string) $phone1), '0');
$ldWaDigits = preg_replace('/\D/', '', (string) $whatsapp);
if ($ldPhoneNational !== ''
    && strpos($ldWaDigits, '92') === 0
    && strlen($ldWaDigits) === 2 + strlen($ldPhoneNational)
    && substr($ldWaDigits, -strlen($ldPhoneNational)) === $ldPhoneNational) {
    $ldPhone = '+' . $ldWaDigits;
}

$localBusiness = [
    '@context'    => 'https://schema.org',
    '@type'       => 'LocalBusiness',
    'name'        => $siteName,
    'description' => $pageDescription,
    'url'         => $canonicalUrl,
    'image'       => $ogImageUrl,
    'logo'        => $ogImageUrl,
    'telephone'   => $ldPhone,
    'email'       => $ldEmail,
    'address'     => $ldAddress !== '' ? [
        '@type'          => 'PostalAddress',
        'streetAddress'  => $ldAddress,
        'addressCountry' => 'PK',
    ] : '',
    'areaServed'  => (string) $areasServed,
];
$localBusiness = array_filter($localBusiness, function ($v) {
    return $v !== '' && $v !== null && $v !== [];
});
$ldJson = json_encode($localBusiness, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
if ($ldJson !== false) {
    echo '<script type="application/ld+json">' . $ldJson . '</script>' . "\n";
}

$categoryBlurbs = [
    'upvc-windows'      => 'Energy-efficient UPVC window systems built for insulation, security, and a clean modern finish.',
    'upvc-doors'        => 'Durable UPVC door solutions designed for daily use, weather resistance, and a solid, secure feel.',
    'aluminium-windows' => 'Slim-profile aluminium windows offering strength and a sharp architectural look.',
    'aluminium-doors'   => 'Aluminium door systems for residential and commercial entrances, built to last.',
    'sliding-systems'   => 'Smooth-gliding sliding windows and doors for balconies, verandas, and wide openings.',
    'glass-work'        => 'Glass solutions to complete your windows and doors — clear, tinted, and toughened options.',
];
?>

<section class="hero">
  <div class="hero-bg" style="background-image:url('<?= h($heroImageUrl) ?>');"></div>
  <div class="hero-inner on-dark">
    <div class="eyebrow">UPVC &amp; Aluminium Specialists — Islamabad</div>
    <h1>Quality that Protects.<br><em>Design that Shines.</em></h1>
    <p class="hero-sub">AL TAIYAR UPVC &amp; Aluminium delivers quality windows, doors, and glass solutions — engineered for durability, finished for a premium look, and installed by a team that stands behind its work.</p>
    <div class="hero-actions">
      <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold">Request a Quote</a>
      <a href="<?= BASE_URL ?>/gallery.php" class="btn btn-outline">See Our Work</a>
    </div>
    <div class="hero-stats">
      <div><strong>6</strong><span>Product Categories</span></div>
      <div><strong>2026</strong><span>Established</span></div>
      <div><strong>ISB · RWP</strong><span>Areas Served</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="justify-content:center;">What We Offer</div>
      <h2>Windows, Doors &amp; Glass — Built to Spec</h2>
      <p>Customised UPVC and aluminium solutions for homes and commercial spaces, using trusted profile systems and precise installation.</p>
    </div>
  </div>
  <div class="container">
    <div class="cat-grid">
      <?php foreach ($categories as $i => $cat): ?>
        <div class="cat-card">
          <span class="cat-num"><?= sprintf('%02d', $i + 1) ?></span>
          <h3><?= h($cat['name']) ?></h3>
          <p><?= h($categoryBlurbs[$cat['slug']] ?? '') ?></p>
          <a class="cat-link" href="<?= BASE_URL ?>/products.php?category=<?= h($cat['slug']) ?>">View Range &rarr;</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="wing-divider"></div>

<section class="section section-deep on-dark" style="padding-top:0;">
  <div class="container">
    <div class="split">
      <div>
        <div class="eyebrow">Why AL TAIYAR</div>
        <h2>Professional Installation. Solutions Built Around You.</h2>
        <p>Every project starts with a consultation based on your space and requirements — not a fixed catalogue price. We work across a range of Pakistani and imported profile systems to match your budget and design.</p>
        <ul class="check-list">
          <li>Quality UPVC and aluminium profile options</li>
          <li>Customised solutions according to your requirements</li>
          <li>Residential and commercial project experience</li>
          <li>Professional installation and workmanship</li>
          <li>Consultation and quotation based on your specific project</li>
        </ul>
        <a href="<?= BASE_URL ?>/about.php" class="btn btn-outline" style="margin-top:10px;">More About Us</a>
      </div>
      <div class="split-media">
        <img src="<?= BASE_URL ?>/assets/images/gallery/upvc-windows/win29.jpg" alt="UPVC window installation by AL TAIYAR"<?= image_size_attrs('assets/images/gallery/upvc-windows/win29.jpg') ?> loading="lazy">
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Our Work</div>
      <h2>Recent Installations</h2>
    </div>
  </div>
  <div class="container">
    <?php if ($previewGallery): ?>
      <div class="gallery-grid">
        <?php foreach ($previewGallery as $g): ?>
          <div class="gallery-item">
            <img src="<?= BASE_URL ?>/<?= h($g['image']) ?>" alt="<?= h($g['label'] ?: ($g['category_name'] ?? 'AL TAIYAR project photo')) ?>"<?= image_size_attrs((string) $g['image']) ?> loading="lazy">
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="text-center" style="margin-top:40px;">
      <a href="<?= BASE_URL ?>/gallery.php" class="btn btn-outline-dark">View Full Gallery</a>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <div class="eyebrow" style="justify-content:center;">Get Started</div>
    <h2>Tell Us About Your Project</h2>
    <p>Share your requirements and we'll get back to you with a tailored quote — no fixed catalogue pricing, just a solution built for your space.</p>
    <div class="btn-row">
      <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold">Request a Quote</a>
      <a href="<?= h(whatsapp_link($whatsapp, 'Hi, I would like a quote for UPVC/Aluminium work.')) ?>" class="btn btn-outline" target="_blank" rel="noopener">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
