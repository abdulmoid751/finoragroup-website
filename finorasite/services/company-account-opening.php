<?php
session_start();
require_once '../includes/functions.php';

$pageTitle       = 'Company Account Opening UAE — Mainland, Free Zone & Offshore | Finoragroup';
$metaDescription = 'Open a corporate bank account in the UAE with expert help from Finoragroup. We assist mainland, free zone, and offshore companies with full banking support.';
$canonicalUrl    = SITE_URL . '/services/company-account-opening';

$serviceSchema = ['@context'=>'https://schema.org','@type'=>'FinancialProduct','name'=>'Company Account Opening UAE','description'=>$metaDescription,'provider'=>['@type'=>'Organization','name'=>'Finoragroup','url'=>SITE_URL],'areaServed'=>'AE','url'=>$canonicalUrl];

$faq = [
    ['q'=>'What documents are needed for a corporate bank account in UAE?',  'a'=>'Typically: Trade license, Certificate of Incorporation, MOA/AOA, passport copies of shareholders/directors, Emirates IDs, proof of business address, and 6 months of bank statements if available.'],
    ['q'=>'Which banks accept free zone company accounts?',                  'a'=>'Several UAE banks accept free zone companies. Finoragroup has established relationships with multiple UAE banks and will match your free zone company with the most suitable bank.'],
    ['q'=>'How long does corporate account opening take in UAE?',            'a'=>'Typically 2–4 weeks depending on the bank\'s KYC process and completeness of documents. Finoragroup streamlines the process significantly.'],
    ['q'=>'Can an offshore company open a UAE bank account?',                'a'=>'Yes, some UAE banks accept offshore companies (e.g., RAK ICC, JAFZA offshore). Requirements are stricter. Finoragroup advises on the most suitable banking options.'],
];

$faqSchema = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f['a']]],$faq)];

include '../includes/header.php';
?>
<main id="main-content">
  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0" itemscope itemtype="https://schema.org/BreadcrumbList">
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/"><span itemprop="name">Home</span></a><meta itemprop="position" content="1"></li>
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/services"><span itemprop="name">Services</span></a><meta itemprop="position" content="2"></li>
      <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><span itemprop="name">Company Account Opening</span><meta itemprop="position" content="3"></li>
    </ol>
  </div></div>

  <section class="service-hero">
    <div class="container-xl">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1>Company Account Opening in UAE<br><span style="color:rgba(255,255,255,0.75);font-size:0.75em;font-weight:400">Mainland, Free Zone &amp; Offshore</span></h1>
          <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px">We handle the complexities of corporate bank account setup in the UAE — guiding you through bank selection, document preparation, and the full KYC process.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#apply" class="btn btn-cta-primary btn-lg">Apply Now</a>
            <a href="/contact"  class="btn btn-cta-outline btn-lg">Free Consultation</a>
          </div>
        </div>
        <div class="col-lg-4 offset-lg-1 d-none d-lg-flex justify-content-center">
          <i class="bi bi-building" style="font-size:120px;color:rgba(255,255,255,0.2)"></i>
        </div>
      </div>
    </div>
  </section>

  <div class="container-xl py-5">
    <div class="row g-5">
      <div class="col-lg-8">
        <h2 class="section-title">Company Types We Support</h2>
        <?php
        $types = [
          ['icon'=>'bi-shop','title'=>'UAE Mainland Companies','desc'=>'LLC, sole establishment, civil company — we handle banking for all mainland entity types across all UAE emirates.'],
          ['icon'=>'bi-building-check','title'=>'Free Zone Companies','desc'=>'JAFZA, DMCC, DIFC, ADGM, RAK, Sharjah, Ajman, and all other free zones — we know which banks work with each zone.'],
          ['icon'=>'bi-globe','title'=>'Offshore Companies','desc'=>'RAK ICC and JAFZA offshore company banking with banks that accept international structures.'],
          ['icon'=>'bi-arrow-repeat','title'=>'Foreign Company Branches','desc'=>'Branch offices of foreign companies registered in the UAE require special banking arrangements — we manage this.'],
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

        <h2 class="section-title mt-5">Standard Required Documents</h2>
        <ul class="feature-list">
          <li><i class="bi bi-check-circle-fill"></i> Valid UAE Trade License</li>
          <li><i class="bi bi-check-circle-fill"></i> Certificate of Incorporation / Formation</li>
          <li><i class="bi bi-check-circle-fill"></i> Memorandum &amp; Articles of Association (MOA/AOA)</li>
          <li><i class="bi bi-check-circle-fill"></i> Passport copies of all shareholders and directors</li>
          <li><i class="bi bi-check-circle-fill"></i> Emirates ID (for UAE resident shareholders/directors)</li>
          <li><i class="bi bi-check-circle-fill"></i> Proof of business address (tenancy contract or utility bill)</li>
          <li><i class="bi bi-check-circle-fill"></i> Board Resolution authorising account opening (if applicable)</li>
          <li><i class="bi bi-check-circle-fill"></i> Description of business activities and source of funds</li>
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
          <h3>Open Your Company Account</h3>
          <p class="text-muted small mb-4">Our corporate banking specialist will contact you within 24 hours.</p>
          <form method="post" action="/process-enquiry.php" novalidate>
            <input type="hidden" name="service" value="company-account-opening">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <div class="mb-3"><label for="name" class="form-label">Contact Name *</label><input type="text" id="name" name="name" class="form-control" required autocomplete="name"></div>
            <div class="mb-3"><label for="phone" class="form-label">Phone / WhatsApp *</label><input type="tel" id="phone" name="phone" class="form-control" required autocomplete="tel"></div>
            <div class="mb-3"><label for="email" class="form-label">Email Address</label><input type="email" id="email" name="email" class="form-control" autocomplete="email"></div>
            <div class="mb-3"><label for="company" class="form-label">Company Name</label><input type="text" id="company" name="company" class="form-control"></div>
            <div class="mb-4">
              <label for="company_type" class="form-label">Company Type</label>
              <select id="company_type" name="company_type" class="form-select">
                <option value="">— Select —</option>
                <option>Mainland LLC</option><option>Free Zone Company</option><option>Offshore Company</option><option>Branch Office</option><option>Other</option>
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
        <?php foreach (array_slice(array_values(array_filter(getServices(),fn($s)=>$s['slug']!=='company-account-opening')),0,3) as $s): ?>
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
