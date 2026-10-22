<?php
$siteName    = get_setting($pdo, 'site_name', 'AL TAIYAR UPVC & ALUMINIUM');
$phone1      = get_setting($pdo, 'phone_1');
$phone2      = get_setting($pdo, 'phone_2');
$phone3      = get_setting($pdo, 'phone_3');
$whatsapp    = get_setting($pdo, 'whatsapp');
$email       = get_setting($pdo, 'email');
$address     = get_setting($pdo, 'address');
$areasServed = get_setting($pdo, 'areas_served');
$categories  = get_categories($pdo);
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <img src="<?= BASE_URL ?>/assets/images/logo/logo.jpg" alt="<?= h($siteName) ?> logo"<?= image_size_attrs('assets/images/logo/logo.jpg') ?> loading="lazy">
          <span>AL TAIYAR</span>
        </div>
        <p style="font-size:14px; max-width:280px;">UPVC and Aluminium windows, doors, and glass solutions for residential and commercial spaces in <?= h($areasServed) ?>.</p>
      </div>
      <div>
        <h5>Products</h5>
        <ul>
          <?php foreach ($categories as $cat): ?>
            <li><a href="<?= BASE_URL ?>/products.php?category=<?= h($cat['slug']) ?>"><?= h($cat['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h5>Company</h5>
        <ul>
          <li><a href="<?= BASE_URL ?>/about.php">About Us</a></li>
          <li><a href="<?= BASE_URL ?>/gallery.php">Our Work</a></li>
          <li><a href="<?= BASE_URL ?>/contact.php">Get a Quote</a></li>
        </ul>
      </div>
      <div>
        <h5>Contact</h5>
        <ul>
          <li><a href="tel:<?= h(preg_replace('/\D/', '', $phone1)) ?>"><?= h($phone1) ?></a></li>
          <li><a href="tel:<?= h(preg_replace('/\D/', '', $phone2)) ?>"><?= h($phone2) ?></a></li>
          <li><a href="mailto:<?= h($email) ?>"><?= h($email) ?></a></li>
          <li><?= h($address) ?></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> AL TAIYAR UPVC &amp; ALUMINIUM. All rights reserved.</span>
      <span>Quality that Protects. Design that Shines.</span>
    </div>
  </div>
</footer>

<a class="whatsapp-float" href="<?= h(whatsapp_link($whatsapp, 'Hi, I would like a quote for UPVC/Aluminium work.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32" fill="currentColor"><path d="M16.001 3C9.373 3 4 8.373 4 15c0 2.31.66 4.47 1.8 6.31L4 29l7.86-1.75A11.94 11.94 0 0 0 16.001 27C22.63 27 28 21.627 28 15S22.63 3 16.001 3zm0 21.9c-1.94 0-3.75-.55-5.29-1.5l-.38-.23-4.66 1.04 1.02-4.55-.25-.4a9.87 9.87 0 0 1-1.53-5.26c0-5.46 4.44-9.9 9.9-9.9s9.9 4.44 9.9 9.9-4.44 9.9-9.9 9.9zm5.44-7.42c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.65-2.05-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.6-.92-2.2-.24-.58-.49-.5-.67-.5-.17-.01-.37-.01-.57-.01-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.47 0 1.45 1.06 2.86 1.2 3.06.15.2 2.09 3.2 5.07 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35z"/></svg>
</a>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
