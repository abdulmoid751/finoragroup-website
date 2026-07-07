<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/meta.php';
$services = getServices();

// Defaults if page doesn't set them
$pageTitle       = $pageTitle       ?? 'Finoragroup Commercial Brokers — Trusted Financial Services in UAE';
$metaDescription = $metaDescription ?? 'Finoragroup provides expert financial services in the UAE — credit cards, personal & business loans, account opening, and home mortgages.';
$canonicalUrl    = $canonicalUrl    ?? SITE_URL . $_SERVER['REQUEST_URI'];
$ogImage         = $ogImage         ?? '';
$bodyClass       = $bodyClass       ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php renderMeta($pageTitle, $metaDescription, $canonicalUrl, $ogImage); ?>
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">

<a class="visually-hidden-focusable" href="#main-content">Skip to main content</a>

<header id="site-header">

  <!-- Top Bar -->
  <div class="top-bar d-none d-lg-block">
    <div class="container-xl">
      <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-4">
          <a href="tel:<?= SITE_PHONE ?>" class="top-bar-link">
            <i class="bi bi-telephone-fill"></i> <?= SITE_PHONE ?>
          </a>
          <a href="mailto:<?= SITE_EMAIL ?>" class="top-bar-link">
            <i class="bi bi-envelope-fill"></i> <?= SITE_EMAIL ?>
          </a>
        </div>
        <div class="d-flex align-items-center gap-3">
          <span class="top-bar-lang">
            <a href="#" class="active" aria-label="English language">EN</a> |
            <a href="#" aria-label="Arabic language">عر</a>
          </span>
          <div class="d-flex gap-2">
            <a href="#" class="top-bar-social" aria-label="Finoragroup on LinkedIn" target="_blank" rel="noopener noreferrer"><i class="bi bi-linkedin"></i></a>
            <a href="#" class="top-bar-social" aria-label="Finoragroup on Facebook" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook"></i></a>
            <a href="#" class="top-bar-social" aria-label="Finoragroup on Instagram" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram"></i></a>
            <a href="#" class="top-bar-social" aria-label="Finoragroup on X" target="_blank" rel="noopener noreferrer"><i class="bi bi-twitter-x"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div><!-- /top-bar -->

  <!-- Main Navbar -->
  <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Primary navigation">
    <div class="container-xl">

      <!-- Logo -->
      <a class="navbar-brand" href="/">
        <img src="/assets/images/logo.svg"
             class="logo-dark"
             alt="Finoragroup Commercial Brokers — Financial Services UAE"
             width="180" height="45" loading="eager">
        <img src="/assets/images/logo-white.svg"
             class="logo-light"
             alt="Finoragroup Commercial Brokers — Financial Services UAE"
             width="180" height="45" loading="eager">
      </a>

      <!-- Mobile toggler -->
      <button class="navbar-toggler" type="button"
              data-bs-toggle="offcanvas" data-bs-target="#mobileNav"
              aria-controls="mobileNav" aria-expanded="false"
              aria-label="Open navigation menu">
        <i class="bi bi-list fs-2"></i>
      </button>

      <!-- Desktop menu -->
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto align-items-center gap-1">
          <li class="nav-item">
            <a class="nav-link <?= ($_SERVER['REQUEST_URI'] === '/') ? 'active' : '' ?>" href="/">Home</a>
          </li>
          <li class="nav-item dropdown has-mega-menu">
            <a class="nav-link dropdown-toggle" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">Services</a>
            <div class="dropdown-menu mega-menu">
              <div class="row g-0">
                <?php foreach ($services as $s): ?>
                <div class="col-6">
                  <a class="mega-menu-item" href="/services/<?= $s['slug'] ?>">
                    <i class="bi <?= $s['icon'] ?>"></i>
                    <span><?= htmlspecialchars($s['title']) ?></span>
                  </a>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/about') === 0) ? 'active' : '' ?>" href="/about">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/blog') === 0) ? 'active' : '' ?>" href="/blog">Blog</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/contact') === 0) ? 'active' : '' ?>" href="/contact">Contact</a>
          </li>
          <li class="nav-item ms-2">
            <a href="/contact" class="btn btn-cta">Get Started</a>
          </li>
        </ul>
      </div><!-- /desktop menu -->

    </div>
  </nav><!-- /navbar -->

  <!-- Mobile Offcanvas -->
  <div class="offcanvas offcanvas-end" id="mobileNav" tabindex="-1"
       aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header">
      <img src="/assets/images/logo.svg" alt="Finoragroup Commercial Brokers" height="40">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
              aria-label="Close navigation"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="nav flex-column mobile-nav">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item">
          <button class="nav-link mobile-accordion-toggle w-100 text-start"
                  data-bs-toggle="collapse" data-bs-target="#mobileServices">
            Services <i class="bi bi-chevron-down float-end"></i>
          </button>
          <div class="collapse" id="mobileServices">
            <ul class="nav flex-column ms-3 mobile-sub-nav">
              <?php foreach ($services as $s): ?>
              <li class="nav-item">
                <a class="nav-link" href="/services/<?= $s['slug'] ?>">
                  <i class="bi <?= $s['icon'] ?> me-2"></i><?= htmlspecialchars($s['title']) ?>
                </a>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </li>
        <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
      </ul>
      <div class="mt-4 d-grid gap-2">
        <a href="/contact" class="btn btn-cta">Get Started</a>
      </div>
      <div class="mt-4 pt-3 border-top">
        <p class="mb-2 small"><i class="bi bi-telephone-fill me-2 text-accent"></i><a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a></p>
        <p class="mb-3 small"><i class="bi bi-envelope-fill me-2 text-accent"></i><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
        <div class="d-flex gap-3">
          <a href="#" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="bi bi-linkedin fs-5 text-primary"></i></a>
          <a href="#" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook fs-5 text-primary"></i></a>
          <a href="#" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram fs-5 text-primary"></i></a>
        </div>
      </div>
    </div>
  </div><!-- /offcanvas -->

</header><!-- /site-header -->
