# Ironridge Trucking & Rentals (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/ironridge-haulage-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Ironridge Trucking & Rentals**, a haulage and vehicle rental site with an instant haulage estimate, a fleet to rent and job tracking. It is a concept site: the business, people and details are made up, and it runs on sample data.

**Live site:** https://ironridge.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Screenshots

From the live site, January 2027.

| | |
| --- | --- |
| ![Home: haulage and car rentals, with tracking](docs/screenshots/home.jpg)<br>Home: haulage and car rentals, with tracking | ![Rent a vehicle: SUVs, sedans and pickups with daily rates](docs/screenshots/rent-a-vehicle.jpg)<br>Rent a vehicle: SUVs, sedans and pickups with daily rates |

## Features

- Instant haulage estimate by truck, distance and service, with the same price worked out again on the server
- Quick-estimate card on the home page that hands its choices to the booking form
- Haulage booking form with a reference number, honeypot, nonce and server-side checks
- Job tracking by reference with a status timeline (try IR-20154 or IR-20231)
- Jobs managed in the WordPress dashboard; a status box (capability-checked) updates what customers see
- Rental fleet with original descriptions and prices in Jamaican dollars, rounded to the nearest J$10
- "Help & rental cover" page with J$ prices and contact details
- Search description, social preview tags and a "Concept site" note on every page
- PayPal sandbox test checkout (no real money): a 25% booking deposit with PayPal (test) after a haulage booking
- A dashboard widget, "at a glance": haulage jobs, with what is waiting in amber, what is done in green and what is closed in grey
- Colours with a clear meaning: the header button turns darker steel on hover (white text 9:1, the light steel was 3.5:1), confirmations tick in green, and upcoming job steps in a readable grey

## Stack

WordPress · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · VikRentCar for rentals (installed on the host) · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** `ironridge-haulage/ironridge-haulage.php`, the Ironridge Haulage plugin (shortcodes `[pw_booking_form]`, `[pw_tracking]` and `[pw_quick_quote]`, the `ir_job` post type and its status box), and `mu-plugins/ironridge-enhancements.php` (one-time rewrite of the rental descriptions and J$ prices in the VikRentCar tables, sample jobs, help page, search description, concept note, no-cents prices, removal of footer social links that went nowhere).
- **Custom theme (in this repo):** `themes/ironridge-forge/`, the Ironridge Forge theme the site runs (see [Theme](#theme) below).
- **PayPal test checkout (in this repo):** `paypal-sandbox-checkout/`, a plugin that adds PayPal sandbox test payments (no real money); see [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).
- **Stock (not in this repo):** WordPress itself, VikRentCar and the other plugins installed on the host.

## Folder layout

```
ironridge-haulage/
  ironridge-haulage.php       Ironridge Haulage plugin
mu-plugins/
  ironridge-at-a-glance.php      the dashboard widget
  ironridge-enhancements.php  site enhancements (loads on its own)
themes/
  ironridge-forge/            Ironridge Forge theme 1.0.3 (its own README, tests and zip script)
paypal-sandbox-checkout/      PayPal test checkout plugin (sandbox only, no real money)
tests/                        PHP tests for the site code (php tests/run.php)
phpcs.xml.dist                PHPCS rules (site code and theme)
composer.json, composer.lock  PHPCS and the WordPress standard
```

## Theme

The site runs its own classic theme, **Ironridge Forge** (slug `ironridge-forge`, version 1.0.3), in [`themes/ironridge-forge/`](themes/ironridge-forge/). It was made for **Ironridge Trucking & Rentals, a concept trucking and vehicle rental site**: a dark charcoal sticky header, steel-blue accents and squared geometry, with Poppins headings and Inter for body text. It is built to carry the site's own plugin and page-builder content, so it fires every standard WordPress hook, renders page content full width and supports WooCommerce.

- **What's custom:** all of it. Every template, the stylesheet and the menu script were written for this site; there is no parent theme or theme framework. Only the Google Fonts it loads come from outside.
- **Build the upload zip:** `cd themes/ironridge-forge && npm run build:zip` (or `bash themes/ironridge-forge/scripts/build-zip.sh`) writes `themes/ironridge-forge/dist/ironridge-forge.zip` from the last commit, holding the theme files only (no checks, tests or tools).
- **Install it:** in WordPress go to **Appearance → Themes → Add New Theme → Upload Theme**, choose the zip and click **Install Now**; on the live site choose **Replace active with uploaded**. Menus, widgets, settings and content stay as they are.
- **More:** the theme's own [README](themes/ironridge-forge/README.md) lists its features, files and menu locations.

## Install

1. Copy `ironridge-haulage/` into `wp-content/plugins/` and activate **Ironridge Haulage** under Plugins.
2. Copy `mu-plugins/ironridge-enhancements.php` into `wp-content/mu-plugins/` (and `mu-plugins/ironridge-at-a-glance.php`, the dashboard widget); its one-time changes run on the next page load.
3. Put `[pw_booking_form]` on a page with the slug `book-a-pickup`, `[pw_tracking]` on the tracking page and `[pw_quick_quote]` on the home page.
4. Build and upload the theme as described under [Theme](#theme).
5. Optional: install `paypal-sandbox-checkout/` for PayPal test payments, as described under [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).

## PayPal test checkout (sandbox)

`paypal-sandbox-checkout/` is a small plugin that adds **PayPal sandbox test payments**: no real money moves, it only ever talks to PayPal's sandbox, and every payment box says "Test only: PayPal sandbox, no real money. Pay with a PayPal sandbox buyer account." The same plugin runs on all of Taje's WordPress concept sites, and this repo's copy holds only the parts this site uses.

**What visitors see on this site**

- **Haulage booking:** the "Job booked" card offers "Pay a 25% booking deposit (test)". The deposit is 25% of the plugin's own estimate (truck, distance and crew), worked out again on the server. A paid deposit is noted on the job in the dashboard.
- **Car rentals:** after a visitor books a car through VikRentCar, the rental order page offers "Pay with PayPal (test)" for the order total. A paid rental is noted on the VikRentCar order (amount paid and an admin note).
- If WooCommerce is active on the host, its checkout also gets the "PayPal (test sandbox)" payment method (turn it on under **WooCommerce > Settings > Payments**).

Amounts are always worked out on the server from the site's own records (never taken from the browser). Prices in J$ are charged in US$ at a fixed demo rate, US$1 = J$155, and both amounts are shown. PayPal must report the payment as completed, in US$, for exactly that amount and reference before anything is marked paid, and each PayPal payment can be used only once. If the host can't reach PayPal, the visitor is told so and nothing is marked paid.

**Taje's steps**

1. **Install the plugin.** Zip the `paypal-sandbox-checkout/` folder (or use the ready-made `paypal-sandbox-checkout.zip`), then in WordPress go to **Plugins > Add New Plugin > Upload Plugin**, choose the zip, click **Install Now** and **Activate**. Until the keys are saved it does nothing visible: the site works exactly as before.
2. **Get sandbox keys.** On developer.paypal.com open **Apps & Credentials**, switch to **Sandbox**, and open (or create) an app. Copy its **Client ID** and **Secret**.
3. **Save them.** In WordPress go to **Settings > PayPal test checkout**, paste both and click **Save keys**. The secret is never shown again (the box just says it is saved). Click **Check connection**: "Connected" means this host can reach PayPal; "PayPal couldn't be reached from this host" means the host blocks calls out to PayPal, and the buttons would not work there.
4. **Test it** with a sandbox buyer (personal) account from **Testing Tools > Sandbox Accounts** on developer.paypal.com. Paid test payments are listed at the bottom of **Settings > PayPal test checkout**.

**Car booking fix (Dec 28, 2026):** the car pages showed "Select the Dates for Pick Up and Drop Off" with no form under it. VikRentCar's settings table held two copies of 57 settings (identical values), and VikRentCar treats rentals as switched off unless it finds exactly one "Rentals Enabled" row. The extra copies were removed (the full table was first copied to `wp_vikrentcar_config_backup_20261228`), so the pickup and drop-off form and **Book Now** are back.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the site code and the theme (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
composer test            # the site code's tests (tests/) and the theme's (themes/ironridge-forge/tests/)
cd themes/ironridge-forge && npm ci && npm run lint && npm run format:check   # ESLint and Prettier on the theme's JavaScript and CSS
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), a JSON check, PHPCS, the site code's and the theme's tests, ESLint and Prettier on the theme, and a build of the theme's upload zip on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (the theme's files included). The theme's tests also check that the version in style.css matches functions.php and every file loaded or linked by path exists, and that every menu location and widget area the templates use is registered. A further test checks the PayPal test checkout's money format, its J$ to US$ demo conversion and its check of PayPal's answer (completed, US$, exact amount, same reference).

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
