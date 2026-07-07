<?php
session_start();
require_once '../includes/functions.php';

$pageTitle       = 'Personal Loan in UAE — Fast Approval, Competitive Rates | Finoragroup';
$metaDescription = 'Apply for a personal loan in UAE with Finoragroup. Competitive interest rates, flexible tenures, quick approval. UAE nationals & expats welcome.';
$canonicalUrl    = SITE_URL . '/services/personal-loan';

$serviceSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'FinancialProduct',
    'name'        => 'Personal Loan UAE',
    'description' => $metaDescription,
    'provider'    => ['@type' => 'Organization', 'name' => 'Finoragroup', 'url' => SITE_URL],
    'areaServed'  => 'AE',
    'url'         => $canonicalUrl,
];

$faq = [
    ['q' => 'What is the minimum salary for a personal loan in UAE?',   'a' => 'Most UAE banks require a minimum monthly salary of AED 3,000–5,000. Finoragroup advisors match you with lenders that suit your income level.'],
    ['q' => 'How long does it take to get approved for a personal loan?','a' => 'With Finoragroup\'s support, many clients receive approval within 24–48 business hours, subject to document verification.'],
    ['q' => 'Can expatriates apply for a personal loan in UAE?',         'a' => 'Yes. Both UAE nationals and expatriates with a valid residence visa can apply. Requirements vary by bank and nationality.'],
    ['q' => 'What is the maximum loan amount available?',               'a' => 'Loan amounts typically range from AED 5,000 up to AED 500,000 or 20× your monthly salary, depending on the lender.'],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faq),
];

include '../includes/header.php';
?>

<main id="main-content">

  <!-- Breadcrumb -->
  <div class="breadcrumb-wrap">
    <div class="container-xl">
      <ol class="breadcrumb mb-0" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <a itemprop="item" href="/"><span itemprop="name">Home</span></a><meta itemprop="position" content="1">
        </li>
        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <a itemprop="item" href="/services"><span itemprop="name">Services</span></a><meta itemprop="position" content="2">
        </li>
        <li class="breadcrumb-item active" aria-current="page"
            itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <span itemprop="name">Personal Loan</span><meta itemprop="position" content="3">
        </li>
      </ol>
    </div>
  </div>

  <!-- Service Hero -->
  <section class="service-hero">
    <div class="container-xl">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1>Personal Loan in UAE<br><span style="color:rgba(255,255,255,0.75);font-size:0.75em;font-weight:400">Fast Approval &amp; Competitive Rates</span></h1>
          <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px">
            Finoragroup connects you with UAE's top banks for personal loans with the best rates,
            flexible repayment terms, and a hassle-free application process.
          </p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#apply" class="btn btn-cta-primary btn-lg">Apply Now</a>
            <a href="/contact" class="btn btn-cta-outline btn-lg">Free Consultation</a>
          </div>
        </div>
        <div class="col-lg-4 offset-lg-1 d-none d-lg-flex justify-content-center">
          <i class="bi bi-cash-coin" style="font-size:120px;color:rgba(255,255,255,0.2)"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container-xl py-5">
    <div class="row g-5">

      <!-- Left: Details -->
      <div class="col-lg-8">

        <h2 class="section-title">Why Choose Finoragroup for Your Personal Loan?</h2>
        <ul class="feature-list">
          <li><i class="bi bi-check-circle-fill"></i> Loan amount up to AED 500,000</li>
          <li><i class="bi bi-check-circle-fill"></i> Flexible repayment tenure up to 48 months</li>
          <li><i class="bi bi-check-circle-fill"></i> Competitive and transparent interest rates</li>
          <li><i class="bi bi-check-circle-fill"></i> Approval within 24–48 business hours</li>
          <li><i class="bi bi-check-circle-fill"></i> Available for UAE nationals and expatriates</li>
          <li><i class="bi bi-check-circle-fill"></i> Minimal documentation required</li>
          <li><i class="bi bi-check-circle-fill"></i> No hidden charges</li>
        </ul>

        <h2 class="section-title mt-5">Eligibility Requirements</h2>
        <ul class="feature-list">
          <li><i class="bi bi-person-check-fill"></i> Minimum age: 21 years</li>
          <li><i class="bi bi-cash-stack"></i> Minimum monthly salary: AED 3,000+</li>
          <li><i class="bi bi-building"></i> Employment with a bank-approved employer</li>
          <li><i class="bi bi-file-earmark-person"></i> Valid UAE residence visa (expats)</li>
          <li><i class="bi bi-credit-card"></i> Active UAE bank account</li>
        </ul>

        <!-- FAQ -->
        <h2 class="section-title mt-5">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion" itemscope itemtype="https://schema.org/FAQPage">
          <?php foreach ($faq as $i => $f): ?>
          <div class="accordion-item" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
            <h3 class="accordion-header">
              <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>"
                      type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                <span itemprop="name"><?= htmlspecialchars($f['q']) ?></span>
              </button>
            </h3>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                 data-bs-parent="#faqAccordion">
              <div class="accordion-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                <p itemprop="text" class="mb-0"><?= htmlspecialchars($f['a']) ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

      </div>

      <!-- Right: Enquiry Form -->
      <div class="col-lg-4" id="apply">
        <div class="enquiry-form-card">
          <h3>Apply for a Personal Loan</h3>
          <p class="text-muted small mb-4">Our advisor will contact you within 24 hours with personalised loan options.</p>
          <form method="post" action="/process-enquiry.php" novalidate>
            <input type="hidden" name="service" value="personal-loan">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name *</label>
              <input type="text" id="name" name="name" class="form-control" required autocomplete="name">
            </div>
            <div class="mb-3">
              <label for="phone" class="form-label">Phone / WhatsApp *</label>
              <input type="tel" id="phone" name="phone" class="form-control" required autocomplete="tel">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control" autocomplete="email">
            </div>
            <div class="mb-3">
              <label for="salary" class="form-label">Monthly Salary (AED)</label>
              <input type="number" id="salary" name="salary" class="form-control" min="3000" step="500">
            </div>
            <div class="mb-4">
              <label for="amount" class="form-label">Loan Amount Required (AED)</label>
              <input type="number" id="amount" name="amount" class="form-control" min="5000" step="1000">
            </div>
            <button type="submit" class="btn btn-cta w-100">Request Free Callback</button>
            <p class="text-muted text-center mt-2 small mb-0">
              <i class="bi bi-shield-lock-fill text-success"></i> Your data is safe &amp; confidential
            </p>
          </form>
        </div>
      </div>

    </div>
  </div>

  <!-- Related Services -->
  <section class="py-5 bg-light-custom">
    <div class="container-xl">
      <h2 class="section-title text-center mb-4">Explore More Services</h2>
      <div class="row g-4">
        <?php
        $related = array_filter(getServices(), fn($s) => $s['slug'] !== 'personal-loan');
        $related = array_slice(array_values($related), 0, 3);
        foreach ($related as $s):
        ?>
        <div class="col-md-4">
          <article class="service-card h-100">
            <div class="service-card-icon"><i class="bi <?= $s['icon'] ?>"></i></div>
            <h3 class="service-card-title"><?= htmlspecialchars($s['title']) ?></h3>
            <p class="service-card-desc"><?= htmlspecialchars($s['desc']) ?></p>
            <a href="/services/<?= $s['slug'] ?>" class="service-card-link">
              Learn More <i class="bi bi-arrow-right"></i>
            </a>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<script type="application/ld+json"><?= json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<?php include '../includes/footer.php'; ?>
