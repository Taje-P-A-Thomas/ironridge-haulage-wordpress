# Ironridge Haulage

![CI](https://github.com/Taje-P-A-Thomas/ironridge-haulage-wordpress/actions/workflows/ci.yml/badge.svg)

WordPress plugin code for the Ironridge Haulage site.

## Contents

- `ironridge-haulage/` - the Ironridge Haulage plugin

## Install

Copy the `ironridge-haulage` folder into `wp-content/plugins/`, then activate **Ironridge Haulage** under Plugins in WordPress.

## Site enhancements (mu-plugin)

`mu-plugins/ironridge-enhancements.php` rewrites the car rental descriptions in original words (no copied encyclopedia text), switches rental prices to Jamaican dollars (J$), seeds two sample shipments so tracking numbers IR-20154 and IR-20231 work, and adds a search description plus a "Concept site" note. It also turns the old insurance page into a clear "Help & rental cover" page with J$ prices and contact details, shows prices without cents and removes footer social links that went nowhere. Copy it into `wp-content/mu-plugins/`; its one-time changes run on the next page load.
