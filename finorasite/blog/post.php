<?php
session_start();
require_once '../includes/functions.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
$post = $slug ? getBlogPost($slug) : null;

if (!$post) {
    http_response_code(404);
    $pageTitle       = '404 — Article Not Found | Finoragroup';
    $metaDescription = 'The article you are looking for could not be found.';
    $canonicalUrl    = SITE_URL . '/blog';
    include '../includes/header.php';
    echo '<main id="main-content" class="container-xl py-5 text-center"><h1>Article Not Found</h1><p><a href="/blog">Back to Blog</a></p></main>';
    include '../includes/footer.php';
    exit;
}

$pageTitle       = htmlspecialchars($post['title']) . ' | Finoragroup Blog';
$metaDescription = $post['metaDesc'];
$canonicalUrl    = SITE_URL . '/blog/' . $post['slug'];
$ogImage         = SITE_URL . '/assets/images/blog/' . $post['slug'] . '.jpg';

$latestPosts = array_filter(getLatestPosts(4), fn($p) => $p['slug'] !== $post['slug']);
$latestPosts = array_slice(array_values($latestPosts), 0, 3);

// JSON-LD Article Schema
$articleSchema = [
    '@context'         => 'https://schema.org',
    '@type'            => 'Article',
    'headline'         => $post['title'],
    'description'      => $post['metaDesc'],
    'image'            => $ogImage,
    'datePublished'    => $post['date'],
    'dateModified'     => $post['modified'] ?? $post['date'],
    'author'           => ['@type' => 'Organization', 'name' => 'Finoragroup', 'url' => SITE_URL],
    'publisher'        => ['@type' => 'Organization', 'name' => 'Finoragroup', 'logo' => ['@type' => 'ImageObject', 'url' => SITE_URL . '/assets/images/logo.png']],
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonicalUrl],
];

include '../includes/header.php';
?>

<main id="main-content">

  <!-- Breadcrumb -->
  <div class="breadcrumb-wrap">
    <div class="container-xl">
      <ol class="breadcrumb mb-0"
          itemscope itemtype="https://schema.org/BreadcrumbList">
        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <a itemprop="item" href="/"><span itemprop="name">Home</span></a>
          <meta itemprop="position" content="1">
        </li>
        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <a itemprop="item" href="/blog"><span itemprop="name">Blog</span></a>
          <meta itemprop="position" content="2">
        </li>
        <li class="breadcrumb-item active" aria-current="page"
            itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
          <span itemprop="name"><?= htmlspecialchars($post['title']) ?></span>
          <meta itemprop="position" content="3">
        </li>
      </ol>
    </div>
  </div>

  <div class="container-xl py-5">
    <div class="row g-5">

      <!-- Article -->
      <div class="col-lg-8">
        <article>
          <!-- Hero Image -->
          <img src="<?= getBlogImgSrc($post['slug']) ?>"
               alt="<?= htmlspecialchars($post['imgAlt']) ?>"
               loading="eager" fetchpriority="high"
               class="img-fluid rounded-3 mb-4"
               style="width:100%;max-height:420px;object-fit:cover"
               onerror="this.onerror=null;this.src='/assets/images/blog/placeholder.svg'">

          <!-- Header -->
          <header class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
              <span class="blog-category"><?= htmlspecialchars($post['category']) ?></span>
              <span class="text-muted small">&middot;</span>
              <time class="text-muted small" datetime="<?= $post['date'] ?>">
                <?= date('d F Y', strtotime($post['date'])) ?>
              </time>
              <span class="text-muted small">&middot; <?= $post['readTime'] ?> min read</span>
            </div>
            <h1 class="article-title"><?= htmlspecialchars($post['title']) ?></h1>
            <p class="article-lead"><?= htmlspecialchars($post['excerpt']) ?></p>
            <!-- Share -->
            <div class="share-bar d-flex align-items-center gap-3 pt-3 border-top">
              <span class="small fw-semibold text-muted">Share:</span>
              <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($canonicalUrl) ?>"
                 target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="bi bi-facebook fs-5"></i></a>
              <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonicalUrl) ?>&text=<?= urlencode($post['title']) ?>"
                 target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x fs-5"></i></a>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($canonicalUrl) ?>"
                 target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin fs-5"></i></a>
              <a href="https://api.whatsapp.com/send?text=<?= urlencode($post['title'] . ' ' . $canonicalUrl) ?>"
                 target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp fs-5"></i></a>
            </div>
          </header>

          <!-- Body -->
          <div class="article-body">
            <?= $post['content'] ?>
          </div>

          <!-- Tags -->
          <?php if (!empty($post['tags'])): ?>
          <div class="mt-4 pt-3 border-top d-flex flex-wrap gap-2">
            <?php foreach ($post['tags'] as $tag): ?>
            <span class="badge rounded-pill" style="background:var(--light-bg);color:var(--text-muted);font-weight:500;font-size:12px;padding:6px 12px">
              # <?= htmlspecialchars($tag) ?>
            </span>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

        </article>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <!-- CTA Card -->
        <div class="enquiry-form-card mb-4">
          <h3>Need Financial Advice?</h3>
          <p class="text-muted small mb-3">Our expert advisors are ready to help you find the best financial solution.</p>
          <a href="/contact" class="btn btn-cta w-100 mb-2">Get Free Consultation</a>
          <a href="tel:<?= SITE_PHONE ?>" class="btn btn-outline-primary w-100 btn-sm">
            <i class="bi bi-telephone-fill me-1"></i> Call Us Now
          </a>
        </div>

        <!-- Recent Posts -->
        <?php if (!empty($latestPosts)): ?>
        <div class="sidebar-widget">
          <h5 style="font-size:15px;font-weight:600;color:var(--primary);margin-bottom:1rem;padding-bottom:8px;border-bottom:2px solid var(--accent)">Recent Articles</h5>
          <?php foreach ($latestPosts as $lp): ?>
          <a href="/blog/<?= $lp['slug'] ?>" class="d-flex gap-3 mb-3 text-decoration-none">
            <img src="<?= getBlogImgSrc($lp['slug']) ?>"
                 alt="<?= htmlspecialchars($lp['imgAlt']) ?>"
                 loading="lazy" width="70" height="60"
                 style="object-fit:cover;border-radius:8px;flex-shrink:0"
                 onerror="this.onerror=null;this.src='/assets/images/blog/placeholder.svg'">
            <div>
              <p class="mb-1 small fw-semibold text-dark lh-sm"><?= htmlspecialchars($lp['title']) ?></p>
              <span class="text-muted" style="font-size:12px"><?= date('d M Y', strtotime($lp['date'])) ?></span>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Our Services widget -->
        <div class="sidebar-widget mt-4" style="background:var(--light-bg);border-radius:var(--radius-card);padding:1.5rem">
          <h5 style="font-size:15px;font-weight:600;color:var(--primary);margin-bottom:1rem">Our Services</h5>
          <ul style="list-style:none;padding:0;margin:0">
            <?php foreach (getServices() as $s): ?>
            <li style="padding:6px 0;border-bottom:1px solid var(--border)">
              <a href="/services/<?= $s['slug'] ?>" style="font-size:14px;color:var(--text);text-decoration:none;display:flex;align-items:center;gap:8px">
                <i class="bi <?= $s['icon'] ?>" style="color:var(--accent)"></i>
                <?= htmlspecialchars($s['title']) ?>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

    </div>
  </div>
</main>

<!-- Article JSON-LD -->
<script type="application/ld+json"><?= json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<?php include '../includes/footer.php'; ?>
