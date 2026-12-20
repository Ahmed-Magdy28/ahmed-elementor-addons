# Ahmed Elementor Addons

A lightweight, modular, and security-hardened WordPress plugin providing **46 custom Elementor widgets** (**40 Core** + **6 Conditional WooCommerce**) plus a **Custom CSS** module for Elementor Free.

## Key Features

- **Custom CSS for Elementor Free:** Add scoped CSS to any **Widget, Section, Column, Container, or Page** under **Advanced → Custom CSS (AEA)** with full `selector` keyword support.
- **Modular OOP Architecture:** Every PHP file is PHPDoc-documented and strictly **under 150 lines**.
- **Performance First:** Assets are split into 5 on-demand bundles (`aea-nav-menu`, `aea-widgets`, `aea-interactive`, `aea-extra`, `aea-pro`) loaded only where widgets render. External players (Lottie, Facebook SDK) load lazily via `IntersectionObserver`.
- **Automatic WooCommerce Detection:** Widgets under `widgets/woocommerce/` and **Ahmed Addons — Woo** register only when `class_exists( 'WooCommerce' )` is true.
- **Security Hardened:**
  - `declare(strict_types=1);`, `ABSPATH` guards, isolated `AEA` namespaces.
  - Consistent sanitization & escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
  - Custom CSS restricted to `unfiltered_html` / `manage_options` with dangerous sequences stripped (`</style>`, `expression(`, `javascript:`, `vbscript:`).
  - Nonce verification, honeypot anti-spam, header-injection stripping, and open-relay prevention on Contact Form.
  - Nonce verification, post-type allowlist, and strict `1–10` limits on AJAX Live Search.
- **RTL/LTR & Accessibility Ready:** Logical CSS properties (`inset-inline-*`, `text-align: start`), `prefers-reduced-motion`, keyboard navigation, and ARIA attributes.
- **Automated GitHub Releases:** Pushing to `master` (or `main` / `v*` tags) runs `build.py` and creates/updates a GitHub Release with the latest commit message in the release notes.

## Using Custom CSS (with `selector`)

Open any **Widget, Section, Column, or Container** in Elementor → **Advanced → Custom CSS (AEA)** and write CSS using the `selector` keyword:

```css
selector {
	border: 1px solid #e5e7eb;
	border-radius: 12px;
}

selector .aea-post-title {
	color: #2563eb;
}
```

Page-level CSS is also available in **Elementor Page Settings → Advanced → Custom CSS (AEA)**. Only users with `unfiltered_html` or `manage_options` can edit/save custom CSS.

## Core Widgets (40)

### Layout, Query & Core
- **Nav Menu** · **Pricing Table** · **Testimonials Grid** · **Post Grid** · **Flip Box** · **CTA Banner** · **Team Member Card** · **Price List (Menu)** · **FAQ Accordion** · **Breadcrumbs** · **Template Embed**

### Interactive & Forms
- **Hero Slides / Carousel** · **Before / After Comparison** · **Animated Headline** · **Countdown Timer** · **Contact Form** · **Popup / Modal** · **AJAX Live Search** · **Off-Canvas Panel** · **Login Form** · **Hotspot**

### Content, Media & Utility
- **Icon Box** · **Progress Bar** · **Counter** · **Image Gallery / Lightbox** · **Tabs** · **Divider** · **Social Icons** · **Alert Box** · **Back to Top** · **Blockquote** · **Progress Tracker** · **Table of Contents (TOC)** · **Share Buttons** · **Video Playlist** · **Code Highlight** · **PayPal Button** · **Stripe Button** · **Lottie** (lazy-loaded) · **Facebook Embed** (Button / Comments / Embed / Page — lazy SDK)

## WooCommerce Widgets (6 — Conditional)

Automatically enabled under **Ahmed Addons — Woo** when WooCommerce is active:
- **Woo Product Grid** · **Woo Product Categories** · **Woo Mini Cart** · **Woo Add to Cart Button** · **Woo Price & Rating Card** · **Woo Sale / Featured Products**

## Installation

1. Download `ahmed-elementor-addons.zip` from the **Releases** page.
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**.
3. Upload, install, and activate (requires **Elementor** 3.10+, **WordPress** 6.0+, **PHP** 7.4+).

## Roadmap

See [ROADMAP.md](ROADMAP.md) for completed items and queued next-sprint builders (Portfolio, Loop Grid, Loop Carousel, Media Carousel, Carousel, Testimonial Carousel, Reviews).
