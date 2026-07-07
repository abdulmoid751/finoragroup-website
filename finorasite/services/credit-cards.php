<?php
session_start();
require_once '../includes/functions.php';

$pageTitle       = 'Credit Cards UAE — Best Rewards & Cashback Cards | Finoragroup';
$metaDescription = 'Compare and apply for the best credit cards in UAE. Cashback, rewards, travel miles, and Islamic credit cards — expert guidance from Finoragroup.';
$canonicalUrl    = SITE_URL . '/services/credit-cards';

$serviceSchema = [
    '@context' => 'https://schema.org', '@type' => 'FinancialProduct',
    'name' => 'Credit Cards UAE', 'description' => $metaDescription,
    'provider' => ['@type' => 'Organization', 'name' => 'Finoragroup', 'url' => SITE_URL],
    'areaServed' => 'AE', 'url' => $canonicalUrl,
];

$faq = [
    ['q' => 'What credit cards are available in the UAE?',         'a' => 'UAE banks offer cashback, travel miles, rewards points, and Islamic (Sharia-compliant) credit cards. Finoragroup helps you compare and choose the best option for your lifestyle.'],
    ['q' => 'What is the minimum salary to get a credit card?',    'a' => 'Most UAE credit cards require a minimum monthly salary of AED 5,000–8,000, though some entry-level cards accept AED 3,000.'],
    ['q' => 'Can expatriates apply for a credit card in UAE?',      'a' => 'Yes. Expatriates with a valid UAE residence visa and employment can apply. Finoragroup will match you with banks that accept your profile.'],
    ['q' => 'How long does credit card approval take in UAE?',      'a' => 'With Finoragroup\'s assistance, most credit card applications are approved within 3–7 business days.'],
];

$faqSchema = [
    '@context' => 'https://schema.org', '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faq),
];

include '../includes/header.php';
?>
<main id="main-content">
  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0" itemscope itemtype="https://schema.org/BreadcrumbList">
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/"><span itemprop="name">Home</span></a><meta itemprop="position" content="1"></li>
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/services"><span itemprop="name">Services</span></a><meta itemprop="position" content="2"></li>
      <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><span itemprop="name">Credit Cards</span><meta itemprop="position" content="3"></li>
    </ol>
  </div></div>

  <section class="service-hero">
    <div class="container-xl">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1>Credit Cards in UAE<br><span style="color:rgba(255,255,255,0.75);font-size:0.75em;font-weight:400">Cashback, Rewards &amp; Travel Miles</span></h1>
          <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px">Finoragroup compares UAE's top credit cards across all major banks so you get the card that matches your spending habits and lifestyle.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#apply" class="btn btn-cta-primary btn-lg">Apply Now</a>
            <a href="/contact"  class="btn btn-cta-outline btn-lg">Free Consultation</a>
          </div>
        </div>
        <div class="col-lg-4 offset-lg-1 d-none d-lg-flex justify-content-center">
          <i class="bi bi-credit-card-2-front" style="font-size:120px;color:rgba(255,255,255,0.2)"></i>
        </div>
      </div>
    </div>
  </section>

  <div class="container-xl py-5">
    <div class="row g-5">
      <div class="col-lg-8">
        <h2 class="section-title">Types of Credit Cards We Help You Get</h2>
        <?php
        $types = [
          ['icon'=>'bi-percent','title'=>'Cashback Cards','desc'=>'Earn a percentage back on every purchase — groceries, fuel, dining, and online shopping.'],
          ['icon'=>'bi-airplane','title'=>'Travel Miles Cards','desc'=>'Accumulate air miles on major airlines and redeem them for flights, upgrades, and hotel stays.'],
          ['icon'=>'bi-gift','title'=>'Rewards Points Cards','desc'=>'Earn points on all purchases and redeem for vouchers, electronics, experiences, and more.'],
          ['icon'=>'bi-moon-stars','title'=>'Islamic Credit Cards','desc'=>'Sharia-compliant credit cards with profit rates instead of interest — available from major UAE Islamic banks.'],
        ];
        foreach ($types as $t):
        ?>
        <div class="d-flex gap-3 mb-4 p-3" style="border:1px solid var(--border);border-radius:10px">
          <div style="width:48px;height:48px;background:rgba(21,101,192,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi <?= $t['icon'] ?>" style="font-size:22px;color:var(--accent)"></i>
          </div>
          <div>
            <h3 style="font-size:1rem;font-weight:600;color:var(--primary);margin-bottom:4px"><?= $t['title'] ?></h3>
            <p style="font-size:0.9rem;color:var(--text-muted);margin:0"><?= $t['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>

        <h2 class="section-title mt-5">Eligibility Criteria</h2>
        <ul class="feature-list">
          <li><i class="bi bi-check-circle-fill"></i> Minimum age: 21 years</li>
          <li><i class="bi bi-check-circle-fill"></i> Minimum monthly salary: AED 3,000–8,000 (varies by card)</li>
          <li><i class="bi bi-check-circle-fill"></i> Valid Emirates ID</li>
          <li><i class="bi bi-check-circle-fill"></i> Valid UAE residence visa (for expatriates)</li>
          <li><i class="bi bi-check-circle-fill"></i> Active UAE bank account</li>
        </ul>

        <h2 class="section-title mt-5">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion" itemscope itemtype="https://schema.org/FAQPage">
          <?php foreach ($faq as $i => $f): ?>
          <div class="accordion-item" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
            <h3 class="accordion-header">
              <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                <span itemprop="name"><?= htmlspecialchars($f['q']) ?></span>
              </button>
            </h3>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                <p itemprop="text" class="mb-0"><?= htmlspecialchars($f['a']) ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-lg-4" id="apply">
        <div class="enquiry-form-card">
          <h3>Apply for a Credit Card</h3>
          <p class="text-muted small mb-4">Tell us about your needs and we'll match you with the best credit card in UAE.</p>
          <form method="post" action="/process-enquiry.php" novalidate>
            <input type="hidden" name="service" value="credit-cards">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <div class="mb-3"><label for="name" class="form-label">Full Name *</label><input type="text" id="name" name="name" class="form-control" required autocomplete="name"></div>
            <div class="mb-3"><label for="phone" class="form-label">Phone / WhatsApp *</label><input type="tel" id="phone" name="phone" class="form-control" required autocomplete="tel"></div>
            <div class="mb-3"><label for="email" class="form-label">Email Address</label><input type="email" id="email" name="email" class="form-control" autocomplete="email"></div>
            <div class="mb-3"><label for="salary" class="form-label">Monthly Salary (AED)</label><input type="number" id="salary" name="salary" class="form-control" min="3000" step="500"></div>
            <div class="mb-4">
              <label for="card_type" class="form-label">Preferred Card Type</label>
              <select id="card_type" name="card_type" class="form-select">
                <option value="">— Select —</option>
                <option>Cashback</option><option>Travel Miles</option><option>Rewards Points</option><option>Islamic / Sharia</option><option>Not Sure</option>
              </select>
            </div>
            <button type="submit" class="btn btn-cta w-100">Request Free Callback</button>
            <p class="text-muted text-center mt-2 small mb-0"><i class="bi bi-shield-lock-fill text-success"></i> Your data is safe &amp; confidential</p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <section class="py-5 bg-light-custom">
    <div class="container-xl">
      <h2 class="section-title text-center mb-4">Explore More Services</h2>
      <div class="row g-4">
        <?php foreach (array_slice(array_values(array_filter(getServices(), fn($s) => $s['slug'] !== 'credit-cards')), 0, 3) as $s): ?>
        <div class="col-md-4"><article class="service-card h-100">
          <div class="service-card-icon"><i class="bi <?= $s['icon'] ?>"></i></div>
          <h3 class="service-card-title"><?= htmlspecialchars($s['title']) ?></h3>
          <p class="service-card-desc"><?= htmlspecialchars($s['desc']) ?></p>
          <a href="/services/<?= $s['slug'] ?>" class="service-card-link">Learn More <i class="bi bi-arrow-right"></i></a>
        </article></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<script type="application/ld+json"><?= json_encode($serviceSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<?php include '../includes/footer.php'; ?>
