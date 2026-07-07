<?php
session_start();
require_once 'includes/functions.php';

$pageTitle       = 'Contact Finoragroup — Get a Free Financial Consultation | UAE';
$metaDescription = 'Contact Finoragroup for a free financial consultation. Our UAE-based advisors are ready to help with loans, accounts, credit cards, and mortgage enquiries.';
$canonicalUrl    = SITE_URL . '/contact';

$success = $_SESSION['contact_success'] ?? false;
$error   = $_SESSION['contact_error']   ?? '';
unset($_SESSION['contact_success'], $_SESSION['contact_error']);

$contactSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'ContactPage',
    'url'      => $canonicalUrl,
    'name'     => 'Contact Finoragroup',
    'description' => $metaDescription,
];

include 'includes/header.php';
?>
<main id="main-content">

  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
    </ol>
  </div></div>

  <!-- Hero -->
  <section class="service-hero" style="padding:60px 0">
    <div class="container-xl">
      <h1 style="color:#fff">Contact Us</h1>
      <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px">
        Our financial advisors are ready to help. Reach out for a free, no-obligation consultation on any of our services.
      </p>
    </div>
  </section>

  <div class="container-xl py-5">
    <div class="row g-5">

      <!-- Contact Form -->
      <div class="col-lg-7">
        <h2 class="section-title">Send Us a Message</h2>
        <p class="text-muted mb-4">We aim to respond to all enquiries within 24 business hours.</p>

        <?php if ($success): ?>
        <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
          <i class="bi bi-check-circle-fill fs-5"></i>
          <div>Thank you! Your message has been received. An advisor will contact you shortly.</div>
        </div>
        <?php elseif ($error): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <div><?= htmlspecialchars($error) ?></div>
        </div>
        <?php endif; ?>

        <form method="post" action="/process-enquiry.php" novalidate>
          <input type="hidden" name="service" value="general-enquiry">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
          <input type="hidden" name="redirect" value="/contact">

          <div class="row g-3">
            <div class="col-sm-6">
              <label for="name" class="form-label">Full Name *</label>
              <input type="text" id="name" name="name" class="form-control form-control-lg" required autocomplete="name">
            </div>
            <div class="col-sm-6">
              <label for="phone" class="form-label">Phone / WhatsApp *</label>
              <input type="tel" id="phone" name="phone" class="form-control form-control-lg" required autocomplete="tel">
            </div>
            <div class="col-sm-6">
              <label for="email" class="form-label">Email Address *</label>
              <input type="email" id="email" name="email" class="form-control form-control-lg" required autocomplete="email">
            </div>
            <div class="col-sm-6">
              <label for="service_interest" class="form-label">Service Interested In</label>
              <select id="service_interest" name="service_interest" class="form-select form-select-lg">
                <option value="">— Select a Service —</option>
                <?php foreach (getServices() as $s): ?>
                <option value="<?= $s['slug'] ?>"><?= htmlspecialchars($s['title']) ?></option>
                <?php endforeach; ?>
                <option value="other">Other / Not Sure</option>
              </select>
            </div>
            <div class="col-12">
              <label for="message" class="form-label">Message</label>
              <textarea id="message" name="message" class="form-control" rows="5" placeholder="Tell us about your financial needs..."></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-cta btn-lg px-5">Send Message</button>
              <p class="text-muted small mt-2 mb-0">
                <i class="bi bi-shield-lock-fill text-success me-1"></i>Your information is kept strictly confidential.
              </p>
            </div>
          </div>
        </form>
      </div>

      <!-- Contact Details -->
      <div class="col-lg-5">
        <div class="p-4" style="background:var(--light-bg);border-radius:var(--radius-card)">
          <h3 style="font-size:1.15rem;color:var(--primary);margin-bottom:1.5rem">Get in Touch</h3>

          <?php
          $details = [
            ['icon'=>'bi-geo-alt-fill',  'label'=>'Office Address', 'value'=>'[Office Address], Dubai, United Arab Emirates'],
            ['icon'=>'bi-telephone-fill','label'=>'Phone',          'value'=>'<a href="tel:'.SITE_PHONE.'">'.SITE_PHONE.'</a>'],
            ['icon'=>'bi-whatsapp',      'label'=>'WhatsApp',       'value'=>'<a href="https://wa.me/'.preg_replace('/[^0-9]/',''  ,SITE_PHONE).'" target="_blank" rel="noopener">Chat on WhatsApp</a>'],
            ['icon'=>'bi-envelope-fill', 'label'=>'Email',          'value'=>'<a href="mailto:'.SITE_EMAIL.'">'.SITE_EMAIL.'</a>'],
            ['icon'=>'bi-clock-fill',    'label'=>'Working Hours',  'value'=>'Monday – Friday: 9:00 AM – 6:00 PM (GST)'],
          ];
          foreach ($details as $d):
          ?>
          <div class="d-flex gap-3 mb-4">
            <div style="width:44px;height:44px;background:var(--accent);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi <?= $d['icon'] ?>" style="color:#fff;font-size:18px"></i>
            </div>
            <div>
              <p style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin:0"><?= $d['label'] ?></p>
              <p style="font-size:0.95rem;color:var(--text);margin:2px 0 0;font-weight:500"><?= $d['value'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>

          <!-- Social Links -->
          <div class="pt-3 border-top">
            <p style="font-size:13px;color:var(--text-muted);margin-bottom:10px">Follow us</p>
            <div class="d-flex gap-3">
              <a href="#" class="footer-social" aria-label="LinkedIn"  target="_blank" rel="noopener"><i class="bi bi-linkedin"></i></a>
              <a href="#" class="footer-social" aria-label="Facebook"  target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="#" class="footer-social" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              <a href="#" class="footer-social" aria-label="X"         target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
            </div>
          </div>
        </div>

        <!-- Map placeholder -->
        <div class="mt-4" style="border-radius:var(--radius-card);overflow:hidden;height:220px;background:var(--border)">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3610.0!2d55.296249!3d25.276987!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjXCsDE2JzM3LjIiTiA1NcKwMTcnNDYuNSJF!5e0!3m2!1sen!2sae!4v1234567890"
            width="100%" height="220" style="border:0;display:block"
            allowfullscreen="" loading="lazy"
            title="Finoragroup office location on Google Maps"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>

    </div>
  </div>

</main>
<script type="application/ld+json"><?= json_encode($contactSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<?php include 'includes/footer.php'; ?>
