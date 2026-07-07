<?php
session_start();
require_once 'includes/functions.php';

$pageTitle       = 'Terms of Use | Finoragroup UAE';
$metaDescription = 'Terms of Use for finoragroup.ae — read the conditions governing your use of Finoragroup\'s website and financial services.';
$canonicalUrl    = SITE_URL . '/terms';

include 'includes/header.php';
?>
<main id="main-content">
  <div class="breadcrumb-wrap"><div class="container-xl">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Terms of Use</li>
    </ol>
  </div></div>

  <div class="container-xl py-5">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <h1 class="section-title">Terms of Use</h1>
        <p class="text-muted small">Last updated: <?= date('d F Y') ?></p>

        <div style="line-height:1.85;color:var(--text)">

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">1. Acceptance of Terms</h2>
          <p>By accessing and using finoragroup.ae ("the Website"), you accept and agree to be bound by these Terms of Use. If you do not agree, please discontinue use of this Website immediately.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">2. Nature of Services</h2>
          <p>Finoragroup acts as a financial services intermediary and advisory firm. The information on this Website is provided for general informational purposes only and does not constitute financial, legal, or investment advice. Approval of any financial product is subject to the lending bank's or institution's own criteria and is not guaranteed by Finoragroup.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">3. Eligibility</h2>
          <p>Use of this Website is available to individuals who are at least 18 years of age and legally capable of entering into contracts under UAE law. By using this Website, you represent that you meet these requirements.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">4. Accuracy of Information</h2>
          <p>We strive to ensure all information on this Website is accurate and up to date. However, financial products, interest rates, fees, and terms change frequently. We do not warrant the completeness or accuracy of any information and recommend you verify directly with the relevant bank or institution before making any financial decision.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">5. Intellectual Property</h2>
          <p>All content on this Website — including text, graphics, logos, and images — is the property of Finoragroup and is protected by applicable copyright and intellectual property laws. You may not reproduce, distribute, or create derivative works without prior written consent.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">6. Limitation of Liability</h2>
          <p>To the fullest extent permitted by UAE law, Finoragroup shall not be liable for any direct, indirect, incidental, consequential, or punitive damages arising from your use of this Website or reliance on its content.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">7. Third-Party Links</h2>
          <p>This Website may contain links to third-party websites. These links are provided for convenience only. Finoragroup has no control over the content of those sites and accepts no responsibility for them.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">8. Governing Law</h2>
          <p>These Terms of Use shall be governed by and construed in accordance with the laws of the United Arab Emirates. Any disputes shall be subject to the exclusive jurisdiction of the courts of Dubai, UAE.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">9. Changes to Terms</h2>
          <p>We reserve the right to update these Terms at any time. Continued use of the Website after changes are posted constitutes acceptance of the revised Terms.</p>

          <h2 style="font-size:1.3rem;margin:2rem 0 0.75rem">10. Contact</h2>
          <p>For questions about these Terms, contact us at <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>.</p>

        </div>
      </div>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
