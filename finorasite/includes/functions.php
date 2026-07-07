<?php
/**
 * Core utility functions for Finoragroup website
 */

define('SITE_NAME',      'Finoragroup');
define('SITE_TAGLINE',   'Commercial Brokers');
define('SITE_URL',       'https://finoragroup.ae');
define('SITE_EMAIL',     'info@finoragroup.ae');
define('SITE_PHONE',     '+971 55 323 6692');
define('SITE_WHATSAPP',  '971553236692'); // digits only — wa.me link format
define('GA_ID',          'G-XXXXXXXXXX');

function getBlogPosts(): array {
    static $posts = null;
    if ($posts === null) {
        $posts = require __DIR__ . '/blog-data.php';
    }
    return $posts;
}

function getBlogPost(string $slug): ?array {
    foreach (getBlogPosts() as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}

function getLatestPosts(int $limit = 3): array {
    $posts = getBlogPosts();
    usort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
    return array_slice($posts, 0, $limit);
}

function getServices(): array {
    return [
        ['slug' => 'credit-cards',            'icon' => 'bi-credit-card-2-front', 'title' => 'Credit Cards',            'desc' => 'Compare and apply for UAE credit cards with the best rewards, cashback, and low-interest rates.'],
        ['slug' => 'personal-account-opening', 'icon' => 'bi-person-vcard',        'title' => 'Personal Account Opening','desc' => 'Open a personal bank account in the UAE quickly with full assistance from our expert team.'],
        ['slug' => 'personal-loan',            'icon' => 'bi-cash-coin',            'title' => 'Personal Loan',            'desc' => 'Competitive interest rates, flexible tenures, and fast disbursement for personal loans.'],
        ['slug' => 'company-account-opening',  'icon' => 'bi-building',             'title' => 'Company Account Opening', 'desc' => 'Hassle-free corporate bank account setup for mainland, free zone, and offshore companies.'],
        ['slug' => 'business-loans',           'icon' => 'bi-briefcase',            'title' => 'Business Loans',          'desc' => 'Working capital, expansion finance, and SME business loans tailored for UAE businesses.'],
        ['slug' => 'home-loan-mortgage',       'icon' => 'bi-house-door',           'title' => 'Home Loan & Mortgage',    'desc' => 'Competitive mortgage solutions for residents and expats looking to buy property in the UAE.'],
    ];
}

function getBlogImgSrc(string $slug): string {
    $dir = dirname(__DIR__) . '/assets/images/blog/';
    foreach (['.jpg', '.webp', '.svg'] as $ext) {
        if (file_exists($dir . $slug . $ext)) {
            return '/assets/images/blog/' . $slug . $ext;
        }
    }
    return '/assets/images/blog/placeholder.svg';
}

function getCurrentUrl(): string {
    $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    return $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

function sanitize(string $str): string {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
