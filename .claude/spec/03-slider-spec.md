# Hero / Main Slider Specification — Finoragroup

## Location: `index.php` (Home Page Only)
Inserted directly after `<?php include 'includes/header.php'; ?>`, before `<main>`.

---

## Purpose
Full-width hero carousel that immediately communicates Finoragroup's core value proposition. Designed for maximum visual impact, fast loading, and SEO-friendly markup.

---

## Structure Overview

```
<section#hero-slider>
  └── Bootstrap Carousel
      ├── Slide 1: Primary brand / company intro
      ├── Slide 2: Personal Finance (loans, accounts)
      ├── Slide 3: Business Finance (business loans, company accounts)
      └── Slide 4: Home Loan & Mortgage
      └── Controls: prev/next arrows + dot indicators
```

---

## 1. Slider Container

```html
<section id="hero-slider" aria-label="Featured financial services">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
    <!-- Indicators -->
    <!-- Slides -->
    <!-- Controls -->
  </div>
</section>
```

- `carousel-fade` for crossfade transition (more premium feel than slide)
- `data-bs-interval="5000"` — 5 seconds per slide
- Auto-pauses on hover (Bootstrap default)
- Keyboard accessible (Bootstrap default — arrow keys)

---

## 2. Slide Height & Responsive Sizing

| Breakpoint | Min Height |
|------------|-----------|
| xs (< 576px) | 420px |
| sm (≥ 576px) | 520px |
| md (≥ 768px) | 600px |
| lg (≥ 992px) | 680px |
| xl (≥ 1200px) | 720px |
| xxl (≥ 1400px) | 760px |

```css
.hero-slide {
  min-height: 420px;
  height: calc(100vh - 100px);
  max-height: 760px;
  position: relative;
  display: flex;
  align-items: center;
  overflow: hidden;
}
```

---

## 3. Background Treatment per Slide

Each slide uses a high-quality background image with a dark overlay gradient for text legibility:

```css
.hero-slide::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(
    105deg,
    rgba(10, 37, 88, 0.85) 0%,
    rgba(10, 37, 88, 0.55) 55%,
    rgba(10, 37, 88, 0.20) 100%
  );
  z-index: 1;
}
.hero-slide .slide-bg {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  z-index: 0;
}
.hero-slide .slide-content {
  position: relative;
  z-index: 2;
  color: #fff;
}
```

---

## 4. Slide Content Layout

Each slide has a left-aligned content block (text on left, optional graphic/illustration on right on desktop):

```
┌──────────────────────────────────────────────────────┐
│  [Background Image with dark overlay]                │
│                                                      │
│  ┌─────────────────────┐   ┌───────────────────┐    │
│  │ Badge pill           │   │  Illustration /   │    │
│  │ H1 or H2 heading     │   │  Phone mockup /   │    │
│  │ Subheading paragraph │   │  Icon graphic     │    │
│  │ [CTA Button 1]       │   │                   │    │
│  │ [CTA Button 2]       │   │                   │    │
│  │ ✓ Trust point 1      │   │                   │    │
│  │ ✓ Trust point 2      │   │                   │    │
│  └─────────────────────┘   └───────────────────┘    │
└──────────────────────────────────────────────────────┘
```

- On mobile (< lg): right column hidden, content centered
- Content column: Bootstrap `col-lg-6`
- Illustration column: `col-lg-5 offset-lg-1 d-none d-lg-flex`

---

## 5. Individual Slides

### Slide 1 — Brand / Overview
- **Badge pill:** "UAE's Trusted Financial Partner"
- **H1 (only on slide 1):** "Empowering Your Financial Future"
- **Sub:** "Access credit cards, loans, and banking services tailored for individuals and businesses across the UAE."
- **CTA Primary:** "Explore Services" → `/services/` (or anchor `#services`)
- **CTA Secondary:** "Contact Us" → `/contact`
- **Trust points:** "✓ Licensed in UAE" | "✓ 10,000+ Happy Clients"
- **Background image:** Modern Dubai skyline / financial district
- `alt="Finoragroup — Financial Services UAE"`

### Slide 2 — Personal Finance
- **Badge pill:** "Personal Finance"
- **H2:** "Banking & Loans Made Simple"
- **Sub:** "Open your personal account, get a credit card, or apply for a personal loan — fast, easy, and hassle-free."
- **CTA Primary:** "Apply for Personal Loan" → `/services/personal-loan`
- **CTA Secondary:** "Open an Account" → `/services/personal-account-opening`
- **Trust points:** "✓ Quick Approval" | "✓ Competitive Rates"
- **Background image:** Professional individual with phone/card

### Slide 3 — Business Finance
- **Badge pill:** "Business Finance"
- **H2:** "Fuel Your Business Growth"
- **Sub:** "Company account opening, business loans, and credit solutions designed to help UAE businesses scale."
- **CTA Primary:** "Apply for Business Loan" → `/services/business-loans`
- **CTA Secondary:** "Open Company Account" → `/services/company-account-opening`
- **Trust points:** "✓ Flexible Repayment" | "✓ Dedicated Relationship Manager"
- **Background image:** Business team / office environment

### Slide 4 — Home Loan & Mortgage
- **Badge pill:** "Home Finance"
- **H2:** "Own Your Dream Home in the UAE"
- **Sub:** "Competitive mortgage rates and home loan solutions for residents and expatriates across the UAE."
- **CTA Primary:** "Enquire About Mortgage" → `/services/home-loan-mortgage`
- **CTA Secondary:** "Calculate Repayments" → `/services/home-loan-mortgage#calculator`
- **Trust points:** "✓ Low Down Payment Options" | "✓ Up to 25 Years Tenure"
- **Background image:** Modern luxury home / apartment in UAE

---

## 6. Slide HTML Template

```html
<div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
  <div class="hero-slide">
    <picture>
      <source srcset="/assets/images/slides/slide-<?= $i+1 ?>.webp" type="image/webp">
      <img class="slide-bg" src="/assets/images/slides/slide-<?= $i+1 ?>.jpg"
           alt="<?= htmlspecialchars($slide['imgAlt']) ?>"
           <?= $i === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"' ?>>
    </picture>
    <div class="container h-100">
      <div class="row align-items-center h-100">
        <div class="col-lg-6">
          <div class="slide-content" data-bs-animate="fade-up">
            <span class="badge-pill mb-3"><?= $slide['badge'] ?></span>
            <<?= $i === 0 ? 'h1' : 'h2' ?> class="display-4 fw-bold mb-3">
              <?= $slide['heading'] ?>
            </<?= $i === 0 ? 'h1' : 'h2' ?>>
            <p class="lead mb-4"><?= $slide['sub'] ?></p>
            <div class="d-flex flex-wrap gap-3 mb-4">
              <a href="<?= $slide['cta1url'] ?>" class="btn btn-primary-custom btn-lg">
                <?= $slide['cta1'] ?>
              </a>
              <a href="<?= $slide['cta2url'] ?>" class="btn btn-outline-light btn-lg">
                <?= $slide['cta2'] ?>
              </a>
            </div>
            <div class="trust-checks d-flex gap-4 flex-wrap">
              <?php foreach ($slide['trust'] as $point): ?>
              <span><i class="bi bi-check-circle-fill text-success"></i> <?= $point ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
```

---

## 7. Dot Indicators

```html
<div class="carousel-indicators">
  <?php for ($i = 0; $i < count($slides); $i++): ?>
  <button type="button" data-bs-target="#heroCarousel"
          data-bs-slide-to="<?= $i ?>"
          class="<?= $i === 0 ? 'active' : '' ?>"
          aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
          aria-label="Slide <?= $i + 1 ?>">
  </button>
  <?php endfor; ?>
</div>
```

Style:
```css
.carousel-indicators [data-bs-target] {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: rgba(255,255,255,0.5);
  border: 0;
  transition: all 0.3s;
}
.carousel-indicators .active {
  width: 28px;
  border-radius: 5px;
  background: #fff;
}
```

---

## 8. Prev / Next Controls

```html
<button class="carousel-control-prev" type="button"
        data-bs-target="#heroCarousel" data-bs-slide="prev">
  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Previous slide</span>
</button>
<button class="carousel-control-next" type="button"
        data-bs-target="#heroCarousel" data-bs-slide="next">
  <span class="carousel-control-next-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Next slide</span>
</button>
```

Custom size: 48px × 48px circular buttons, background `rgba(255,255,255,0.15)`, hover `rgba(255,255,255,0.30)`.

---

## 9. Animation

On slide change, content animates in with a subtle fade + slide-up:

```js
// main.js
document.getElementById('heroCarousel').addEventListener('slide.bs.carousel', function () {
  const active = this.querySelector('.carousel-item.active .slide-content');
  if (active) {
    active.classList.remove('animate-in');
  }
});

document.getElementById('heroCarousel').addEventListener('slid.bs.carousel', function () {
  const next = this.querySelector('.carousel-item.active .slide-content');
  if (next) {
    next.classList.add('animate-in');
  }
});
```

```css
.slide-content {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}
.slide-content.animate-in,
.carousel-item.active .slide-content {
  opacity: 1;
  transform: translateY(0);
}
```

---

## 10. Quick Stats Bar (below slider)

A full-width strip immediately below the carousel, on a white/light background:

```
┌──────────┬──────────┬──────────┬──────────┐
│ 10,000+  │  6       │  15+     │ 98%      │
│ Clients  │ Services │ Yrs Exp  │ Approval │
└──────────┴──────────┴──────────┴──────────┘
```

- 4 columns on md+, 2×2 on sm, 1 on xs
- Background white, border-bottom `1px solid --border`
- Numbers: 36px Poppins Bold, color `--primary`
- Labels: 14px, `--text-muted`
- Animated count-up via Intersection Observer + JS

---

## 11. SEO / Accessibility Checklist
- [ ] Slide 1 uses `<h1>`, all other slides use `<h2>`
- [ ] First slide image: `loading="eager" fetchpriority="high"` (LCP optimization)
- [ ] Subsequent slide images: `loading="lazy"`
- [ ] All images have descriptive `alt` text with keywords
- [ ] `<picture>` + WebP with JPEG fallback
- [ ] CTA links are real `<a>` tags (not JS-only buttons) — crawlable
- [ ] `aria-label` on section
- [ ] Carousel indicators have `aria-label="Slide N"`
- [ ] Auto-play pauses on hover and focus (Bootstrap default)
- [ ] Reduced-motion: `@media (prefers-reduced-motion: reduce)` disables fade animation
