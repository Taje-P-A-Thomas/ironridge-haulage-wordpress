# Ironridge Trucking & Rentals (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/ironridge-haulage-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Ironridge Trucking & Rentals**, a haulage and vehicle rental site with an instant haulage estimate, a fleet to rent and job tracking. It is a concept site: the business, people and details are made up, and it runs on sample data.

**Live site:** https://ironridge.42web.io

Built by Taje Thomas.

## Features

- Instant haulage estimate by truck, distance and service, with the same price worked out again on the server
- Quick-estimate card on the home page that hands its choices to the booking form
- Haulage booking form with a reference number, honeypot, nonce and server-side checks
- Job tracking by reference with a status timeline (try IR-20154 or IR-20231)
- Jobs managed in the WordPress dashboard; a status box (capability-checked) updates what customers see
- Rental fleet with original descriptions and prices in Jamaican dollars, rounded to the nearest J$10
- "Help & rental cover" page with J$ prices and contact details
- Search description, social preview tags and a "Concept site" note on every page

## Stack

WordPress · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · VikRentCar for rentals (installed on the host) · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** `ironridge-haulage/ironridge-haulage.php`, the Ironridge Haulage plugin (shortcodes `[pw_booking_form]`, `[pw_tracking]` and `[pw_quick_quote]`, the `ir_job` post type and its status box), and `mu-plugins/ironridge-enhancements.php` (one-time rewrite of the rental descriptions and J$ prices in the VikRentCar tables, sample jobs, help page, search description, concept note, no-cents prices, removal of footer social links that went nowhere).
- **Custom theme (in this repo):** `themes/ironridge-forge/`, the Ironridge Forge theme the site runs (see [Theme](#theme) below).
- **Stock (not in this repo):** WordPress itself, VikRentCar and the other plugins installed on the host.

## Folder layout

```
ironridge-haulage/
  ironridge-haulage.php       Ironridge Haulage plugin
mu-plugins/
  ironridge-enhancements.php  site enhancements (loads on its own)
themes/
  ironridge-forge/            Ironridge Forge theme 1.0.2 (its own README, tests and zip script)
tests/                        PHP tests for the site code (php tests/run.php)
phpcs.xml.dist                PHPCS rules (site code and theme)
composer.json, composer.lock  PHPCS and the WordPress standard
```

## Theme

The site runs its own classic theme, **Ironridge Forge** (slug `ironridge-forge`, version 1.0.2), in [`themes/ironridge-forge/`](themes/ironridge-forge/). It was made for **Ironridge Trucking & Rentals, a concept trucking and vehicle rental site**: a dark charcoal sticky header, steel-blue accents and squared geometry, with Poppins headings and Inter for body text. It is built to carry the site's own plugin and page-builder content, so it fires every standard WordPress hook, renders page content full width and supports WooCommerce.

- **What's custom:** all of it. Every template, the stylesheet and the menu script were written for this site; there is no parent theme or theme framework. Only the Google Fonts it loads come from outside.
- **Build the upload zip:** `cd themes/ironridge-forge && npm run build:zip` (or `bash themes/ironridge-forge/scripts/build-zip.sh`) writes `themes/ironridge-forge/dist/ironridge-forge.zip` from the last commit, holding the theme files only (no checks, tests or tools).
- **Install it:** in WordPress go to **Appearance → Themes → Add New Theme → Upload Theme**, choose the zip and click **Install Now**; on the live site choose **Replace active with uploaded**. Menus, widgets, settings and content stay as they are.
- **More:** the theme's own [README](themes/ironridge-forge/README.md) lists its features, files and menu locations.

## Install

1. Copy `ironridge-haulage/` into `wp-content/plugins/` and activate **Ironridge Haulage** under Plugins.
2. Copy `mu-plugins/ironridge-enhancements.php` into `wp-content/mu-plugins/`; its one-time changes run on the next page load.
3. Put `[pw_booking_form]` on a page with the slug `book-a-pickup`, `[pw_tracking]` on the tracking page and `[pw_quick_quote]` on the home page.
4. Build and upload the theme as described under [Theme](#theme).

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the site code and the theme (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
composer test            # the site code's tests (tests/) and the theme's (themes/ironridge-forge/tests/)
cd themes/ironridge-forge && npm ci && npm run lint && npm run format:check   # ESLint and Prettier on the theme's JavaScript and CSS
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), a JSON check, PHPCS, the site code's and the theme's tests, ESLint and Prettier on the theme, and a build of the theme's upload zip on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (the theme's files included). The theme's tests also check that the version in style.css matches functions.php and every file loaded or linked by path exists, and that every menu location and widget area the templates use is registered.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
