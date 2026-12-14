<?php
/**
 * WWDH answer-engine (AEO) and generative-search (GEO) helpers:
 * - direct-answer block, key-facts table and Service schema on data landing pages
 * - FAQPage schema and a visible "last updated" line on blog posts
 * - sitewide footer links to every list page (crawl discovery)
 * - automatic IndexNow ping whenever a post, page or product is published or updated
 *
 * Only facts already stated on the site are used (fields, free sample, one-time
 * payment, $109 to $249 country database prices). No record counts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* slug => array( article, term, audience, country for schema or '' ) */
function wwdh_list_pages() {
	return array(
		'usa-email-list'                 => array( 'A', 'USA business email list', 'companies and business contacts in the United States', 'United States' ),
		'uk-email-list'                  => array( 'A', 'UK business email list', 'companies and business contacts in the United Kingdom', 'United Kingdom' ),
		'canada-email-list'              => array( 'A', 'Canada business email list', 'companies and business contacts in Canada', 'Canada' ),
		'australia-email-list'           => array( 'An', 'Australia business email list', 'companies and business contacts in Australia', 'Australia' ),
		'uae-email-list'                 => array( 'A', 'UAE email list', 'companies and business contacts in the United Arab Emirates', 'United Arab Emirates' ),
		'dubai-companies-list'           => array( 'A', 'Dubai companies list', 'companies and business contacts in Dubai', 'United Arab Emirates' ),
		'saudi-arabia-email-list'        => array( 'A', 'Saudi Arabia email list', 'companies and business contacts in Saudi Arabia', 'Saudi Arabia' ),
		'singapore-email-list'           => array( 'A', 'Singapore email list', 'companies and business contacts in Singapore', 'Singapore' ),
		'thailand-email-list'            => array( 'A', 'Thailand email list', 'companies and business contacts in Thailand', 'Thailand' ),
		'germany-email-list'             => array( 'A', 'Germany business email list', 'companies and business contacts in Germany', 'Germany' ),
		'france-email-list'              => array( 'A', 'France email list', 'companies and business contacts in France', 'France' ),
		'spain-email-list'               => array( 'A', 'Spain email list', 'companies and business contacts in Spain', 'Spain' ),
		'brazil-email-list'              => array( 'A', 'Brazil email list', 'companies and business contacts in Brazil', 'Brazil' ),
		'netherlands-email-list'         => array( 'A', 'Netherlands email list', 'companies and business contacts in the Netherlands', 'Netherlands' ),
		'doctors-email-list'             => array( 'A', 'doctors email list', 'doctors, clinics and medical practices', '' ),
		'restaurant-email-list'          => array( 'A', 'restaurant email list', 'restaurants, cafes and food service businesses', '' ),
		'construction-email-list'        => array( 'A', 'construction email list', 'construction companies, contractors and building suppliers', '' ),
		'real-estate-email-list'         => array( 'A', 'real estate email list', 'real estate agencies, brokers and property developers', '' ),
		'it-companies-email-list'        => array( 'An', 'IT companies email list', 'IT, software and technology companies', '' ),
		'manufacturing-email-list'       => array( 'A', 'manufacturing email list', 'manufacturers and industrial companies', '' ),
		'ceo-email-list'                 => array( 'A', 'CEO email list', 'chief executives, founders and business owners', '' ),
		'cfo-email-list'                 => array( 'A', 'CFO email list', 'chief financial officers and finance directors', '' ),
		'cto-email-list'                 => array( 'A', 'CTO email list', 'chief technology officers and IT directors', '' ),
		'hr-email-list'                  => array( 'An', 'HR email list', 'HR managers and people directors', '' ),
		'marketing-directors-email-list' => array( 'A', 'marketing directors email list', 'marketing directors and heads of marketing', '' ),
		'buy-email-list'                 => array( 'A', 'B2B email list', 'companies and business contacts, organized by country, industry or job title', '' ),
	);
}

function wwdh_list_answer( $row ) {
	return $row[0] . ' ' . $row[1] . ' is a database of ' . $row[2] . '. WorldWide DataHub supplies it as a one-time purchase with no subscription. '
		. 'Records can include contact name, job title, company name, business email, phone or mobile number, industry, city and website. '
		. 'You can target by industry, city and job title, and request a free sample before you pay.';
}

/* Direct-answer block + key facts, placed right after the hero section. */
function wwdh_landing_answer_block( $post ) {
	$pages = wwdh_list_pages();
	if ( ! $post || ! isset( $pages[ $post->post_name ] ) ) {
		return '';
	}
	$row   = $pages[ $post->post_name ];
	$term  = $row[1];
	$facts = array(
		'What it is'      => 'A database of ' . $row[2],
		'Data fields'     => 'Contact name, job title, company name, business email, phone or mobile, industry, city, website',
		'Targeting'       => 'Industry, city or region, job title',
		'Payment'         => 'One-time payment, no subscription',
		'Price'           => 'Ready-made country databases from $109 to $249. Custom lists by quote',
		'Free sample'     => 'Yes, before you buy',
		'Response time'   => 'Within one business day',
		'Page updated'    => get_the_modified_date( 'F Y', $post ),
	);
	$o  = '<section class="lp-section lp-answer-sec"><div class="lp-container"><div class="lp-answer">';
	$o .= '<div class="lp-answer-text"><span class="lp-eyebrow">Quick answer</span>';
	$o .= '<h2>What is ' . esc_html( strtolower( $row[0] ) . ' ' . $term ) . '?</h2>';
	$o .= '<p>' . esc_html( wwdh_list_answer( $row ) ) . '</p>';
	$o .= '<p class="lp-answer-meta">Reviewed by the WorldWide DataHub data team. Last updated ' . esc_html( get_the_modified_date( 'F j, Y', $post ) ) . '.</p></div>';
	$o .= '<div class="lp-answer-facts"><table class="lp-facts"><caption>Key facts</caption><tbody>';
	foreach ( $facts as $k => $v ) {
		$o .= '<tr><th scope="row">' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
	}
	$o .= '</tbody></table></div></div></div></section>';
	return $o;
}

/* Service schema for list pages. */
function wwdh_landing_service_schema( $post ) {
	$pages = wwdh_list_pages();
	if ( ! $post || ! isset( $pages[ $post->post_name ] ) ) {
		return '';
	}
	$row  = $pages[ $post->post_name ];
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Service',
		'name'        => get_the_title( $post ),
		'serviceType' => 'Business contact database',
		'description' => wwdh_list_answer( $row ),
		'url'         => get_permalink( $post ),
		'provider'    => array(
			'@type' => 'Organization',
			'name'  => 'WorldWide DataHub',
			'url'   => home_url( '/' ),
		),
		'offers'      => array(
			'@type'         => 'AggregateOffer',
			'priceCurrency' => 'USD',
			'lowPrice'      => '109',
			'highPrice'     => '249',
		),
	);
	if ( $row[3] ) {
		$data['areaServed'] = array( '@type' => 'Country', 'name' => $row[3] );
	}
	return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}

/*
 * Dynamic "Ready-Made [Country] Databases in Our Store" block on country hubs
 * (SEO plan section 7 & Weeks 7-8: every hub links to every live product for
 * its country, skipping 301-redirected duplicates). Cached 12 hours.
 */
function wwdh_hub_country_prefixes( $slug ) {
	$map = array(
		'usa-email-list'          => array( 'United States', 'USA' ),
		'uk-email-list'           => array( 'United Kingdom', 'UK' ),
		'canada-email-list'       => array( 'Canada' ),
		'australia-email-list'    => array( 'Australia' ),
		'uae-email-list'          => array( 'United Arab', 'UAE', 'Dubai' ),
		'dubai-companies-list'    => array( 'Dubai', 'United Arab', 'UAE' ),
		'saudi-arabia-email-list' => array( 'Saudi Arabia' ),
		'singapore-email-list'    => array( 'Singapore' ),
		'thailand-email-list'     => array( 'Thailand' ),
		'germany-email-list'      => array( 'Germany' ),
		'france-email-list'       => array( 'France' ),
		'spain-email-list'        => array( 'Spain' ),
		'brazil-email-list'       => array( 'Brazil' ),
		'netherlands-email-list'  => array( 'Netherlands' ),
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : array();
}

function wwdh_landing_country_products( $post ) {
	if ( ! $post || empty( $post->post_name ) ) {
		return '';
	}
	$prefixes = wwdh_hub_country_prefixes( $post->post_name );
	if ( empty( $prefixes ) ) {
		return '';
	}
	global $wpdb;
	$ver = defined( 'WWDH_CACHE_VER' ) ? WWDH_CACHE_VER : '1';
	$key = 'wwdh_hub_prods_' . md5( $post->post_name . $ver );
	$ids = get_transient( $key );
	if ( ! is_array( $ids ) ) {
		$where  = array();
		$params = array();
		foreach ( $prefixes as $pref ) {
			$where[]  = 'post_title LIKE %s';
			$params[] = $wpdb->esc_like( $pref ) . ' %';
		}
		$sql = $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' AND (" . implode( ' OR ', $where ) . ') ORDER BY menu_order ASC, post_title ASC LIMIT 24', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$params
		);
		$ids = array_map( 'intval', (array) $wpdb->get_col( $sql ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	}
	$skip  = function_exists( 'wwdh_redirect_map' ) ? array_keys( wwdh_redirect_map() ) : array();
	$cards = array();
	$sym   = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$';
	foreach ( $ids as $id ) {
		$url  = get_permalink( $id );
		$path = trailingslashit( strtolower( (string) wp_parse_url( $url, PHP_URL_PATH ) ) );
		if ( in_array( $path, $skip, true ) ) {
			continue;
		}
		$p       = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
		$price   = ( $p && (float) $p->get_price() > 0 ) ? $sym . number_format( (float) $p->get_price(), 2 ) : '';
		$records = function_exists( 'get_field' ) ? trim( wp_strip_all_tags( (string) get_field( 'product_record', $id ) ) ) : '';
		$cards[] = array(
			'url'     => $url,
			'title'   => wp_strip_all_tags( get_the_title( $id ) ),
			'price'   => $price,
			'records' => $records,
		);
	}
	if ( empty( $cards ) ) {
		return '';
	}
	$pages   = wwdh_list_pages();
	$country = isset( $pages[ $post->post_name ][3] ) && '' !== $pages[ $post->post_name ][3] ? $pages[ $post->post_name ][3] : $prefixes[0];

	$o  = '<section class="lp-section lp-section-alt wwdh-hub-prods"><div class="lp-container">';
	$o .= '<div class="lp-head"><span class="lp-eyebrow">Ready-made store databases</span><h2>All ' . esc_html( $country ) . ' Databases Available for Instant Download</h2>';
	$o .= '<p>Browse ready-made business (B2B), consumer (B2C) and mobile databases for ' . esc_html( $country ) . '. Open any database below to view fields, request a free sample, or buy with one-time card checkout.</p></div>';
	$o .= '<div class="lp-cards">';
	foreach ( $cards as $c ) {
		$lower = strtolower( $c['title'] );
		$badge = ( false !== strpos( $lower, 'consumer' ) ) ? 'Consumer (B2C)' : ( ( false !== strpos( $lower, 'mobile' ) || false !== strpos( $lower, 'phone' ) ) ? 'Mobile / Phone' : ( ( false !== strpos( $lower, 'whois' ) ) ? 'Whois Domains' : 'Business (B2B)' ) );
		$o .= '<div class="lp-card">';
		$o .= '<span class="lp-eyebrow" style="margin-bottom:6px">' . esc_html( $badge ) . '</span>';
		$o .= '<h3><a href="' . esc_url( $c['url'] ) . '" style="color:inherit;text-decoration:none">' . esc_html( $c['title'] ) . '</a></h3>';
		if ( '' !== $c['records'] ) {
			$o .= '<p><strong>Records:</strong> ' . esc_html( $c['records'] ) . '</p>';
		}
		if ( '' !== $c['price'] ) {
			$o .= '<p><strong>One-time price:</strong> ' . esc_html( $c['price'] ) . '</p>';
		}
		$o .= '<p style="margin-top:12px"><a class="lp-btn lp-btn-outline" style="padding:9px 16px;font-size:.9rem" href="' . esc_url( $c['url'] ) . '">View Database &rarr;</a></p>';
		$o .= '</div>';
	}
	$o .= '</div>';
	$notes = array(
		'australia-email-list'    => 'Coverage includes Sydney, Melbourne, Brisbane, Perth, Adelaide and Canberra. Australian commercial email and SMS outreach is governed by the <strong>Australian Spam Act 2003</strong> (consent, accurate sender identity and a functional unsubscribe facility). Compare both <a href="' . esc_url( home_url( '/product-category/global-business-data/oceania-business-data/' ) ) . '">Oceania Business Data</a> and <a href="' . esc_url( home_url( '/product-category/global-consumer-data/oceania-consumer-data/' ) ) . '">Oceania Consumer Data</a>.',
		'canada-email-list'       => 'Coverage includes Toronto, Vancouver, Montreal, Calgary, Ottawa and Edmonton. Commercial email campaigns in Canada must comply with <strong>CASL (Canada&rsquo;s Anti-Spam Legislation)</strong>, including valid B2B/consent basis, sender identification and prompt opt-out handling.',
		'singapore-email-list'    => 'Covers Singapore commercial districts, regional headquarters and SMEs. Observe Singapore&rsquo;s <strong>PDPA</strong> and national <strong>Do Not Call (DNC)</strong> registry requirements for phone and SMS campaigns.',
		'france-email-list'       => 'Covers Paris, Lyon, Marseille, Toulouse, Lille and Bordeaux. B2B outreach in France follows <strong>EU GDPR</strong> and <strong>CNIL</strong> professional-relevance and opt-out rules.',
		'netherlands-email-list'  => 'Covers Amsterdam, Rotterdam, Utrecht, The Hague and Eindhoven. Observe <strong>EU GDPR</strong> and the Dutch Telecommunications Act for B2B and consumer campaigns.',
		'germany-email-list'      => 'Covers Berlin, Munich, Hamburg, Frankfurt, Stuttgart and Cologne. Commercial outreach in Germany is governed by <strong>EU GDPR</strong> and the German Unfair Competition Act (<strong>UWG</strong>).',
		'usa-email-list'          => 'Covers businesses across all 50 US states. Commercial email campaigns must comply with the <strong>US CAN-SPAM Act</strong> (truthful headers, physical postal address and working opt-out).',
		'uae-email-list'          => 'Covers Dubai, Abu Dhabi, Sharjah and the Northern Emirates. Follow UAE <strong>PDPL</strong> and TDRA telecom guidelines for email, phone and SMS outreach.',
		'saudi-arabia-email-list' => 'Covers Riyadh, Jeddah, Dammam, Khobar and Mecca. Follow Saudi Arabia&rsquo;s <strong>PDPL</strong> and CST telecom guidelines for B2B and mobile outreach.',
	);
	if ( isset( $notes[ $post->post_name ] ) ) {
		$o .= '<div class="lp-note" style="margin-top:26px"><h3>' . esc_html( $country ) . ' Regional Coverage &amp; Lawful Use</h3><p>' . wp_kses_post( $notes[ $post->post_name ] ) . ' Read our <a href="' . esc_url( home_url( '/b2b-data-compliance/' ) ) . '">B2B Data Compliance Guide</a>.</p></div>';
	}
	$o .= '</div></section>';
	return $o;
}

/* BreadcrumbList JSON-LD schema for data landing pages. */
function wwdh_landing_breadcrumb_schema( $post ) {
	$pages = wwdh_list_pages();
	if ( ! $post || ! isset( $pages[ $post->post_name ] ) ) {
		return '';
	}
	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Home',
				'item'     => home_url( '/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Business Email Data',
				'item'     => home_url( '/product-category/global-business-data/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => wp_strip_all_tags( get_the_title( $post ) ),
				'item'     => get_permalink( $post ),
			),
		),
	);
	return '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}

/* Blog posts: FAQPage schema from the "Frequently asked questions" section. */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$content = get_post_field( 'post_content', get_queried_object_id() );
	$pos     = stripos( $content, 'Frequently asked questions</h2>' );
	if ( false === $pos ) {
		return;
	}
	$tail = substr( $content, $pos + 31 );
	$next = stripos( $tail, '<h2' );
	if ( false !== $next ) {
		$tail = substr( $tail, 0, $next );
	}
	if ( ! preg_match_all( '#<h3[^>]*>(.*?)</h3>\s*<p[^>]*>(.*?)</p>#s', $tail, $m, PREG_SET_ORDER ) ) {
		return;
	}
	$faq = array();
	foreach ( $m as $r ) {
		$faq[] = array(
			'@type'          => 'Question',
			'name'           => trim( wp_strip_all_tags( $r[1] ) ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( wp_strip_all_tags( $r[2] ) ) ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
} );

/* Blog posts: visible freshness and authorship line. */
add_filter( 'the_content', function ( $content ) {
	if ( is_singular( 'post' ) && in_the_loop() && is_main_query() ) {
		$content = '<p class="wwdh-updated">By the WorldWide DataHub team. Last updated ' . esc_html( get_the_modified_date( 'F j, Y' ) ) . '.</p>' . $content;
	}
	return $content;
}, 5 );

/* Footer: links to every list page so crawlers reach them from any URL. */
function wwdh_footer_hubs() {
	$o = '<div class="wwdh-hubs"><div class="container"><p class="footer-title">Popular email lists</p><ul>';
	foreach ( wwdh_list_pages() as $slug => $row ) {
		$o .= '<li><a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( ucfirst( $row[1] ) ) . '</a></li>';
	}
	$o .= '<li><a href="' . esc_url( home_url( '/consumer-email-list/' ) ) . '">Consumer email list</a></li>';
	$o .= '<li><a href="' . esc_url( home_url( '/b2b-data-compliance/' ) ) . '">B2B data compliance guide</a></li>';
	$o .= '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">Guides</a></li>';
	return $o . '</ul></div></div>';
}

add_action( 'wp_head', function () {
	echo '<style>.wwdh-hubs{background:#0b1437;padding:6px 0 26px}.wwdh-hubs ul{list-style:none;margin:8px 0 0;padding:0;display:flex;flex-wrap:wrap;gap:6px 18px}.wwdh-hubs a{color:#c7cfe6;font-size:14px;text-decoration:none}.wwdh-hubs a:hover{color:#fff;text-decoration:underline}.wwdh-updated{font-size:14px;color:#5b6573;margin:0 0 18px}</style>' . "\n";
} );

/*
 * IndexNow: tell Bing and other IndexNow engines about every published or
 * updated post, page and product, at most once per URL every 10 minutes.
 */
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( 'publish' !== $new || ! in_array( $post->post_type, array( 'post', 'page', 'product' ), true ) ) {
		return;
	}
	if ( get_transient( 'wwdh_inow_' . $post->ID ) ) {
		return;
	}
	set_transient( 'wwdh_inow_' . $post->ID, 1, 10 * MINUTE_IN_SECONDS );
	$key  = '9c340550dc224f03b33dad0bd9da36dd';
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$urls = array( get_permalink( $post ) );
	if ( 'post' === $post->post_type ) {
		$urls[] = home_url( '/blog/' );
	}
	$res  = wp_remote_post( 'https://api.indexnow.org/indexnow', array(
		'timeout' => 6,
		'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
		'body'    => wp_json_encode( array( 'host' => $host, 'key' => $key, 'keyLocation' => home_url( '/' . $key . '.txt' ), 'urlList' => $urls ) ),
	) );
	update_option( 'wwdh_indexnow_last', array(
		'time' => gmdate( 'c' ),
		'url'  => $urls[0],
		'code' => is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res ),
	), false );
}, 10, 3 );

/* Admin-only status check for the IndexNow ping. */
add_action( 'rest_api_init', function () {
	register_rest_route( 'wwdh/v1', '/indexnow-status', array(
		'methods'             => 'GET',
		'permission_callback' => function () {
			return current_user_can( 'manage_options' );
		},
		'callback'            => function () {
			return get_option( 'wwdh_indexnow_last', array() );
		},
	) );
} );

/*
 * WhatsApp button next to "Add to cart" on product pages. Opens a chat with the
 * site's WhatsApp number (top bar setting) and a prefilled message naming the product.
 */
function wwdh_whatsapp_button( $product ) {
	$number = '919051158007';
	if ( function_exists( 'get_field' ) ) {
		$bar = get_field( 'top_bar', 'option' );
		if ( is_array( $bar ) && ! empty( $bar['whatsapp_phone'] ) ) {
			$digits = preg_replace( '/\D+/', '', $bar['whatsapp_phone'] );
			if ( strlen( $digits ) >= 10 ) {
				$number = $digits;
			}
		}
	}
	$text = 'Hi, I am interested in "' . wp_strip_all_tags( html_entity_decode( $product->get_name(), ENT_QUOTES, 'UTF-8' ) ) . '". Can you share more details? ' . get_permalink( $product->get_id() );
	$url  = 'https://wa.me/' . $number . '?text=' . rawurlencode( $text );
	return '<div class="wa_ask"><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener nofollow"><i class="fa fa-whatsapp" aria-hidden="true"></i> Ask on WhatsApp</a></div>';
}

add_action( 'wp_head', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<style>.wa_ask{display:inline-block;padding-left:10px;vertical-align:top}.wa_ask a{display:block;font-size:16px;border-radius:40px;text-decoration:none;background:#25d366;color:#fff!important;padding:8px 20px;font-weight:600}.wa_ask a:hover{background:#1da851;text-decoration:none}.wa_ask .fa{font-size:18px;margin-right:4px}@media(max-width:600px){.req_sample,.wa_ask{padding-left:0;margin-top:10px;display:block}.req_sample a,.wa_ask a{text-align:center}}</style>' . "\n";
	}
} );

/* Always use HTTPS after the first secure visit (HSTS, this host only). */
add_action( 'send_headers', function () {
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
} );

/*
 * Sample-request popup (Popup Maker):
 * - if a visitor closes the automatic popup twice without sending the form,
 *   it does not open automatically again (for 30 days); after a sent form it
 *   never auto-opens again. Clicking a "sample" button still opens it.
 * - on phones the popup is kept inside the screen.
 */
add_action( 'wp_head', function () {
	echo '<style>@media(max-width:600px){.pum-container.popmake{left:3vw!important;right:3vw!important;width:auto!important;max-width:none!important;min-width:0!important;margin:0!important;box-sizing:border-box!important;max-height:88vh;overflow-y:auto}.pum-container.popmake .pum-title{font-size:22px!important;line-height:1.25!important;padding-right:26px}.pum-container.popmake .pum-close{right:4px!important;top:4px!important}}</style>' . "\n";
} );

add_action( 'wp_footer', function () {
	?>
<script>
(function ($) {
	if (!$) { return; }
	var K = 'wwdh_pop', TTL = 30 * 24 * 3600 * 1000, lastClick = 0;
	function read() {
		try {
			var d = JSON.parse(localStorage.getItem(K) || '{}');
			if (!d.t || Date.now() - d.t > TTL) { d = { c: 0, done: d.done ? 1 : 0, t: Date.now() }; }
			return d;
		} catch (e) { return { c: 0, done: 0, t: Date.now() }; }
	}
	function write(d) { try { localStorage.setItem(K, JSON.stringify(d)); } catch (e) {} }
	document.addEventListener('click', function () { lastClick = Date.now(); }, true);
	$(document).on('pumBeforeOpen', '.pum', function () {
		var auto = Date.now() - lastClick > 1500, d = read();
		if (auto && (d.done || d.c >= 2)) { $(this).addClass('preventOpen'); return; }
		$(this).data('wwdhAuto', auto);
	}).on('pumAfterClose', '.pum', function () {
		var d = read();
		if ($(this).find('.wpforms-confirmation-container, .wpforms-confirmation-container-full').length) { d.done = 1; }
		else if ($(this).data('wwdhAuto')) { d.c = (d.c || 0) + 1; }
		write(d);
	});
	$(document).on('wpformsAjaxSubmitSuccess', '.pum form', function () { var d = read(); d.done = 1; write(d); });
})(window.jQuery);
</script>
	<?php
}, 99 );

/*
 * Phones: keep every page exactly as wide as the screen. A stray "img{max-width:140%}"
 * rule and a few negative-margin rows made the homepage and product pages wider
 * than the viewport, which pushed the popup and content off the screen edge.
 */
add_action( 'wp_head', function () {
	echo '<style>@media(max-width:767px){html,body{max-width:100%;overflow-x:hidden;overflow-x:clip}img{max-width:100%!important;height:auto}.product-detail-features.row,.single-product .row{margin-left:0;margin-right:0}.single-product-updated-2020{right:0!important;max-width:40%}}</style>' . "\n";
}, 99 );
