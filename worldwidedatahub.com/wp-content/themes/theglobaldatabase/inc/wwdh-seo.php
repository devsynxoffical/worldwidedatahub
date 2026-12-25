<?php
/**
 * WWDH SEO rules: noindex thin archives, keep them out of the sitemap,
 * and 301-redirect consolidated URLs. Every entry is logged in the
 * project change log with its reason.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Year shown on all 'Updated' badges (homepage cards, shop cards, product pages). */
if ( ! defined( 'WWDH_DATA_YEAR' ) ) {
	define( 'WWDH_DATA_YEAR', '2026' );
}

/* Pages that must not be indexed (payment helpers, thank-you pages, WooCommerce cart/checkout/account). */
function wwdh_noindex_page_ids() {
	$ids = array( 2692, 2693, 2694, 1807, 3149 );
	if ( function_exists( 'wc_get_page_id' ) ) {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $wc_page ) {
			$pid = (int) wc_get_page_id( $wc_page );
			if ( $pid > 0 ) {
				$ids[] = $pid;
			}
		}
	}
	return array_values( array_unique( $ids ) );
}

function wwdh_should_noindex() {
	if ( is_tag() || is_tax( 'product_tag' ) || is_author() || is_search() || is_date() ) {
		return true;
	}
	if ( is_category( 'uncategorized' ) || is_tax( 'product_cat', 'uncategorized' ) ) {
		return true;
	}
	if ( is_page( wwdh_noindex_page_ids() ) ) {
		return true;
	}
	if ( wwdh_is_filtered_shop_url() ) {
		return true;
	}
	if ( is_singular( 'product' ) && in_array( get_post_field( 'post_name', get_queried_object_id() ), wwdh_internal_product_slugs(), true ) ) {
		return true;
	}
	return false;
}

/* Internal/test products (e.g. the Stripe test item): noindex, out of sitemap and listings. */
function wwdh_internal_product_slugs() {
	return array( 'payment-test-internal' );
}

/* Sorted / filtered / add-to-cart shop URLs: duplicate listings, keep out of the index. */
function wwdh_is_filtered_shop_url() {
	if ( empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return false;
	}
	foreach ( array_keys( $_GET ) as $key ) { // phpcs:ignore WordPress.Security.NonceVerification
		$key = strtolower( (string) $key );
		if ( in_array( $key, array( 'orderby', 'min_price', 'max_price', 'rating_filter', 'add-to-cart', 'remove_item', 'removed_item', 'add_to_wishlist', 'product_view', 'per_page' ), true )
			|| 0 === strpos( $key, 'filter_' ) || 0 === strpos( $key, 'query_type_' ) ) {
			return true;
		}
	}
	return false;
}

/* Yoast robots meta */
add_filter( 'wpseo_robots', function ( $robots ) {
	return wwdh_should_noindex() ? 'noindex, follow' : $robots;
} );
add_filter( 'wpseo_robots_array', function ( $robots ) {
	if ( wwdh_should_noindex() ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'follow';
	}
	return $robots;
} );

/* Keep the same URLs out of the XML sitemap */
add_filter( 'wpseo_sitemap_exclude_taxonomy', function ( $excluded, $taxonomy ) {
	return in_array( $taxonomy, array( 'post_tag', 'product_tag' ), true ) ? true : $excluded;
}, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', function () {
	return array();
} );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	return array_values( array_unique( array_merge( (array) $ids, wwdh_noindex_page_ids(), wwdh_redirected_post_ids() ) ) );
} );
/* Never list 301-redirected URLs in Yoast XML sitemaps (prevents GSC redirect errors). */
add_filter( 'wpseo_sitemap_entry', function ( $url ) {
	if ( empty( $url['loc'] ) ) {
		return $url;
	}
	$path = wp_parse_url( $url['loc'], PHP_URL_PATH );
	if ( ! $path ) {
		return $url;
	}
	$path = trailingslashit( strtolower( $path ) );
	$map  = wwdh_redirect_map();
	return isset( $map[ $path ] ) ? false : $url;
} );

/* 301 redirect map: old path => new path */
function wwdh_redirect_map() {
	return array(
		// UAE cluster (posts were not indexed by Google) -> UAE hub page.
		'/uae-companies-database/'                 => '/uae-email-list/',
		'/latest-uae-companies-database-for-2024/' => '/uae-email-list/',
		'/buy-uae-companies-database-for-marketing/' => '/uae-email-list/',
		'/business-directory-of-uae/'              => '/uae-email-list/',
		'/free-uae-business-directory/'            => '/uae-email-list/',
		'/uae-email-and-mobile-number-database/'   => '/uae-email-list/',
		'/verified-uae-email-list/'                => '/uae-email-list/',
		'/uae-targeted-email-list/'                => '/uae-email-list/',
		'/dubai-companies-database/'               => '/uae-email-list/',
		'/dubai-company-email-database/'           => '/uae-email-list/',
		'/gulf-business-directory/'                => '/uae-email-list/',
		// Saudi cluster -> Saudi hub page.
		'/saudi-arabia-targeted-email-list/'       => '/saudi-arabia-email-list/',
		'/buy-saudi-arabia-business-database-for-marketing/' => '/saudi-arabia-email-list/',
		// 19 Nov hub URLs moved to the plan's URL format (20 Nov).
		'/germany-business-email-list/'      => '/germany-email-list/',
		'/netherlands-business-email-list/'  => '/netherlands-email-list/',
		'/france-business-email-list/'       => '/france-email-list/',
		'/uae-business-email-list/'          => '/uae-email-list/',
		'/saudi-arabia-business-email-list/' => '/saudi-arabia-email-list/',
		// Cannibalising pages merged into country hubs.
		'/buy-usa-email-list/'               => '/usa-email-list/',
		'/canada-business-email-database/'   => '/canada-email-list/',
		'/canada-business-email-list/'       => '/canada-email-list/',
		'/singapore-companies-database/'     => '/singapore-email-list/',
		// Duplicate product merges (23 Nov, owner approved).
		'/product/china-email-database/' => '/product/china-companies-database-2/',
		'/product/china-companies-database/' => '/product/china-companies-database-2/',
		// 8 Dec: last China duplicate (both ranked ~77; consolidate signals).
		'/product/china-company-database-2/' => '/product/china-companies-database-2/',
		'/product/costa-rica-company-database/' => '/product/costa-rica-company-database-2/',
		'/product/croatia-company-database-2/' => '/product/croatia-company-database/',
		'/product/cyprus-company-database-2-2/' => '/product/cyprus-company-database/',
		'/product/cyprus-companies-database/' => '/product/cyprus-company-database/',
		'/product/estonia-company-database-2/' => '/product/estonia-companies-database/',
		'/product/finland-companies-database/' => '/product/finland-company-database-2/',
		'/product/finland-company-database/' => '/product/finland-company-database-2/',
		'/product/macedonia-company-database-2/' => '/product/macedonia-company-database/',
		'/product/netherlands-antilles-company-database/' => '/product/netherlands-companies-database/',
		'/product/netherlands-antilles-business-email-database/' => '/product/netherlands-companies-database/',
		'/product/puerto-rico-company-database-2/' => '/product/puerto-rico-company-database/',
		'/product/serbia-company-database/' => '/product/serbia-company-database-2/',
		'/product/spain-company-database/' => '/product/spain-company-database-2-2/',
		'/product/ukraine-company-database-2/' => '/product/ukraine-company-database/',
		'/product/united-kingdom-company-database/' => '/product/united-kingdom-company-database-2/',
		'/product/united-kingdom-companies-database/' => '/product/united-kingdom-company-database-2/',
		'/product/uk-companies-database/' => '/product/united-kingdom-company-database-2/',
		// 404 fixes (23 Nov): scheduled duplicate + trashed product.
		'/product/saudi-arabia-company-database-2/' => '/product/saudi-arabia-companies-database/',
		'/product/saudi-arabia-consumer-email-database/' => '/saudi-arabia-email-list/',
		// Industry page consolidation.
		'/real-estate-email-database-global-developers/' => '/real-estate-email-list/',
		// Duplicate "(Copy)" products -> original products.
		'/product/sao-tome-and-principe-company-database-mobile-numbers-email-list-copy/' => '/product/sao-tome-and-principe-company-database/',
		'/product/switzerland-company-database-mobile-numbers-email-list-copy/'   => '/product/switzerland-companies-database/',
		'/product/switzerland-company-database-mobile-numbers-email-list-copy-2/' => '/product/switzerland-companies-database/',
		'/product/uzbekistan-companies-database-list-including-updated-names-mobile-numbers-company-name-email-address-and-more-copy/' => '/product/uzbekistan-company-database/',
		// Duplicate product merges (round 2, 3 Dec: 31 groups; UK already merged above).
		'/product/germany-companies-database/'         => '/product/germany-company-database/',
		'/product/netherlands-companies-database-2/'   => '/product/netherlands-companies-database/',
		'/product/switzerland-companies-database-2/'   => '/product/switzerland-companies-database/',
		'/product/new-zealand-company-database/'       => '/product/new-zealand-companies-database/',
		'/product/new-zealand-company-database-2/'     => '/product/new-zealand-companies-database/',
		'/product/south-africa-company-database/'      => '/product/south-africa-companies-database/',
		'/product/south-africa-company-database-2/'    => '/product/south-africa-companies-database/',
		'/product/singapore-companies-database/'       => '/product/singapore-company-database/',
		'/product/spain-companies-database/'           => '/product/spain-company-database-2-2/',
		'/product/hungary-companies-database-2/'       => '/product/hungary-companies-database/',
		'/product/albania-company-database/'           => '/product/albania-companies-database/',
		'/product/argentina-company-database/'         => '/product/argentina-companies-database/',
		'/product/austria-companies-database/'         => '/product/austria-company-database-2/',
		'/product/bahrain-company-database/'           => '/product/bahrain-companies-database/',
		'/product/iraq-company-database/'              => '/product/iraq-companies-database/',
		'/product/afghanistan-company-database/'       => '/product/afghanistan-companies-database/',
		'/product/yemen-companies-database/'           => '/product/yemen-company-database/',
		'/product/pakistan-company-database/'          => '/product/pakistan-companies-database/',
		'/product/egypt-company-database/'             => '/product/egypt-companies-database/',
		'/product/jordan-company-database/'            => '/product/jordan-companies-database/',
		'/product/kenya-company-database/'             => '/product/kenya-companies-database/',
		'/product/indonesia-company-database/'         => '/product/indonesia-companies-database/',
		'/product/portugal-companies-database/'        => '/product/portugal-company-database-2/',
		'/product/poland-company-database-2/'          => '/product/poland-companies-database/',
		'/product/romania-companies-database/'         => '/product/romania-company-database/',
		'/product/greece-companies-database/'          => '/product/greece-company-database-2/',
		'/product/turkey-company-database/'            => '/product/turkey-companies-database/',
		'/product/denmark-company-database/'           => '/product/denmark-companies-database/',
		'/product/ethiopia-companies-database/'        => '/product/ethiopia-company-database/',
		'/product/iran-company-database/'              => '/product/iran-companies-database/',
		'/product/kuwait-company-database/'            => '/product/kuwait-companies-database/',
		'/saudi-arabia-companies-email-list/'          => '/saudi-arabia-email-list/',
		// 9 Dec: older UK page (0 GSC impressions in 30 days) consolidated into the UK hub.
		'/uk-email-list-database/'                     => '/uk-email-list/',
		// Junk pages that were set to draft.
		'/hello-world/' => '/blog/',
		'/brizy-1926/'  => '/',
	);
}

add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ); // phpcs:ignore
	if ( ! $path ) {
		return;
	}
	$path = trailingslashit( strtolower( $path ) );
	$map  = wwdh_redirect_map();
	if ( isset( $map[ $path ] ) ) {
		$dest = wwdh_final_redirect_target( $path );
		wp_safe_redirect( home_url( $dest ? $dest : $map[ $path ] ), 301, 'WWDH' );
		exit;
	}
}, 1 );

/*
 * Phase 3 Stage 2A (21 Dec 2026): one-hop redirects.
 * Follows the WWDH redirect map and the "unpublished product -> hub" rule
 * (wwdh-phase2.php) to the final destination, so a chain such as
 * uk-companies-database -> united-kingdom-company-database-2 -> /uk-email-list/
 * becomes a single 301. The unpublished rule is re-checked on every request,
 * so republishing a product in wp-admin still ends the chain at the product.
 * Returns the final path, or '' when the path is not redirected by WWDH.
 * A loop guard stops at the last path before any repeat.
 */
function wwdh_final_redirect_target( $path ) {
	$map  = wwdh_redirect_map();
	$fall = function_exists( 'wwdh_unpublished_fallbacks' ) ? wwdh_unpublished_fallbacks() : array();
	$seen = array();
	$cur  = trailingslashit( strtolower( $path ) );
	for ( $i = 0; $i < 6; $i++ ) {
		$seen[ $cur ] = true;
		$next         = '';
		if ( isset( $map[ $cur ] ) ) {
			$next = $map[ $cur ];
		} elseif ( 0 === strpos( $cur, '/product/' ) ) {
			$slug = trim( substr( $cur, 9 ), '/' );
			if ( '' !== $slug && isset( $fall[ $slug ] ) ) {
				$post = get_page_by_path( $slug, OBJECT, 'product' );
				if ( ! $post || 'publish' !== $post->post_status ) {
					$next = $fall[ $slug ];
				}
			}
		}
		if ( '' === $next ) {
			break;
		}
		$next = trailingslashit( strtolower( $next ) );
		if ( isset( $seen[ $next ] ) ) {
			break; // Never loop: keep the last good hop.
		}
		$cur = $next;
	}
	return ( trailingslashit( strtolower( $path ) ) === $cur ) ? '' : $cur;
}

/*
 * Resolve post IDs of all 301-redirected products/pages/posts (cached 12h)
 * and exclude them from shop grids, category archives, carousels and search
 * without needing wp-admin Draft edits. Direct URL visits still hit the 301
 * in template_redirect above because singular queries are left untouched.
 */
function wwdh_redirected_post_ids() {
	global $wpdb;
	$cache_key = 'wwdh_redir_ids_' . md5( WWDH_CACHE_VER );
	$ids       = get_transient( $cache_key );
	if ( is_array( $ids ) ) {
		return $ids;
	}
	$slugs = array();
	foreach ( array_keys( wwdh_redirect_map() ) as $path ) {
		$trim = trim( $path, '/' );
		if ( 0 === strpos( $trim, 'product/' ) ) {
			$slug = substr( $trim, 8 );
		} else {
			$slug = $trim;
		}
		if ( '' !== $slug && false === strpos( $slug, '/' ) ) {
			$slugs[] = sanitize_title_for_query( $slug );
		}
	}
	$slugs = array_merge( $slugs, wwdh_internal_product_slugs() );
	$slugs = array_values( array_unique( array_filter( $slugs ) ) );
	if ( empty( $slugs ) ) {
		set_transient( $cache_key, array(), 12 * HOUR_IN_SECONDS );
		return array();
	}
	$placeholders = implode( ',', array_fill( 0, count( $slugs ), '%s' ) );
	$sql          = $wpdb->prepare(
		"SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('product','page','post') AND post_status = 'publish' AND post_name IN ($placeholders)", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$slugs
	);
	$found = array_map( 'intval', (array) $wpdb->get_col( $sql ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	set_transient( $cache_key, $found, 12 * HOUR_IN_SECONDS );
	return $found;
}

add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || $query->is_singular() ) {
		return;
	}
	$pt = $query->get( 'post_type' );
	$is_shop_or_search = $query->is_search()
		|| $query->is_post_type_archive( 'product' )
		|| $query->is_tax( array( 'product_cat', 'product_tag' ) )
		|| 'product' === $pt
		|| ( is_array( $pt ) && in_array( 'product', $pt, true ) );
	if ( ! $is_shop_or_search ) {
		return;
	}
	$exclude = wwdh_redirected_post_ids();
	if ( empty( $exclude ) ) {
		return;
	}
	$current = (array) $query->get( 'post__not_in' );
	$query->set( 'post__not_in', array_values( array_unique( array_merge( $current, $exclude ) ) ) );
} );

/* IndexNow key file (Bing etc.) served at /{key}.txt without a root file. */
add_action( 'init', function () {
	$key  = '9c340550dc224f03b33dad0bd9da36dd';
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : ''; // phpcs:ignore
	if ( '/' . $key . '.txt' === $path ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo $key; // phpcs:ignore
		exit;
	}
}, 0 );

/* Archive headings without the 'Category:' / 'Tag:' / 'Author:' prefix. */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/* Google "Preferred sources" badge: plain link to Google's preference page. */
function wwdh_preferred_source_badge( $extra_class = '' ) {
	$url = 'https://www.google.com/preferences/source?q=worldwidedatahub.com';
	$g   = '<svg class="wwdh-gps-g" width="18" height="18" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.6 5.4 2.7 13.3l7.9 6.1C12.5 13.7 17.8 9.5 24 9.5z"/><path fill="#4285F4" d="M46.1 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.4c-.5 2.9-2.2 5.3-4.6 6.9l7.4 5.8c4.3-4 6.9-9.9 6.9-17.2z"/><path fill="#FBBC05" d="M10.6 28.6c-.5-1.4-.8-3-.8-4.6s.3-3.2.8-4.6l-7.9-6.1C1 16.6 0 20.2 0 24s1 7.4 2.7 10.7l7.9-6.1z"/><path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.4-5.8c-2.1 1.4-4.8 2.3-8.5 2.3-6.2 0-11.5-4.2-13.4-9.9l-7.9 6.1C6.6 42.6 14.6 48 24 48z"/></svg>';
	return '<a class="wwdh-gps ' . esc_attr( $extra_class ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">'
		. '<span class="wwdh-gps-icon">' . $g . '</span><span>Make WorldWide DataHub a preferred source on Google</span></a>';
}

add_action( 'wp_head', function () {
	echo '<style>.wwdh-gps{display:inline-flex;max-width:100%;box-sizing:border-box;align-items:center;gap:10px;background:#1a73e8;color:#fff!important;font:600 14px/1.3 Muli,Arial,sans-serif;padding:9px 16px 9px 9px;border-radius:6px;text-decoration:none!important;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:background .15s}.wwdh-gps:hover,.wwdh-gps:focus{background:#1765cc;color:#fff!important}.wwdh-gps-icon{background:#fff;border-radius:4px;width:26px;height:26px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 26px}.wwdh-gps-wrap{margin-top:18px}.wwdh-gps-post{margin:32px 0 8px;padding:18px;border:1px solid #dadce0;border-radius:8px;background:#f8f9fa}.wwdh-gps-post p{margin:0 0 12px;color:#3c4043}</style>' . "\n";
} );

/* End of every blog post. */
add_filter( 'the_content', function ( $content ) {
	if ( is_singular( 'post' ) && in_the_loop() && is_main_query() ) {
		$content .= '<div class="wwdh-gps-post"><p>Found this useful? Add WorldWide DataHub as a preferred source on Google to see more of our guides in your search results.</p>'
			. wwdh_preferred_source_badge() . '</div>';
	}
	return $content;
}, 99 );

/*
 * Clear WP Fastest Cache once after each theme deploy, so visitors never see
 * stale cached pages. Bump WWDH_CACHE_VER when a deploy changes page output.
 */
if ( ! defined( 'WWDH_CACHE_VER' ) ) {
	define( 'WWDH_CACHE_VER', '2026-12-25-search-terms' );
}
add_action( 'init', function () {
	if ( get_option( 'wwdh_cache_ver' ) === WWDH_CACHE_VER ) {
		return;
	}
	update_option( 'wwdh_cache_ver', WWDH_CACHE_VER, false );
	if ( function_exists( 'wpfc_clear_all_cache' ) ) {
		wpfc_clear_all_cache( true );
	} else {
		do_action( 'wpfc_clear_all_cache', true );
	}
}, 99 );

/* Keep 'Uncategorized' blog category and product category (term 15) out of XML sitemaps. */
add_filter( 'wpseo_exclude_from_sitemap_by_term_ids', function ( $ids ) {
	$exclude = array( 15 );
	$uncat   = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncat && ! is_wp_error( $uncat ) ) {
		$exclude[] = (int) $uncat->term_id;
	}
	return array_values( array_unique( array_merge( (array) $ids, $exclude ) ) );
} );

/*
 * Priority page titles and meta descriptions (SEO plan P1, 24 Nov 2026).
 * Chosen from Search Console: pages ranking ~2-30 with high impressions and
 * near-zero CTR. These override Yoast for the listed URLs only, so edit them
 * here, not in the Yoast box. {Y} is replaced with WWDH_DATA_YEAR.
 * Claims are limited to what the site offers: company names, emails,
 * phone/mobile numbers, and a free sample (Request sample form).
 */
function wwdh_priority_meta_map() {
	return array(
		'/product/russia-companies-database/' => array(
			'Russia Companies Database {Y} – Company Emails & Phones',
			'Russia companies database with company names, business emails and phone numbers for B2B marketing. Updated {Y}. Request a free sample before you buy.',
		),
		'/product/russia-business-email-database/' => array(
			'Russia Business Email List {Y} – B2B Email Database',
			'Russia business email list for B2B outreach: company names, business email addresses and phone numbers. Updated {Y}. Request a free sample list.',
		),
		'/product/iraq-companies-database/' => array(
			'Iraq Database {Y} – Companies, Emails & Mobile Numbers',
			'Iraq companies database: company names, business emails and mobile numbers in Baghdad, Basra and Erbil. Updated {Y}. Instant download, free sample first.',
		),
		'/product/afghanistan-companies-database/' => array(
			'Afghanistan Phone Number List {Y} – Free Sample, Excel/PDF',
			'Afghanistan phone and mobile number list: 20,061 business records with emails in Kabul, Herat and Kandahar, in Excel or PDF. Free sample on request.',
		),
		'/product/qatar-mobile-numbers-database/' => array(
			'Qatar Mobile Number List {Y} – 11,430 Records, Free Sample',
			'Qatar mobile number list: 11,430 business owner and company records in Doha, Al Wakrah and Al Khor, with emails. Free sample on request, then pay once.',
		),
		'/product/saudi-arabia-companies-database/' => array(
			'Saudi Arabia Mobile Number List {Y} – 14,355 Records',
			'Saudi Arabia mobile number list: 14,355 company records with business mobiles and emails in Riyadh, Jeddah and Dammam. Free sample on request, pay once.',
		),
		'/whatsapp-mobile-number-database-free-download/' => array(
			'WhatsApp Numbers List {Y} – Free Sample by Country',
			'Need a WhatsApp numbers list? Get a free sample for your country, then order the full WhatsApp mobile number list in Excel or CSV. One-time price.',
		),
		'/product/germany-company-database/' => array(
			'Germany Business Email List {Y} – Company Database',
			'Germany business email list with company names, emails and phone numbers for B2B marketing. Updated {Y}. Request a free sample of the German database.',
		),
		'/product/netherlands-companies-database/' => array(
			'Netherlands Business Email List {Y} – 330,000 Records',
			'Netherlands business email list: 330,000 Dutch company records with emails and phone numbers for B2B campaigns. Free sample on request, then pay once.',
		),
		'/product/france-companies-database/' => array(
			'France Business Email List {Y} – Company Database',
			'France business email list with French company names, email addresses and phone numbers for B2B marketing. Updated {Y}. Request a free sample list.',
		),
		'/product/yemen-company-database/' => array(
			'Yemen Company Database {Y} – Business Phone & Email List',
			'Yemen company database with business names, phone numbers, mobile numbers and emails. Updated {Y}. Request a free sample of the Yemen business list.',
		),
		'/product/pakistan-companies-database/' => array(
			'Pakistan Companies Database {Y} – Mobile & Email List',
			'Pakistan companies database: company names, mobile numbers and business emails in Karachi, Lahore and Islamabad. Updated {Y}. Instant download, free sample.',
		),
		'/product/forex-trading-database/' => array(
			'Forex Traders Email List {Y} – Forex Trading Database',
			'Forex traders email list for brokers, trading academies and fintech platforms: trader emails and phone numbers. Updated {Y}. Instant download, free sample.',
		),
		'/product/mortgage-brokers-database/' => array(
			'Mortgage Brokers Email Database {Y} – Broker Contact List',
			'Mortgage brokers email database with broker contacts, emails and phone numbers for B2B outreach. Updated {Y}. Request a free sample before you buy.',
		),
		'/product/united-arab-consumer-email-database/' => array(
			'UAE Consumer Email List {Y} – Consumer Email Database',
			'UAE consumer email list for marketing campaigns in Dubai, Abu Dhabi and across the Emirates. Updated {Y}. Request a free sample of the UAE email database.',
		),
		// Next 5 priority pages (30 Nov): USA, UK, Canada, Australia, Singapore.
		'/product/united-states-consumer-email-database/' => array(
			'USA Consumer Email List {Y} – US Consumer Database',
			'US consumer email list for B2C campaigns: American consumer contacts with emails. Updated {Y}. Request a free sample of the USA consumer database first.',
		),
		'/product/united-kingdom-company-database-2/' => array(
			'UK Business Email List {Y} – UK Company Database',
			'UK business email list with British company names, business emails and phone numbers for B2B marketing. Updated {Y}. Request a free sample before you buy.',
		),
		'/product/canada-companies-database/' => array(
			'Canada Companies Database {Y} – 107,137 Company Records',
			'Canada companies database: 107,137 Canadian company records with business emails and phone numbers for B2B outreach. Free sample on request, pay once.',
		),
		'/product/australia-consumer-email-database/' => array(
			'Australia Email Database {Y} – Consumer Email List',
			'Australia email database for B2C campaigns: Australian consumer email list with contact details. Updated {Y}. Request a free sample before you buy.',
		),
		'/product/singapore-company-database/' => array(
			'Singapore Business Email List {Y} – Company Database',
			'Singapore business email list with company names, business emails and phone numbers for B2B marketing. Updated {Y}. Request a free sample list.',
		),
		// GSC top-clicking winners promoted in Month 3 (Belgium, Brazil x2, Argentina).
		'/product/belgium-consumer-email-database/' => array(
			'Belgium Email List {Y} – Belgium Consumer & Contact Database',
			'Belgium email list for B2C and marketing campaigns across Brussels, Antwerp and Ghent. Updated {Y}. Instant download—request a free sample before you buy.',
		),
		'/product/brazil-database/' => array(
			'Brazil Email List {Y} – Brazil Business & Company Database',
			'Brazil business email list and company database with Brazilian company names, emails and phone numbers. Updated {Y}. Request a free sample list.',
		),
		'/product/brazil-trademark-database/' => array(
			'Brazil Business Email List {Y} – Trademark & Company Data',
			'Brazil trademark and business contact database with registered Brazilian company names, emails and phones. Updated {Y}. Request a free sample first.',
		),
		'/product/argentina-business-email-database/' => array(
			'Argentina Email List {Y} – Argentina Business Email Database',
			'Argentina business email list with Argentine company names, business email addresses and phone numbers for B2B outreach. Updated {Y}. Request a free sample.',
		),
		// Tier 4 head term (Month 3): buy business email list.
		'/buy-email-list/' => array(
			'Buy Business Email List {Y} – B2B Email Lists by Country',
			'Buy a business email list by country, industry or job title: B2B lists with company names, emails and phone numbers. One-time price, free sample first.',
		),
		// Page-1 push (8 Dec): high-impression pages on GSC page 1-6.
		'/product/south-korea-business-email-database/' => array(
			'Korean Email Address List {Y} – South Korea Business Emails',
			'Korean email address list of South Korean companies: business emails and phone numbers in Seoul, Busan and Incheon. Updated {Y}. Free sample available.',
		),
		'/product/sweden-business-email-database/' => array(
			'Sweden Business Emails {Y} – Sweden Companies Email List',
			'Sweden business emails and companies email list: Swedish firms in Stockholm, Gothenburg and Malmo with phones. Updated {Y}. Free sample available.',
		),
		'/product/mexico-email-database/' => array(
			'Mexico Business Email List {Y} – Mexico Email Database',
			'Mexico business email list: Mexican company names, emails and phone numbers in Mexico City, Monterrey and Guadalajara. Updated {Y}. Free sample first.',
		),
		'/product/sri-lanka-mobile-number-database/' => array(
			'Sri Lanka Mobile Number List {Y} – Free Sample for SMS',
			'Sri Lanka mobile number list for SMS and calling campaigns in Colombo, Kandy and Galle. Request a free sample first, then buy once – no subscription.',
		),
		'/product/malaysia-consumer-email-database/' => array(
			'Malaysia Email List {Y} – Malaysia Consumer Email Database',
			'Malaysia email list for B2C campaigns in Kuala Lumpur, Penang and Johor Bahru. Consumer email database, updated {Y}. Instant download, free sample first.',
		),
		// Phase 2 Week 2 (14 Dec): First 10 new opportunity product pages.
		'/product/switzerland-companies-database/' => array(
			'Switzerland Business Email List {Y} – Company Database',
			'Switzerland companies database with Swiss business emails, phone numbers and addresses. One-time purchase, instant download. Request a free sample.',
		),
		'/product/new-zealand-companies-database/' => array(
			'New Zealand Companies Database {Y} – B2B Email List',
			'New Zealand companies database with Kiwi business names, emails and phone numbers for B2B outreach. Instant download. Request a free sample first.',
		),
		'/product/china-companies-database-2/' => array(
			'China Business Email List {Y} – Company Database',
			'China business email list and company database with business names, emails and phone numbers. Instant email download. Request a free sample.',
		),
		'/product/malaysia-business-directory/' => array(
			'Malaysia Business Email List {Y} – Company Directory',
			'Malaysia business directory and B2B email list with company names, emails and phone numbers. One-time payment, instant download. Free sample.',
		),
		'/product/hong-kong-companies-database/' => array(
			'Hong Kong Business Email List {Y} – Company Database',
			'Hong Kong business email list with company names, corporate emails and phone numbers for B2B outreach. Instant download. Request a free sample.',
		),
		'/product/cellphone-users-database/' => array(
			'Cellphone Users Database {Y} – Mobile Number List',
			'Cellphone users database and mobile number list for compliant SMS and telemarketing campaigns. One-time purchase. Request a free sample first.',
		),
		'/product/ireland-companies-database/' => array(
			'Ireland Business Email List {Y} – Company Database',
			'Ireland companies database with Irish company names, business emails and phone numbers for B2B marketing. Instant download. Request a free sample.',
		),
		// Phase 3 Stage 4: UK consumer page kept for B2C intent, separate from the /uk-email-list/ business hub.
		'/product/united-kingdom-consumer-database-2/' => array(
			'UK Consumer Email List {Y} – 5,625,914 B2C Records',
			'UK consumer email database for B2C campaigns: 5,625,914 records with emails and mobile numbers. Follow UK GDPR and PECR consent rules. Free sample on request.',
		),
		'/product/canada-consumer-email-database/' => array(
			'Canada Consumer Email List {Y} – Canadian Database',
			'Canada consumer email list for compliant B2C campaigns across Canadian provinces. One-time purchase, instant download. Request a free sample first.',
		),
		'/product/spain-company-database-2-2/' => array(
			'Spain Business Email List {Y} – Company Database',
			'Spain company database and B2B email list with Spanish business names, emails and phone numbers. Instant download. Request a free sample first.',
		),
		'/product/italy-email-list/' => array(
			'Italy Business Email List {Y} – Company Database',
			'Italy business email list and company database with Italian company names, emails and phone numbers. Instant download. Request a free sample.',
		),
		// Phase 2 Week 3 (14 Dec): Next 10 new opportunity product pages (20/20 complete).
		'/product/facebook-database/' => array(
			'Facebook Users Database {Y} – Contact & Email List',
			'Facebook users contact database for compliant marketing research and campaigns. One-time purchase, instant download. Request a free sample first.',
		),
		'/product/singapore-consumer-email-database-singapore-email-list-database/' => array(
			'Singapore Consumer Email List {Y} – B2C Database',
			'Singapore consumer email list for compliant B2C campaigns. One-time purchase with instant email download. Request a free sample before buying.',
		),
		'/product/indonesia-companies-database/' => array(
			'Indonesia Companies Database {Y} – B2B Email List',
			'Indonesia companies database with Indonesian business names, emails and phone numbers for B2B outreach. Instant download. Request a free sample.',
		),
		'/product/thailand-consumer-email-database/' => array(
			'Thailand Consumer Email List {Y} – B2C Database',
			'Thailand consumer email list for compliant B2C campaigns across Bangkok, Chiang Mai and Phuket. Instant download. Request a free sample first.',
		),
		'/product/norway-companies-database/' => array(
			'Norway Business Email List {Y} – Company Database',
			'Norway companies database with Norwegian company names, business emails and phone numbers for B2B outreach. Instant download. Free sample first.',
		),
		'/product/austria-company-database-2/' => array(
			'Austria Business Email List {Y} – Company Database',
			'Austria companies database with Austrian business names, corporate emails and phone numbers. One-time payment, instant download. Free sample.',
		),
		'/product/loan-takers-database/' => array(
			'Loan Takers Database {Y} – Borrower Contact List',
			'Loan takers contact database for financial services, refinancing and brokerage outreach. One-time purchase, instant download. Free sample first.',
		),
		'/product/church-and-ministry-database/' => array(
			'Church & Ministry Database {Y} – Contact Email List',
			'Church and ministry email database with church names, emails, phone numbers and addresses for B2B suppliers. Instant download. Free sample.',
		),
		'/product/poland-companies-database/' => array(
			'Poland Business Email List {Y} – Company Database',
			'Poland companies database with Polish company names, business emails and phone numbers for B2B outreach. Instant download. Request a free sample.',
		),
		'/product/united-arab-companies-database/' => array(
			'UAE Companies Database {Y} – B2B Email & Phone List',
			'UAE companies database with Emirates business names, emails and phone numbers across Dubai and Abu Dhabi. Instant download. Free sample first.',
		),
		// Phase 2 completion (15 Dec): hubs, guides and next product pages matched to GSC queries.
		'/uk-email-list/' => array(
			'UK Email Database {Y} – UK Business Email & Mailing Lists',
			'UK email database and business mailing lists: UK company names, business emails and phone numbers by region and industry. One-time price, free sample.',
		),
		'/usa-email-list/' => array(
			'USA Business Email List {Y} – US Company Email Database',
			'USA business email list and US company database: company names, business emails and phones in all 50 states. One-time price, free sample first.',
		),
		'/canada-email-list/' => array(
			'Canada Email List {Y} – Canadian Business Email Database',
			'Canada email list and Canadian business email database: company names, emails and phones across all provinces. CASL-aware use, free sample first.',
		),
		'/germany-email-list/' => array(
			'Germany Business Email List {Y} – German Company Database',
			'Germany business email list: German company names, business emails and phones in Berlin, Munich, Hamburg and Frankfurt. GDPR-aware, free sample.',
		),
		'/netherlands-email-list/' => array(
			'Netherlands Email List {Y} – All Dutch Email & Phone Lists',
			'Netherlands email list hub: compare Dutch business email, company and mobile number databases for Amsterdam, Rotterdam and Utrecht. Free sample first.',
		),
		'/dubai-companies-list/' => array(
			'Dubai Companies List {Y} – Company Database with Emails',
			'Dubai companies list: company names, business emails and phone numbers for corporate companies in Dubai. One-time price, free sample before you buy.',
		),
		'/hr-email-list/' => array(
			'HR Email List {Y} – HR Contact Database & HR Directors',
			'HR email list and HR contact database: HR managers, people directors and recruiters with business emails and phones. Free sample, one-time price.',
		),
		'/real-estate-email-list/' => array(
			'Real Estate Agent Email List {Y} – Realtor Database',
			'Real estate agent email list: estate agents, brokers and developers with business emails and phones. Filter by country and city. Free sample first.',
		),
		'/restaurant-email-list/' => array(
			'Restaurant Email List {Y} – Restaurant Owners Database',
			'Restaurant email list and database: restaurant owners and managers, cafes and food service businesses with emails and phones. Free sample first.',
		),
		'/cfo-email-list/' => array(
			'CFO Email List {Y} – Finance Directors Email Database',
			'CFO email list: chief financial officers and finance directors with business emails and phones, by country and industry. Free sample, one-time price.',
		),
		'/cto-email-list/' => array(
			'CTO Email List {Y} – CTO Mailing List & IT Directors',
			'CTO email list and mailing list: chief technology officers and IT directors with business emails and phones. Filter by country. Free sample first.',
		),
		'/ceo-email-list/' => array(
			'CEO Email List {Y} – CEO Database & Contact List',
			'CEO email list and CEO database: chief executives, founders and business owners with business emails and phones. Free sample before you buy.',
		),
		'/construction-email-list/' => array(
			'Construction Email List {Y} – Builders & Contractors',
			'Construction email list: builders, contractors and building suppliers with business emails and phone numbers. Filter by country. Free sample first.',
		),
		'/manufacturing-email-list/' => array(
			'Manufacturing Email List {Y} – Manufacturers Database',
			'Manufacturing email list and manufacturers database: industrial companies with business emails and phones by country. Free sample, one-time price.',
		),
		'/doctors-email-list/' => array(
			'Doctors Email List {Y} – Physicians Email Database',
			'Doctors email list: physicians, clinics and medical practices with business emails and phones. Filter by country and specialty. Free sample first.',
		),
		'/it-companies-email-list/' => array(
			'IT Companies Email List {Y} – Tech Company Database',
			'IT companies email list: software, IT services and technology firms with business emails and phones by country. Free sample, one-time price.',
		),
		'/marketing-directors-email-list/' => array(
			'Marketing Directors Email List {Y} – CMO Database',
			'Marketing directors email list: CMOs and heads of marketing with business emails and phones, by country and industry. Free sample first.',
		),
		'/what-is-a-b2b-email-list/' => array(
			'What Is a B2B Email List? B2B Mailing Lists Explained',
			'What is a B2B email list? Definition, the fields it contains, B2B mailing list types by country, industry and job title, and how to buy one safely.',
		),
		'/what-is-a-b2b-email-database/' => array(
			'B2B Email Database: What It Is and What Data It Holds',
			'What a B2B email database is, which data fields it holds, how B2B data is sourced and kept current, and how it differs from a simple email list.',
		),
		'/how-to-verify-an-email-list/' => array(
			'Email List Verification: How to Verify an Email List',
			'How to verify an email list before you send: syntax, domain and MX checks, SMTP validation, catch-all handling and bounce limits, step by step.',
		),
		'/product/united-states-companies-database/' => array(
			'USA Companies Database {Y} – US Business Contact List',
			'United States companies database: US business names, emails, phone and mobile numbers across all 50 states. Instant download, free sample first.',
		),
		'/product/monaco-companies-database/' => array(
			'Monaco Companies Database {Y} – B2B Directory & Emails',
			'Monaco companies database and B2B directory: company names, business emails and phone numbers in Monte Carlo and Fontvieille. Free sample first.',
		),
		'/product/hong-kong-consumer-email-database/' => array(
			'Hong Kong Email List {Y} – Mobile Number Database',
			'Hong Kong email list and mobile number database for compliant campaigns. One-time purchase, instant download. Request a free sample first.',
		),
		'/product/argentina-companies-database/' => array(
			'Argentina Email List {Y} – Consumer Mobile & Email Data',
			'Argentina email list with consumer mobile numbers and emails for compliant B2C campaigns in Buenos Aires, Cordoba and Rosario. Free sample first.',
		),
		'/product/hospital-database/' => array(
			'Hospital Email Database {Y} – Hospital Contacts List',
			'Hospital email database with hospital contacts, emails and phone numbers for healthcare suppliers and services. Instant download, free sample first.',
		),
		'/product/albania-companies-database/' => array(
			'Albania Companies Database {Y} – Business Directory',
			'Albania companies database and business directory: company names, emails and phone numbers in Tirana, Durres and Vlore. Free sample first.',
		),
		'/brazil-email-list/' => array(
			'Brazil Business Email List {Y} – Brazil Email Database',
			'Brazil business email list and Brazil email database: company emails and phones in Sao Paulo, Rio and Curitiba. LGPD-aware. Free sample, instant download.',
		),
		'/france-email-list/' => array(
			'France Business Email List {Y} – French Company Emails',
			'France business email list: French company emails, phone and fax numbers in Paris, Lyon and Marseille. GDPR-ready B2B data. Free sample first.',
		),
		'/saudi-arabia-email-list/' => array(
			'Saudi Arabia Business Email List {Y} – KSA Data Packages',
			'Saudi Arabia business email list and KSA business data packages for enterprise outreach in Riyadh, Jeddah and Dammam. Excel download, free sample.',
		),
		'/product/netherlands-consumer-email-database/' => array(
			'Netherlands Mobile Number List {Y} – Mobile & Email Data',
			'Netherlands mobile number list with emails for SMS, calling and email campaigns in Amsterdam, Rotterdam and Utrecht. GDPR-aware use, free sample on request.',
		),
		'/product/japan-database/' => array(
			'Japan Email List {Y} – Japanese Email Address List',
			'Japan email list and Japanese email address list with business emails and mobile numbers in Tokyo, Osaka and Nagoya. Free sample, instant download.',
		),
		'/product/italy-business-directory/' => array(
			'Italy Business Email List {Y} – Italian Business Directory',
			'Italy business email list and Italian business directory: company emails, phones and fax numbers in Milan, Rome and Turin. Free sample first.',
		),
		'/product/philippines-companies-database/' => array(
			'Philippines Email Address List {Y} – Business Emails',
			'Philippines email address list of businesses with company emails and mobile numbers in Manila, Cebu and Davao. Instant download, free sample first.',
		),
		'/product/kuwait-consumer-email-database/' => array(
			'Kuwait Email List {Y} – Kuwait Email Database & Mobiles',
			'Kuwait email list and Kuwait email database with emails and mobile numbers for campaigns in Kuwait City, Hawalli and Salmiya. Free sample first.',
		),
		'/product/malaysia-company-database/' => array(
			'Malaysia Email Database for Sale {Y} – Business List',
			'Malaysia email database for sale: Malaysian business email list with company emails and phones in Kuala Lumpur, Penang and Johor. Free sample.',
		),
		'/product/usa-companies-trademark-database/' => array(
			'US Business Email Database {Y} – USA Company Emails',
			'US business email database with USA company emails, phones and mobile numbers across all 50 states. CAN-SPAM ready. Instant download, free sample.',
		),
		'/product/stock-investors-database/' => array(
			'Investors Database {Y} – Stock Investors & Stockbrokers',
			'Investors database with stock investors and stockbrokers emails in Excel for financial services outreach. One-time price, instant download, free sample.',
		),
		'/product/doctors-database/' => array(
			'Buy Doctors Email Database {Y} – Doctor Contacts List',
			'Buy a doctors email database: doctor and physician emails, clinic phones and specialties for healthcare marketing. Instant download, free sample.',
		),
		'/product/angola-companies-database/' => array(
			'Angola Company Database {Y} – Angola B2B Directory',
			'Angola company database and B2B directory with company emails and phones in Luanda, Benguela and Huambo. One-time price, free sample first.',
		),
		'/business-email-list-vs-consumer-email-list/' => array(
			'Business vs Consumer Email List: B2B vs B2C Lists',
			'Business vs consumer email lists explained: what a consumer list contains, B2C mailing list rules, and when to buy a B2B list instead.',
		),
		'/how-to-buy-b2b-email-list-safely/' => array(
			'B2B Email List Purchase: How to Buy Safely ({Y})',
			'B2B email list purchase checklist: how to buy a B2B email list safely, check samples, fields, sources and compliance before you pay.',
		),
		'/how-to-find-company-email-addresses/' => array(
			'How to Find Business Email Addresses: 7 Methods',
			'How to find business email addresses and a company\'s email address: 7 practical methods, from websites and patterns to ready-made lists.',
		),
		'/how-to-reach-ceos-by-email/' => array(
			'C-Level Executives Email List: How to Reach CEOs',
			'How to reach CEOs and C-level executives by email: building a C-level executives email list, writing the message and following the rules.',
		),
	);
}

function wwdh_priority_meta( $index ) {
	if ( is_admin() || ! ( is_singular() || is_front_page() ) ) {
		return null;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ); // phpcs:ignore
	$path = trailingslashit( strtolower( (string) $path ) );
	$map  = wwdh_priority_meta_map();
	if ( ! isset( $map[ $path ][ $index ] ) ) {
		return null;
	}
	return str_replace( '{Y}', WWDH_DATA_YEAR, $map[ $path ][ $index ] );
}

/*
 * Fallback SEO title & meta description for the ~970 non-priority products.
 * Only applies when the URL is NOT in wwdh_priority_meta_map() AND has no
 * manual Yoast title/description saved in wp-admin. Uses real product data
 * (name, type, ACF record count, live price) and promotes the free sample.
 */
function wwdh_product_fallback_meta( $index ) {
	if ( is_admin() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return null;
	}
	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return null;
	}
	$meta_key = ( 0 === $index ) ? '_yoast_wpseo_title' : '_yoast_wpseo_metadesc';
	if ( '' !== trim( (string) get_post_meta( $post_id, $meta_key, true ) ) ) {
		return null;
	}
	$product = function_exists( 'wc_get_product' ) ? wc_get_product( $post_id ) : null;
	if ( ! $product ) {
		return null;
	}
	$short = function_exists( 'wwdh_faq_short_name' ) ? wwdh_faq_short_name( $product ) : wp_strip_all_tags( $product->get_name() );
	$lower = strtolower( $short );

	if ( 0 === $index ) {
		if ( false !== strpos( $lower, 'consumer' ) ) {
			$suffix = 'Consumer Email List';
		} elseif ( false !== strpos( $lower, 'mobile' ) || false !== strpos( $lower, 'phone' ) || false !== strpos( $lower, 'whatsapp' ) ) {
			$suffix = 'Mobile Number List';
		} elseif ( false !== strpos( $lower, 'whois' ) ) {
			$suffix = 'Domain Whois List';
		} else {
			$suffix = 'Business Email & Contact List';
		}
		return $short . ' ' . WWDH_DATA_YEAR . ' – ' . $suffix;
	}

	$records = function_exists( 'get_field' ) ? trim( wp_strip_all_tags( (string) get_field( 'product_record', $post_id ) ) ) : '';
	$price   = (float) $product->get_price();
	$desc    = $short . ' (' . WWDH_DATA_YEAR . ')';
	if ( '' !== $records ) {
		$desc .= ' – ' . $records;
	}
	$desc .= '. Instant download after one-time payment';
	if ( $price > 0 && function_exists( 'get_woocommerce_currency_symbol' ) ) {
		$sym   = html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' );
		$desc .= ' (' . $sym . number_format( $price, 0 ) . ')';
	}
	$desc .= '. Request a free sample before you buy.';
	return $desc;
}

foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ) as $wwdh_hook ) {
	add_filter( $wwdh_hook, function ( $value ) {
		$v = wwdh_priority_meta( 0 );
		if ( null !== $v ) {
			return $v;
		}
		$fb = wwdh_product_fallback_meta( 0 );
		return null === $fb ? $value : $fb;
	}, 20 );
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $wwdh_hook ) {
	add_filter( $wwdh_hook, function ( $value ) {
		$v = wwdh_priority_meta( 1 );
		if ( null !== $v ) {
			return $v;
		}
		$fb = wwdh_product_fallback_meta( 1 );
		return null === $fb ? $value : $fb;
	}, 20 );
}
unset( $wwdh_hook );

/* Product structured data: add brand (WooCommerce core outputs the rest). */
add_filter( 'woocommerce_structured_data_product', function ( $markup ) {
	if ( is_array( $markup ) && empty( $markup['brand'] ) ) {
		$markup['brand'] = array(
			'@type' => 'Brand',
			'name'  => 'WorldWide DataHub',
		);
	}
	return $markup;
} );

/* Related / upsell products: never show redirected or internal products (they 301 or are hidden). */
add_filter( 'woocommerce_related_products', function ( $ids ) {
	return array_values( array_diff( array_map( 'intval', (array) $ids ), wwdh_redirected_post_ids() ) );
}, 20 );
add_filter( 'woocommerce_product_get_upsell_ids', function ( $ids ) {
	return array_values( array_diff( array_map( 'intval', (array) $ids ), wwdh_redirected_post_ids() ) );
}, 20 );
