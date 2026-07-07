<?php
session_start();
require_once 'includes/functions.php';

$pageTitle       = 'Privacy Policy | Finoragroup UAE';
$metaDescription = 'Read Finoragroup\'s privacy policy to understand how we collect, use, and protect your personal data in compliance with UAE data protection regulations.';
$canonicalUrl    = SITE_URL . '/privacy-policy';

include 'includes/header.php';
?>
<main id="main-content">
  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
    </ol>
  </div></div>

  <div class="container-xl py-5">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <h1 class="section-title">Privacy Policy</h1>
        <p class="text-muted small">Last updated: <?= date('d F Y') ?></p>

        <div style="line-height:1.85;color:var(--text)">

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">1. Introduction</h2>
          <p>Finoragroup ("we", "us", or "our") operates the website finoragroup.ae. This Privacy Policy explains how we collect, use, disclose, and protect your personal information when you use our website and services. By using our website, you agree to the terms of this policy.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">2. Information We Collect</h2>
          <p>We may collect the following types of personal information:</p>
          <ul>
            <li><strong>Identity Data:</strong> Full name, nationality, date of birth</li>
            <li><strong>Contact Data:</strong> Email address, phone number, postal address</li>
            <li><strong>Financial Data:</strong> Salary, loan requirements, employment status (as provided voluntarily through our enquiry forms)</li>
            <li><strong>Technical Data:</strong> IP address, browser type and version, time zone, pages visited</li>
            <li><strong>Usage Data:</strong> How you use our website, pages you visit, time spent</li>
            <li><strong>Marketing Data:</strong> Your preferences for receiving marketing communications from us</li>
          </ul>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">3. How We Use Your Information</h2>
          <p>We use your personal information to:</p>
          <ul>
            <li>Respond to your enquiries and provide the financial services you have requested</li>
            <li>Match you with suitable banking and financial products</li>
            <li>Send you information about our services (where you have consented)</li>
            <li>Improve our website and services</li>
            <li>Comply with legal and regulatory obligations under UAE law</li>
          </ul>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">4. Sharing Your Information</h2>
          <p>We do not sell your personal information to third parties. We may share your information with:</p>
          <ul>
            <li><strong>Banks and Lenders:</strong> Only with your explicit consent, to process your financial application</li>
            <li><strong>Service Providers:</strong> Trusted partners who assist in operating our website and business (under strict confidentiality agreements)</li>
            <li><strong>Regulatory Authorities:</strong> As required by UAE law</li>
          </ul>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">5. Data Security</h2>
          <p>We implement appropriate technical and organisational security measures to protect your personal data against unauthorised access, alteration, disclosure, or destruction. Our website uses SSL encryption for all data transmissions.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">6. Cookies</h2>
          <p>We use cookies and similar tracking technologies to enhance your experience on our website. Cookies we use include:</p>
          <ul>
            <li><strong>Essential Cookies:</strong> Required for the website to function properly</li>
            <li><strong>Analytics Cookies:</strong> Google Analytics to understand how visitors use our site</li>
          </ul>
          <p>You can control cookies through your browser settings. Disabling certain cookies may affect website functionality.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">7. Data Retention</h2>
          <p>We retain your personal data for as long as necessary to fulfil the purposes for which it was collected, or as required by applicable UAE law. Enquiry data is retained for up to 2 years unless you request deletion.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">8. Your Rights</h2>
          <p>Under applicable UAE data protection regulations, you have the right to:</p>
          <ul>
            <li>Access the personal data we hold about you</li>
            <li>Request correction of inaccurate data</li>
            <li>Request deletion of your data (subject to legal retention requirements)</li>
            <li>Withdraw consent to marketing communications at any time</li>
          </ul>
          <p>To exercise any of these rights, contact us at <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">9. Third-Party Links</h2>
          <p>Our website may contain links to third-party websites. We are not responsible for the privacy practices of those sites and encourage you to read their privacy policies.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">10. Changes to This Policy</h2>
          <p>We may update this Privacy Policy periodically. We will notify you of significant changes by posting the updated policy on this page with a revised date.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">11. Contact Us</h2>
          <p>If you have questions about this Privacy Policy or our data practices, contact us at:</p>
          <address style="font-style:normal;background:var(--light-bg);padding:1.5rem;border-radius:10px;margin-top:0.5rem">
            <strong>Finoragroup</strong><br>
            [Office Address], Dubai, UAE<br>
            Email: <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a><br>
            Phone: <a href="tel:<?= SITE_PHONE ?>"><?= SITE_PHONE ?></a>
          </address>

        </div>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
