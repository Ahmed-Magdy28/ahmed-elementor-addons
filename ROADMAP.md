# Roadmap — Ahmed Elementor Addons

## Global Pro Features & Infrastructure
- [x] GitHub Releases Auto-Updater inside WordPress Plugins (`includes/class-updater.php`, 12h transient cache)
- [x] Organized Elementor Panel Categories (`AEA General`, `AEA Theme & Layout`, `AEA Marketing & Conversion`, `AEA Media & Interactive`, `AEA WooCommerce`)
- [x] Custom CSS (per Widget, Section, Column, Container & Page — supporting `selector`)
- [x] CSS Sticky Element & Lightweight Display Conditions (login status & UTC date range)
- [x] Conditional WooCommerce Widgets (`widgets/woocommerce/`, loaded only when `class_exists('WooCommerce')`)
- [x] Automated GitHub Actions ZIP release pipeline (triggers on `master` / `main` / `v*` with commit message in release notes)

## Completed Widget Suite (61 Widgets Total)
- [x] **AEA General (13):** Accordion, Tabs, Icon Box, Counter, Progress Bar, Divider, Alert, Blockquote, Code Highlight, Dual Color Heading, Timeline, Info List, Copy Box
- [x] **AEA Theme & Layout (14):** Nav Menu, Breadcrumbs, AJAX Live Search, Post Grid, Template Embed, Off-Canvas, Table of Contents, Progress Tracker, Back to Top, Post Meta & Reading Time, Author Box, Post Navigation, Sitemap, Reading Mode Switch
- [x] **AEA Marketing & Conversion (19):** Pricing Table, Price List, CTA Banner, Flip Box, Countdown, Testimonials, Team Member, Share Buttons, Social Icons, Contact Form, Login Form, PayPal Button, Stripe Button, Popup / Modal, Reviews, Testimonial Carousel, Content Toggle, Logo Marquee, WhatsApp Floating Button
- [x] **AEA Media & Interactive (9):** Hero Slides, Image Gallery / Lightbox, Before / After Comparison, Video Playlist, Hotspot, Lottie (lazy), Animated Headline, Facebook Embed (Button / Comments / Embed / Page — lazy SDK), Media Carousel
- [x] **AEA WooCommerce (6 — Conditional):** Product Grid, Categories Grid, Mini Cart, Add to Cart Button, Price & Rating Card, Sale / Featured Products

## Queued for Future Major Releases
- [ ] Visual Loop Grid / Loop Carousel Builder
- [ ] Full Theme Builder (Header / Footer / Single / Archive display rules)
- [ ] Filterable Portfolio Grid
