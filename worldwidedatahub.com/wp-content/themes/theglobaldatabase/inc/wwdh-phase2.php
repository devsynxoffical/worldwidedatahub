<?php
/**
 * Phase 2 completion (15 Dec 2026): reach, top-10 push and leads.
 *
 * - Unpublished business products: while a product stays unpublished, its URL
 *   301s to the matching country hub or regional category instead of a
 *   WordPress slug guess (a consumer product) or a 404. Republishing the
 *   product in wp-admin turns this off for it automatically.
 * - Self-canonical on products whose manual Yoast canonical points at a
 *   different product (one pointed at a redirected URL).
 * - One H1 per page: default-template pages without an H1 get the page title;
 *   pages with several H1s keep the first and demote the rest.
 * - Broken link in a blog post repointed to a live guide.
 * - Paused PayPal scripts no longer load outside checkout.
 * - Industry hubs list the matching store databases (like country hubs do).
 * - Every list hub gets the free-sample lead form (leads land in wp-admin).
 * - Refresh of /what-is-a-b2b-email-list/ for the queries it already ranks for.
 * - "All Databases A–Z" page so no product is left without an internal link.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Unpublished business products -> hub (only while unpublished) ---------- */
function wwdh_unpublished_fallbacks() {
	$eu = '/product-category/global-business-data/european-business-data/';
	$as = '/product-category/global-business-data/asia-business-data/';
	$af = '/product-category/global-business-data/africa-business-data/';
	$oc = '/product-category/global-business-data/oceania-business-data/';
	return array(
		'united-kingdom-company-database-2' => '/uk-email-list/',
		'germany-company-database'          => '/germany-email-list/',
		'brazil-database'                   => '/brazil-email-list/',
		'mexico-company-database-2'         => '/mexico-email-list/',
		'cyprus-company-database'           => $eu,
		'czech-republic-company-database'   => $eu,
		'malta-company-database'            => $eu,
		'israel-company-database'           => $as,
		'macau-companies-database'          => $as,
		'djibouti-company-database'         => $af,
		'egypt-consumer-company-database'   => $af,
		'fiji-company-database'             => $oc,
	);
}

add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ); // phpcs:ignore
	if ( ! $path || 0 !== strpos( strtolower( $path ), '/product/' ) ) {
		return;
	}
	$slug = trim( substr( strtolower( $path ), 9 ), '/' );
	$map  = wwdh_unpublished_fallbacks();
	if ( '' === $slug || ! isset( $map[ $slug ] ) ) {
		return;
	}
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $post && 'publish' === $post->post_status ) {
		return; // Republished: show the product as normal.
	}
	wp_safe_redirect( home_url( $map[ $slug ] ), 301, 'WWDH' );
	exit;
}, 0 );

/* ---------- Self-canonical where a manual canonical points at another product ---------- */
add_filter( 'wpseo_canonical', function ( $canonical ) {
	if ( ! is_singular( 'product' ) ) {
		return $canonical;
	}
	$fix = array( 'nigeria-company-database-2', 'oman-business-email-database', 'spain-consumers-database', 'nicaragua-business-email-database', 'panama-whois-database' );
	if ( in_array( get_post_field( 'post_name', get_queried_object_id() ), $fix, true ) ) {
		return get_permalink( get_queried_object_id() );
	}
	return $canonical;
}, 20 );

/* ---------- One H1 per page ---------- */
add_filter( 'the_content', function ( $content ) {
	if ( is_admin() || ! is_main_query() || ! in_the_loop() || ! is_page() || is_front_page() ) {
		return $content;
	}
	if ( is_page_template( 'template-data-landing.php' ) ) {
		return $content;
	}
	$n = preg_match_all( '/<h1[\s>]/i', $content );
	if ( 0 === $n ) {
		return '<h1 class="wwdh-page-h1">' . esc_html( get_the_title() ) . '</h1>' . $content;
	}
	if ( $n > 1 ) {
		$i       = 0;
		$content = preg_replace_callback( '#<(/?)h1(\s[^>]*)?>#i', function ( $m ) use ( &$i ) {
			if ( '' === $m[1] ) {
				$i++;
			}
			return ( $i <= 1 ) ? $m[0] : '<' . $m[1] . 'h2' . ( isset( $m[2] ) ? $m[2] : '' ) . '>';
		}, $content );
	}
	return $content;
}, 5 );
/* Page-builder widgets (SiteOrigin) render after priority 5: demote their extra H1s late. */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_page() || is_page_template( 'template-data-landing.php' ) || preg_match_all( '/<h1[\s>]/i', $content ) < 2 ) {
		return $content;
	}
	$i = 0;
	return preg_replace_callback( '#<(/?)h1(\s[^>]*)?>#i', function ( $m ) use ( &$i ) {
		if ( '' === $m[1] ) {
			$i++;
		}
		return ( $i <= 1 ) ? $m[0] : '<' . $m[1] . 'h2' . ( isset( $m[2] ) ? $m[2] : '' ) . '>';
	}, $content );
}, 99 );
add_action( 'wp_head', function () {
	echo '<style>.wwdh-page-h1{font-size:30px;line-height:1.25;margin:0 0 18px}</style>' . "\n";
} );

/* ---------- Broken link inside a blog post ---------- */
add_filter( 'the_content', function ( $content ) {
	return str_replace( '/email-deliverability-checklist-for-cold-outreach/', '/how-to-verify-an-email-list/', $content );
}, 9 );

/* ---------- Paused PayPal: no scripts outside checkout ---------- */
add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) {
		return;
	}
	global $wp_scripts;
	if ( empty( $wp_scripts ) || empty( $wp_scripts->queue ) ) {
		return;
	}
	foreach ( $wp_scripts->queue as $handle ) {
		$src = isset( $wp_scripts->registered[ $handle ] ) ? (string) $wp_scripts->registered[ $handle ]->src : '';
		if ( false !== strpos( $src, 'woocommerce-paypal-payments' ) ) {
			wp_dequeue_script( $handle );
		}
	}
	global $wp_styles;
	if ( ! empty( $wp_styles ) && ! empty( $wp_styles->queue ) ) {
		foreach ( $wp_styles->queue as $handle ) {
			$src = isset( $wp_styles->registered[ $handle ] ) ? (string) $wp_styles->registered[ $handle ]->src : '';
			if ( false !== strpos( $src, 'woocommerce-paypal-payments' ) ) {
				wp_dequeue_style( $handle );
			}
		}
	}
}, 100 );

/* ---------- Industry hubs: matching store databases ---------- */
function wwdh_industry_hub_products() {
	$biz       = array( 'united-states-companies-database', 'canada-companies-database', 'united-arab-companies-database', 'saudi-arabia-companies-database', 'switzerland-companies-database', 'netherlands-companies-database' );
	return array(
		'doctors-email-list'             => array( 'doctors-database', 'hospital-database', 'hospitals-database' ),
		'restaurant-email-list'          => array( 'food-and-restaurant-database' ),
		'real-estate-email-list'         => array( 'real-estate-developers-database' ),
		'ceo-email-list'                 => array( 'ceo-persons-database' ),
		'it-companies-email-list'        => array( 'it-companies-database', 'computer-software-database' ),
		'cto-email-list'                 => array( 'it-companies-database', 'computer-software-database' ),
		'marketing-directors-email-list' => array( 'marketing-agents-database', 'marketing-companies-database' ),
		'hr-email-list'                  => $biz,
		'cfo-email-list'                 => $biz,
		'construction-email-list'        => $biz,
		'manufacturing-email-list'       => $biz,
	);
}

function wwdh_landing_industry_products( $post ) {
	$map = wwdh_industry_hub_products();
	if ( ! $post || ! isset( $map[ $post->post_name ] ) ) {
		return '';
	}
	$pages = function_exists( 'wwdh_list_pages' ) ? wwdh_list_pages() : array();
	$term  = isset( $pages[ $post->post_name ][1] ) ? $pages[ $post->post_name ][1] : get_the_title( $post );
	$who   = isset( $pages[ $post->post_name ][2] ) ? $pages[ $post->post_name ][2] : '';
	$skip  = function_exists( 'wwdh_redirect_map' ) ? array_keys( wwdh_redirect_map() ) : array();
	$sym   = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$';
	$cards = '';
	foreach ( $map[ $post->post_name ] as $slug ) {
		if ( in_array( '/product/' . $slug . '/', $skip, true ) ) {
			continue;
		}
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p || 'publish' !== $p->post_status ) {
			continue;
		}
		$prod   = function_exists( 'wc_get_product' ) ? wc_get_product( $p->ID ) : null;
		$price  = ( $prod && (float) $prod->get_price() > 0 ) ? $sym . number_format( (float) $prod->get_price(), 2 ) : '';
		$url    = get_permalink( $p );
		$title  = wp_strip_all_tags( get_the_title( $p ) );
		$cards .= '<div class="lp-card"><h3><a href="' . esc_url( $url ) . '" style="color:inherit;text-decoration:none">' . esc_html( $title ) . '</a></h3>';
		if ( '' !== $price ) {
			$cards .= '<p><strong>One-time price:</strong> ' . esc_html( $price ) . '</p>';
		}
		$cards .= '<p style="margin-top:12px"><a class="lp-btn lp-btn-outline" style="padding:9px 16px;font-size:.9rem" href="' . esc_url( $url ) . '">View Database &rarr;</a></p></div>';
	}
	if ( '' === $cards ) {
		return '';
	}
	$o  = '<section class="lp-section lp-section-alt wwdh-hub-prods"><div class="lp-container">';
	$o .= '<div class="lp-head"><span class="lp-eyebrow">Ready-made store databases</span><h2>Databases to Build Your ' . esc_html( ucfirst( $term ) ) . '</h2>';
	$o .= '<p>Start from a ready-made database' . ( $who ? ' covering ' . esc_html( $who ) : '' ) . ', or ask us to filter one by country, city and job title. Every database has a free sample and a one-time price.</p></div>';
	$o .= '<div class="lp-cards">' . $cards . '</div></div></section>';
	return $o;
}

/* ---------- Free-sample lead form on every list hub ---------- */
function wwdh_landing_lead_section( $post, $content ) {
	$pages = function_exists( 'wwdh_list_pages' ) ? wwdh_list_pages() : array();
	if ( ! $post || ! isset( $pages[ $post->post_name ] ) ) {
		return '';
	}
	if ( false !== strpos( $content, 'id="lead-form"' ) || false !== strpos( $content, 'wwdh_lead_form' ) ) {
		return ''; // Page already has the form (e.g. UK hub).
	}
	$row     = $pages[ $post->post_name ];
	$country = $row[3];
	$label   = $country ? $country : ucfirst( $row[1] );
	$o  = '<section class="lp-section wwdh-hub-lead"><div class="lp-container"><div class="lp-split" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:32px;align-items:start">';
	$o .= '<div><span class="lp-eyebrow">Free sample</span><h2>Get a Free ' . esc_html( $label ) . ' Sample</h2>';
	$o .= '<p>Tell us the country, industry and job titles you need. We send sample records and a price within one business day, so you can check the data before you pay.</p>';
	$o .= '<ul class="lp-list"><li>No payment needed for the sample</li><li>One-time price, no subscription</li><li>Filtered by industry, city and job title on request</li></ul></div>';
	$o .= '<div>' . do_shortcode( '[wwdh_lead_form country="' . esc_attr( $country ) . '" source="hub:' . esc_attr( $post->post_name ) . '" title="Request your free sample" button="Send my free sample"]' ) . '</div>';
	$o .= '</div></div></section>';
	return $o;
}

/* ---------- Refresh: /what-is-a-b2b-email-list/ ---------- */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_single() || 'what-is-a-b2b-email-list' !== get_post_field( 'post_name', get_queried_object_id() ) || false !== strpos( $content, 'wwdh-b2b-refresh' ) ) {
		return $content;
	}
	$u   = function ( $p ) {
		return esc_url( home_url( $p ) );
	};
	$add = '<div class="wwdh-b2b-refresh">'
		. '<h2>B2B email list vs B2B mailing list</h2>'
		. '<p>The two terms are used for the same thing: a list of business contacts you can reach by email. “Mailing list” is the older term from direct mail, and some B2B mailing lists still include postal addresses alongside business emails and phone numbers. A <a href="' . $u( '/what-is-a-b2b-email-database/' ) . '">B2B email database</a> is the larger store of records that individual lists are filtered from.</p>'
		. '<h2>Types of B2B lists</h2>'
		. '<ul>'
		. '<li><strong>By country:</strong> for example the <a href="' . $u( '/usa-email-list/' ) . '">USA business email list</a>, <a href="' . $u( '/uk-email-list/' ) . '">UK email database</a> or <a href="' . $u( '/uae-email-list/' ) . '">UAE email list</a>.</li>'
		. '<li><strong>By industry:</strong> such as the <a href="' . $u( '/manufacturing-email-list/' ) . '">manufacturing email list</a>, <a href="' . $u( '/construction-email-list/' ) . '">construction email list</a> or <a href="' . $u( '/restaurant-email-list/' ) . '">restaurant email list</a>.</li>'
		. '<li><strong>By job title:</strong> such as the <a href="' . $u( '/ceo-email-list/' ) . '">CEO email list</a>, <a href="' . $u( '/cfo-email-list/' ) . '">CFO email list</a> or <a href="' . $u( '/hr-email-list/' ) . '">HR email list</a>.</li>'
		. '</ul>'
		. '<p>Most buyers combine two of these, for example CFOs at manufacturing companies in Germany. See <a href="' . $u( '/choose-b2b-email-list-by-industry/' ) . '">how to choose a B2B email list by industry</a>.</p>'
		. '<h2>What are B2B email addresses?</h2>'
		. '<p>B2B email addresses are work addresses on a company domain (name@company.com) or role addresses such as info@ or sales@. They differ from personal webmail addresses, which belong in consumer lists. Check any list with an <a href="' . $u( '/how-to-verify-an-email-list/' ) . '">email list verification</a> pass before your first send.</p>'
		. '</div>';
	$pos = stripos( $content, 'Frequently asked questions' );
	if ( false !== $pos ) {
		$h2 = strripos( substr( $content, 0, $pos ), '<h2' );
		if ( false !== $h2 ) {
			return substr( $content, 0, $h2 ) . $add . substr( $content, $h2 );
		}
	}
	return $content . $add;
}, 12 );

/* ---------- All Databases A–Z (internal links to every live product) ---------- */
add_shortcode( 'wwdh_all_databases', function () {
	$key  = 'wwdh_all_db_' . md5( defined( 'WWDH_CACHE_VER' ) ? WWDH_CACHE_VER : '1' );
	$html = get_transient( $key );
	if ( is_string( $html ) && '' !== $html ) {
		return $html;
	}
	$skip  = function_exists( 'wwdh_redirected_post_ids' ) ? wwdh_redirected_post_ids() : array();
	$ids   = get_posts( array(
		'post_type'        => 'product',
		'post_status'      => 'publish',
		'numberposts'      => -1,
		'fields'           => 'ids',
		'orderby'          => 'title',
		'order'            => 'ASC',
		'suppress_filters' => true,
		'post__not_in'     => $skip,
	) );
	$hide  = function_exists( 'wwdh_internal_product_slugs' ) ? wwdh_internal_product_slugs() : array();
	$group = array();
	foreach ( $ids as $id ) {
		if ( in_array( get_post_field( 'post_name', $id ), $hide, true ) ) {
			continue;
		}
		$title = trim( wp_strip_all_tags( get_the_title( $id ) ) );
		if ( '' === $title ) {
			continue;
		}
		$letter = strtoupper( substr( $title, 0, 1 ) );
		$letter = ctype_alpha( $letter ) ? $letter : '#';
		$group[ $letter ][] = '<li><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $title ) . '</a></li>';
	}
	ksort( $group );
	$html  = '<p>Every ready-made database in our store, A to Z. Each one has a free sample and a one-time price. Looking for a country or industry? Start from the <a href="' . esc_url( home_url( '/product-category/global-business-data/' ) ) . '">business</a> or <a href="' . esc_url( home_url( '/product-category/global-consumer-data/' ) ) . '">consumer</a> categories.</p>';
	$html .= '<p class="wwdh-az-nav">';
	foreach ( array_keys( $group ) as $l ) {
		$html .= '<a href="#db-' . esc_attr( $l ) . '">' . esc_html( $l ) . '</a> ';
	}
	$html .= '</p>';
	foreach ( $group as $l => $items ) {
		$html .= '<h2 id="db-' . esc_attr( $l ) . '">' . esc_html( $l ) . '</h2><ul class="wwdh-az">' . implode( '', $items ) . '</ul>';
	}
	set_transient( $key, $html, 12 * HOUR_IN_SECONDS );
	return $html;
} );
add_action( 'wp_head', function () {
	echo '<style>.wwdh-az{columns:3 240px;column-gap:28px;margin:0 0 24px;padding-left:18px}.wwdh-az li{break-inside:avoid;margin:0 0 6px}.wwdh-az-nav a{display:inline-block;margin:0 6px 6px 0;font-weight:700}</style>' . "\n";
} );

/* Create the A–Z page once (never overwrites an existing page). */
add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_all_db_page_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'all-databases', OBJECT, 'page' );
	if ( ! $existing ) {
		$id = wp_insert_post( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => 'All Databases A–Z',
			'post_name'      => 'all-databases',
			'post_content'   => '[wwdh_all_databases]',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		), true );
		if ( is_wp_error( $id ) || ! $id ) {
			return;
		}
		update_post_meta( $id, '_yoast_wpseo_title', 'All Databases A–Z – Business, Consumer & Mobile Lists | WWDH' );
		update_post_meta( $id, '_yoast_wpseo_metadesc', 'Browse every WorldWide DataHub database A to Z: business email lists, consumer databases and mobile number lists by country and industry.' );
	}
	update_option( 'wwdh_all_db_page_v1', '1', false );
}, 27 );
