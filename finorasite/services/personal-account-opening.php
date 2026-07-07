<?php
session_start();
require_once '../includes/functions.php';

$pageTitle       = 'Personal Account Opening in UAE — Fast & Easy | Finoragroup';
$metaDescription = 'Open a personal bank account in the UAE quickly with expert guidance from Finoragroup. Full assistance for UAE nationals and expatriates.';
$canonicalUrl    = SITE_URL . '/services/personal-account-opening';

$serviceSchema = ['@context'=>'https://schema.org','@type'=>'FinancialProduct','name'=>'Personal Account Opening UAE','description'=>$metaDescription,'provider'=>['@type'=>'Organization','name'=>'Finoragroup','url'=>SITE_URL],'areaServed'=>'AE','url'=>$canonicalUrl];

$faq = [
    ['q'=>'What documents are needed to open a personal account in UAE?',   'a'=>'You typically need a valid passport, Emirates ID, UAE residence visa, salary certificate or proof of income, and a utility bill or tenancy contract for address verification.'],
    ['q'=>'Can non-residents open a bank account in UAE?',                  'a'=>'Some UAE banks offer non-resident accounts. Requirements are stricter. Finoragroup advisors will identify the best options for your residency status.'],
    ['q'=>'How long does it take to open a bank account?',                  'a'=>'With complete documentation, most personal accounts are opened within 3–10 business days. Finoragroup fast-tracks the process with bank relationships.'],
    ['q'=>'Is a minimum balance required for UAE personal accounts?',       'a'=>'Yes, most banks require a minimum monthly average balance of AED 3,000–10,000. Zero-balance accounts are available with select banks.'],
];

$faqSchema = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f['q'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f['a']]],$faq)];

include '../includes/header.php';
?>
<main id="main-content">
  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0" itemscope itemtype="https://schema.org/BreadcrumbList">
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/"><span itemprop="name">Home</span></a><meta itemprop="position" content="1"></li>
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="/services"><span itemprop="name">Services</span></a><meta itemprop="position" content="2"></li>
      <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><span itemprop="name">Personal Account Opening</span><meta itemprop="position" content="3"></li>
    </ol>
  </div></div>

  <section class="service-hero">
    <div class="container-xl">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1>Personal Account Opening in UAE<br><span style="color:rgba(255,255,255,0.75);font-size:0.75em;font-weight:400">Fast, Easy &amp; Fully Assisted</span></h1>
          <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:520px">Finoragroup simplifies the bank account opening process in the UAE — we guide you through every step and liaise directly with banks on your behalf.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#apply" class="btn btn-cta-primary btn-lg">Apply Now</a>
            <a href="/contact"  class="btn btn-cta-outline btn-lg">Free Consultation</a>
          </div>
        </div>
        <div class="col-lg-4 offset-lg-1 d-none d-lg-flex justify-content-center">
          <i class="bi bi-person-vcard" style="font-size:120px;color:rgba(255,255,255,0.2)"></i>
        </div>
      </div>
    </div>
  </section>

  <div class="container-xl py-5">
    <div class="row g-5">
      <div class="col-lg-8">
        <h2 class="section-title">How Finoragroup Helps You Open an Account</h2>
        <?php
        $steps = [
          ['num'=>'01','title'=>'Free Consultation','desc'=>'We assess your residency status, income, and banking needs to recommend the best bank and account type.'],
          ['num'=>'02','title'=>'Document Checklist','desc'=>'We provide a tailored document checklist so you collect exactly what each bank requires — no guesswork.'],
          ['num'=>'03','title'=>'Application Submission','desc'=>'We submit your application directly to our bank contacts, ensuring it is complete and processed quickly.'],
          ['num'=>'04','title'=>'Account Activation','desc'=>'Once approved, we assist with online banking setup, debit card collection, and any follow-up requirements.'],
        ];
        foreach ($steps as $s):
        ?>
        <div class="d-flex gap-3 mb-4 p-3" style="border:1px solid var(--border);border-radius:10px">
          <div style="width:48px;height:48px;background:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#fff;font-family:'Poppins',sans-serif;font-weight:700;font-size:14px"><?= $s['num'] ?></div>
          <div>
            <h3 style="font-size:1rem;font-weight:600;color:var(--primary);margin-bottom:4px"><?= $s['title'] ?></h3>
            <p style="font-size:0.9rem;color:var(--text-muted);margin:0"><?= $s['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>

        <h2 class="section-title mt-5">Required Documents</h2>
        <ul class="feature-list">
          <li><i class="bi bi-check-circle-fill"></i> Valid passport (all pages)</li>
          <li><i class="bi bi-check-circle-fill"></i> Emirates ID (original + copy)</li>
          <li><i class="bi bi-check-circle-fill"></i> Valid UAE residence visa</li>
          <li><i class="bi bi-check-circle-fill"></i> Salary certificate or employment letter</li>
          <li><i class="bi bi-check-circle-fill"></i> Last 3 months' payslips</li>
          <li><i class="bi bi-check-circle-fill"></i> Utility bill or tenancy contract (address proof)</li>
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
          <h3>Open Your Personal Account</h3>
          <p class="text-muted small mb-4">Fill in your details and our banking specialist will contact you within 24 hours.</p>
          <form method="post" action="/process-enquiry.php" novalidate>
            <input type="hidden" name="service" value="personal-account-opening">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            <div class="mb-3"><label for="name" class="form-label">Full Name *</label><input type="text" id="name" name="name" class="form-control" required autocomplete="name"></div>
            <div class="mb-3"><label for="phone" class="form-label">Phone / WhatsApp *</label><input type="tel" id="phone" name="phone" class="form-control" required autocomplete="tel"></div>
            <div class="mb-3"><label for="email" class="form-label">Email Address</label><input type="email" id="email" name="email" class="form-control" autocomplete="email"></div>
            <div class="mb-3"><label for="nationality" class="form-label">Nationality</label><input type="text" id="nationality" name="nationality" class="form-control"></div>
            <div class="mb-4">
              <label for="residency" class="form-label">Residency Status</label>
              <select id="residency" name="residency" class="form-select">
                <option value="">— Select —</option>
                <option>UAE National</option><option>UAE Resident (Employed)</option><option>UAE Resident (Self-Employed)</option><option>Non-Resident</option>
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
        <?php foreach (array_slice(array_values(array_filter(getServices(),fn($s)=>$s['slug']!=='personal-account-opening')),0,3) as $s): ?>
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
