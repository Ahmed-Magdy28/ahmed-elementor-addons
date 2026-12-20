# Roadmap — Ahmed Elementor Addons

## Global Pro Features & Infrastructure
- [x] Native Elementor Panel Tab Integration (`basic`, `general`, `pro-elements`, `theme-elements`, `theme-elements-single`, `woocommerce-elements`)
- [x] GitHub Releases Auto-Updater inside WordPress Plugins (`includes/class-updater.php`, 12h transient cache)
- [x] Local Pre-Push QA Test Suite (`test.py`) integrated into GitHub Actions release pipeline
- [x] Custom CSS (per Widget, Section, Column, Container & Page — supporting `selector`)
- [x] CSS Sticky Element & Lightweight Display Conditions (login status & UTC date range)
- [x] Conditional WooCommerce Suite (`widgets/woocommerce/`, loaded only when `class_exists('WooCommerce')`)

## Completed Widget Suite (82 Widgets Total)
- [x] **Basic (`basic` — 6):** Dual Color Heading, Icon Box, Alert, Divider, Copy Box, Info List
- [x] **General (`general` — 17):** Accordion, Tabs, Counter, Progress Bar, Blockquote, Code Highlight, Image Gallery/Lightbox, Testimonial Carousel, Testimonials, Reviews, Timeline, Logo Marquee, Content Toggle, WhatsApp Floating Button, Reading Mode Switch, Social Icons, Team Member
- [x] **Pro (`pro-elements` — 21):** Pricing Table, Price List, Flip Box, CTA Banner, Countdown, Animated Headline, Share Buttons, Contact Form, Login Form, Hotspot, Lottie, Video Playlist, Media Carousel, Hero Slides, Before/After Comparison, PayPal Button, Stripe Button, Off-Canvas, Template Embed, Facebook Embed, Popup/Modal
- [x] **Site (`theme-elements` — 7):** Nav Menu, AJAX Live Search, Breadcrumbs, Post Grid, Sitemap, Progress Tracker, Back to Top
- [x] **Single (`theme-elements-single` — 4):** Post Meta & Reading Time, Author Box, Post Navigation, Table of Contents
- [x] **WooCommerce (`woocommerce-elements` — 27, Conditional):** Menu Cart, Product Grid, Product Categories, Sale/Featured Products, Price & Rating Card, Custom Add to Cart, Archive Products, Archive Description, Woo Breadcrumbs, Woo Pages, Product Title, Product Images, Product Price, Single Add to Cart, Product Rating, Product Stock, Product Meta, Short Description, Product Data Tabs, Additional Info, Related Products, Upsells, Checkout, Cart, My Account, Purchase Summary, Woo Notices

## Queued for Future Major Releases
- [ ] Visual Loop Grid / Loop Carousel Builder
- [ ] Full Theme Builder (Header / Footer / Single / Archive display rules)
- [ ] Filterable Portfolio Grid
