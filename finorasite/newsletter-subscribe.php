<?php
/**
 * Newsletter subscription handler
 */
session_start();
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

if (!verifyCsrfToken($_POST['csrf'] ?? '')) {
    header('Location: /');
    exit;
}

$email = sanitize($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /');
    exit;
}

// Store email to flat file (replace with DB or email service later)
$logFile = __DIR__ . '/storage/newsletter.log';
if (!is_dir(dirname($logFile))) {
    mkdir(dirname($logFile), 0750, true);
}
file_put_contents(
    $logFile,
    date('Y-m-d H:i:s') . ' | ' . $email . "\n",
    FILE_APPEND | LOCK_EX
);

// Notify admin
$body    = "New newsletter subscriber: $email\nDate: " . date('d M Y H:i');
$headers = "From: noreply@finoragroup.ae\r\nContent-Type: text/plain; charset=UTF-8";
mail(SITE_EMAIL, 'Finoragroup Newsletter Subscriber', $body, $headers);

$_SESSION['newsletter_success'] = true;
$referer = $_SERVER['HTTP_REFERER'] ?? '/';
header('Location: ' . $referer);
exit;
