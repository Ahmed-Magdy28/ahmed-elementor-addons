# Roadmap — Ahmed Elementor Addons

## Completed Features & Infrastructure (v2.6.0)
- [x] Native Elementor Panel Tab Integration (`basic`, `general`, `pro-elements`, `theme-elements`, `theme-elements-single`, `woocommerce-elements`)
- [x] GitHub Releases Auto-Updater inside WordPress Plugins (`includes/class-updater.php`, `wp_safe_remote_get`, strict semver & origin validation, 12h transient cache)
- [x] Local Pre-Push QA Test Suite (`test.py`) integrated into GitHub Actions release pipeline
- [x] Custom CSS (per Widget, Section, Column, Container & Page — supporting `selector`, strips `</style>`, `expression(`, `javascript:`, `vbscript:`, `behavior:`)
- [x] Custom Attributes (`includes/class-attributes.php` — `key|value` syntax, dynamic tags, blocks `on*`, `srcdoc`, `formaction`, and unsafe URI schemes)
- [x] AEA Motion Effects (Sticky `Top`/`Bottom` + device toggles, Scrolling Effects, Mouse Track & 3D Tilt — on-demand vanilla JS)
- [x] CSS Sticky Element & Lightweight Display Conditions (login status & UTC date range)
- [x] Conditional WooCommerce Suite (`widgets/woocommerce/`, loaded only when `class_exists('WooCommerce')`)
- [x] Full Static Security Audit (`strict_types=1`, `ABSPATH`, escaping, nonces/capabilities, updater hardening)

## Completed Widget Suite (82 Widgets Total)
- [x] **Basic (`basic` — 6):** Dual Color Heading, Icon Box, Alert, Divider, Copy Box, Info List
- [x] **General (`general` — 17):** Accordion, Tabs, Counter, Progress Bar, Blockquote, Code Highlight, Image Gallery/Lightbox, Testimonial Carousel, Testimonials, Reviews, Timeline, Logo Marquee, Content Toggle, WhatsApp Floating Button, Reading Mode Switch, Social Icons, Team Member
- [x] **Pro (`pro-elements` — 21):** Pricing Table, Price List, Flip Box, CTA Banner, Countdown, Animated Headline, Share Buttons, Contact Form, Login Form, Hotspot, Lottie, Video Playlist, Media Carousel, Hero Slides, Before/After Comparison, PayPal Button, Stripe Button, Off-Canvas, Template Embed, Facebook Embed, Popup/Modal
- [x] **Site (`theme-elements` — 7):** Nav Menu, AJAX Live Search, Breadcrumbs, Post Grid, Sitemap, Progress Tracker, Back to Top
- [x] **Single (`theme-elements-single` — 4):** Post Meta & Reading Time, Author Box, Post Navigation, Table of Contents
- [x] **WooCommerce (`woocommerce-elements` — 27, Conditional):** Menu Cart, Product Grid, Product Categories, Sale/Featured Products, Price & Rating Card, Custom Add to Cart, Archive Products, Archive Description, Woo Breadcrumbs, Woo Pages, Product Title, Product Images, Product Price, Single Add to Cart, Product Rating, Product Stock, Product Meta, Short Description, Product Data Tabs, Additional Info, Related Products, Upsells, Checkout, Cart, My Account, Purchase Summary, Woo Notices

---

## Upcoming Milestones (Prioritized)

### 1. Dynamic & Theme Builder Essentials
- [ ] Full Display Conditions for Templates/Widgets (by Post Type, Specific Page, User Role, Date/Time, Device, Browser/OS)
- [ ] Popup Builder (trigger by click, scroll depth, exit intent, or time delay — pure vanilla JS)
- [ ] Header/Footer sticky & transparent-on-scroll wrapper controls
- [ ] Custom Fonts & Local Google Fonts Manager (GDPR-friendly + faster LCP)
- [ ] Visual Loop Grid / Loop Carousel Builder
- [ ] Full Theme Builder (Header / Footer / Single / Archive display rules)

### 2. Performance & Admin Utilities
- [ ] Widget Manager Dashboard (toggle individual widgets/modules On/Off so unused widgets never register in Elementor)
- [ ] Global CSS/JS Snippet Injector (Header/Footer/Body with capability checks & sanitization)
- [ ] One-click Asset Minification / Cache Flush helper

### 3. Interactive & Design Enhancements
- [ ] Shape Dividers / Custom SVG Icon Uploader (sanitized SVG upload with `DOMDocument` / allowlist check)
- [ ] Wrapper Link (make any Container/Section/Column clickable safely via `<a>` or accessible JS)
- [ ] Cross-Domain Copy-Paste (export/import Elementor sections as clean JSON)
- [ ] Reading Time & Estimated Word Count dynamic tag
- [ ] Filterable Portfolio Grid

### 4. Developer & QA Tooling
- [ ] Automated PHPUnit / WP-CLI smoke tests for WooCommerce fallback safety
- [ ] Translation `.pot` file generation & full Arabic (`ar`) RTL verification
