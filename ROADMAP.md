# Roadmap — Ahmed Elementor Addons

Complete checklist mapped against the Elementor Pro widget panel, organized by priority.

## Global Pro Features
- [x] Custom CSS (per Widget, Section, Column, Container & Page — supporting `selector`, restricted to `unfiltered_html` / `manage_options`)
- [x] Conditional WooCommerce Widgets (`widgets/woocommerce/`, loaded only when `class_exists('WooCommerce')`)
- [x] Automated GitHub Actions ZIP release pipeline (triggers on `master` / `main` / `v*` with commit message in release notes)

## Core / Layout / Query
- [x] Search (AJAX Live Search Bar)
- [x] Posts (Post Grid)
- [x] Menu / Nav Menu (Responsive + RTL/LTR dropdowns)
- [x] Form (Lightweight Contact Form with nonce + honeypot)
- [x] Gallery (Responsive Image Gallery + native lightbox)
- [ ] Portfolio (Filterable grid — next sprint)
- [ ] Loop Grid (Custom template query builder — next sprint)
- [ ] Loop Carousel (Dynamic query carousel — next sprint)

## Marketing / Interactive / Content
- [x] Animated Headline (Highlight / Rotating text)
- [x] Price List (Café / Restaurant Menu)
- [x] Price Table (Pricing Table)
- [x] Flip Box
- [x] Call to Action (CTA Banner)
- [x] Off-Canvas (Accessible slide-in panel with Escape close)
- [x] Countdown (Offers & Launches)
- [x] Share Buttons (WhatsApp, X, Facebook, LinkedIn, Copy Link)
- [x] Testimonials Grid
- [x] Team Member Card
- [x] FAQ Accordion
- [x] Icon Box / Feature Box
- [x] Progress Bar / Skill Bar
- [x] Counter (Animated number)
- [x] Tabs (Accessible ARIA tabs)
- [x] Divider (Text / Icon)
- [x] Social Icons
- [x] Alert / Notice Box (Dismissible)
- [x] Back to Top + Scroll Progress Bar
- [x] Before / After Image Comparison Slider
- [x] Breadcrumbs (SEO Schema.org `BreadcrumbList`)
- [x] Popup / Modal Trigger
- [ ] Media Carousel (next sprint)
- [ ] Carousel (Multi-item content carousel — next sprint)

## Advanced / Media / Utility
- [x] Blockquote (with optional X share button)
- [x] Lottie (Lazy-loaded player container)
- [x] Hotspot (Positioned pins with tooltips)
- [x] PayPal Button (External checkout form, zero SDK)
- [x] Code Highlight (Styled `<pre><code>` + Copy button)
- [x] Video Playlist (YouTube / Vimeo switcher)
- [x] Template Embed (Saved Elementor Library template with recursion guard)
- [x] Stripe Button (External Payment Link redirect, zero SDK)
- [x] Progress Tracker (Reading scroll bar)

## Editorial / Social / Sliders
- [x] Table of Contents (TOC — auto-generated from `h2`/`h3` headings)
- [x] Login (Frontend `wp_login_form()` wrapper with redirect & logout state)
- [x] Slides (Hero Slides / Carousel)
- [x] Facebook Button (via `AEA Facebook Embed` — lazy SDK)
- [x] Facebook Comments (via `AEA Facebook Embed` — lazy SDK)
- [x] Facebook Embed (via `AEA Facebook Embed` — lazy SDK)
- [x] Facebook Page (via `AEA Facebook Embed` — lazy SDK)
- [ ] Testimonial Carousel (next sprint)
- [ ] Reviews (Multi-source review cards — next sprint)

## Conditional WooCommerce Suite (`widgets/woocommerce/`)
- [x] Woo Product Grid (category filter + optimized `WP_Query`)
- [x] Woo Product Categories Grid
- [x] Woo Mini Cart (live item count & subtotal)
- [x] Woo Add to Cart Button (custom product ID)
- [x] Woo Product Price & Rating Card
- [x] Woo Sale / Featured Products Grid
