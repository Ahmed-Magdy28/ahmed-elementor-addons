# Ahmed Elementor Addons

A lightweight, modular, and security-hardened WordPress plugin providing **82 custom Elementor widgets** (**55 Core** + **27 Conditional WooCommerce**), **Custom CSS (`selector`)**, **Sticky & Display Conditions**, a **GitHub Releases Auto-Updater**, and a **local QA suite (`test.py`)**.

## Key Features

- **GitHub Auto-Updater:** Checks `releases/latest` every 12 hours via transient cache (`aea_github_update_cache`) for one-click updates in **WordPress Admin → Plugins**.
- **Organized Elementor Panel Tabs:** `AEA General`, `AEA Theme & Layout`, `AEA Marketing & Conversion`, `AEA Media & Interactive`, and `AEA WooCommerce` (loaded only when WooCommerce is active).
- **Custom CSS for Elementor Free:** **Advanced → Custom CSS (AEA)** on Widgets, Sections, Columns, Containers & Page Settings — supports `selector`.
- **Sticky & Display Conditions:** **Advanced → Sticky & Display (AEA)** for CSS `position: sticky` and login-status / UTC date-range visibility rules.
- **Modular & Fast:** Every PHP file is PHPDoc-documented and strictly **under 150 lines**. Assets load strictly on-demand via `wp_register_*` with zero heavy external JS libraries.
- **Security Hardened:** `declare(strict_types=1);`, `ABSPATH` guards, capability checks, nonces, honeypot anti-spam, header-injection stripping, sanitization, and escaping.

## Running Local Tests (`python test.py`)

Before pushing changes, run the pre-push QA suite:

```bash
python test.py
```

It validates:
- PHP syntax (`php -l` if PHP CLI is available)
- `< 150` lines limit across every `.php` file
- `ABSPATH` guards and absence of risky functions (`eval`, `exec`, `shell_exec`, `unserialize`, `extract`)
- Widget file and CSS/JS asset registration integrity
- `Version:` header matching `AEA_VERSION`
- Clean `build.py` ZIP packaging under `ahmed-elementor-addons/` with dev files excluded

GitHub Actions automatically runs `python test.py` before publishing any Release.

## Widget Categories (82 Total)

- **AEA General (13):** Accordion · Tabs · Icon Box · Counter · Progress Bar · Divider · Alert · Blockquote · Code Highlight · Dual Color Heading · Timeline · Info List · Copy Box
- **AEA Theme & Layout (14):** Nav Menu · Breadcrumbs · AJAX Live Search · Post Grid · Template Embed · Off-Canvas · Table of Contents · Progress Tracker · Back to Top · Post Meta & Reading Time · Author Box · Post Navigation · Sitemap · Reading Mode Switch
- **AEA Marketing & Conversion (19):** Pricing Table · Price List · CTA Banner · Flip Box · Countdown · Testimonials · Team Member · Share Buttons · Social Icons · Contact Form · Login Form · PayPal Button · Stripe Button · Popup / Modal · Reviews · Testimonial Carousel · Content Toggle · Logo Marquee · WhatsApp Floating Button
- **AEA Media & Interactive (9):** Hero Slides · Image Gallery / Lightbox · Before / After · Video Playlist · Hotspot · Lottie · Animated Headline · Facebook Embed (lazy SDK) · Media Carousel
- **AEA WooCommerce (27 — Conditional):** Menu Cart · Product Grid · Product Categories · Sale/Featured Products · Price & Rating Card · Custom Add to Cart · Archive Products · Archive Description · Woo Breadcrumbs · Woo Pages · Product Title · Product Images · Product Price · Single Add to Cart · Product Rating · Product Stock · Product Meta · Short Description · Product Data Tabs · Additional Info · Related Products · Upsells · Checkout · Cart · My Account · Purchase Summary · Woo Notices

## Installation

1. Download `ahmed-elementor-addons.zip` from the **Releases** page.
2. Upload & activate in **WordPress Admin → Plugins → Add New → Upload Plugin** (requires WordPress 6.0+, PHP 7.4+, Elementor 3.10+).
3. Future releases update automatically inside WordPress Plugins.
