# Footer Specification — Finoragroup

## File: `finorasite/includes/footer.php`
Included at the bottom of every page via `<?php include 'includes/footer.php'; ?>`.

---

## Structure Overview

```
<footer>
  ├── Upper Footer (4 columns)
  │   ├── Col 1: Brand / About snippet
  │   ├── Col 2: Quick Links
  │   ├── Col 3: Our Services
  │   └── Col 4: Contact & Map
  ├── Middle Strip: Trust Badges / Certifications
  └── Bottom Bar
      ├── Left: Copyright
      └── Right: Privacy Policy | Terms | Sitemap
```

---

## 1. Upper Footer

### Container
- Background: `--primary` (#0A2558)
- Text color: white
- Padding: `py-5`
- Bootstrap `row g-4` grid — 4 columns on ≥ lg, 2 on md, 1 on sm

---

### Column 1 — Brand

```html
<img src="/assets/images/logo-white.png" alt="Finoragroup" width="150" height="45">
<p>
  Finoragroup is a trusted financial services provider in the UAE,
  helping individuals and businesses access credit, banking, and
  loan solutions with ease.
</p>
```
- Tagline paragraph: ~40 words, includes keywords "financial services UAE", "loans UAE"
- Social media icons row (LinkedIn, Facebook, Instagram, X):
  - Bootstrap Icons, 20px, color `rgba(255,255,255,0.7)`, hover `--highlight`
  - Each `<a>` has `aria-label="Finoragroup on [Platform]" target="_blank" rel="noopener"`
- UAE flag emoji + "UAE Licensed Financial Services"

---

### Column 2 — Quick Links

**Heading:** `Quick Links` (h5, white, Poppins)

Links list (unstyled, no bullet):
- Home → `/`
- About Us → `/about`
- Blog → `/blog`
- Contact Us → `/contact`
- Privacy Policy → `/privacy-policy`
- Sitemap → `/sitemap.xml`

Style:
- `<a>` color: `rgba(255,255,255,0.75)`, hover: white with 3px left accent border
- Font size: 15px
- Line height: 2.2 (spacious)
- Arrow chevron icon `›` before each item on hover (CSS `::before`)

---

### Column 3 — Our Services

**Heading:** `Our Services` (h5, white, Poppins)

Links list:
- Credit Cards → `/services/credit-cards`
- Personal Account Opening → `/services/personal-account-opening`
- Personal Loan → `/services/personal-loan`
- Company Account Opening → `/services/company-account-opening`
- Business Loans → `/services/business-loans`
- Home Loan & Mortgage → `/services/home-loan-mortgage`

Same style as Quick Links column.

---

### Column 4 — Contact & Location

**Heading:** `Contact Us` (h5, white, Poppins)

```
📍 [Office Address, Dubai, UAE]
📞 +971 55 323 6692
✉️ info@finoragroup.ae
🕐 Mon–Fri: 9 AM – 6 PM (GST)
```

- Each line: icon (Bootstrap Icons) + text
- Phone: `<a href="tel:+971553236692">`
- Email: `<a href="mailto:info@finoragroup.ae">`
- Embedded Google Maps mini-preview (lazy loaded iframe) or static map image link

**Newsletter Signup (optional sub-section)**
```html
<form method="post" action="/newsletter-subscribe.php">
  <label for="footer-email" class="visually-hidden">Your email</label>
  <div class="input-group">
    <input type="email" id="footer-email" name="email"
           class="form-control" placeholder="Your email address"
           required autocomplete="email">
    <button type="submit" class="btn btn-accent">Subscribe</button>
  </div>
</form>
```
- PHP handler validates email, stores to flat file or sends notification email
- Success/error feedback via session flash or AJAX

---

## 2. Trust & Compliance Strip

- Background: slightly lighter navy `#0D2E6E`
- Single row of trust badges, centered, `flex-wrap`
- Items (icon + label):
  - SSL Secured
  - UAE Licensed
  - Data Protected
  - 10,000+ Clients
  - 5-Star Rated

```css
.trust-strip {
  background: #0D2E6E;
  padding: 20px 0;
  border-top: 1px solid rgba(255,255,255,0.1);
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
.trust-item {
  display: flex;
  align-items: center;
  gap: 8px;
  color: rgba(255,255,255,0.85);
  font-size: 14px;
  font-weight: 500;
}
.trust-item i { color: var(--highlight); font-size: 20px; }
```

---

## 3. Bottom Bar

- Background: `#061840` (darkest navy)
- Height: 52px
- Two columns: copyright left, links right

```html
<div class="bottom-bar">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <p class="mb-0 text-white-50 small">
      &copy; <?= date('Y') ?> Finoragroup. All rights reserved.
    </p>
    <ul class="list-inline mb-0">
      <li class="list-inline-item">
        <a href="/privacy-policy" class="text-white-50 small">Privacy Policy</a>
      </li>
      <li class="list-inline-item text-white-50">|</li>
      <li class="list-inline-item">
        <a href="/terms" class="text-white-50 small">Terms of Use</a>
      </li>
      <li class="list-inline-item text-white-50">|</li>
      <li class="list-inline-item">
        <a href="/sitemap.xml" class="text-white-50 small">Sitemap</a>
      </li>
    </ul>
  </div>
</div>
```

---

## 4. PHP Template Pattern

```php
<?php // includes/footer.php ?>

</main><!-- /#main-content -->

<footer id="site-footer" aria-label="Site footer">
  <!-- Upper Footer -->
  <!-- Trust Strip -->
  <!-- Bottom Bar -->
</footer>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>

<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>

</body>
</html>
```

---

## 5. JSON-LD Structured Data (output in footer)

```php
<?php
$schema = [
  "@context" => "https://schema.org",
  "@type" => ["Organization", "LocalBusiness"],
  "name" => "Finoragroup",
  "url" => "https://finoragroup.ae",
  "logo" => "https://finoragroup.ae/assets/images/logo.png",
  "contactPoint" => [
    "@type" => "ContactPoint",
    "telephone" => "+971-55-323-6692",
    "contactType" => "customer service",
    "areaServed" => "AE",
    "availableLanguage" => ["English", "Arabic"]
  ],
  "address" => [
    "@type" => "PostalAddress",
    "addressCountry" => "AE",
    "addressRegion" => "Dubai"
  ],
  "sameAs" => [
    "https://www.linkedin.com/company/finoragroup",
    "https://www.facebook.com/finoragroup",
    "https://www.instagram.com/finoragroup"
  ]
];
echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
?>
```

---

## 6. SEO / Accessibility Checklist
- [ ] `<footer>` uses `role="contentinfo"` (implicit semantic)
- [ ] All links have descriptive text
- [ ] Copyright year auto-updated via `date('Y')`
- [ ] Social links use `rel="noopener noreferrer"`
- [ ] Newsletter form has proper `<label>` elements
- [ ] Google Maps iframe has `title` attribute
- [ ] No orphan `<a>` tags without text
- [ ] JSON-LD Organization schema present on every page
