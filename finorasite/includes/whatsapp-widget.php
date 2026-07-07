<?php
// includes/whatsapp-widget.php — floating WhatsApp FAB, included once per page via footer.php
$waMessage = rawurlencode("Hi Finoragroup, I'd like to know more about your services.");
$waLink    = 'https://wa.me/' . SITE_WHATSAPP . '?text=' . $waMessage;
?>
<div id="wa-widget" aria-label="Chat with us on WhatsApp">
  <div id="wa-tooltip" role="tooltip">Chat with us on WhatsApp</div>
  <div class="wa-btn-wrap">
    <span class="wa-pulse" aria-hidden="true"></span>
    <a id="wa-btn"
       href="<?= htmlspecialchars($waLink) ?>"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Open WhatsApp chat with Finoragroup">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="28" height="28"
           fill="#fff" aria-hidden="true" focusable="false">
        <path d="M16 0C7.163 0 0 7.163 0 16c0 2.822.736 5.469 2.027 7.773L0 32l8.484-2.004A15.93
          15.93 0 0 0 16 32c8.837 0 16-7.163 16-16S24.837 0 16 0zm0 29.333a13.27 13.27 0 0
          1-6.763-1.843l-.485-.287-5.035 1.189 1.22-4.9-.317-.502A13.265 13.265 0 0 1
          2.667 16C2.667 8.636 8.636 2.667 16 2.667S29.333 8.636 29.333 16 23.364 29.333 16
          29.333zm7.27-9.928c-.398-.199-2.354-1.162-2.72-1.294-.365-.132-.631-.199-.897.2-.265.398-1.029
          1.294-1.261 1.56-.232.265-.465.298-.863.1-.398-.2-1.682-.62-3.204-1.977-1.184-1.055-1.983-2.358-2.215-2.756-.232-.398-.025-.613.174-.811.179-.178.398-.465.597-.697.199-.232.265-.398.398-.664.132-.265.066-.498-.033-.697-.1-.199-.897-2.162-1.229-2.96-.324-.778-.653-.673-.897-.685l-.764-.013c-.265
          0-.697.1-1.062.498-.365.398-1.394 1.362-1.394 3.322 0 1.96 1.427 3.854 1.626
          4.12.199.265 2.808 4.288 6.802 6.015.951.41 1.693.655 2.272.838.954.304 1.823.261
          2.51.158.765-.114 2.354-.962 2.686-1.891.332-.929.332-1.725.232-1.891-.099-.165-.365-.265-.763-.464z"/>
      </svg>
    </a>
  </div>
</div>
