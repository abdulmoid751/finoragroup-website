# Services Section Specification — Finoragroup

## Locations
- **Home page services section:** `index.php` — overview cards only
- **Services index:** `services/index.php` (optional listing page)
- **Individual service pages:** `services/[slug].php` — full detail

---

## Part A — Home Page Services Section

### Section Anatomy

```
<section#services>
  ├── Section Header (centered)
  │   ├── Eyebrow: "What We Offer"
  │   ├── H2: "Comprehensive Financial Services"
  │   └── Lead paragraph
  └── 3×2 Card Grid (6 service cards)
      └── Each Card:
          ├── Icon
          ├── Service Name (H3)
          ├── Short description (2 lines)
          └── "Learn More →" link
```

---

### Section Header HTML

```html
<section id="services" class="services-section py-5">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow">What We Offer</span>
      <h2 class="section-title">Comprehensive Financial Services</h2>
      <p class="section-lead col-lg-7 mx-auto">
        From personal banking to business finance and home loans,
        Finoragroup delivers trusted financial solutions tailored
        for individuals and businesses across the UAE.
      </p>
    </div>
    <!-- Service cards grid -->
  </div>
</section>
```

```css
.section-eyebrow {
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--accent);
  display: block;
  margin-bottom: 12px;
}
.section-title {
  font-size: clamp(1.6rem, 3vw, 2.25rem);
  font-weight: 700;
  color: var(--primary);
  margin-bottom: 16px;
}
.section-lead {
  font-size: 1.05rem;
  color: var(--text-muted);
  line-height: 1.7;
}
```

---

### Service Card Data (PHP Array)

```php
<?php
$services = [
  [
    'slug'  => 'credit-cards',
    'icon'  => 'bi-credit-card-2-front',
    'title' => 'Credit Cards',
    'desc'  => 'Compare and apply for UAE credit cards with the best rewards, cashback, and low-interest rates.',
    'color' => '#1565C0',
  ],
  [
    'slug'  => 'personal-account-opening',
    'icon'  => 'bi-person-vcard',
    'title' => 'Personal Account Opening',
    'desc'  => 'Open a personal bank account in the UAE quickly with full assistance from our expert team.',
    'color' => '#0A2558',
  ],
  [
    'slug'  => 'personal-loan',
    'icon'  => 'bi-cash-coin',
    'title' => 'Personal Loan',
    'desc'  => 'Get personal loans with competitive interest rates, flexible tenures, and fast disbursement.',
    'color' => '#1976D2',
  ],
  [
    'slug'  => 'company-account-opening',
    'icon'  => 'bi-building',
    'title' => 'Company Account Opening',
    'desc'  => 'Hassle-free corporate bank account setup for mainland, free zone, and offshore companies in the UAE.',
    'color' => '#0D47A1',
  ],
  [
    'slug'  => 'business-loans',
    'icon'  => 'bi-briefcase',
    'title' => 'Business Loans',
    'desc'  => 'Access working capital, expansion finance, and SME business loans tailored for UAE businesses.',
    'color' => '#1565C0',
  ],
  [
    'slug'  => 'home-loan-mortgage',
    'icon'  => 'bi-house-door',
    'title' => 'Home Loan & Mortgage',
    'desc'  => 'Competitive home loan and mortgage solutions for residents and expats looking to buy property in the UAE.',
    'color' => '#0A2558',
  ],
];
?>
```

---

### Service Card HTML (loop)

```html
<div class="row g-4">
  <?php foreach ($services as $s): ?>
  <div class="col-sm-6 col-lg-4">
    <article class="service-card h-100">
      <div class="service-card-icon" style="--icon-color: <?= $s['color'] ?>">
        <i class="bi <?= $s['icon'] ?>"></i>
      </div>
      <h3 class="service-card-title"><?= htmlspecialchars($s['title']) ?></h3>
      <p class="service-card-desc"><?= htmlspecialchars($s['desc']) ?></p>
      <a href="/services/<?= $s['slug'] ?>" class="service-card-link" aria-label="Learn more about <?= htmlspecialchars($s['title']) ?>">
        Learn More <i class="bi bi-arrow-right"></i>
      </a>
    </article>
  </div>
  <?php endforeach; ?>
</div>
```

---

### Service Card CSS

```css
.service-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 2rem 1.75rem;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  flex-direction: column;
  position: relative;
  overflow: hidden;
}

.service-card::before {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 3px;
  background: var(--icon-color, var(--accent));
  transform: scaleX(0);
  transition: transform 0.3s ease;
  transform-origin: left;
}

.service-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-hover);
}

.service-card:hover::before {
  transform: scaleX(1);
}

.service-card-icon {
  width: 64px;
  height: 64px;
  border-radius: 16px;
  background: color-mix(in srgb, var(--icon-color, var(--accent)) 12%, transparent);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.25rem;
}

.service-card-icon i {
  font-size: 28px;
  color: var(--icon-color, var(--accent));
}

.service-card-title {
  font-size: 1.15rem;
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 0.75rem;
}

.service-card-desc {
  font-size: 0.92rem;
  color: var(--text-muted);
  line-height: 1.65;
  flex-grow: 1;
  margin-bottom: 1.25rem;
}

.service-card-link {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--accent);
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: gap 0.2s;
}

.service-card-link:hover {
  gap: 10px;
  color: var(--primary);
}
```

---

## Part B — Individual Service Page

### File: `finorasite/services/[slug].php`
Example: `services/personal-loan.php`

### Page Structure

```
<header /> (included)
<main id="main-content">
  ├── Breadcrumb
  ├── Service Hero (full-width, not a slider)
  ├── Service Details (2-col: content + sidebar)
  │   ├── Left: Features list, how it works, requirements
  │   └── Right: Enquiry/Apply form + trust badges
  ├── Why Choose Finoragroup (3 icons)
  ├── FAQ Accordion (schema-marked up)
  ├── Related Services Cards (3 cards)
  └── CTA Banner
</main>
<footer /> (included)
```

---

### Breadcrumb

```html
<nav aria-label="breadcrumb" class="breadcrumb-wrap">
  <div class="container">
    <ol class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
        <a itemprop="item" href="/"><span itemprop="name">Home</span></a>
        <meta itemprop="position" content="1">
      </li>
      <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
        <a itemprop="item" href="/services"><span itemprop="name">Services</span></a>
        <meta itemprop="position" content="2">
      </li>
      <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
        <span itemprop="name">Personal Loan</span>
        <meta itemprop="position" content="3">
      </li>
    </ol>
  </div>
</nav>
```

---

### Service Hero (per page)

- Background: gradient `--primary` to `--accent`, or a service-specific background image
- Height: 320px desktop / 240px mobile
- Left: H1, subheading, CTA button
- Right: Illustrative image or icon (hidden on mobile)
- H1 example: "Personal Loan in UAE — Fast Approval, Competitive Rates"

---

### Features Section (left column)

```html
<section class="service-features">
  <h2>Why Choose Our Personal Loan?</h2>
  <ul class="feature-list">
    <li><i class="bi bi-check-circle-fill"></i> Loan amount up to AED 500,000</li>
    <li><i class="bi bi-check-circle-fill"></i> Tenure up to 48 months</li>
    <li><i class="bi bi-check-circle-fill"></i> Approval within 24–48 hours</li>
    <li><i class="bi bi-check-circle-fill"></i> Minimal documentation</li>
    <li><i class="bi bi-check-circle-fill"></i> Available for UAE nationals & expats</li>
  </ul>
</section>
```

```css
.feature-list { list-style: none; padding: 0; }
.feature-list li {
  display: flex; align-items: flex-start;
  gap: 10px; padding: 10px 0;
  border-bottom: 1px solid var(--border);
  font-size: 0.95rem; color: var(--text);
}
.feature-list li i { color: var(--success); font-size: 18px; flex-shrink: 0; }
```

---

### Enquiry Form (right sidebar)

```html
<aside class="service-sidebar">
  <div class="enquiry-form-card">
    <h3>Get a Free Consultation</h3>
    <p class="text-muted small">Fill in your details and our advisor will contact you within 24 hours.</p>
    <form method="post" action="/process-enquiry.php">
      <input type="hidden" name="service" value="personal-loan">
      <div class="mb-3">
        <label for="name">Full Name *</label>
        <input type="text" id="name" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="phone">Phone / WhatsApp *</label>
        <input type="tel" id="phone" name="phone" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control">
      </div>
      <div class="mb-3">
        <label for="amount">Loan Amount Required (AED)</label>
        <input type="number" id="amount" name="amount" class="form-control" min="5000">
      </div>
      <button type="submit" class="btn btn-primary-custom w-100">
        Request Callback
      </button>
      <p class="text-muted text-center mt-2 small">
        <i class="bi bi-shield-lock"></i> Your data is safe with us
      </p>
    </form>
  </div>
</aside>
```

- PHP handler: `process-enquiry.php` — validates inputs, sends email via `mail()` or PHPMailer
- CSRF token: hidden field with session-based token

---

### FAQ Accordion (Schema Markup)

```html
<section class="service-faq py-5">
  <div class="container">
    <h2>Frequently Asked Questions</h2>
    <div class="accordion" id="faqAccordion"
         itemscope itemtype="https://schema.org/FAQPage">
      <div class="accordion-item" itemprop="mainEntity" itemscope itemtype="https://schema.org/Question">
        <h3 class="accordion-header">
          <button class="accordion-button" type="button"
                  data-bs-toggle="collapse" data-bs-target="#faq1">
            <span itemprop="name">What is the minimum salary for a personal loan in UAE?</span>
          </button>
        </h3>
        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body" itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
            <p itemprop="text">
              Most UAE banks require a minimum monthly salary of AED 3,000–5,000 for personal loan eligibility.
              Requirements vary by bank. Finoragroup's advisors will match you with lenders that suit your income.
            </p>
          </div>
        </div>
      </div>
      <!-- Additional FAQ items -->
    </div>
  </div>
</section>
```

---

### JSON-LD for Service Pages

```php
<?php
$serviceSchema = [
  "@context" => "https://schema.org",
  "@type" => "FinancialProduct",
  "name" => "Personal Loan UAE",
  "description" => "Personal loans in the UAE with competitive rates and fast approval by Finoragroup.",
  "provider" => [
    "@type" => "Organization",
    "name" => "Finoragroup",
    "url" => "https://finoragroup.ae"
  ],
  "areaServed" => "AE",
  "url" => "https://finoragroup.ae/services/personal-loan"
];
echo '<script type="application/ld+json">' . json_encode($serviceSchema, JSON_UNESCAPED_SLASHES) . '</script>';
?>
```

---

## SEO / Accessibility Checklist (per service page)
- [ ] Unique H1 with primary keyword + "UAE"
- [ ] Meta title: `Personal Loan UAE | Fast Approval | Finoragroup`
- [ ] Meta description with keyword + CTA phrase
- [ ] Canonical URL set
- [ ] Breadcrumb with BreadcrumbList schema
- [ ] FAQPage schema on FAQ accordion
- [ ] FinancialProduct schema in JSON-LD
- [ ] Service images: WebP with alt text, lazy loaded
- [ ] Enquiry form accessible and CSRF protected
- [ ] Internal links to related services
