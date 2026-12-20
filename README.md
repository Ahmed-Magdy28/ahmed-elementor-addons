# Ahmed Elementor Addons

A lightweight, modular, and security-hardened WordPress plugin providing **32 custom Elementor widgets** (**26 Core** + **6 Conditional WooCommerce**) as clean alternatives to common paid components.

## Key Features

- **Modular OOP Architecture:** Every PHP file is cleanly structured, PHPDoc-documented, and kept under 150 lines.
- **Performance First:** Assets are split into 4 on-demand bundles (`aea-nav-menu`, `aea-widgets`, `aea-interactive`, `aea-extra`) and loaded only when a widget using them is rendered. Zero heavy external JS libraries.
- **Automatic WooCommerce Detection:** Widgets in `widgets/woocommerce/` and the **Ahmed Addons — Woo** category register automatically only when `class_exists( 'WooCommerce' )` is true — never causing errors on sites without WooCommerce.
- **Security Hardened:**
  - `declare(strict_types=1);`, `ABSPATH` guards, and isolated `AEA` namespaces.
  - Consistent sanitization & escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
  - Nonce verification, honeypot anti-spam, header-injection protection, and open-relay prevention on the Contact Form (`aea_contact_form_recipient` filter).
  - Nonce verification, post-type allowlist, and strict result limits (1–10) on AJAX Live Search.
  - Safe external links (`rel="noopener noreferrer"`).
- **RTL/LTR & Accessibility Ready:** Logical CSS properties (`inset-inline-*`, `text-align: start`), `prefers-reduced-motion` support, keyboard navigation, and ARIA attributes.
- **Automated GitHub Releases:** Pushing to `master` (or `main` / `v*` tags) automatically builds a WordPress-ready `.zip` via `build.py` and creates/updates a GitHub Release with the latest commit message in the release notes.

## Core Widgets (26)

1. **Nav Menu** — Responsive menu with mobile toggle and RTL/LTR dropdown support.
2. **Pricing Table** — Plan cards with badge, feature list, price, and CTA button.
3. **Testimonials Grid** — Client reviews with avatar, role, star rating, and quote.
4. **Post Grid** — Dynamic posts grid with optimized `WP_Query` and lazy thumbnails.
5. **Flip Box** — Two-sided hover/focus card.
6. **CTA Banner** — Call-to-action banner with heading, description, and button.
7. **Team Member Card** — Photo, name, role, bio, and social links.
8. **Price List (Menu)** — Restaurant/café list with thumbnail, dotted leader, and price.
9. **FAQ Accordion** — Accessible native JS accordion.
10. **Hero Slides / Carousel** — Vanilla JS slider with autoplay, arrows, dots, and keyboard support.
11. **Before / After Comparison** — Range-based slider with mouse, touch, keyboard, and RTL support.
12. **Animated Headline** — Pure CSS rotating words or animated underline highlight.
13. **Countdown Timer** — Live countdown timer with expired message fallback.
14. **Breadcrumbs** — SEO-friendly Schema.org `BreadcrumbList` navigation.
15. **Contact Form** — Lightweight `wp_mail` form with nonce, honeypot, and status region.
16. **Popup / Modal Trigger** — Accessible dialog with backdrop close, `Escape`, and focus restore.
17. **AJAX Live Search Bar** — Debounced vanilla JS search with `AbortController`.
18. **Icon Box / Feature Box** — Icon, heading, description, and optional link.
19. **Progress Bar / Skill Bar** — Accessible ARIA progress bar with custom color.
20. **Counter** — Scroll-triggered animated number counter (`IntersectionObserver`).
21. **Image Gallery / Lightbox** — Responsive gallery with lightweight native modal.
22. **Tabs** — Accessible ARIA tabs with keyboard arrow navigation.
23. **Divider** — Horizontal divider with optional centered text or icon.
24. **Social Icons** — Accessible social links with safe external attributes.
25. **Alert / Notice Box** — Info/Success/Warning/Danger dismissible notice.
26. **Back to Top & Scroll Progress** — Smooth floating button with optional reading-progress bar.

## WooCommerce Widgets (6 — Conditional)

Automatically enabled under **Ahmed Addons — Woo** when WooCommerce is active:

1. **Woo Product Grid** — Category filter, sorting, and optimized `WP_Query`.
2. **Woo Product Categories** — Thumbnail category grid with optional product counts.
3. **Woo Mini Cart** — Cart link with live item count badge and optional subtotal.
4. **Woo Add to Cart Button** — Custom button targeting any WooCommerce product ID.
5. **Woo Price & Rating Card** — Focused product price, star rating, and link card.
6. **Woo Sale / Featured Products** — Dynamic grid powered by `wc_get_products()`.

## Customizing Contact Form Recipient

By default, submissions are sent to the WordPress admin email to prevent open-relay abuse. Override it via filter:

```php
add_filter( 'aea_contact_form_recipient', static function (): string {
	return 'hello@example.com';
} );
```

## Installation

1. Download `ahmed-elementor-addons.zip` from the **Releases** page.
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**.
3. Upload, install, and activate (requires **Elementor** 3.10+, **WordPress** 6.0+, **PHP** 7.4+).

## Automated Release Workflow

To publish a new version:
1. Bump `Version:` in `ahmed-elementor-addons.php` and `AEA_VERSION`.
2. Commit and push to `master` (or create a `v*` tag).
3. GitHub Actions runs `build.py`, excludes dev files, includes the latest commit message in `release_notes.md`, and publishes/updates the release with `ahmed-elementor-addons.zip`.

## Roadmap

See [ROADMAP.md](ROADMAP.md) for the complete milestone checklist.
