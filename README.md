# Ahmed Elementor Addons

A lightweight, modular, and security-hardened WordPress plugin providing **61 custom Elementor widgets** (**55 Core** + **6 Conditional WooCommerce**), **Custom CSS (`selector`)**, **Sticky & Display Conditions**, and a **GitHub Releases Auto-Updater**.

## Key Features

- **GitHub Auto-Updater:** Checks `releases/latest` every 12 hours via WordPress transient caching (`aea_github_update_cache`) and delivers one-click updates right inside **WordPress Admin → Plugins** with release notes in "View version details".
- **Organized Elementor Panel Categories:** Cleanly grouped into 5 tabs: **AEA General**, **AEA Theme & Layout**, **AEA Marketing & Conversion**, **AEA Media & Interactive**, and **AEA WooCommerce** (auto-shown only when WooCommerce is active).
- **Custom CSS for Elementor Free:** Available under **Advanced → Custom CSS (AEA)** on every Widget, Section, Column, Container, and Page Settings — supports the `selector` keyword.
- **Sticky & Display Conditions:** Available under **Advanced → Sticky & Display (AEA)** for pure CSS `position: sticky` and lightweight visibility rules (login status & UTC date range).
- **Modular & Fast:** Every PHP file is PHPDoc-documented and strictly **under 150 lines**. Assets are split into 6 on-demand bundles (`aea-nav-menu`, `aea-widgets`, `aea-interactive`, `aea-extra`, `aea-pro`, `aea-suite`) with zero heavy external JS libraries.
- **Security Hardened:** `declare(strict_types=1);`, `ABSPATH` guards, capability checks (`unfiltered_html` / `manage_options` for Custom CSS), nonces, honeypot anti-spam, header-injection stripping, open-relay prevention, sanitization, and output escaping.

## Categorized Widget List (61)

### AEA General (13)
Accordion · Tabs · Icon Box · Counter · Progress Bar · Divider · Alert Box · Blockquote · Code Highlight · Dual Color Heading · Timeline · Info List · Copy Box

### AEA Theme & Layout (14)
Nav Menu · Breadcrumbs · AJAX Live Search · Post Grid · Template Embed · Off-Canvas · Table of Contents (TOC) · Progress Tracker · Back to Top · Post Meta & Reading Time · Author Box · Post Navigation · Sitemap · Reading Mode Switch

### AEA Marketing & Conversion (19)
Pricing Table · Price List (Menu) · CTA Banner · Flip Box · Countdown Timer · Testimonials Grid · Team Member Card · Share Buttons · Social Icons · Contact Form · Login Form · PayPal Button · Stripe Button · Popup / Modal · Reviews · Testimonial Carousel · Content Toggle (Monthly/Yearly) · Logo Marquee · WhatsApp Floating Button

### AEA Media & Interactive (9)
Hero Slides · Image Gallery / Lightbox · Before / After Comparison · Video Playlist · Hotspot · Lottie (lazy-loaded) · Animated Headline · Facebook Embed (Button / Comments / Embed / Page — lazy SDK) · Media Carousel

### AEA WooCommerce (6 — Conditional)
Registered automatically only when `class_exists( 'WooCommerce' )` is true:
Woo Product Grid · Woo Product Categories · Woo Mini Cart · Woo Add to Cart Button · Woo Price & Rating Card · Woo Sale / Featured Products

## Custom CSS Usage

In Elementor, edit any element → **Advanced → Custom CSS (AEA)**:

```css
selector {
	border: 1px solid #e5e7eb;
	border-radius: 12px;
}
```

## Installation & Auto-Updates

1. Download `ahmed-elementor-addons.zip` from the **Releases** page.
2. Upload & activate in **WordPress Admin → Plugins → Add New → Upload Plugin** (requires WordPress 6.0+, PHP 7.4+, Elementor 3.10+).
3. Future releases published on GitHub appear automatically inside **WordPress Admin → Plugins** for one-click updates.

## Roadmap

See [ROADMAP.md](ROADMAP.md) for completed milestones and queued future builders.
