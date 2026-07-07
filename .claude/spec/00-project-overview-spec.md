# Finoragroup Website — Project Overview Specification

## Company
- **Name:** Finoragroup
- **Domain:** finoragroup.ae
- **Industry:** Financial Services (UAE)
- **Logo:** Blue bars/building with upward arrow — placed in `/finorasite/assets/images/logo.png`

## Services Offered
1. Credit Cards
2. Personal Account Opening
3. Personal Loan
4. Company Account Opening
5. Business Loans
6. Home Loan & Mortgage

---

## Technology Stack

| Layer         | Choice                              |
|---------------|-------------------------------------|
| Language      | Plain PHP 8.2+                      |
| CSS Framework | Bootstrap 5.3 (CDN + local copy)    |
| Icons         | Bootstrap Icons 1.11 + custom SVGs  |
| Fonts         | Google Fonts — Inter (body), Poppins (headings) |
| JS            | Vanilla JS + Bootstrap Bundle JS    |
| Analytics     | Google Analytics 4 snippet          |

No framework (no Laravel, Symfony, etc.) — pure PHP includes/templates.

---

## Directory Structure

```
finorasite/
├── index.php                  # Home page
├── services/
│   ├── credit-cards.php
│   ├── personal-account.php
│   ├── personal-loan.php
│   ├── company-account.php
│   ├── business-loans.php
│   └── home-loan-mortgage.php
├── blog/
│   ├── index.php              # Blog listing
│   └── [slug].php             # Blog detail (URL rewrite via .htaccess)
├── contact.php
├── about.php
├── privacy-policy.php
├── sitemap.xml                # Static or PHP-generated
├── robots.txt
├── .htaccess                  # URL rewriting + security headers
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── nav.php
│   ├── meta.php               # Dynamic meta tags helper
│   └── functions.php
└── assets/
    ├── css/
    │   ├── bootstrap.min.css  # Bootstrap 5.3 local copy
    │   └── style.css          # Custom site styles
    ├── js/
    │   ├── bootstrap.bundle.min.js
    │   └── main.js
    ├── images/
    │   ├── logo.png
    │   ├── logo-white.png     # For dark backgrounds
    │   ├── og-image.jpg       # 1200×630 Open Graph default
    │   └── services/          # Per-service hero images
    └── fonts/                 # Optional local font copies
```

---

## SEO Strategy

### On-Page Fundamentals (every page)
- Unique `<title>` tag: `Page Title | Finoragroup — Financial Services UAE`
- Meta description: 150–160 characters, includes target keyword
- Canonical URL tag
- Hreflang (en / ar stubs for future Arabic version)
- Open Graph tags (og:title, og:description, og:image, og:url)
- Twitter Card tags
- JSON-LD structured data — `Organization`, `LocalBusiness`, per-service `FinancialProduct`

### Technical SEO
- Semantic HTML5 (`<header>`, `<main>`, `<nav>`, `<footer>`, `<article>`, `<section>`)
- One `<h1>` per page, logical heading hierarchy (h2 → h3)
- Image `alt` attributes on every `<img>`
- `loading="lazy"` on below-fold images
- Critical CSS inlined or preloaded; Bootstrap deferred where possible
- Sitemap at `/sitemap.xml` (lists all static pages + blog posts)
- `robots.txt` allows all crawlers, disallows `/includes/`
- `.htaccess`: 301 redirects www → non-www, HTTPS enforcement, security headers
- Page speed: minified CSS/JS assets, WebP images with fallback `<picture>` elements
- Core Web Vitals friendly — no layout shift from web fonts (font-display: swap)

### URL Structure
```
/                                  # Home
/services/credit-cards             # No .php extension (rewrite rule)
/services/personal-account-opening
/services/personal-loan
/services/company-account-opening
/services/business-loans
/services/home-loan-mortgage
/blog                              # Blog listing
/blog/article-slug                 # Blog post
/about
/contact
/privacy-policy
```

---

## Design System

### Color Palette
| Token          | Hex       | Usage                          |
|----------------|-----------|--------------------------------|
| `--primary`    | `#0A2558` | Dark navy — headings, CTA bg   |
| `--accent`     | `#1565C0` | Medium blue — links, icons     |
| `--highlight`  | `#2196F3` | Sky blue — hover, badges       |
| `--light-bg`   | `#F4F7FE` | Section alternating background |
| `--white`      | `#FFFFFF` | Cards, text on dark            |
| `--text`       | `#1A1A2E` | Body text                      |
| `--text-muted` | `#6B7280` | Secondary text                 |
| `--border`     | `#E2E8F0` | Card borders, dividers         |
| `--success`    | `#10B981` | Trust badges                   |

### Typography
- **Headings:** Poppins SemiBold/Bold — 700 weight
- **Body:** Inter Regular — 400/500 weight
- Base font size: 16px
- Line height: 1.65 for body, 1.2 for headings

### Spacing Scale
Bootstrap 5 spacing utilities (`gap-*`, `py-*`, `px-*`) supplemented by CSS custom properties:
- Section padding: `py-5` (desktop) / `py-4` (mobile)
- Card gap: 1.5rem
- Container max-width: 1200px

### Border Radius
- Cards: 12px
- Buttons: 8px
- Badges/pills: 50px

### Shadows
```css
--shadow-card: 0 4px 24px rgba(10, 37, 88, 0.08);
--shadow-hover: 0 8px 32px rgba(10, 37, 88, 0.16);
```

---

## Accessibility
- WCAG 2.1 AA compliance
- Sufficient color contrast ratios (4.5:1 minimum)
- Focus-visible outlines on all interactive elements
- Skip-to-main-content link at top
- ARIA labels on icon-only buttons
- Form fields with associated `<label>` elements

---

## Performance Targets
- LCP < 2.5 s
- CLS < 0.1
- FID/INP < 100 ms
- PageSpeed Insights score ≥ 90 (mobile), ≥ 95 (desktop)

---

## Browser Support
- Chrome 110+, Firefox 110+, Edge 110+, Safari 15+
- iOS Safari 15+, Android Chrome 110+
- IE11 **not** supported

---

## Sections to Spec (individual files)
- `header-spec.md`
- `footer-spec.md`
- `slider-spec.md` (Hero / main slider)
- `services-spec.md`
- `blogs-spec.md`
- *(more to be added)*
