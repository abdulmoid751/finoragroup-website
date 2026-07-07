<?php
session_start();
require_once '../includes/functions.php';

$pageTitle       = 'Financial Insights Blog | Finoragroup UAE';
$metaDescription = 'Read expert articles on UAE personal loans, credit cards, mortgages, and business finance from the Finoragroup team.';
$canonicalUrl    = SITE_URL . '/blog';

$allPosts        = getBlogPosts();
$postsPerPage    = 9;
$totalPosts      = count($allPosts);
$totalPages      = max(1, ceil($totalPosts / $postsPerPage));
$currentPage     = max(1, min($totalPages, (int)($_GET['page'] ?? 1)));
$currentCategory = $_GET['category'] ?? '';

if ($currentCategory) {
    $allPosts = array_filter($allPosts, fn($p) => $p['category'] === $currentCategory);
    $allPosts = array_values($allPosts);
    $totalPosts  = count($allPosts);
    $totalPages  = max(1, ceil($totalPosts / $postsPerPage));
    $currentPage = max(1, min($totalPages, $currentPage));
}

$offset = ($currentPage - 1) * $postsPerPage;
$posts  = array_slice($allPosts, $offset, $postsPerPage);

if ($currentPage > 1) {
    $canonicalUrl .= '?page=' . $currentPage;
}

include '../includes/header.php';
?>

<main id="main-content">

  <!-- Page Hero -->
  <section class="page-hero" style="background:linear-gradient(135deg,var(--primary) 0%,var(--accent) 100%);padding:70px 0;color:#fff;">
    <div class="container-xl">
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0" style="--bs-breadcrumb-divider-color:rgba(255,255,255,0.5)">
          <li class="breadcrumb-item"><a href="/" class="text-white-50">Home</a></li>
          <li class="breadcrumb-item active text-white" aria-current="page">Blog</li>
        </ol>
      </nav>
      <h1 style="color:#fff;font-size:clamp(1.8rem,4vw,2.6rem)">Financial Insights &amp; News</h1>
      <p style="color:rgba(255,255,255,0.82);font-size:1.05rem;max-width:560px">
        Expert tips, guides, and news on loans, credit cards, banking, and business finance in the UAE.
      </p>
    </div>
  </section>

  <div class="container-xl py-5">

    <!-- Category Filter -->
    <?php
    $categories = array_unique(array_column(getBlogPosts(), 'category'));
    sort($categories);
    ?>
    <div class="d-flex flex-wrap gap-2 mb-5" role="navigation" aria-label="Filter blog by category">
      <a href="/blog" class="category-pill <?= !$currentCategory ? 'active' : '' ?>">All</a>
      <?php foreach ($categories as $cat): ?>
      <a href="/blog?category=<?= urlencode($cat) ?>"
         class="category-pill <?= $currentCategory === $cat ? 'active' : '' ?>"
         <?= $currentCategory === $cat ? 'aria-current="page"' : '' ?>>
        <?= htmlspecialchars($cat) ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Blog Grid -->
    <?php if (empty($posts)): ?>
    <p class="text-muted text-center py-5">No articles found in this category yet.</p>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($posts as $post): ?>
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
            <h2 class="blog-card-title" style="font-size:1rem">
              <a href="/blog/<?= $post['slug'] ?>"><?= htmlspecialchars($post['title']) ?></a>
            </h2>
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

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <nav aria-label="Blog pagination" class="mt-5 d-flex justify-content-center">
      <?php
      $baseUrl = '/blog' . ($currentCategory ? '?category=' . urlencode($currentCategory) . '&' : '?');
      if ($currentPage > 1) echo '<link rel="prev" href="' . $baseUrl . 'page=' . ($currentPage - 1) . '">';
      if ($currentPage < $totalPages) echo '<link rel="next" href="' . $baseUrl . 'page=' . ($currentPage + 1) . '">';
      ?>
      <ul class="pagination">
        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= $baseUrl ?>page=<?= $currentPage - 1 ?>">
            <i class="bi bi-chevron-left"></i><span class="visually-hidden">Previous</span>
          </a>
        </li>
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
          <a class="page-link" href="<?= $baseUrl ?>page=<?= $p ?>"
             <?= $p === $currentPage ? 'aria-current="page"' : '' ?>><?= $p ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= $baseUrl ?>page=<?= $currentPage + 1 ?>">
            <span class="visually-hidden">Next</span><i class="bi bi-chevron-right"></i>
          </a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>

  </div>
</main>

<?php include '../includes/footer.php'; ?>
