<?php
/**
 * Enquiry & Contact Form Handler
 * Validates input, sends notification email, redirects with flash message.
 */
session_start();
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact');
    exit;
}

// CSRF check
if (!verifyCsrfToken($_POST['csrf'] ?? '')) {
    $_SESSION['contact_error'] = 'Security token mismatch. Please try again.';
    header('Location: ' . ($_POST['redirect'] ?? '/contact'));
    exit;
}

// Determine redirect target
$redirect = '/contact';
if (!empty($_POST['redirect'])) {
    $allowed = ['/contact', '/services/personal-loan', '/services/credit-cards',
                '/services/personal-account-opening', '/services/company-account-opening',
                '/services/business-loans', '/services/home-loan-mortgage'];
    if (in_array($_POST['redirect'], $allowed, true)) {
        $redirect = $_POST['redirect'];
    }
}

// Collect and sanitize inputs
$name    = sanitize($_POST['name']    ?? '');
$phone   = sanitize($_POST['phone']   ?? '');
$email   = sanitize($_POST['email']   ?? '');
$service = sanitize($_POST['service'] ?? 'general-enquiry');
$message = sanitize($_POST['message'] ?? '');

// Additional optional fields
$salary         = sanitize($_POST['salary']          ?? '');
$amount         = sanitize($_POST['amount']          ?? '');
$company        = sanitize($_POST['company']         ?? '');
$residency      = sanitize($_POST['residency']       ?? '');
$nationality    = sanitize($_POST['nationality']     ?? '');
$companyType    = sanitize($_POST['company_type']    ?? '');
$cardType       = sanitize($_POST['card_type']       ?? '');
$revenue        = sanitize($_POST['revenue']         ?? '');
$propertyValue  = sanitize($_POST['property_value']  ?? '');
$income         = sanitize($_POST['income']          ?? '');
$serviceInterest= sanitize($_POST['service_interest']?? '');

// Validate required fields
$errors = [];
if (strlen($name) < 2)           { $errors[] = 'Please enter your full name.'; }
if (strlen($phone) < 7)          { $errors[] = 'Please enter a valid phone number.'; }
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }

if (!empty($errors)) {
    $_SESSION['contact_error'] = implode(' ', $errors);
    header('Location: ' . $redirect);
    exit;
}

// Build email body
$serviceLabel  = ucwords(str_replace('-', ' ', $service));
$submittedTime = date('d M Y, H:i') . ' (server time)';

$body  = "New Enquiry Received — Finoragroup\n";
$body .= str_repeat('=', 50) . "\n\n";
$body .= "Service:      $serviceLabel\n";
$body .= "Submitted:    $submittedTime\n\n";
$body .= "--- Contact Details ---\n";
$body .= "Name:         $name\n";
$body .= "Phone:        $phone\n";
$body .= "Email:        $email\n";
if ($company)        $body .= "Company:      $company\n";
if ($nationality)    $body .= "Nationality:  $nationality\n";
if ($residency)      $body .= "Residency:    $residency\n";
if ($companyType)    $body .= "Company Type: $companyType\n";
if ($cardType)       $body .= "Card Type:    $cardType\n";
if ($salary)         $body .= "Monthly Salary: AED $salary\n";
if ($income)         $body .= "Monthly Income: AED $income\n";
if ($revenue)        $body .= "Annual Revenue: AED $revenue\n";
if ($amount)         $body .= "Loan Amount:    AED $amount\n";
if ($propertyValue)  $body .= "Property Value: AED $propertyValue\n";
if ($serviceInterest)$body .= "Service Interest: $serviceInterest\n";
if ($message) {
    $body .= "\n--- Message ---\n$message\n";
}
$body .= "\n" . str_repeat('-', 50) . "\n";
$body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";

$to      = SITE_EMAIL;
$subject = "Finoragroup Enquiry: $serviceLabel — $name";
$headers = implode("\r\n", [
    'From: noreply@finoragroup.ae',
    'Reply-To: ' . ($email ?: SITE_EMAIL),
    'X-Mailer: PHP/' . PHP_VERSION,
    'Content-Type: text/plain; charset=UTF-8',
]);

$sent = mail($to, $subject, $body, $headers);

// Optionally log to a flat file (fallback if mail() unavailable in dev)
$logFile = __DIR__ . '/storage/enquiries.log';
if (!is_dir(dirname($logFile))) {
    mkdir(dirname($logFile), 0750, true);
}
file_put_contents($logFile, "[{$submittedTime}] {$name} | {$phone} | {$service}\n", FILE_APPEND | LOCK_EX);

$_SESSION['contact_success'] = true;
header('Location: ' . $redirect);
exit;
