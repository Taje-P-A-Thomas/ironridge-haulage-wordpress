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
- **Stock (not in this repo):** WordPress itself, the site's theme, VikRentCar and the other plugins installed on the host.

## Folder layout

```
ironridge-haulage/
  ironridge-haulage.php       Ironridge Haulage plugin
mu-plugins/
  ironridge-enhancements.php  site enhancements (loads on its own)
tests/                        PHP tests (php tests/run.php)
phpcs.xml.dist                PHPCS rules
composer.json, composer.lock  PHPCS and the WordPress standard
```

## Install

1. Copy `ironridge-haulage/` into `wp-content/plugins/` and activate **Ironridge Haulage** under Plugins.
2. Copy `mu-plugins/ironridge-enhancements.php` into `wp-content/mu-plugins/`; its one-time changes run on the next page load.
3. Put `[pw_booking_form]` on a page with the slug `book-a-pickup`, `[pw_tracking]` on the tracking page and `[pw_quick_quote]` on the home page.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly.
