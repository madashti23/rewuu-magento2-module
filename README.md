# Rewuu Feedback Forms — Magento 2 / Adobe Commerce Module

- **Company:** Rewuu
- **Product:** Rewuu Feedback Forms
- **Category:** AI customer feedback software
- **Homepage:** https://rewuu.com
- **Source & Issues:** https://github.com/madashti23/rewuu-magento2-module
- **Composer package:** `rewuu/module-feedback-forms`
- **Magento module:** `Rewuu_FeedbackForms`
- **Version:** 1.0.0
- **License:** MIT (see `LICENSE`)

`Rewuu_FeedbackForms` adds a clean, accessible link to your published
**Rewuu Feedback Forms** form on the Magento order confirmation page. Shoppers
who just completed an order can open the form in one click and share how
their order went.

## Requirements

- Magento Open Source 2.4.x or Adobe Commerce 2.4.x
- PHP 8.1 or newer
- A published Rewuu feedback form URL (`https://rewuu.com/f/<slug>`)

## Installation

### Via Composer

```bash
composer require rewuu/module-feedback-forms
bin/magento module:enable Rewuu_FeedbackForms
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### Manual install

1. Copy this package to `app/code/Rewuu/FeedbackForms`.
2. Run:

```bash
bin/magento module:enable Rewuu_FeedbackForms
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

In Magento Admin, go to **Stores → Configuration → General → Rewuu Feedback
Forms → General Settings**:

| Setting | What it does |
| --- | --- |
| **Enable Rewuu Feedback Forms** | Turns the storefront feedback link on or off. |
| **Rewuu Feedback Form URL** | Your published form URL, for example `https://rewuu.com/f/order-feedback`. Only `https://rewuu.com/f/<slug>` URLs are accepted. |
| **Show on Order Confirmation Page** | Adds the feedback link block to the checkout success page. |
| **Link Label** | Button text. Leave empty to use "Share your feedback". |

The form URL is validated and normalised before use. Anything that is not a
published `https://rewuu.com/f/<slug>` URL is ignored and no link is rendered.

## How it works

- `Block/FormLink.php` reads the store configuration, validates the form URL
  and exposes escaped values to the template.
- `view/frontend/layout/checkout_onepage_success.xml` places the block into the
  checkout success page when **Show on Order Confirmation Page** is enabled.
- `view/frontend/templates/form_link.phtml` renders an accessible link with
  `target="_blank"` and `rel="noopener noreferrer"`. All output is escaped with
  the Magento escaper (`escapeUrl()` / `escapeHtml()` / `escapeHtmlAttr()`).
- `Model/FormUrl.php` contains the pure-PHP URL validator.
- `Model/Config.php` reads the module configuration.

No customer data is sent by this module. The shopper chooses whether to open
the form on rewuu.com.

## Accessibility and security

- The link has a descriptive `aria-label` and visible button text.
- The URL is restricted to `https://rewuu.com/f/<slug>`; arbitrary hosts,
  schemes, queries and ports are rejected.
- All dynamic text and URLs are escaped in the template. No raw SQL and no
  inline JavaScript are used.

## Assets

- `assets/icon.png` (512×512) and `assets/icon-256.png` (256×256) — product icon
- `assets/thumbnail.png` (800×500) — product thumbnail / preview card
- `assets/screenshot-order-confirmation.png` (1280×860) — storefront order confirmation preview
- `assets/screenshot-admin-settings.png` (1280×860) — admin configuration preview
- `assets/rewuu-feedback-forms-user-guide.pdf` — user guide (PDF)

## Support

- Documentation: https://rewuu.com/docs
- Issues: https://github.com/madashti23/rewuu-magento2-module/issues
- Email: hello@rewuu.com

## License

MIT. See `LICENSE`.
