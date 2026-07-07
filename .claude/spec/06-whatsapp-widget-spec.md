# WhatsApp Floating Widget Specification — Finoragroup

## File: `finorasite/includes/whatsapp-widget.php`
Included once per page, just before `</body>` in `footer.php`.

---

## Structure Overview

```
Fixed overlay (bottom-right corner)
  ├── Tooltip label          ("Chat with us on WhatsApp")
  ├── Main WhatsApp button   (circle FAB with WA icon)
  └── Pulse ring animation   (draws attention on page load)
```

---

## 1. Behaviour

- **Always visible** — fixed position, every page, all screen sizes.
- **On click:** opens `https://wa.me/971553236692?text=Hi%20Finoragroup%2C%20I%27d%20like%20to%20know%20more%20about%20your%20services.` in a new tab.
- **Tooltip:** appears on hover (desktop) and on first page load (auto-shows for 3 s then fades out).
- **Pulse animation:** subtle ring expands and fades every 2.5 s to draw the eye; stops after user hovers or clicks (one-time dismissal via JS class).
- **Z-index:** `9999` — above all other elements including the fixed header (`z-index: 1030`).
- **Scroll offset:** stays anchored 24px from the bottom and 24px from the right regardless of scroll position.

---

## 2. HTML Markup

```html
<!-- WhatsApp Floating Widget -->
<div id="wa-widget" aria-label="Chat with us on WhatsApp">

  <!-- Tooltip label -->
  <div id="wa-tooltip" role="tooltip">
    Chat with us on WhatsApp
  </div>

  <!-- Pulse ring (CSS animation layer, no content) -->
  <span class="wa-pulse" aria-hidden="true"></span>

  <!-- Main button -->
  <a id="wa-btn"
     href="https://wa.me/971553236692?text=Hi%20Finoragroup%2C%20I%27d%20like%20to%20know%20more%20about%20your%20services."
     target="_blank"
     rel="noopener noreferrer"
     aria-label="Open WhatsApp chat with Finoragroup">
    <!-- WhatsApp SVG icon (inline — no external CDN dependency) -->
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="28" height="28" fill="#fff" aria-hidden="true">
      <path d="M16 0C7.163 0 0 7.163 0 16c0 2.822.736 5.469 2.027 7.773L0 32l8.484-2.004A15.93 15.93 0 0 0 16 32c8.837 0 16-7.163 16-16S24.837 0 16 0zm0 29.333a13.27 13.27 0 0 1-6.763-1.843l-.485-.287-5.035 1.189 1.22-4.9-.317-.502A13.265 13.265 0 0 1 2.667 16C2.667 8.636 8.636 2.667 16 2.667S29.333 8.636 29.333 16 23.364 29.333 16 29.333zm7.27-9.928c-.398-.199-2.354-1.162-2.72-1.294-.365-.132-.631-.199-.897.2-.265.398-1.029 1.294-1.261 1.56-.232.265-.465.298-.863.1-.398-.2-1.682-.62-3.204-1.977-1.184-1.055-1.983-2.358-2.215-2.756-.232-.398-.025-.613.174-.811.179-.178.398-.465.597-.697.199-.232.265-.398.398-.664.132-.265.066-.498-.033-.697-.1-.199-.897-2.162-1.229-2.96-.324-.778-.653-.673-.897-.685l-.764-.013c-.265 0-.697.1-1.062.498-.365.398-1.394 1.362-1.394 3.322 0 1.96 1.427 3.854 1.626 4.12.199.265 2.808 4.288 6.802 6.015.951.41 1.693.655 2.272.838.954.304 1.823.261 2.51.158.765-.114 2.354-.962 2.686-1.891.332-.929.332-1.725.232-1.891-.099-.165-.365-.265-.763-.464z"/>
    </svg>
  </a>

</div>
```

---

## 3. CSS

```css
/* ── WhatsApp Widget ─────────────────────────────────── */
#wa-widget {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 10px;
}

/* Main button */
#wa-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 56px;
  height: 56px;
  background: #25D366;
  border-radius: 50%;
  box-shadow: 0 4px 16px rgba(37, 211, 102, 0.45);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  text-decoration: none;
}

#wa-btn:hover,
#wa-btn:focus-visible {
  transform: scale(1.1);
  box-shadow: 0 6px 24px rgba(37, 211, 102, 0.6);
  outline: none;
}

/* Tooltip */
#wa-tooltip {
  background: #1a1a1a;
  color: #fff;
  font-size: 13px;
  font-weight: 500;
  white-space: nowrap;
  padding: 6px 12px;
  border-radius: 6px;
  pointer-events: none;
  opacity: 0;
  transform: translateX(8px);
  transition: opacity 0.25s ease, transform 0.25s ease;
}

/* Show tooltip on hover */
#wa-widget:hover #wa-tooltip,
#wa-tooltip.show {
  opacity: 1;
  transform: translateX(0);
}

/* Tooltip arrow (right-pointing) */
#wa-tooltip::after {
  content: '';
  position: absolute;
  right: -6px;
  top: 50%;
  transform: translateY(-50%);
  border: 6px solid transparent;
  border-left-color: #1a1a1a;
  border-right: 0;
}

/* Pulse ring */
.wa-pulse {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background: rgba(37, 211, 102, 0.35);
  animation: wa-pulse 2.5s ease-out infinite;
  pointer-events: none;
}

#wa-widget.no-pulse .wa-pulse {
  animation: none;
  opacity: 0;
}

@keyframes wa-pulse {
  0%   { transform: scale(1);   opacity: 0.6; }
  70%  { transform: scale(1.6); opacity: 0;   }
  100% { transform: scale(1.6); opacity: 0;   }
}

/* Mobile: slightly smaller */
@media (max-width: 575px) {
  #wa-widget {
    bottom: 16px;
    right: 16px;
  }
  #wa-btn {
    width: 50px;
    height: 50px;
  }
  .wa-pulse {
    width: 50px;
    height: 50px;
  }
}
```

---

## 4. JavaScript

```js
// WhatsApp widget — auto-show tooltip on load, stop pulse on interaction
(function () {
  const widget  = document.getElementById('wa-widget');
  const tooltip = document.getElementById('wa-tooltip');
  const btn     = document.getElementById('wa-btn');
  if (!widget || !tooltip || !btn) return;

  // Auto-show tooltip for 3 s on first load
  tooltip.classList.add('show');
  setTimeout(() => tooltip.classList.remove('show'), 3000);

  // Stop pulse ring once user engages
  const stopPulse = () => widget.classList.add('no-pulse');
  btn.addEventListener('mouseenter', stopPulse, { once: true });
  btn.addEventListener('click',      stopPulse, { once: true });
})();
```

Place this block inside the existing IIFE in `assets/js/main.js` or inline in `whatsapp-widget.php` via a `<script>` tag.

---

## 5. PHP Template Pattern

```php
<?php
// includes/whatsapp-widget.php
$waNumber  = '971553236692'; // digits only, no +
$waMessage = rawurlencode('Hi Finoragroup, I\'d like to know more about your services.');
$waLink    = "https://wa.me/{$waNumber}?text={$waMessage}";
?>
<div id="wa-widget" aria-label="Chat with us on WhatsApp">
  <div id="wa-tooltip" role="tooltip">Chat with us on WhatsApp</div>
  <span class="wa-pulse" aria-hidden="true"></span>
  <a id="wa-btn"
     href="<?= htmlspecialchars($waLink) ?>"
     target="_blank"
     rel="noopener noreferrer"
     aria-label="Open WhatsApp chat with Finoragroup">
    <!-- inline SVG as above -->
  </a>
</div>
```

Include in `footer.php` just before `</body>`:
```php
<?php include __DIR__ . '/whatsapp-widget.php'; ?>
```

---

## 6. Configuration Constants

Add to `includes/functions.php` alongside existing constants:
```php
define('SITE_WHATSAPP', '971553236692'); // digits only — used in wa.me link
```

---

## 7. SEO / Accessibility Checklist
- [ ] `<a>` has `aria-label` describing the action and destination
- [ ] SVG icon has `aria-hidden="true"` (decorative)
- [ ] Tooltip uses `role="tooltip"`
- [ ] `target="_blank"` paired with `rel="noopener noreferrer"`
- [ ] Visible focus ring on `#wa-btn` (`:focus-visible` rule)
- [ ] Widget does not obscure page content — `bottom: 24px` clears standard cookie bars
- [ ] No external CDN calls — SVG is inline; no image fetch needed

---

## 8. Notes

- **WhatsApp number** matches `SITE_PHONE` (`+971 55 323 6692`) — same number, different format for the `wa.me` URL.
- **Pre-filled message** reduces friction for the user; customise the text for different landing pages by passing a `$waMessage` variable before including the widget.
- **No cookies / tracking** — the widget itself sets no cookies; the `wa.me` redirect is WhatsApp's own domain.
- **Dark-mode safe** — `#25D366` WhatsApp green is high-contrast on both light and dark backgrounds; no dark-mode overrides needed.
