# Ahmed Elementor Addons

A lightweight, modular, and security-hardened WordPress plugin providing custom Elementor widgets as clean alternatives to common paid components.

## Key Features

- **Modular OOP Architecture:** Every widget lives in its own isolated file under `widgets/` for easy maintenance and extension.
- **Performance First:** Styles and scripts are only registered (`wp_register_*`) and enqueued on pages where the specific widget is actively rendered.
- **Security Hardened:**
  - `strict_types=1` and isolated PHP namespace (`AEA`).
  - Direct file access blocked (`ABSPATH`).
  - Consistent input sanitization and output escaping (`esc_html`, `esc_attr`, `esc_url`).
- **Automated Releases:** Pushing to `main` or creating a version tag automatically builds a clean WordPress-ready `.zip` package via GitHub Actions.

## Included Widgets (9)

1. **Nav Menu** — WordPress menu with responsive mobile toggle and RTL/LTR dropdown support.
2. **Pricing Table** — Plan cards with badge, feature list, price, and CTA button.
3. **Testimonials Grid** — Client reviews with avatar, name, role, star rating, and quote.
4. **Post Grid** — Dynamic latest posts grid with featured image, title, excerpt, and link.
5. **Flip Box** — Two-sided hover card for services and highlights.
6. **CTA Banner** — Call-to-action section with title, description, overlay, and button.
7. **Team Member Card** — Photo, name, job title, bio, and social links.
8. **Price List (Menu)** — Restaurant/café menu style list with thumbnail, dotted leader, and price.
9. **FAQ Accordion** — Lightweight accessible accordion built with native JS.

## Installation

1. Download the latest `ahmed-elementor-addons.zip` from the **Releases** page.
2. In WordPress Admin, go to **Plugins → Add New → Upload Plugin**.
3. Upload the `.zip` file, install, and activate.
4. Make sure **Elementor** is installed and active.

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Elementor 3.10+

## Automated Release Workflow

To publish a new version:
1. Bump `Version:` in `ahmed-elementor-addons.php` and `AEA_VERSION`.
2. Commit and push to `main`.
3. GitHub Actions runs `build.py`, excludes dev files, and publishes the updated `.zip` to GitHub Releases.

## Roadmap

See [ROADMAP.md](ROADMAP.md) for upcoming widgets and milestones.