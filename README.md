# Ahmed Elementor Addons

A lightweight, modular, and security-hardened WordPress plugin providing custom Elementor widgets as clean alternatives to common paid components.

## Key Features

- **Modular OOP Architecture:** Every widget lives in its own isolated file under `widgets/` for easy maintenance and extension.
- **Performance First:** Styles and scripts are only registered (`wp_register_*`) and enqueued on pages where the specific widget is actively rendered. Zero heavy external JS libraries.
- **Split Asset Bundles:** `aea-nav-menu`, `aea-widgets` (Phase 1–2), and `aea-interactive` (Phase 3–4) load independently on demand.
- **Security Hardened:**
  - `strict_types=1` and isolated PHP namespace (`AEA`).
  - Direct file access blocked (`ABSPATH`).
  - Consistent input sanitization and output escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
  - Nonce verification, honeypot anti-spam, header-injection protection, and open-relay prevention on the Contact Form (`aea_contact_form_recipient` filter).
  - Nonce verification, post type allowlist, and strict result limits (1–10) on AJAX Live Search.
  - Safe external links (`rel="noopener noreferrer"`).
- **RTL/LTR & Accessibility Ready:** Logical CSS properties (`inset-inline-*`, `text-align: start`), `prefers-reduced-motion` support, keyboard navigation, and proper ARIA attributes.
- **Automated Releases:** Pushing to `main` or creating a version tag automatically builds a clean WordPress-ready `.zip` package via GitHub Actions.

## Included Widgets (18)

### Phase 1 & 2 — Core, Marketing & Layout
1. **Nav Menu** — WordPress menu with responsive mobile toggle and RTL/LTR dropdown support.
2. **Pricing Table** — Plan cards with badge, feature list, price, and CTA button.
3. **Testimonials Grid** — Client reviews with avatar, name, role, star rating, and quote.
4. **Post Grid** — Dynamic latest posts grid with featured image, title, excerpt, and link.
5. **Flip Box** — Two-sided hover/focus card for services and highlights.
6. **CTA Banner** — Call-to-action section with title, description, and button.
7. **Team Member Card** — Photo, name, job title, bio, and social links.
8. **Price List (Menu)** — Restaurant/café menu style list with thumbnail, dotted leader, and price.
9. **FAQ Accordion** — Lightweight accessible accordion built with native JS.

### Phase 3 — Media & Dynamic
10. **Hero Slides / Carousel** — Accessible vanilla JS slider with autoplay, arrows, dots, and keyboard support.
11. **Before / After Image Comparison** — Range-based comparison slider with mouse, touch, keyboard, and RTL support.
12. **Animated Headline** — Pure CSS rotating words or animated underline highlight.
13. **Countdown Timer** — Live countdown for offers and launches with expired message fallback.
14. **Breadcrumbs** — SEO-friendly `<nav>` breadcrumbs with Schema.org `BreadcrumbList` microdata.

### Phase 4 — Advanced & Interactive
15. **Contact Form** — Lightweight `wp_mail` form with nonce, honeypot anti-spam, sanitization, and live status messages.
16. **Popup / Modal Trigger** — Accessible dialog modal with backdrop click, `Escape` key close, and focus restoration.
17. **AJAX Live Search Bar** — Debounced vanilla JS search with `AbortController`, nonce check, and query limits.
18. **WooCommerce Product Grid** — Dynamic product grid (automatically registered only when WooCommerce is active).

## Customizing Contact Form Recipient

For security (open-relay prevention), the Contact Form sends submissions to the WordPress admin email by default. Override it via filter:

```php
add_filter( 'aea_contact_form_recipient', static function (): string {
	return 'hello@example.com';
} );
```

## Installation

1. Download the latest `ahmed-elementor-addons.zip` from the **Releases** page.
2. In WordPress Admin, go to **Plugins → Add New → Upload Plugin**.
3. Upload the `.zip` file, install, and activate.
4. Make sure **Elementor** is installed and active.

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Elementor 3.10+
- WooCommerce (optional, required only for the Product Grid widget)

## Automated Release Workflow

To publish a new version:
1. Bump `Version:` in `ahmed-elementor-addons.php` and `AEA_VERSION`.
2. Commit and push to `main`.
3. GitHub Actions runs `build.py`, excludes dev files, and publishes the updated `.zip` to GitHub Releases.

## Roadmap

See [ROADMAP.md](ROADMAP.md) for completed phases and milestones.
