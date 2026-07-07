<?php
session_start();

$pageTitle       = 'Finoragroup — Financial Services UAE | Loans, Credit Cards & Banking';
$metaDescription = 'Finoragroup provides trusted financial services in the UAE — personal loans, business loans, credit cards, account opening, and home mortgages. Apply online today.';
$canonicalUrl    = 'https://finoragroup.ae/';
$bodyClass       = 'home-page transparent-nav';

require_once 'includes/functions.php';
$services  = getServices();
$blogPosts = getLatestPosts(3);

include 'includes/header.php';
?>

<main id="main-content">

  <!-- ========== HERO SLIDER ========== -->
  <?php
  $slides = [
    [
      'badge'   => 'UAE\'s Trusted Financial Partner',
      'heading' => 'Empowering Your<br>Financial Future',
      'isH1'    => true,
      'sub'     => 'Access credit cards, loans, and banking services tailored for individuals and businesses across the UAE.',
      'cta1'    => 'Explore Services', 'cta1url' => '#services',
      'cta2'    => 'Contact Us',       'cta2url' => '/contact',
      'trust'   => ['Licensed in UAE', '10,000+ Happy Clients'],
      'imgSrc'  => '/assets/images/slides/slide-1.jpg',
      'imgAlt'  => 'Finoragroup Financial Services UAE — Dubai skyline',
    ],
    [
      'badge'   => 'Personal Finance',
      'heading' => 'Banking &amp; Loans<br>Made Simple',
      'isH1'    => false,
      'sub'     => 'Open your personal account, get a credit card, or apply for a personal loan — fast, easy, and hassle-free.',
      'cta1'    => 'Apply for Personal Loan', 'cta1url' => '/services/personal-loan',
      'cta2'    => 'Open an Account',         'cta2url' => '/services/personal-account-opening',
      'trust'   => ['Quick Approval', 'Competitive Rates'],
      'imgSrc'  => '/assets/images/slides/slide-2.jpg',
      'imgAlt'  => 'Personal finance and banking services UAE',
    ],
    [
      'badge'   => 'Business Finance',
      'heading' => 'Fuel Your<br>Business Growth',
      'isH1'    => false,
      'sub'     => 'Company account opening, business loans, and credit solutions designed to help UAE businesses scale.',
      'cta1'    => 'Apply for Business Loan',  'cta1url' => '/services/business-loans',
      'cta2'    => 'Open Company Account',      'cta2url' => '/services/company-account-opening',
      'trust'   => ['Flexible Repayment', 'Dedicated Relationship Manager'],
      'imgSrc'  => '/assets/images/slides/slide-3.jpg',
      'imgAlt'  => 'Business finance and company loans UAE',
    ],
    [
      'badge'   => 'Home Finance',
      'heading' => 'Own Your Dream<br>Home in the UAE',
      'isH1'    => false,
      'sub'     => 'Competitive mortgage rates and home loan solutions for residents and expatriates across the UAE.',
      'cta1'    => 'Enquire About Mortgage', 'cta1url' => '/services/home-loan-mortgage',
      'cta2'    => 'Learn More',             'cta2url' => '/services/home-loan-mortgage',
      'trust'   => ['Low Down Payment Options', 'Up to 25 Years Tenure'],
      'imgSrc'  => '/assets/images/slides/slide-4.jpg',
      'imgAlt'  => 'Home loan and mortgage services UAE',
    ],
  ];
  ?>
  <section id="hero-slider" aria-label="Featured financial services">
    <div id="heroCarousel" class="carousel slide carousel-fade"
         data-bs-ride="carousel" data-bs-interval="5500">

      <!-- Indicators -->
      <div class="carousel-indicators">
        <?php foreach ($slides as $i => $s): ?>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>"
                class="<?= $i === 0 ? 'active' : '' ?>"
                aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
                aria-label="Slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
      </div>

      <!-- Slides -->
      <div class="carousel-inner">
        <?php foreach ($slides as $i => $s): ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
          <div class="hero-slide">
            <picture>
              <source srcset="<?= str_replace('.jpg', '.webp', $s['imgSrc']) ?>" type="image/webp">
              <img class="slide-bg"
                   src="<?= $s['imgSrc'] ?>"
                   alt="<?= htmlspecialchars($s['imgAlt']) ?>"
                   <?= $i === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"' ?>>
            </picture>
            <div class="container-xl h-100">
              <div class="row align-items-center h-100">
                <div class="col-lg-6">
                  <div class="slide-content">
                    <span class="slide-badge"><?= $s['badge'] ?></span>
                    <?php if ($s['isH1']): ?>
                    <h1 class="slide-heading"><?= $s['heading'] ?></h1>
                    <?php else: ?>
                    <h2 class="slide-heading"><?= $s['heading'] ?></h2>
                    <?php endif; ?>
                    <p class="slide-sub"><?= htmlspecialchars($s['sub']) ?></p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                      <a href="<?= $s['cta1url'] ?>" class="btn btn-cta-primary btn-lg"><?= $s['cta1'] ?></a>
                      <a href="<?= $s['cta2url'] ?>" class="btn btn-cta-outline btn-lg"><?= $s['cta2'] ?></a>
                    </div>
                    <div class="slide-trust d-flex flex-wrap gap-4">
                      <?php foreach ($s['trust'] as $t): ?>
                      <span><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($t) ?></span>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous slide</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next slide</span>
      </button>

    </div>
  </section>

  <!-- Quick Stats Bar -->
  <div class="stats-bar">
    <div class="container-xl">
      <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <span class="stat-number" data-count="10000">0</span><span class="stat-suffix">+</span>
            <p class="stat-label">Happy Clients</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <span class="stat-number" data-count="6">0</span>
            <p class="stat-label">Financial Services</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <span class="stat-number" data-count="15">0</span><span class="stat-suffix">+</span>
            <p class="stat-label">Years Experience</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-item">
            <span class="stat-number" data-count="98">0</span><span class="stat-suffix">%</span>
            <p class="stat-label">Approval Rate</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========== SERVICES SECTION ========== -->
  <section id="services" class="services-section py-5">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-eyebrow">What We Offer</span>
        <h2 class="section-title">Comprehensive Financial Services</h2>
        <p class="section-lead col-lg-7 mx-auto">
          From personal banking to business finance and home loans, Finoragroup delivers
          trusted financial solutions tailored for individuals and businesses across the UAE.
        </p>
      </div>
      <div class="row g-4">
        <?php foreach ($services as $s): ?>
        <div class="col-sm-6 col-lg-4">
          <article class="service-card h-100">
            <div class="service-card-icon">
              <i class="bi <?= $s['icon'] ?>"></i>
            </div>
            <h3 class="service-card-title"><?= htmlspecialchars($s['title']) ?></h3>
            <p class="service-card-desc"><?= htmlspecialchars($s['desc']) ?></p>
            <a href="/services/<?= $s['slug'] ?>" class="service-card-link"
               aria-label="Learn more about <?= htmlspecialchars($s['title']) ?>">
              Learn More <i class="bi bi-arrow-right"></i>
            </a>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ========== WHY CHOOSE US ========== -->
  <section class="why-us-section py-5 bg-light-custom">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-eyebrow">Why Finoragroup</span>
        <h2 class="section-title">Your Trusted Financial Partner in UAE</h2>
      </div>
      <div class="row g-4">
        <?php
        $whyUs = [
          ['icon' => 'bi-shield-check', 'title' => 'Licensed & Regulated',    'desc' => 'Fully licensed financial services provider operating under UAE regulatory standards.'],
          ['icon' => 'bi-lightning-charge', 'title' => 'Fast Approvals',      'desc' => 'Our streamlined process ensures quick turnaround — most applications decided within 24–48 hours.'],
          ['icon' => 'bi-people',        'title' => 'Expert Advisors',         'desc' => 'Dedicated financial advisors who understand your unique needs and match you with the best options.'],
          ['icon' => 'bi-graph-up-arrow','title' => 'Best Market Rates',      'desc' => 'We compare rates across UAE\'s leading banks to ensure you get the most competitive deal.'],
          ['icon' => 'bi-headset',       'title' => '24/7 Support',           'desc' => 'Our support team is available around the clock to answer your questions and guide you.'],
          ['icon' => 'bi-lock',          'title' => 'Data Privacy',           'desc' => 'Your personal and financial information is protected with bank-grade security and encryption.'],
        ];
        foreach ($whyUs as $item): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi <?= $item['icon'] ?>"></i></div>
            <h3 class="why-title"><?= $item['title'] ?></h3>
            <p class="why-desc"><?= $item['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ========== BLOG PREVIEW ========== -->
  <?php if (!empty($blogPosts)): ?>
  <section id="blog-preview" class="py-5">
    <div class="container-xl">
      <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
        <div>
          <span class="section-eyebrow">Financial Insights</span>
          <h2 class="section-title mb-0">Latest from Our Blog</h2>
        </div>
        <a href="/blog" class="btn btn-outline-primary">View All Articles <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="row g-4">
        <?php foreach ($blogPosts as $post): ?>
        <div class="col-md-6 col-lg-4">
          <article class="blog-card h-100">
            <a href="/blog/<?= $post['slug'] ?>" class="blog-card-img-link" tabindex="-1" aria-hidden="true">
              <img src="<?= getBlogImgSrc($post['slug']) ?>"
                   alt="<?= htmlspecialchars($post['imgAlt']) ?>"
                   loading="lazy" width="400" height="267"
                   onerror="this.onerror=null;this.src='/assets/images/blog/placeholder.svg'">
            </a>
            <div class="blog-card-body">
              <span class="blog-category"><?= htmlspecialchars($post['category']) ?></span>
              <h3 class="blog-card-title">
                <a href="/blog/<?= $post['slug'] ?>"><?= htmlspecialchars($post['title']) ?></a>
              </h3>
              <p class="blog-card-excerpt"><?= htmlspecialchars($post['excerpt']) ?></p>
              <div class="blog-card-meta">
                <time datetime="<?= $post['date'] ?>"><?= date('d M Y', strtotime($post['date'])) ?></time>
                <span>&middot;</span>
                <span><?= $post['readTime'] ?> min read</span>
              </div>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ========== CTA BANNER ========== -->
  <section class="cta-banner py-5">
    <div class="container-xl text-center">
      <h2 class="cta-title">Ready to Take Control of Your Finances?</h2>
      <p class="cta-sub">Speak with a Finoragroup advisor today — free consultation, no obligation.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="/contact" class="btn btn-cta-primary btn-lg">Get Free Consultation</a>
        <a href="tel:<?= SITE_PHONE ?>" class="btn btn-cta-outline btn-lg">
          <i class="bi bi-telephone-fill"></i> Call Us Now
        </a>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
