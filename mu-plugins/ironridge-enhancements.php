<?php
/**
 * Plugin Name: Ironridge enhancements
 * Description: Original fleet descriptions, rental prices in Jamaican dollars, working sample job references, a search description and a concept-site label. A real Help page in J$ in place of the copied rental-cover text, and no dead social links. Built by Taje Thomas.
 * Version: 2.0.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
defined( 'TAJE_SITE_DESC' ) || define( 'TAJE_SITE_DESC', 'Ironridge Trucking: book haulage with a live price estimate and track every job, or rent an SUV, sedan or pickup in Jamaica. A concept site. Designed and Developed by Tajé Pierre André Thomas.' );
defined( 'TAJE_SITE_IMG' ) || define( 'TAJE_SITE_IMG', '' );
defined( 'TAJE_IR_RATE' ) || define( 'TAJE_IR_RATE', 157 ); // J$ per US$, rounded

/* ---- One-time fleet clean-up ---- */
add_action(
	'init',
	function () {
		global $wpdb;
		if ( get_option( 'taje_ir_fleet_v1' ) ) {
			return;
		}
		if ( ! add_option( 'taje_ir_fleet_v1', 'running', '', 'no' ) ) {
			return;
		}
		// phpcs:disable WordPress.DB.PreparedSQL -- every table and column name below is fixed in this file (no visitor input), and names cannot go through prepare().
		$log  = array();
		$t    = $wpdb->prefix . 'vikrentcar_';
		$cols = function ( $table ) use ( $wpdb ) {
			if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
				return array();
			}
			return (array) $wpdb->get_col( "SHOW COLUMNS FROM `$table`" );
		};
	// 1. Original descriptions in place of text copied from encyclopedias.
		$copy = array(
			48 => array( 'Toyota Harrier', 'Comfortable mid-size SUV with a smooth ride, leather seats and plenty of boot space. A good pick for family trips to the north coast.', 'Five seats, automatic, air conditioning, reversing camera and Bluetooth. Room for four large bags with the rear seats up.' ),
			1  => array( 'Honda Accord', 'Roomy, quiet sedan for business trips and airport runs, with a big boot and an easy, relaxed drive.', 'Five seats, automatic, dual-zone air conditioning, cruise control and Apple CarPlay. Fits three large suitcases.' ),
			3  => array( 'Ford F150', 'Full-size pickup for moving furniture, hauling building supplies or towing a small trailer.', 'Five seats in the crew cab, automatic, 5.5 ft bed with tie-down points and a tow hitch. Ideal when a truck is more than you need but a car is not enough.' ),
			47 => array( 'Honda Fit', 'Small, thrifty hatchback that slips into tight Kingston parking spots and goes a long way on a tank.', 'Five seats, automatic, air conditioning and Bluetooth. The fold-flat Magic Seats turn the back into a surprisingly large load space.' ),
			42 => array( 'Nissan Tiida', 'Easy-going compact sedan with good fuel economy and a comfortable back seat for longer drives.', 'Five seats, automatic, air conditioning and USB charging. A sensible everyday car for errands and day trips.' ),
			68 => array( 'Honda Insight', 'Hybrid sedan that saves on fuel in town traffic and stays quiet on the highway.', 'Five seats, automatic hybrid drivetrain, air conditioning, lane-keep assist and Apple CarPlay. One of the most economical cars in our fleet.' ),
			14 => array( 'Nissan Sunny', 'Simple, reliable sedan at a friendly daily rate, with a roomy cabin for its size.', 'Five seats, automatic, air conditioning and a 490-litre boot. A good budget choice for getting around the island.' ),
			69 => array( 'Mercedez Benz CLK-320 Convertible', 'Classic two-door convertible for weddings, anniversaries and coastal drives with the roof down.', 'Four seats, automatic, power soft top, leather interior and climate control. Book early for weekends.' ),
		);
		$cc   = $cols( $t . 'cars' );
		if ( $cc ) {
			foreach ( $copy as $id => $c ) {
				$set = array( 'info' => '<p>' . $c[1] . '</p><p>' . $c[2] . '</p>' );
				if ( in_array( 'short_info', $cc, true ) ) {
					$set['short_info'] = $c[1];
				}
				$n     = $wpdb->update( $t . 'cars', $set, array( 'id' => $id ) );
				$log[] = 'car' . $id . '=' . (int) $n;
			}
			// Any other description still carrying citation marks like [3] loses them.
			$rows = $wpdb->get_results( "SELECT id, info FROM `{$t}cars` WHERE info REGEXP '\\\\[[0-9]+\\\\]'" );
			foreach ( (array) $rows as $r ) {
				$wpdb->update( $t . 'cars', array( 'info' => preg_replace( '/\[\d+\]/', '', $r->info ) ), array( 'id' => $r->id ) );
				$log[] = 'cite' . $r->id;
			}
		}
	// 2. Prices to Jamaican dollars, rounded to the nearest J$10.
		$money = array(
			'dispcost'      => array( 'cost' ),
			'dispcosthours' => array( 'cost' ),
			'hourscharges'  => array( 'cost' ),
			'optionals'     => array( 'cost', 'maxprice' ),
			'locfees'       => array( 'cost' ),
			'cars'          => array( 'startfrom' ),
			'places'        => array( 'ovtime_cost' ),
			'oohfees'       => array( 'pickcharge', 'dropcharge', 'maxcharge' ),
		);
		foreach ( $money as $tb => $fields ) {
			$have = $cols( $t . $tb );
			foreach ( $fields as $f ) {
				if ( in_array( $f, $have, true ) ) {
						$n     = $wpdb->query( "UPDATE `{$t}{$tb}` SET `$f` = ROUND(`$f` * " . (int) TAJE_IR_RATE . " / 10) * 10 WHERE `$f` > 0" );
						$log[] = $tb . '.' . $f . '=' . (int) $n;
				}
			}
		}
		$sc = $cols( $t . 'seasons' );
		if ( in_array( 'diffcost', $sc, true ) && in_array( 'val_pcent', $sc, true ) ) {
			$n     = $wpdb->query( "UPDATE `{$t}seasons` SET diffcost = ROUND(diffcost * " . (int) TAJE_IR_RATE . ' / 10) * 10 WHERE val_pcent = 1' );
			$log[] = 'seasons=' . (int) $n;
		}
		if ( $cols( $t . 'config' ) ) {
			$wpdb->query( "UPDATE `{$t}config` SET setting = 'JMD' WHERE param IN ('currencyname','currencycodepp')" );
			$wpdb->query( "UPDATE `{$t}config` SET setting = 'J$' WHERE param = 'currencysymb'" );
			$wpdb->query( "UPDATE `{$t}config` SET setting = '0' WHERE param = 'numdecimals'" );
			$log[] = 'currency=JMD';
		}
		// phpcs:enable WordPress.DB.PreparedSQL
	// 3. Sample job references shown on the site now open a real tracking timeline.
		if ( post_type_exists( 'ir_job' ) || true ) {
			$now     = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- the site works in local (Jamaica) time on purpose.
			$samples = array(
				'IR-20154' => array(
					'Marcia Brown',
					'medium',
					'island',
					'express',
					'Spanish Town',
					'Montego Bay',
					'at_hub',
					array(
						'received'  => 30,
						'picked_up' => 26,
						'at_hub'    => 20,
					),
				),
				'IR-20231' => array(
					'Devon Clarke',
					'small',
					'near',
					'standard',
					'Half Way Tree',
					'Old Harbour',
					'delivered',
					array(
						'received'  => 52,
						'picked_up' => 49,
						'at_hub'    => 47,
						'out'       => 45,
						'delivered' => 44,
					),
				),
			);
			foreach ( $samples as $ref => $s ) {
				$exists = get_posts(
					array(
						'post_type'   => 'ir_job',
						'post_status' => 'publish',
						'numberposts' => 1,
						'meta_key'    => 'ref',
						'meta_value'  => $ref,
						'fields'      => 'ids',
					)
				);
				if ( $exists ) {
					$log[] = $ref . '=had';
					continue;
				}
				$id = wp_insert_post(
					array(
						'post_type'   => 'ir_job',
						'post_status' => 'publish',
						'post_title'  => $ref . ' · ' . $s[0] . ' (sample)',
					)
				);
				if ( ! $id || is_wp_error( $id ) ) {
					$log[] = $ref . '=fail';
					continue;
				}
				$hist = array();
				foreach ( $s[7] as $st => $hrs ) {
					$hist[] = array( $st, gmdate( 'Y-m-d H:i:s', $now - $hrs * 3600 ) );
				}
				$meta = array(
					'ref'         => $ref,
					'name'        => $s[0],
					'phone'       => '(555) 010-0142',
					'email'       => 'sample@ironridge.example',
					'size'        => $s[1],
					'zone'        => $s[2],
					'speed'       => $s[3],
					'pickup'      => $s[4],
					'dropoff'     => $s[5],
					'pickup_date' => gmdate( 'Y-m-d', $now - 30 * 3600 ),
					'notes'       => 'Sample job for the tracking demo.',
					'status'      => $s[6],
					'history'     => $hist,
					'price'       => class_exists( 'Ironridge_Haulage' ) ? (int) Ironridge_Haulage::quote( $s[1], $s[2], $s[3] ) : 0,
				);
				foreach ( $meta as $k => $v ) {
					update_post_meta( $id, $k, $v );
				}
				$log[] = $ref . '=' . $id;
			}
		}
		update_option( 'taje_ir_fleet_v1', implode( ' ', $log ), false );
	},
	30
);

/* ---- Shared portfolio extras: search description + concept label ---- */
if ( ! function_exists( 'taje_polish_meta' ) ) {
	function taje_polish_desc() {
		$d = TAJE_SITE_DESC;
		if ( is_singular() && ! is_front_page() ) {
			$p = get_queried_object();
			$t = '';
			if ( $p && ! empty( $p->post_excerpt ) ) {
				$t = $p->post_excerpt;
			} elseif ( $p && ! empty( $p->post_content ) ) {
				$t = $p->post_content;
			}
			$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $t ) ) ) );
			if ( strlen( $t ) > 60 ) {
				$d = wp_html_excerpt( $t, 155, '…' );
			}
		}
		return $d;
	}
	function taje_polish_meta() {
		if ( is_admin() ) {
			return;
		}
		$d     = esc_attr( taje_polish_desc() );
		$title = esc_attr( wp_get_document_title() );
		echo "\n" . '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n" . '<meta property="og:description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
		if ( TAJE_SITE_IMG ) {
			echo '<meta property="og:image" content="' . esc_url( home_url( TAJE_SITE_IMG ) ) . "\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
		}
	}
	add_action( 'wp_head', 'taje_polish_meta', 1 );

	function taje_polish_label() {
		if ( is_admin() ) {
			return;
		}
		echo '<div class="taje-concept-note" role="note"><span>Concept site</span> Designed and Developed by Tajé Pierre André Thomas as a portfolio piece. Names, prices and orders are samples; nothing here is a real business or takes real payments.</div>';
		echo '<style>.taje-concept-note{background:#14141a;color:#ececf1;font:500 13px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:12px 16px;margin:0}.taje-concept-note span{display:inline-block;background:#ececf1;color:#14141a;font-weight:700;letter-spacing:.04em;text-transform:uppercase;font-size:11px;padding:2px 8px;border-radius:999px;margin-right:6px}</style>';
	// Dropdown parents that link to "#": point them at their first sub-page so tapping them goes somewhere.
		echo '<script>document.querySelectorAll(\'li.menu-item-has-children > a[href="#"]\').forEach(function(a){var s=a.parentNode.querySelector(".sub-menu a[href]:not([href=\\"#\\"])");if(s){a.setAttribute("href",s.getAttribute("href"));}});</script>';
	}
	add_action( 'wp_footer', 'taje_polish_label', 99 );

	// Status of the one-time clean-ups (counts only), for checking the changes went through.
	add_action(
		'template_redirect',
		function () {
			if ( ! isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			global $wpdb;
			$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'taje\\_%\\_v1'", ARRAY_A );
			wp_send_json(
				array(
					'site'   => get_bloginfo( 'name' ),
					'polish' => '1.0.0',
					'runs'   => $rows,
				)
			);
		}
	);
}

/* ---- Shared site helpers (Taje Thomas portfolio) ---- */
if ( ! function_exists( 'taje_site_buffer' ) ) {
	// Page-level text fixes run on the finished HTML, so they reach content, menus and template parts alike.
	function taje_site_buffer( $html ) {
		if ( stripos( $html, '<html' ) === false ) {
			return $html;
		}
	// Footer social links that point at nothing (bare instagram.com, tiktok.com home): drop the list item.
		$html = preg_replace( '#<li\b[^>]*>\s*<a\b[^>]*href="https?://(?:www\.)?(?:instagram\.com/+|tiktok\.com/\?lang=en|facebook\.com/?)"[^>]*>.*?</a>\s*</li>#is', '', $html );
		$map  = apply_filters( 'taje_site_strtr', array() );
		if ( $map ) {
			$html = strtr( $html, $map );
		}
		foreach ( (array) apply_filters( 'taje_site_regex', array() ) as $re => $rep ) {
			$html = preg_replace( $re, $rep, $html );
		}
		return $html;
	}
	add_action(
		'template_redirect',
		function () {
			if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			ob_start( 'taje_site_buffer' );
		},
		1
	);
	// Jamaican dollars read as J$ with no cents, the way local shops price.
	function taje_site_jmd() {
		add_filter(
			'woocommerce_currency_symbol',
			function ( $s, $c ) {
				return $c === 'JMD' ? 'J$' : $s;
			},
			20,
			2
		);
		add_filter(
			'wc_get_price_decimals',
			function ( $d ) {
				return function_exists( 'get_woocommerce_currency' ) && get_woocommerce_currency() === 'JMD' ? 0 : $d;
			},
			20
		);
		add_filter(
			'woocommerce_price_format',
			function ( $f ) {
				return function_exists( 'get_woocommerce_currency' ) && get_woocommerce_currency() === 'JMD' ? '%1$s%2$s' : $f;
			},
			20
		);
	}
	// One-time jobs, logged in an option so ?taje_polish_report=1 shows they ran.
	function taje_site_once( $key, $callback ) {
		add_action(
			'init',
			function () use ( $key, $callback ) {
				if ( get_option( $key ) ) {
					return;
				}
				if ( ! add_option( $key, 'running', '', 'no' ) ) {
					return;
				}
				$log = call_user_func( $callback );
				update_option( $key, is_string( $log ) ? $log : wp_json_encode( $log ), false );
			},
			40
		);
	}
}

taje_site_jmd();

/* ---- Help page: replace the copied legacy cover text (US$, other company's name) ---- */
taje_site_once(
	'taje_ir_help_v1',
	function () {
		$page = get_page_by_path( 'insurance-auto-coverages' );
		if ( ! $page ) {
			return 'no page';
		}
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
		$r = wp_update_post(
			array(
				'ID'           => $page->ID,
				'post_title'   => 'Help & rental cover',
				'post_content' => $c,
			),
			true
		);
		return is_wp_error( $r ) ? $r->get_error_message() : 'updated ' . $page->ID;
	}
);
