<?php
session_start();
require_once 'includes/functions.php';

$pageTitle       = 'About Finoragroup — Trusted Financial Services in UAE';
$metaDescription = 'Learn about Finoragroup — UAE\'s trusted financial services partner providing loans, banking, credit cards, and mortgage solutions to thousands of clients.';
$canonicalUrl    = SITE_URL . '/about';

include 'includes/header.php';
?>
<main id="main-content">

  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">About Us</li>
    </ol>
  </div></div>

  <!-- Hero -->
  <section class="service-hero">
    <div class="container-xl">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1>About Finoragroup<br><span style="color:rgba(255,255,255,0.75);font-size:0.75em;font-weight:400">UAE's Trusted Financial Services Partner</span></h1>
          <p style="color:rgba(255,255,255,0.85);font-size:1.05rem;max-width:560px">
            Finoragroup was founded with a single mission: to make financial services in the UAE accessible, transparent, and stress-free for every individual and business.
          </p>
        </div>
        <div class="col-lg-4 offset-lg-1 d-none d-lg-flex justify-content-center">
          <i class="bi bi-shield-check" style="font-size:120px;color:rgba(255,255,255,0.2)"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="py-5">
    <div class="container-xl">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6">
          <span class="section-eyebrow">Who We Are..</span>
          <h2 class="section-title">A Decade of Financial Expertise in the UAE</h2>
          <p style="color:var(--text-muted);line-height:1.8">
            Finoragroup is a UAE-licensed financial advisory and services firm with over 15 years of experience helping individuals and businesses navigate the UAE's banking and finance landscape.
          </p>
          <p style="color:var(--text-muted);line-height:1.8">
            From first-time account openers to seasoned business owners seeking growth capital, our team of dedicated advisors provides personalised guidance backed by strong relationships with the UAE's leading banks and lenders.
          </p>
          <div class="d-flex flex-wrap gap-4 mt-4">
            <?php
            $nums = [['10,000+','Satisfied Clients'],['15+','Years Experience'],['6','Core Services'],['50+','Banking Partners']];
            foreach ($nums as $n):
            ?>
            <div>
              <p style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:700;color:var(--primary);margin:0"><?= $n[0] ?></p>
              <p style="font-size:13px;color:var(--text-muted);margin:0"><?= $n[1] ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="row g-3">
            <?php
            $values = [
              ['icon'=>'bi-eye','title'=>'Our Vision','desc'=>'To be the UAE\'s most trusted one-stop financial services partner for individuals and businesses alike.'],
              ['icon'=>'bi-bullseye','title'=>'Our Mission','desc'=>'To simplify access to financial products by connecting clients with the best solutions through expert guidance and banking relationships.'],
              ['icon'=>'bi-heart','title'=>'Our Values','desc'=>'Transparency, integrity, client-first service, and a commitment to delivering measurable financial benefit to every client.'],
              ['icon'=>'bi-people','title'=>'Our Team','desc'=>'A multilingual team of certified financial advisors and banking professionals with decades of combined UAE market experience.'],
            ];
            foreach ($values as $v):
            ?>
            <div class="col-6">
              <div class="p-3 h-100" style="background:var(--light-bg);border-radius:10px">
                <i class="bi <?= $v['icon'] ?>" style="font-size:28px;color:var(--accent)"></i>
                <h3 style="font-size:0.95rem;font-weight:600;color:var(--primary);margin:10px 0 6px"><?= $v['title'] ?></h3>
                <p style="font-size:0.85rem;color:var(--text-muted);margin:0;line-height:1.6"><?= $v['desc'] ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="py-5 bg-light-custom">
    <div class="container-xl">
      <div class="text-center mb-5">
        <span class="section-eyebrow">Why Finoragroup</span>
        <h2 class="section-title">What Sets Us Apart</h2>
      </div>
      <div class="row g-4">
        <?php
        $reasons = [
          ['icon'=>'bi-patch-check','title'=>'UAE Licensed','desc'=>'Fully regulated and licensed to operate as a financial services intermediary in the United Arab Emirates.'],
          ['icon'=>'bi-bank','title'=>'50+ Bank Relationships','desc'=>'Direct relationships with UAE\'s major banks, Islamic banks, and international lenders mean better deals for you.'],
          ['icon'=>'bi-lightning','title'=>'Fast-Track Processing','desc'=>'Our bank contacts and inside knowledge of each institution\'s requirements dramatically speed up approvals.'],
          ['icon'=>'bi-translate','title'=>'Multilingual Support','desc'=>'Our advisors speak English, Arabic, Urdu, Hindi, and other languages to serve the diverse UAE community.'],
          ['icon'=>'bi-currency-dollar','title'=>'No Hidden Fees','desc'=>'We are fully transparent about our fees upfront. No surprises, no hidden charges at any stage.'],
          ['icon'=>'bi-headset','title'=>'Post-Approval Support','desc'=>'Our relationship doesn\'t end at approval. We support you through setup, onboarding, and beyond.'],
        ];
        foreach ($reasons as $r):
        ?>
        <div class="col-sm-6 col-lg-4">
          <div class="why-card">
            <div class="why-icon"><i class="bi <?= $r['icon'] ?>"></i></div>
            <h3 class="why-title"><?= $r['title'] ?></h3>
            <p class="why-desc"><?= $r['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-banner py-5">
    <div class="container-xl text-center">
      <h2 class="cta-title">Ready to Get Started?</h2>
      <p class="cta-sub">Talk to a Finoragroup advisor today — free consultation, no obligation.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="/contact" class="btn btn-cta-primary btn-lg">Contact Us Today</a>
        <a href="/services/personal-loan" class="btn btn-cta-outline btn-lg">Explore Services</a>
      </div>
    </div>
  </section>

</main>
<?php include 'includes/footer.php'; ?>
