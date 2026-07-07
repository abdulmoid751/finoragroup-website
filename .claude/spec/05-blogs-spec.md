# Blog Section Specification — Finoragroup

## Files
- **Blog listing page:** `finorasite/blog/index.php`
- **Blog detail page:** `finorasite/blog/post.php` (URL rewritten to `/blog/[slug]`)
- **Home page blog preview:** section in `index.php`
- **Data source:** PHP flat-file array or simple SQLite/MySQL table

---

## Part A — Home Page Blog Preview Section

### Section Layout

```
<section#blog-preview>
  ├── Section Header (centered)
  │   ├── Eyebrow: "Financial Insights"
  │   ├── H2: "Latest from Our Blog"
  │   └── Lead paragraph
  ├── 3 Latest Blog Cards (row)
  └── "View All Articles" button (centered)
```

### Blog Preview Card

Each card shows:
- Thumbnail image (3:2 ratio, WebP + JPEG fallback)
- Category badge (e.g., "Personal Finance", "Mortgage", "Business")
- H3: Post title (linked)
- Excerpt (2–3 lines, truncated with CSS)
- Meta: Date + Read time
- "Read More →" text link

```html
<article class="blog-card h-100">
  <a href="/blog/<?= $post['slug'] ?>" class="blog-card-img-link" tabindex="-1" aria-hidden="true">
    <picture>
      <source srcset="/assets/images/blog/<?= $post['slug'] ?>.webp" type="image/webp">
      <img src="/assets/images/blog/<?= $post['slug'] ?>.jpg"
           alt="<?= htmlspecialchars($post['imgAlt']) ?>"
           loading="lazy" width="400" height="267">
    </picture>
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
```

### Blog Preview Card CSS

```css
.blog-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  flex-direction: column;
}

.blog-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-hover);
}

.blog-card-img-link img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  display: block;
  transition: transform 0.4s ease;
}

.blog-card:hover .blog-card-img-link img {
  transform: scale(1.04);
}

.blog-card-body {
  padding: 1.5rem;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
}

.blog-category {
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--accent);
  margin-bottom: 10px;
  display: inline-block;
}

.blog-card-title {
  font-size: 1.05rem;
  font-weight: 600;
  line-height: 1.4;
  margin-bottom: 0.75rem;
}

.blog-card-title a {
  color: var(--primary);
  text-decoration: none;
}

.blog-card-title a:hover {
  color: var(--accent);
}

.blog-card-excerpt {
  font-size: 0.9rem;
  color: var(--text-muted);
  line-height: 1.6;
  flex-grow: 1;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  margin-bottom: 1rem;
}

.blog-card-meta {
  font-size: 13px;
  color: var(--text-muted);
  display: flex;
  align-items: center;
  gap: 8px;
}
```

---

## Part B — Blog Listing Page (`/blog`)

### Page Meta (PHP variables set before header include)

```php
<?php
$pageTitle       = 'Financial Insights Blog | Finoragroup UAE';
$metaDescription = 'Read expert articles on UAE personal loans, credit cards, mortgages, and business finance from the Finoragroup team.';
$canonicalUrl    = 'https://finoragroup.ae/blog';
?>
```

### Page Layout

```
<header />
<main>
  ├── Page Hero (compact)
  │   ├── H1: "Financial Insights & News"
  │   └── Lead + breadcrumb
  ├── Filter Bar
  │   └── Category pills: All | Personal Finance | Business | Mortgage | Credit Cards
  ├── Blog Grid (4 columns on xl, 3 on lg, 2 on md, 1 on sm)
  │   └── Blog cards (same component as home preview)
  └── Pagination
</main>
<footer />
```

### Category Filter Pills

```html
<div class="blog-filter d-flex flex-wrap gap-2 mb-4" role="tablist" aria-label="Filter by category">
  <?php
  $categories = ['All', 'Personal Finance', 'Business Finance', 'Mortgage', 'Credit Cards', 'Savings'];
  foreach ($categories as $cat):
    $active = ($currentCategory === $cat || ($cat === 'All' && !$currentCategory));
  ?>
  <a href="/blog<?= $cat !== 'All' ? '?category=' . urlencode($cat) : '' ?>"
     class="category-pill <?= $active ? 'active' : '' ?>"
     <?= $active ? 'aria-current="page"' : '' ?>>
    <?= htmlspecialchars($cat) ?>
  </a>
  <?php endforeach; ?>
</div>
```

```css
.category-pill {
  display: inline-block;
  padding: 6px 18px;
  border-radius: 50px;
  border: 1px solid var(--border);
  font-size: 14px;
  color: var(--text);
  text-decoration: none;
  background: #fff;
  transition: all 0.2s;
}
.category-pill:hover,
.category-pill.active {
  background: var(--primary);
  border-color: var(--primary);
  color: #fff;
}
```

### Pagination

```php
<?php
$postsPerPage = 9;
$totalPosts   = count($allPosts);
$totalPages   = ceil($totalPosts / $postsPerPage);
$currentPage  = max(1, (int)($_GET['page'] ?? 1));
$offset       = ($currentPage - 1) * $postsPerPage;
$posts        = array_slice($allPosts, $offset, $postsPerPage);
?>
```

```html
<nav aria-label="Blog pagination" class="mt-5 d-flex justify-content-center">
  <ul class="pagination">
    <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="/blog?page=<?= $currentPage - 1 ?>">
        <i class="bi bi-chevron-left"></i> <span class="visually-hidden">Previous</span>
      </a>
    </li>
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
      <a class="page-link" href="/blog?page=<?= $p ?>"
         <?= $p === $currentPage ? 'aria-current="page"' : '' ?>>
        <?= $p ?>
      </a>
    </li>
    <?php endfor; ?>
    <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
      <a class="page-link" href="/blog?page=<?= $currentPage + 1 ?>">
        <span class="visually-hidden">Next</span> <i class="bi bi-chevron-right"></i>
      </a>
    </li>
  </ul>
</nav>
```

---

## Part C — Blog Detail Page (`/blog/[slug]`)

### URL Rewriting (`.htaccess`)

```apache
RewriteEngine On
RewriteRule ^blog/([a-z0-9-]+)/?$ blog/post.php?slug=$1 [L,QSA]
```

### Page Meta (dynamic per post)

```php
<?php
$post = getBlogPost($slug); // fetch from array/DB by slug

$pageTitle       = htmlspecialchars($post['title']) . ' | Finoragroup Blog';
$metaDescription = htmlspecialchars($post['metaDesc']); // 150-160 chars
$canonicalUrl    = 'https://finoragroup.ae/blog/' . $post['slug'];
$ogImage         = 'https://finoragroup.ae/assets/images/blog/' . $post['slug'] . '.jpg';
?>
```

### Article Layout (2-column: content + sidebar)

```
<main>
  ├── Breadcrumb
  ├── Article Hero Image (full width, max 800px, lazy NO — it IS LCP)
  └── Content Row
      ├── Left col (col-lg-8): Article
      │   ├── Post header (H1, meta, social share)
      │   ├── Article body (PHP echo'd HTML content)
      │   ├── Tags cloud
      │   └── Author box
      └── Right col (col-lg-4): Sidebar
          ├── Table of Contents (sticky)
          ├── "Get a Free Consultation" CTA card
          ├── Recent Posts (3 latest)
          └── Category list
</main>
```

### Article Header

```html
<header class="article-header mb-4">
  <div class="d-flex align-items-center gap-2 mb-3">
    <span class="blog-category"><?= htmlspecialchars($post['category']) ?></span>
    <span class="text-muted small">&middot;</span>
    <time class="text-muted small" datetime="<?= $post['date'] ?>">
      <?= date('d F Y', strtotime($post['date'])) ?>
    </time>
    <span class="text-muted small">&middot; <?= $post['readTime'] ?> min read</span>
  </div>
  <h1 class="article-title"><?= htmlspecialchars($post['title']) ?></h1>
  <p class="article-lead"><?= htmlspecialchars($post['excerpt']) ?></p>

  <!-- Social share -->
  <div class="share-bar d-flex align-items-center gap-3">
    <span class="small fw-600">Share:</span>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($canonicalUrl) ?>"
       target="_blank" rel="noopener" aria-label="Share on Facebook">
      <i class="bi bi-facebook"></i>
    </a>
    <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonicalUrl) ?>&text=<?= urlencode($post['title']) ?>"
       target="_blank" rel="noopener" aria-label="Share on X (Twitter)">
      <i class="bi bi-twitter-x"></i>
    </a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($canonicalUrl) ?>"
       target="_blank" rel="noopener" aria-label="Share on LinkedIn">
      <i class="bi bi-linkedin"></i>
    </a>
    <a href="https://api.whatsapp.com/send?text=<?= urlencode($post['title'] . ' ' . $canonicalUrl) ?>"
       target="_blank" rel="noopener" aria-label="Share on WhatsApp">
      <i class="bi bi-whatsapp"></i>
    </a>
  </div>
</header>
```

### Article Body Typography

```css
.article-body {
  font-size: 1rem;
  line-height: 1.8;
  color: var(--text);
}
.article-body h2 { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin: 2rem 0 1rem; }
.article-body h3 { font-size: 1.2rem; font-weight: 600; color: var(--primary); margin: 1.5rem 0 0.75rem; }
.article-body p  { margin-bottom: 1.25rem; }
.article-body ul, .article-body ol { padding-left: 1.5rem; margin-bottom: 1.25rem; }
.article-body li { margin-bottom: 0.4rem; }
.article-body blockquote {
  border-left: 4px solid var(--accent);
  padding: 1rem 1.5rem;
  background: var(--light-bg);
  border-radius: 0 8px 8px 0;
  font-style: italic;
  margin: 1.5rem 0;
}
.article-body a { color: var(--accent); text-decoration: underline; }
.article-body img { max-width: 100%; border-radius: 8px; margin: 1rem 0; }
```

### JSON-LD Article Schema

```php
<?php
$articleSchema = [
  "@context"        => "https://schema.org",
  "@type"           => "Article",
  "headline"        => $post['title'],
  "description"     => $post['metaDesc'],
  "image"           => $ogImage,
  "datePublished"   => $post['date'],
  "dateModified"    => $post['modified'] ?? $post['date'],
  "author"          => [
    "@type" => "Organization",
    "name"  => "Finoragroup",
    "url"   => "https://finoragroup.ae"
  ],
  "publisher"       => [
    "@type" => "Organization",
    "name"  => "Finoragroup",
    "logo"  => ["@type" => "ImageObject", "url" => "https://finoragroup.ae/assets/images/logo.png"]
  ],
  "mainEntityOfPage"=> ["@type" => "WebPage", "@id" => $canonicalUrl]
];
echo '<script type="application/ld+json">' . json_encode($articleSchema, JSON_UNESCAPED_SLASHES) . '</script>';
?>
```

---

## Part D — Blog Data Structure (flat PHP file)

`includes/blog-data.php` — simple array to avoid a database for an MVP:

```php
<?php
return [
  [
    'slug'     => 'personal-loan-uae-eligibility-guide',
    'title'    => 'Personal Loan in UAE: Eligibility, Documents & How to Apply',
    'metaDesc' => 'Complete guide to getting a personal loan in the UAE — eligibility, required documents, and step-by-step application process.',
    'excerpt'  => 'Planning to take a personal loan in the UAE? Here is everything you need to know about eligibility criteria, documentation, and how Finoragroup can help you get approved faster.',
    'category' => 'Personal Finance',
    'date'     => '2025-06-15',
    'modified' => '2025-06-20',
    'readTime' => 6,
    'imgAlt'   => 'Personal loan application in UAE',
    'content'  => '<p>Getting a personal loan in the UAE...</p>', // Full HTML
    'tags'     => ['personal loan', 'UAE finance', 'bank loan'],
  ],
  [
    'slug'     => 'best-credit-cards-uae-2025',
    'title'    => 'Best Credit Cards in UAE for 2025 — Cashback, Rewards & Travel',
    'metaDesc' => 'Compare the best credit cards in UAE for 2025 including cashback, air miles, and rewards cards. Expert recommendations from Finoragroup.',
    'excerpt'  => 'With dozens of credit card options in the UAE market, finding the right one can be overwhelming. Our experts compare the top cards for 2025.',
    'category' => 'Credit Cards',
    'date'     => '2025-06-01',
    'modified' => '2025-06-10',
    'readTime' => 8,
    'imgAlt'   => 'Best credit cards UAE 2025',
    'content'  => '<p>The UAE credit card market offers...</p>',
    'tags'     => ['credit cards', 'rewards', 'cashback', 'UAE'],
  ],
  // Add more posts...
];
```

---

## SEO / Accessibility Checklist

### Listing Page
- [ ] `<h1>` on listing page: "Financial Insights & News"
- [ ] Category filter links are real `<a>` tags (crawlable)
- [ ] Pagination with `rel="prev"` and `rel="next"` links in `<head>`
- [ ] Each card `<h3>` linked with descriptive text (not "Read More")
- [ ] `<article>` element wraps each card

### Detail Page
- [ ] `<h1>` = post title (only one per page)
- [ ] Hero image: `loading="eager"` (it's the LCP element), proper `alt`
- [ ] Article schema JSON-LD present
- [ ] OG image set (`og:image` 1200×630)
- [ ] Social share buttons use `rel="noopener"`
- [ ] Internal links to related service pages embedded naturally in article body
- [ ] Reading time estimation shown
- [ ] `<time datetime="YYYY-MM-DD">` for machine-readable date
- [ ] Canonical URL prevents duplicate content if category filter URLs are crawled
