<?php
/**
 * Plugin Name: Ironridge A+ pass
 * Description: A real Help page in J$ in place of the copied rental-cover text, and no dead social links. Built by Taje Thomas.
 * Version: 1.0.0
 * Author: Taje Thomas
 */
if (!defined('ABSPATH')) { exit; }
/* ---- Shared A+ helpers (Taje Thomas portfolio) ---- */
if (!function_exists('taje_aplus_buffer')) {
  // Page-level text fixes run on the finished HTML, so they reach content, menus and template parts alike.
  function taje_aplus_buffer($html) {
    if (stripos($html, '<html') === false) { return $html; }
    // Footer social links that point at nothing (bare instagram.com, tiktok.com home): drop the list item.
    $html = preg_replace('#<li\b[^>]*>\s*<a\b[^>]*href="https?://(?:www\.)?(?:instagram\.com/+|tiktok\.com/\?lang=en|facebook\.com/?)"[^>]*>.*?</a>\s*</li>#is', '', $html);
    $map = apply_filters('taje_aplus_strtr', array());
    if ($map) { $html = strtr($html, $map); }
    foreach ((array) apply_filters('taje_aplus_regex', array()) as $re => $rep) { $html = preg_replace($re, $rep, $html); }
    return $html;
  }
  add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST) || isset($_GET['taje_polish_report'])) { return; }
    ob_start('taje_aplus_buffer');
  }, 1);
  // Jamaican dollars read as J$ with no cents, the way local shops price.
  function taje_aplus_jmd() {
    add_filter('woocommerce_currency_symbol', function ($s, $c) { return $c === 'JMD' ? 'J$' : $s; }, 20, 2);
    add_filter('wc_get_price_decimals', function ($d) { return function_exists('get_woocommerce_currency') && get_woocommerce_currency() === 'JMD' ? 0 : $d; }, 20);
    add_filter('woocommerce_price_format', function ($f) { return function_exists('get_woocommerce_currency') && get_woocommerce_currency() === 'JMD' ? '%1$s%2$s' : $f; }, 20);
  }
  // One-time jobs, logged in an option so ?taje_polish_report=1 shows they ran.
  function taje_aplus_once($key, $fn) {
    add_action('init', function () use ($key, $fn) {
      if (get_option($key)) { return; }
      if (!add_option($key, 'running', '', 'no')) { return; }
      $log = call_user_func($fn);
      update_option($key, is_string($log) ? $log : wp_json_encode($log), false);
    }, 40);
  }
}

taje_aplus_jmd();

/* ---- Help page: replace the copied legacy cover text (US$, other company's name) ---- */
taje_aplus_once('taje_ir_help_v1', function () {
  $page = get_page_by_path('insurance-auto-coverages');
  if (!$page) { return 'no page'; }
  $c = <<<'HTML'
<!-- wp:paragraph {"className":"ir-help-lead"} -->
<p class="ir-help-lead">Answers to the questions customers ask most, plus what each rental cover option costs. Can't find what you need? Call <a href="tel:+15550100142">(555) 010-0142</a> or email <a href="mailto:hello@ironridge.example">hello@ironridge.example</a>.</p>
<!-- /wp:paragraph -->
<!-- wp:heading --><h2>Haulage jobs</h2><!-- /wp:heading -->
<!-- wp:list -->
<ul><li><strong>Track a job:</strong> enter your job reference on <a href="/track-a-job/">Track a job</a>. Try the samples IR-20154 (on the road) and IR-20231 (delivered).</li><li><strong>Change or cancel:</strong> free up to 24 hours before dispatch. Call us with your job reference.</li><li><strong>Insurance:</strong> every load is insured in transit at no extra cost.</li></ul>
<!-- /wp:list -->
<!-- wp:heading --><h2>Renting a vehicle</h2><!-- /wp:heading -->
<!-- wp:list -->
<ul><li><strong>What you need:</strong> a driver's licence held for at least 2 years, photo ID and a credit or debit card. Drivers must be 23 or older.</li><li><strong>Manage a booking:</strong> change dates or cancel on <a href="/manage-booking-s/">Manage rental</a> with your booking reference.</li><li><strong>Delivery:</strong> free delivery and collection anywhere in Kingston.</li><li><strong>Third-party insurance:</strong> included in every rental.</li></ul>
<!-- /wp:list -->
<!-- wp:heading --><h2>Rental cover options</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Without extra cover, the renter pays for any damage to the vehicle. You can lower or remove that with one of these options, added when you book.</p><!-- /wp:paragraph -->
<!-- wp:table -->
<figure class="wp-block-table"><table><thead><tr><th>Option</th><th>Cars</th><th>SUVs & vans</th><th>You pay if damaged</th></tr></thead><tbody><tr><td>Basic cover</td><td>J$2,400 a day</td><td>J$3,900 a day</td><td>Up to J$118,000 (cars) or J$188,000 (SUVs & vans)</td></tr><tr><td>Full cover, incl. tyres & windscreen</td><td>J$4,700 a day</td><td>J$7,200 a day</td><td>Nothing, plus a J$39,000 refundable deposit</td></tr><tr><td>Personal accident cover</td><td colspan="2">J$1,100 a day for the driver and passengers</td><td>—</td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:paragraph --><p><strong>Full cover includes</strong> collision and theft damage to the body, mirrors and wipers, the windscreen, and tyres and rims. It doesn't cover lost keys, interior damage or damage from careless driving. Full cover isn't available to drivers under 23.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p><strong>Using your card's rental cover?</strong> Some credit cards include rental cover in Jamaica. Bring a copy of the card's cover letter when you collect the car, and we'll take a refundable deposit instead.</p><!-- /wp:paragraph -->
HTML;
  $r = wp_update_post(array('ID' => $page->ID, 'post_title' => 'Help & rental cover', 'post_content' => $c), true);
  return is_wp_error($r) ? $r->get_error_message() : 'updated ' . $page->ID;
});
