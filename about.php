<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'About Us — AL TAIYAR UPVC & Aluminium';
$pageDescription = 'Learn about AL TAIYAR UPVC & Aluminium — quality UPVC and aluminium windows, doors, and glass solutions in Islamabad and Rawalpindi.';

$areasServed = get_setting($pdo, 'areas_served');
$yearEstablished = get_setting($pdo, 'year_established');

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <div class="eyebrow">About Us</div>
    <h1>Built On Craftsmanship, Backed By Standards</h1>
    <p>AL TAIYAR UPVC &amp; Aluminium provides quality UPVC and aluminium windows, doors, and customised solutions for residential and commercial spaces. We focus on reliable products, professional workmanship, and solutions designed around each customer's requirements.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div>
        <div class="eyebrow">Our Story</div>
        <h2>Established <?= h($yearEstablished) ?></h2>
        <p>AL TAIYAR UPVC &amp; Aluminium is based on Japan Road, Near Gate #5, Naval Anchorage, Islamabad, serving <?= h($areasServed) ?>.</p>
        <p>We work with a range of Pakistani and imported UPVC profile systems, along with aluminium systems, to give every customer a solution that matches their design, budget, and performance needs — rather than a one-size-fits-all catalogue product.</p>
      </div>
      <div class="split-media">
        <img src="<?= BASE_URL ?>/assets/images/gallery/residential/house3.jpg" alt="AL TAIYAR completed residential project"<?= image_size_attrs('assets/images/gallery/residential/house3.jpg') ?>>
      </div>
    </div>
  </div>
</section>

<section class="section section-dark on-dark">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="justify-content:center;">What Sets Us Apart</div>
      <h2>Why Customers Choose AL TAIYAR</h2>
    </div>
    <div class="feature-grid">
      <div class="feature-card">
        <span class="feature-index">01</span>
        <h4>Quality Profile Options</h4>
        <p>A choice of Pakistani and imported UPVC profile systems, plus aluminium systems, matched to your project.</p>
      </div>
      <div class="feature-card">
        <span class="feature-index">02</span>
        <h4>Customised Solutions</h4>
        <p>Every quotation is based on your specific dimensions, design, and requirements — not a fixed catalogue.</p>
      </div>
      <div class="feature-card">
        <span class="feature-index">03</span>
        <h4>Residential &amp; Commercial</h4>
        <p>Experience across home renovations, new construction, and commercial spaces.</p>
      </div>
      <div class="feature-card">
        <span class="feature-index">04</span>
        <h4>Professional Installation</h4>
        <p>Careful, professional workmanship from consultation through to final fitting.</p>
      </div>
      <div class="feature-card">
        <span class="feature-index">05</span>
        <h4>Multiple System Options</h4>
        <p>Windows, doors, sliding systems, and glass work, across UPVC and aluminium.</p>
      </div>
      <div class="feature-card">
        <span class="feature-index">06</span>
        <h4>Project-Based Consultation</h4>
        <p>We assess your space and requirements before quoting — every project is different.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Who We Work With</div>
      <h2>Homeowners, Builders &amp; Businesses</h2>
      <p>AL TAIYAR works with homeowners renovating or building new, architects and builders sourcing UPVC/aluminium systems for their projects, and offices and commercial spaces needing durable window and door solutions.</p>
    </div>
    <ul class="check-list" style="max-width:560px;">
      <li>Homeowners — new builds and renovations</li>
      <li>Builders and architects</li>
      <li>Offices and commercial spaces</li>
      <li>New construction projects</li>
      <li>Renovation and retrofit projects</li>
    </ul>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <h2>Ready to Discuss Your Project?</h2>
    <p>Get in touch and we'll walk you through the right profile system and design for your space.</p>
    <div class="btn-row">
      <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold">Request a Quote</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
