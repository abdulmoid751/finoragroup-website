<?php
$services = getServices();
// JSON-LD Organization Schema
$orgSchema = [
    '@context'     => 'https://schema.org',
    '@type'        => ['Organization', 'LocalBusiness'],
    'name'         => 'Finoragroup',
    'url'          => SITE_URL,
    'logo'         => SITE_URL . '/assets/images/logo.png',
    'email'        => SITE_EMAIL,
    'telephone'    => SITE_PHONE,
    'contactPoint' => [
        '@type'           => 'ContactPoint',
        'telephone'       => SITE_PHONE,
        'contactType'     => 'customer service',
        'areaServed'      => 'AE',
        'availableLanguage' => ['English', 'Arabic'],
    ],
    'address' => [
        '@type'         => 'PostalAddress',
        'addressCountry'=> 'AE',
        'addressRegion' => 'Dubai',
    ],
    'sameAs' => [
        'https://www.linkedin.com/company/finoragroup',
        'https://www.facebook.com/finoragroup',
        'https://www.instagram.com/finoragroup',
    ],
];
?>

</main><!-- /#main-content -->

<footer id="site-footer" aria-label="Site footer">

  <!-- Upper Footer -->
  <div class="footer-upper py-5">
    <div class="container-xl">
      <div class="row g-4">

        <!-- Brand Column -->
        <div class="col-lg-4 col-md-6">
          <img src="/assets/images/logo-white.svg" alt="Finoragroup Commercial Brokers" width="190" height="48" loading="lazy">
          <p class="footer-about mt-3">
            Finoragroup is a trusted financial services provider in the UAE, helping
            individuals and businesses access credit, banking, and loan solutions with ease.
          </p>
          <div class="d-flex gap-3 mt-3">
            <a href="#" class="footer-social" aria-label="Finoragroup on LinkedIn" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
            <a href="#" class="footer-social" aria-label="Finoragroup on Facebook" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
            <a href="#" class="footer-social" aria-label="Finoragroup on Instagram" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
            <a href="#" class="footer-social" aria-label="Finoragroup on X" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
          </div>
          <p class="mt-3 small text-white-50">🇦🇪 UAE Licensed Financial Services</p>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6 col-sm-6">
          <h5 class="footer-heading">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="/">Home</a></li>
            <li><a href="/about">About Us</a></li>
            <li><a href="/blog">Blog</a></li>
            <li><a href="/contact">Contact Us</a></li>
            <li><a href="/privacy-policy">Privacy Policy</a></li>
            <li><a href="/sitemap.xml">Sitemap</a></li>
          </ul>
        </div>

        <!-- Services -->
        <div class="col-lg-3 col-md-6 col-sm-6">
          <h5 class="footer-heading">Our Services</h5>
          <ul class="footer-links">
            <?php foreach ($services as $s): ?>
            <li><a href="/services/<?= $s['slug'] ?>"><?= htmlspecialchars($s['title']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading">Contact Us</h5>
          <ul class="footer-contact-list">
            <li><i class="bi bi-geo-alt-fill"></i> Office Address, Dubai, UAE</li>
            <li><i class="bi bi-telephone-fill"></i> <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a></li>
            <li><i class="bi bi-envelope-fill"></i> <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></li>
            <li><i class="bi bi-clock-fill"></i> Mon–Fri: 9 AM – 6 PM (GST)</li>
          </ul>
          <!-- Newsletter -->
          <div class="footer-newsletter mt-3">
            <p class="small text-white-50 mb-2">Subscribe for financial insights:</p>
            <form method="post" action="/newsletter-subscribe.php" class="d-flex gap-2">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
              <label for="footer-email" class="visually-hidden">Your email address</label>
              <input type="email" id="footer-email" name="email"
                     class="form-control form-control-sm"
                     placeholder="your@email.com"
                     required autocomplete="email">
              <button type="submit" class="btn btn-accent btn-sm">Go</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div><!-- /footer-upper -->

  <!-- Trust Strip -->
  <div class="trust-strip">
    <div class="container-xl">
      <div class="d-flex justify-content-center flex-wrap gap-4">
        <div class="trust-item"><i class="bi bi-shield-lock-fill"></i> SSL Secured</div>
        <div class="trust-item"><i class="bi bi-patch-check-fill"></i> UAE Licensed</div>
        <div class="trust-item"><i class="bi bi-file-lock2-fill"></i> Data Protected</div>
        <div class="trust-item"><i class="bi bi-people-fill"></i> 10,000+ Clients</div>
        <div class="trust-item"><i class="bi bi-star-fill"></i> 5-Star Rated</div>
      </div>
    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="footer-bottom">
    <div class="container-xl">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="mb-0 small text-white-50">
          &copy; <?= date('Y') ?> Finoragroup. All rights reserved.
        </p>
        <ul class="list-inline mb-0">
          <li class="list-inline-item"><a href="/privacy-policy" class="footer-bottom-link">Privacy Policy</a></li>
          <li class="list-inline-item text-white-50">|</li>
          <li class="list-inline-item"><a href="/terms" class="footer-bottom-link">Terms of Use</a></li>
          <li class="list-inline-item text-white-50">|</li>
          <li class="list-inline-item"><a href="/sitemap.xml" class="footer-bottom-link">Sitemap</a></li>
        </ul>
      </div>
    </div>
  </div>

</footer>

<!-- JSON-LD: Organization -->
<script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<!-- Bootstrap JS -->
<script src="/assets/js/bootstrap.bundle.min.js"></script>
<!-- Main JS -->
<script src="/assets/js/main.js"></script>

<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= GA_ID ?>"></script>
<script>
  window.dataLayer=window.dataLayer||[];
  function gtag(){dataLayer.push(arguments);}
  gtag('js',new Date());
  gtag('config','<?= GA_ID ?>');
</script>

<?php include __DIR__ . '/whatsapp-widget.php'; ?>
</body>
</html>
