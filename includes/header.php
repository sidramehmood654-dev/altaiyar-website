<?php
/**
 * Shared public-site header.
 * Expects $pageTitle and optional $pageDescription to be set before include.
 * Expects $pdo to already be available (via config.php).
 */
$siteName = get_setting($pdo, 'site_name', 'AL TAIYAR UPVC & ALUMINIUM');
$phone1   = get_setting($pdo, 'phone_1');
$whatsapp = get_setting($pdo, 'whatsapp');
$currentPage = basename($_SERVER['SCRIPT_NAME']);

// ---------------------------------------------------------
// SEO: page metadata + absolute URLs
// ---------------------------------------------------------
$seoTitle = $pageTitle ?? $siteName;
$seoDescription = $pageDescription ?? 'UPVC and Aluminium windows, doors, and glass solutions in Islamabad and Rawalpindi.';

// Absolute URLs (canonical, og:url, og:image, JSON-LD) are built from the host
// the visitor actually used, so no domain is hard-coded and none can be wrong
// or a leftover placeholder. The host header is client-supplied, so it is
// validated first (letters, digits, dots, hyphens, optional port); if it looks
// like anything else, NO absolute URLs are emitted at all rather than a
// malformed one. Once the production domain is fixed, it is worth pinning it
// here instead of trusting the request.
// [seo-host-validation:start]
$seoHost = $_SERVER['HTTP_HOST'] ?? '';
$seoHostOk = strlen($seoHost) <= 260
    // dot-separated labels of letters/digits/hyphens (no leading/trailing hyphen,
    // max 63 chars each), optional ":port"
    && preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)*(?::([0-9]{1,5}))?$/', $seoHost, $seoHostParts) === 1
    && (!isset($seoHostParts[1]) || (int) $seoHostParts[1] <= 65535);
// [seo-host-validation:end]
$seoIsHttps = isset($isHttps) ? $isHttps : (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'); // $isHttps comes from config.php
$siteBaseUrl = $seoHostOk ? ($seoIsHttps ? 'https' : 'http') . '://' . $seoHost . BASE_URL : '';

// Error pages (404.php sets a 4xx status before including this file) must not
// claim a canonical URL — they get noindex instead.
$seoIsErrorPage = http_response_code() >= 400;

// Canonical = scheme + host + the script's own path. SCRIPT_NAME never contains
// the query string, so ?category=..., ?sent=1, ?error=... etc. never leak into it.
$canonicalUrl = ($seoHostOk && !$seoIsErrorPage)
    ? ($seoIsHttps ? 'https' : 'http') . '://' . $seoHost . ($_SERVER['SCRIPT_NAME'] ?? '')
    : '';
$ogImageUrl = $siteBaseUrl !== '' ? $siteBaseUrl . '/assets/images/logo/logo.jpg' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($seoTitle) ?></title>
<meta name="description" content="<?= h($seoDescription) ?>">
<?php if ($seoIsErrorPage): ?>
<meta name="robots" content="noindex, follow">
<?php elseif ($canonicalUrl !== ''): ?>
<link rel="canonical" href="<?= h($canonicalUrl) ?>">
<?php endif; ?>

<!-- Open Graph / social sharing -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= h($siteName) ?>">
<meta property="og:title" content="<?= h($seoTitle) ?>">
<meta property="og:description" content="<?= h($seoDescription) ?>">
<?php if ($canonicalUrl !== ''): ?>
<meta property="og:url" content="<?= h($canonicalUrl) ?>">
<?php endif; ?>
<?php if ($ogImageUrl !== ''): ?>
<meta property="og:image" content="<?= h($ogImageUrl) ?>">
<meta property="og:image:alt" content="<?= h($siteName) ?> logo">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= h($seoTitle) ?>">
<meta name="twitter:description" content="<?= h($seoDescription) ?>">
<meta name="twitter:image" content="<?= h($ogImageUrl) ?>">
<?php endif; ?>

<link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/images/logo/logo.jpg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<!-- Fonts load without blocking first paint (media=print swapped to all on load); display=swap keeps text visible in the fallback font meanwhile. -->
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<?php if (!empty($preloadHeroImage)): ?>
<!-- Homepage only (index.php sets $preloadHeroImage). The hero is a CSS background-image, which the browser can't discover until styles apply, and it is the page's largest-contentful-paint element. Deliberately placed AFTER the stylesheet link: measured under throttling, putting it before the CSS made the 100 KB image compete with the render-blocking CSS and delayed first paint; after it, the hero starts earlier and LCP improves. -->
<link rel="preload" as="image" href="<?= h($preloadHeroImage) ?>">
<?php endif; ?>
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <a href="<?= BASE_URL ?>/index.php" class="brand">
      <img src="<?= BASE_URL ?>/assets/images/logo/logo.jpg" alt="<?= h($siteName) ?> logo"<?= image_size_attrs('assets/images/logo/logo.jpg') ?>>
      <span class="brand-text">AL TAIYAR<span>UPVC &amp; ALUMINIUM</span></span>
    </a>

    <nav class="main-nav" id="mainNav">
      <a href="<?= BASE_URL ?>/index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
      <a href="<?= BASE_URL ?>/about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a>
      <a href="<?= BASE_URL ?>/products.php" class="<?= $currentPage === 'products.php' ? 'active' : '' ?>">Products</a>
      <a href="<?= BASE_URL ?>/gallery.php" class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>">Our Work</a>
      <a href="<?= BASE_URL ?>/contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a>
    </nav>

    <div class="header-cta">
      <a href="tel:<?= h(preg_replace('/\D/', '', $phone1)) ?>" class="header-phone"><span class="gold">Call:</span> <?= h($phone1) ?></a>
      <a href="<?= h(whatsapp_link($whatsapp, 'Hi, I would like a quote for UPVC/Aluminium work.')) ?>" class="btn btn-gold" target="_blank" rel="noopener">Get a Quote</a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
