<?php
/**
 * Renders all <head> meta tags for SEO, OG, Twitter Card
 */
function renderMeta(string $title, string $description, string $canonical, string $ogImage = ''): void {
    if (!$ogImage) {
        $ogImage = SITE_URL . '/assets/images/og-image.jpg';
    }
    $title       = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
    $canonical   = htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8');
    $ogImage     = htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8');
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title><?= $title ?></title>
    <meta name="description" content="<?= $description ?>">
    <link rel="canonical" href="<?= $canonical ?>">

    <!-- Robots -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="<?= $canonical ?>">
    <meta property="og:title"       content="<?= $title ?>">
    <meta property="og:description" content="<?= $description ?>">
    <meta property="og:image"       content="<?= $ogImage ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height"content="630">
    <meta property="og:site_name"   content="Finoragroup">
    <meta property="og:locale"      content="en_AE">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?= $title ?>">
    <meta name="twitter:description" content="<?= $description ?>">
    <meta name="twitter:image"       content="<?= $ogImage ?>">

    <!-- Hreflang -->
    <link rel="alternate" hreflang="en" href="<?= $canonical ?>">
    <link rel="alternate" hreflang="x-default" href="<?= $canonical ?>">

    <!-- Favicon -->
    <link rel="icon"             href="/assets/images/favicon.ico" sizes="32x32">
    <link rel="icon"             href="/assets/images/favicon.png" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">

    <!-- Google Fonts: Inter + Poppins (self-hosted, no external request) -->
    <link rel="stylesheet" href="/assets/css/fonts.css">

    <!-- Bootstrap 5.3 CSS (local) -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">

    <!-- Bootstrap Icons 1.11.3 (local) -->
    <link rel="stylesheet" href="/assets/css/bootstrap-icons.min.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php
}
