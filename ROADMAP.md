# Roadmap — Ahmed Elementor Addons

## Global Pro Features & Infrastructure
- [x] GitHub Releases Auto-Updater inside WordPress Plugins (`includes/class-updater.php`, 12h transient cache)
- [x] Local Pre-Push QA Test Suite (`test.py`) integrated into GitHub Actions release pipeline
- [x] Organized Elementor Panel Categories (`AEA General`, `AEA Theme & Layout`, `AEA Marketing & Conversion`, `AEA Media & Interactive`, `AEA WooCommerce`)
- [x] Custom CSS (per Widget, Section, Column, Container & Page — supporting `selector`)
- [x] CSS Sticky Element & Lightweight Display Conditions (login status & UTC date range)
- [x] Conditional WooCommerce Suite (`widgets/woocommerce/`, loaded only when `class_exists('WooCommerce')`)

## Completed Widget Suite (82 Widgets Total)
- [x] **AEA General (13):** Accordion, Tabs, Icon Box, Counter, Progress Bar, Divider, Alert, Blockquote, Code Highlight, Dual Color Heading, Timeline, Info List, Copy Box
- [x] **AEA Theme & Layout (14):** Nav Menu, Breadcrumbs, AJAX Live Search, Post Grid, Template Embed, Off-Canvas, Table of Contents, Progress Tracker, Back to Top, Post Meta & Reading Time, Author Box, Post Navigation, Sitemap, Reading Mode Switch
- [x] **AEA Marketing & Conversion (19):** Pricing Table, Price List, CTA Banner, Flip Box, Countdown, Testimonials, Team Member, Share Buttons, Social Icons, Contact Form, Login Form, PayPal Button, Stripe Button, Popup / Modal, Reviews, Testimonial Carousel, Content Toggle, Logo Marquee, WhatsApp Floating Button
- [x] **AEA Media & Interactive (9):** Hero Slides, Image Gallery / Lightbox, Before / After Comparison, Video Playlist, Hotspot, Lottie (lazy), Animated Headline, Facebook Embed (Button / Comments / Embed / Page — lazy SDK), Media Carousel
- [x] **AEA WooCommerce (27 — Conditional):**
  - Storefront & Catalog: Menu Cart, Product Grid, Product Categories, Sale/Featured Products, Price & Rating Card, Custom Add to Cart, Archive Products, Archive Description, Woo Breadcrumbs, Woo Pages
  - Single Product: Product Title, Product Images, Product Price, Single Add to Cart, Product Rating, Product Stock, Product Meta, Short Description, Product Data Tabs, Additional Information, Related Products, Upsells
  - Cart, Checkout & Account: Checkout, Cart, My Account, Purchase Summary, Woo Notices

## Queued for Future Major Releases
- [ ] Visual Loop Grid / Loop Carousel Builder
- [ ] Full Theme Builder (Header / Footer / Single / Archive display rules)
- [ ] Filterable Portfolio Grid
