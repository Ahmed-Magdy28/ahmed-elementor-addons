# Ahmed Elementor Addons

All-in-one lightweight Elementor & WooCommerce toolkit featuring **82 native-tab widgets** (**55 Core** + **27 Conditional WooCommerce**), **Custom CSS (`selector`)**, **Custom HTML Attributes**, **Motion Effects (Scrolling, Mouse & Sticky)**, **Sticky & Display Conditions**, a **GitHub Releases Auto-Updater**, and a **local QA suite (`test.py`)**—built with strict security and on-demand performance.

## Native Elementor Panel Tabs (82 Widgets)

Every widget is prefixed with **`AEA`** so it is immediately distinguishable from Elementor's built-in/locked widgets:

| Native Elementor Tab | Slug | Count | Widgets |
| :--- | :--- | :---: | :--- |
| **Basic** | `basic` | 6 | Dual Color Heading, Icon Box, Alert, Divider, Copy Box, Info List |
| **General** | `general` | 17 | Accordion, Tabs, Counter, Progress Bar, Blockquote, Code Highlight, Image Gallery/Lightbox, Testimonial Carousel, Testimonials, Reviews, Timeline, Logo Marquee, Content Toggle, WhatsApp FAB, Reading Mode Switch, Social Icons, Team Member |
| **Pro** | `pro-elements` | 21 | Pricing Table, Price List, Flip Box, CTA Banner, Countdown, Animated Headline, Share Buttons, Contact Form, Login Form, Hotspot, Lottie, Video Playlist, Media Carousel, Hero Slides, Before/After Comparison, PayPal Button, Stripe Button, Off-Canvas, Template Embed, Facebook Embed, Popup/Modal |
| **Site** | `theme-elements` | 7 | Nav Menu, AJAX Live Search, Breadcrumbs, Post Grid, Sitemap, Progress Tracker, Back to Top |
| **Single** | `theme-elements-single` | 4 | Post Meta & Reading Time, Author Box, Post Navigation, Table of Contents |
| **WooCommerce** *(conditional)* | `woocommerce-elements` | 27 | Menu Cart, Product Grid, Product Categories, Sale/Featured, Price & Rating Card, Custom Add to Cart, Archive Products, Archive Description, Woo Breadcrumbs, Woo Pages, Product Title, Product Images, Product Price, Single Add to Cart, Product Rating, Product Stock, Product Meta, Short Description, Product Data Tabs, Additional Info, Related Products, Upsells, Checkout, Cart, My Account, Purchase Summary, Woo Notices |

## Key Features

- **GitHub Auto-Updater:** Checks `releases/latest` every 12 hours via transient cache (`aea_github_update_cache`) for one-click updates in **WordPress Admin → Plugins**.
- **AEA Motion Effects (Elementor Pro Equivalent):** Available under **Advanced → AEA Motion Effects** on every Widget, Section, Column, and Container — **Sticky** (`Top` / `Bottom`, offset, Z-index, device toggles), **Scrolling Effects** (Vertical/Horizontal Parallax, Fade, Scale), and **Mouse Effects** (Mouse Track, 3D Tilt). Assets load **only** when an element enables an effect, using pure vanilla JS, `IntersectionObserver`, `requestAnimationFrame`, and `{ passive: true }` listeners (auto-disabled on touch-only devices and `prefers-reduced-motion`).
- **Custom CSS for Elementor Free:** **Advanced → Custom CSS (AEA)** on Widgets, Sections, Columns, Containers & Page Settings — supports `selector`.
- **Sticky & Display Conditions:** **Advanced → Sticky & Display (AEA)** for CSS `position: sticky` and login-status / UTC date-range visibility rules.
- **Modular & Fast:** Every PHP file is PHPDoc-documented and strictly **under 150 lines**. Assets load strictly on-demand via `wp_register_*` with zero heavy external JS libraries.
- **Security Hardened:** `declare(strict_types=1);`, `ABSPATH` guards, capability checks, nonces, honeypot anti-spam, header-injection stripping, sanitization, and escaping.

## Running Local Tests (`python test.py`)

```bash
python test.py
```

Validates `php -l`, `< 150` lines limit, `ABSPATH` guards, risky PHP calls, native category slugs, asset handles, version consistency, and `build.py` ZIP structure/exclusions. GitHub Actions automatically runs `python test.py` before publishing any Release.

## Installation

1. Download `ahmed-elementor-addons.zip` from the **Releases** page.
2. Upload & activate in **WordPress Admin → Plugins → Add New → Upload Plugin** (requires WordPress 6.0+, PHP 7.4+, Elementor 3.10+).
3. Future releases update automatically inside WordPress Plugins.
