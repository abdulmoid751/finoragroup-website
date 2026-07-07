<?php
session_start();
require_once '../includes/functions.php';

$pageTitle       = 'Home Loan & Mortgage UAE — Residents & Expats | Finoragroup';
$metaDescription = 'Get the best home loan and mortgage rates in UAE. Finoragroup helps residents and expats finance their dream home with competitive rates and up to 25-year tenures.';
$canonicalUrl    = SITE_URL . '/services/home-loan-mortgage';

$serviceSchema = ['@context'=>'https://schema.org','@type'=>'FinancialProduct','name'=>'Home Loan and Mortgage UAE','description'=>$metaDescription,'provider'=>['@type'=>'Organization','name'=>'Finoragroup','url'=>SITE_URL],'areaServed'=>'AE','url'=>$canonicalUrl];

$faq = [
    ['q'=>'What is the maximum LTV (Loan-to-Value) for home loans in UAE?', 'a'=>'UAE nationals can borrow up to 85% LTV for their first property. Expatriates can borrow up to 80% LTV. Properties above AED 5 million have a lower LTV cap of 65–70%.'],
    ['q'=>'Can expatriates get a mortgage in the UAE?',                     'a'=>'Yes. Expatriates with a valid UAE residence visa and stable employment income can apply for a mortgage with most UAE banks. Finoragroup identifies lenders with the best expat-friendly terms.'],
    ['q'=>'What is the maximum mortgage tenure in UAE?',                    'a'=>'Most UAE banks offer mortgage tenures of up to 25 years for UAE nationals and up to 25 years for expatriates (up to age 65 for salaried, 70 for self-employed).'],
    ['q'=>'Are Islamic home finance options available in UAE?',             'a'=>'Yes. Most UAE Islamic banks offer Murabaha and Diminishing Musharaka home finance products that are Sharia-compliant alternatives to conventional mortgages.'],
];

$faqSchema = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f['a']]],$faq)];

include '../includes/header.php';
?>
<main id="main-content">
  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0" itemscope itemtype="https://schema.org/BreadcrumbList">
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/"><span itemprop="name">Home</span></a><meta itemprop="position" content="1"></li>
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/services"><span itemprop="name">Services</span></a><meta itemprop="position" content="2"></li>
      <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><span itemprop="name">Home Loan &amp; Mortgage</span><meta itemprop="position" content="3"></li>
    </ol>
  </div></div>

  <section class="service-hero">
    <div class="container-xl">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1>Home Loan &amp; Mortgage in UAE<br><span style="color:rgba(255,255,255,0.75);font-size:0.75em;font-weight:400">Residents &amp; Expats Welcome</span></h1>
          <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px">Own your dream home in the UAE. Finoragroup compares mortgage rates from all major UAE banks and arranges the best deal tailored to your property and income profile.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#apply" class="btn btn-cta-primary btn-lg">Enquire Now</a>
            <a href="/contact"  class="btn btn-cta-outline btn-lg">Free Consultation</a>
          </div>
        </div>
        <div class="col-lg-4 offset-lg-1 d-none d-lg-flex justify-content-center">
          <i class="bi bi-house-door" style="font-size:120px;color:rgba(255,255,255,0.2)"></i>
        </div>
      </div>
    </div>
  </section>

  <div class="container-xl py-5">
    <div class="row g-5">
      <div class="col-lg-8">

        <!-- Key highlights -->
        <div class="row g-3 mb-5">
          <?php
          $highlights = [
            ['icon'=>'bi-percent','label'=>'From 3.99% p.a.','sub'=>'Starting Rate'],
            ['icon'=>'bi-calendar4-range','label'=>'Up to 25 Years','sub'=>'Max Tenure'],
            ['icon'=>'bi-house-check','label'=>'Up to 85% LTV','sub'=>'For UAE Nationals'],
            ['icon'=>'bi-people','label'=>'Expat-Friendly','sub'=>'Both Residents & Non-Res'],
          ];
          foreach ($highlights as $h):
          ?>
          <div class="col-6 col-md-3">
            <div class="text-center p-3" style="background:var(--light-bg);border-radius:10px">
              <i class="bi <?= $h['icon'] ?>" style="font-size:28px;color:var(--accent)"></i>
              <p style="font-size:1rem;font-weight:700;color:var(--primary);margin:8px 0 2px"><?= $h['label'] ?></p>
              <p style="font-size:12px;color:var(--text-muted);margin:0"><?= $h['sub'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <h2 class="section-title">Home Finance Options</h2>
        <?php
        $options = [
          ['icon'=>'bi-house','title'=>'Conventional Home Loan',      'desc'=>'Standard mortgage with fixed or variable interest rates from leading UAE banks.'],
          ['icon'=>'bi-moon-stars','title'=>'Islamic Home Finance',    'desc'=>'Sharia-compliant Murabaha or Diminishing Musharaka structures from UAE Islamic banks.'],
          ['icon'=>'bi-building','title'=>'Off-Plan Property Finance', 'desc'=>'Developer-linked mortgages for off-plan purchases with deferred payments during construction.'],
          ['icon'=>'bi-arrow-left-right','title'=>'Mortgage Refinancing','desc'=>'Switch your existing mortgage to a better rate — we identify banks offering the most savings.'],
        ];
        foreach ($options as $o):
        ?>
        <div class="d-flex gap-3 mb-4 p-3" style="border:1px solid var(--border);border-radius:10px">
          <div style="width:48px;height:48px;background:rgba(21,101,192,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi <?= $o['icon'] ?>" style="font-size:22px;color:var(--accent)"></i>
          </div>
          <div>
            <h3 style="font-size:1rem;font-weight:600;color:var(--primary);margin-bottom:4px"><?= $o['title'] ?></h3>
            <p style="font-size:0.9rem;color:var(--text-muted);margin:0"><?= $o['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>

        <h2 class="section-title mt-5">Eligibility Requirements</h2>
        <ul class="feature-list">
          <li><i class="bi bi-check-circle-fill"></i> Minimum age: 21 years (max age 65–70 at loan maturity)</li>
          <li><i class="bi bi-check-circle-fill"></i> Minimum monthly income: AED 15,000 (salaried) / AED 25,000 (self-employed)</li>
          <li><i class="bi bi-check-circle-fill"></i> Valid UAE residence visa (for expatriates)</li>
          <li><i class="bi bi-check-circle-fill"></i> Good credit history (AECB credit score)</li>
          <li><i class="bi bi-check-circle-fill"></i> Property must be in UAE freehold area (for expats)</li>
        </ul>

        <h2 class="section-title mt-5">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion" itemscope itemtype="https://schema.org/FAQPage">
          <?php foreach ($faq as $i => $f): ?>
          <div class="accordion-item" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
            <h3 class="accordion-header">
              <button class="accordion-button <?= $i>0?'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                <span itemprop="name"><?= htmlspecialchars($f['q']) ?></span>
              </button>
            </h3>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#faqAccordion">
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
          <h3>Mortgage Enquiry</h3>
          <p class="text-muted small mb-4">Our mortgage advisor will compare rates and contact you within 24 hours.</p>
          <form method="post" action="/process-enquiry.php" novalidate>
            <input type="hidden" name="service" value="home-loan-mortgage">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <div class="mb-3"><label for="name" class="form-label">Full Name *</label><input type="text" id="name" name="name" class="form-control" required autocomplete="name"></div>
            <div class="mb-3"><label for="phone" class="form-label">Phone / WhatsApp *</label><input type="tel" id="phone" name="phone" class="form-control" required autocomplete="tel"></div>
            <div class="mb-3"><label for="email" class="form-label">Email Address</label><input type="email" id="email" name="email" class="form-control" autocomplete="email"></div>
            <div class="mb-3"><label for="income" class="form-label">Monthly Income (AED)</label><input type="number" id="income" name="income" class="form-control" min="15000" step="1000"></div>
            <div class="mb-3"><label for="property_value" class="form-label">Estimated Property Value (AED)</label><input type="number" id="property_value" name="property_value" class="form-control" min="300000" step="50000"></div>
            <div class="mb-4">
              <label for="residency" class="form-label">Residency Status</label>
              <select id="residency" name="residency" class="form-select">
                <option value="">— Select —</option>
                <option>UAE National</option><option>UAE Resident Expat</option><option>Non-Resident</option>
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
        <?php foreach (array_slice(array_values(array_filter(getServices(),fn($s)=>$s['slug']!=='home-loan-mortgage')),0,3) as $s): ?>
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
<script type="application/ld+json"><?= json_encode($serviceSchema,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($faqSchema,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>
<?php include '../includes/footer.php'; ?>
