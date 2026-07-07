# Header Specification — Finoragroup

## File: `finorasite/includes/header.php`
Included at the top of every page via `<?php include 'includes/header.php'; ?>`.

---

## Structure Overview

```
<header>
  ├── Top Bar                  (desktop only, hidden on mobile)
  │   ├── Left: phone + email
  │   └── Right: language toggle (EN | AR stub) + social icons
  ├── Main Nav Bar             (sticky on scroll)
  │   ├── Logo
  │   ├── Primary Navigation Links
  │   ├── Services Mega-dropdown
  │   └── CTA Button "Get Started"
  └── Mobile Drawer            (hamburger → offcanvas slide-in)
```

---

## 1. Top Bar

### Layout
- Full-width strip, background `--primary` (#0A2558), text white
- Height: 36px desktop, hidden on screens < 992px (`.d-none .d-lg-flex`)
- Bootstrap container-xxl inside

### Left Side
```html
<a href="tel:+971553236692">
  <i class="bi bi-telephone-fill"></i> +971 55 323 6692
</a>
<a href="mailto:info@finoragroup.ae">
  <i class="bi bi-envelope-fill"></i> info@finoragroup.ae
</a>
```
- Font size: 13px
- Icons: Bootstrap Icons

### Right Side
- Language toggle: `EN | عر` (links are placeholder stubs — no Arabic pages yet)
- Social icons: LinkedIn, Facebook, Instagram, X (Twitter)
  - Each: `<a href="#" aria-label="Finoragroup on LinkedIn">` + BI icon
  - Icon size: 14px, color white, hover: `--highlight`

---

## 2. Main Navigation Bar

### Sticky Behavior
- Position: `sticky top-0` with `z-index: 1030`
- On scroll past 60px: adds class `.scrolled` via JS
  - `.scrolled` → `box-shadow: var(--shadow-card)`, background transitions from transparent (on homepage hero) to white
- On inner pages: always white background (no transparency)

### Logo
- `<a href="/">` wrapping `<img src="/assets/images/logo.png" alt="Finoragroup — Financial Services UAE" width="160" height="48" loading="eager">`
- On `.scrolled` or inner pages: show `logo.png` (dark version)
- On transparent state (hero overlay): show `logo-white.png`
- Logo switches via JS class toggle or CSS `.scrolled img` rule

### Primary Nav Links
Displayed horizontally on ≥ lg breakpoint:

| Label       | URL       | Notes                        |
|-------------|-----------|------------------------------|
| Home        | `/`       | Active state on home page    |
| Services    | `#`       | Triggers mega dropdown       |
| About Us    | `/about`  |                              |
| Blog        | `/blog`   |                              |
| Contact     | `/contact`|                              |

- Active page link: `color: --accent`, `font-weight: 600`, underline accent bar
- Hover: `color: --accent`, 200ms transition

### Services Mega Dropdown
Triggered on hover (desktop) and click (touch/mobile).

```
┌─────────────────────────────────────────────────────┐
│  Our Services                                        │
│  ──────────────────────────────────────────────────  │
│  💳 Credit Cards          🏦 Company Account Opening │
│  👤 Personal Account      💼 Business Loans          │
│  💰 Personal Loan         🏠 Home Loan & Mortgage    │
└─────────────────────────────────────────────────────┘
```

- Two-column grid inside a Bootstrap dropdown-menu wide panel
- Each item: icon (Bootstrap Icons or inline SVG) + service name + short tagline (1 line)
- Hover state: item background `--light-bg`, left border `3px solid --accent`
- Full URLs to `/services/[slug]`

### CTA Button
- Label: "Get Started"
- Link: `/contact` (or anchor to contact form)
- Style: `btn` with background `--accent`, text white, border-radius 8px, padding `10px 24px`
- Hover: background `--primary`, box-shadow `var(--shadow-hover)`
- Placed right of nav links, always visible

---

## 3. Mobile Navigation (< 992px)

### Trigger
- Hamburger button: Bootstrap offcanvas toggle `data-bs-toggle="offcanvas"`
- Icon: Bootstrap Icons `bi-list` (open) / `bi-x-lg` (close, inside drawer)
- Button color: `--primary` or white depending on scroll state

### Offcanvas Drawer
- Position: `offcanvas-start` (slides from left) or `offcanvas-end` (right) — use end
- Width: 300px
- Header: logo + close button
- Body:
  - Accordion for Services (expands to show all 6 services)
  - Other nav links as list items
  - CTA button full-width at bottom
  - Contact info (phone + email) below CTA
  - Social icons row

---

## 4. PHP Template Pattern

```php
<?php
// includes/header.php
// $pageTitle, $metaDescription, $canonicalUrl are set before including this file
require_once __DIR__ . '/meta.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php renderMeta($pageTitle, $metaDescription, $canonicalUrl); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="<?= $bodyClass ?? '' ?>">

<a class="visually-hidden-focusable" href="#main-content">Skip to main content</a>

<header id="site-header">
  <!-- Top Bar -->
  <!-- Main Navbar -->
  <!-- Mobile Offcanvas -->
</header>
```

---

## 5. CSS Notes (`style.css`)

```css
#site-header {
  transition: background 0.3s ease, box-shadow 0.3s ease;
}

#site-header.scrolled {
  background: #fff !important;
  box-shadow: var(--shadow-card);
}

/* Mega dropdown */
.mega-menu {
  min-width: 520px;
  padding: 1.5rem;
  border-top: 3px solid var(--accent);
  border-radius: 0 0 12px 12px;
}

.mega-menu .service-item:hover {
  background: var(--light-bg);
  border-left: 3px solid var(--accent);
  padding-left: calc(0.75rem - 3px);
  border-radius: 6px;
}
```

---

## 6. JS Behavior (`main.js`)

```js
// Sticky nav transparency toggle
const header = document.getElementById('site-header');
window.addEventListener('scroll', () => {
  header.classList.toggle('scrolled', window.scrollY > 60);
});
```

---

## 7. SEO / Accessibility Checklist
- [ ] `<header>` landmark element with `role="banner"` (implicit)
- [ ] Logo `alt` includes company name and tagline keyword
- [ ] Skip-to-content link present
- [ ] All nav `<a>` tags have descriptive text (no bare icons)
- [ ] Dropdown accessible via keyboard (Bootstrap handles this)
- [ ] Social icon links have `aria-label`
- [ ] Top bar phone/email are real `tel:` and `mailto:` links (crawlable)
- [ ] Nav markup uses `<nav aria-label="Primary navigation">`
