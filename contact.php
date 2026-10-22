<?php
require_once __DIR__ . '/includes/config.php';

$categories = get_categories($pdo);
$phone1 = get_setting($pdo, 'phone_1');
$phone2 = get_setting($pdo, 'phone_2');
$phone3 = get_setting($pdo, 'phone_3');
$whatsapp = get_setting($pdo, 'whatsapp');
$email = get_setting($pdo, 'email');
$address = get_setting($pdo, 'address');
$mapsLink = get_setting($pdo, 'google_maps_link');
$areasServed = get_setting($pdo, 'areas_served');

$success = isset($_GET['sent']);

// Friendly message for each error code quote-submit.php can redirect with.
$errorMessages = [
    'session_expired' => 'Your session expired — please fill out the form again.',
    'missing_fields'  => 'Please fill in your name, phone number, and a short message.',
    'invalid_phone'   => "That phone number doesn't look complete — please double-check it and try again.",
    'please_wait'     => 'That request was already sent — please wait a moment before submitting again.',
];
$error = isset($_GET['error']) ? ($errorMessages[$_GET['error']] ?? 'Something went wrong — please try again.') : null;

$pageTitle = 'Contact & Get a Quote — AL TAIYAR UPVC & Aluminium';
$pageDescription = 'Request a quote from AL TAIYAR UPVC & Aluminium, or reach us by phone, WhatsApp, or email.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <div class="container">
    <div class="eyebrow">Get In Touch</div>
    <h1>Request a Quote</h1>
    <p>Tell us about your project and we'll get back to you with a tailored quote. Pricing depends on dimensions, profile system, glass type, hardware, and installation requirements.</p>
  </div>
</section>

<section class="section" style="padding-top:60px;">
  <div class="container">
    <div class="contact-grid">
      <div>
        <?php if ($success): ?>
          <div class="alert">Thank you — your request has been received. We'll contact you shortly on the number provided.</div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/quote-submit.php" method="post" novalidate>
          <?= csrf_field() ?>
          <!-- Honeypot — invisible to real visitors, who leave it blank. Bots that
               auto-fill every field often fill it. Do not remove. -->
          <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
            <label for="website">Leave this field blank</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>
          <div class="form-grid">
            <div class="form-field">
              <label for="full_name">Full Name *</label>
              <input type="text" id="full_name" name="full_name" required>
            </div>
            <div class="form-field">
              <label for="phone">Phone Number *</label>
              <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email">
            </div>
            <div class="form-field">
              <label for="city">City</label>
              <input type="text" id="city" name="city" placeholder="Islamabad, Rawalpindi...">
            </div>
            <div class="form-field full">
              <label for="category_id">What do you need?</label>
              <select id="category_id" name="category_id">
                <option value="">Select a category (optional)</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= h($cat['id']) ?>"><?= h($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-field full">
              <label for="message">Tell us about your project *</label>
              <textarea id="message" name="message" required placeholder="Number of windows/doors, approximate sizes, location, timeline..."></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-gold btn-block">Send Request</button>
        </form>
      </div>

      <div>
        <div class="info-block">
          <div class="eyebrow">Call or WhatsApp</div>
          <p><a href="tel:<?= h(preg_replace('/\D/', '', $phone1)) ?>"><?= h($phone1) ?></a><br>
          <a href="tel:<?= h(preg_replace('/\D/', '', $phone2)) ?>"><?= h($phone2) ?></a><br>
          <a href="tel:<?= h(preg_replace('/\D/', '', $phone3)) ?>"><?= h($phone3) ?></a></p>
          <a href="<?= h(whatsapp_link($whatsapp, 'Hi, I would like a quote for UPVC/Aluminium work.')) ?>" class="btn btn-outline-dark" target="_blank" rel="noopener" style="margin-top:8px;">Chat on WhatsApp</a>
        </div>
        <div class="info-block">
          <div class="eyebrow">Email</div>
          <p><a href="mailto:<?= h($email) ?>"><?= h($email) ?></a></p>
        </div>
        <div class="info-block">
          <div class="eyebrow">Workshop / Office</div>
          <p><?= h($address) ?></p>
          <?php if ($mapsLink): ?><a href="<?= h($mapsLink) ?>" target="_blank" rel="noopener" style="text-decoration:underline;">View on Google Maps &rarr;</a><?php endif; ?>
        </div>
        <div class="info-block">
          <div class="eyebrow">Areas We Serve</div>
          <p><?= h($areasServed) ?></p>
        </div>
        <?php if ($mapsLink): ?>
        <div style="border:2px solid var(--gold); overflow:hidden; margin-top:10px;">
          <iframe
            src="https://www.google.com/maps?q=<?= urlencode('33.5632233,73.2006849') ?>&z=16&output=embed"
            width="100%" height="260" style="border:0; display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            title="AL TAIYAR location map"></iframe>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
