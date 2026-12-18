<?php
/**
 * Product FAQ block + FAQPage structured data (SEO plan, Month 1).
 *
 * Shown under the product description on the priority product pages only
 * (wwdh_faq_product_paths), so the same text is not repeated on ~1,000
 * products. Every answer uses facts the site already states or real product
 * data: the field list, the free sample, instant download by email, and the
 * live WooCommerce price. No record counts, accuracy figures or update dates
 * are claimed here until the owner confirms them.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Priority product pages (keep in sync with docs/keyword-map.csv tier 1). */
function wwdh_faq_product_paths() {
	return array(
		'/product/russia-companies-database/',
		'/product/russia-business-email-database/',
		'/product/iraq-companies-database/',
		'/product/afghanistan-companies-database/',
		'/product/qatar-mobile-numbers-database/',
		'/product/saudi-arabia-companies-database/',
		'/product/germany-company-database/',
		'/product/netherlands-companies-database/',
		'/product/france-companies-database/',
		'/product/yemen-company-database/',
		'/product/pakistan-companies-database/',
		'/product/forex-trading-database/',
		'/product/mortgage-brokers-database/',
		'/product/united-arab-consumer-email-database/',
		'/product/united-states-consumer-email-database/',
		'/product/united-kingdom-company-database-2/',
		'/product/canada-companies-database/',
		'/product/australia-consumer-email-database/',
		'/product/singapore-company-database/',
		'/product/belgium-consumer-email-database/',
		'/product/brazil-database/',
		'/product/brazil-trademark-database/',
		'/product/argentina-business-email-database/',
		'/product/south-korea-business-email-database/',
		'/product/sweden-business-email-database/',
		'/product/mexico-email-database/',
		'/product/malaysia-consumer-email-database/',
		'/product/sri-lanka-mobile-number-database/',
		'/product/switzerland-companies-database/',
		'/product/new-zealand-companies-database/',
		'/product/china-companies-database-2/',
		'/product/malaysia-business-directory/',
		'/product/hong-kong-companies-database/',
		'/product/cellphone-users-database/',
		'/product/ireland-companies-database/',
		'/product/canada-consumer-email-database/',
		'/product/spain-company-database-2-2/',
		'/product/italy-email-list/',
		'/product/facebook-database/',
		'/product/singapore-consumer-email-database-singapore-email-list-database/',
		'/product/indonesia-companies-database/',
		'/product/thailand-consumer-email-database/',
		'/product/norway-companies-database/',
		'/product/austria-company-database-2/',
		'/product/loan-takers-database/',
		'/product/church-and-ministry-database/',
		'/product/poland-companies-database/',
		'/product/united-arab-companies-database/',
		// Phase 2 completion (15 Dec).
		'/product/united-states-companies-database/',
		'/product/monaco-companies-database/',
		'/product/hong-kong-consumer-email-database/',
		'/product/argentina-companies-database/',
		'/product/hospital-database/',
		'/product/albania-companies-database/',
		'/product/netherlands-consumer-email-database/',
		'/product/japan-database/',
		'/product/italy-business-directory/',
		'/product/philippines-companies-database/',
		'/product/kuwait-consumer-email-database/',
		'/product/malaysia-company-database/',
		'/product/usa-companies-trademark-database/',
		'/product/stock-investors-database/',
		'/product/doctors-database/',
		'/product/angola-companies-database/',
	);
}

function wwdh_faq_applies( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return false;
	}
	$path = trailingslashit( strtolower( (string) wp_parse_url( get_permalink( $product->get_id() ), PHP_URL_PATH ) ) );
	return in_array( $path, wwdh_faq_product_paths(), true );
}

/* "Bermuda Companies Database: Mobile Numbers & Email List" -> "Bermuda Companies Database" */
function wwdh_faq_short_name( $product ) {
	$name = wp_strip_all_tags( $product->get_name() );
	$name = trim( preg_replace( '/\s*[:\-–|(].*$/u', '', $name ) );
	return '' !== $name ? $name : wp_strip_all_tags( $product->get_name() );
}

/* Returns array of [question, answer_html]. */
function wwdh_faq_items( $product ) {
	$short  = wwdh_faq_short_name( $product );
	$fields = function_exists( 'wwdh_data_fields' ) ? wwdh_data_fields() : array( 'Business Name', 'Email ID', 'Phone No.' );
	$sample = esc_url( site_url( 'contact-us/' ) );

	$items   = array();
	$items[] = array(
		'What information is included in the ' . $short . '?',
		'Each record includes the following fields where available: ' . esc_html( implode( ', ', $fields ) ) . '.',
	);
	/* Record count: the same ACF value the theme already shows next to the product title. */
	$records = function_exists( 'get_field' ) ? trim( wp_strip_all_tags( (string) get_field( 'product_record', $product->get_id() ) ) ) : '';
	if ( '' !== $records ) {
		$items[] = array(
			'How many records are in the ' . $short . '?',
			'The record count listed for the ' . esc_html( $short ) . ' is: ' . esc_html( $records ) . '. Request a free sample to check the data before you buy.',
		);
	}
	$items[] = array(
		'Can I get a free sample of the ' . $short . ' before buying?',
		'Yes. Click <strong>Request sample</strong> on this page or use our <a href="' . $sample . '">contact form</a>, and we will send you sample records so you can check the data before you buy.',
	);
	$items[] = array(
		'How will I receive the ' . $short . ' after payment?',
		'Delivery is instant. After your payment is confirmed you receive a download link for the file by email.',
	);

	$price = (float) $product->get_price();
	if ( $price > 0 && function_exists( 'get_woocommerce_currency' ) ) {
		$items[] = array(
			'How much does the ' . $short . ' cost?',
			'The ' . esc_html( $short ) . ' costs ' . esc_html( html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) . number_format( $price, 2 ) ) . ' (' . esc_html( get_woocommerce_currency() ) . ') as a one-time purchase. Add it to your cart and pay securely by card at checkout.',
		);
	}

	$is_consumer = ( false !== stripos( $short, 'consumer' ) )
		|| has_term( 'global-consumer-data', 'product_cat', $product->get_id() );
	if ( $is_consumer ) {
		$items[] = array(
			'Can I use this consumer data for email marketing?',
			'Yes, provided you follow the consumer marketing rules in the country you target. Rules for emailing or messaging individuals are stricter than for businesses: in the EU and UK (GDPR and PECR) you generally need prior consent, and in the US (CAN-SPAM) you must identify yourself clearly and include a working opt-out in every message.',
		);
	} else {
		$items[] = array(
			'Can I use this data for email and SMS marketing?',
			'Yes, for lawful business-to-business marketing. You are responsible for following the rules that apply where you send messages, such as GDPR and PECR in Europe and the UK or CAN-SPAM in the US. Identify yourself clearly and include an easy opt-out in every message.',
		);
	}
	return $items;
}

add_action( 'woocommerce_after_single_product_summary', function () {
	global $product;
	if ( ! wwdh_faq_applies( $product ) ) {
		return;
	}
	$items = wwdh_faq_items( $product );

	echo '<section class="wwdh-faq" aria-labelledby="wwdh-faq-title"><h2 id="wwdh-faq-title">Frequently asked questions</h2>';
	foreach ( $items as $i => $qa ) {
		echo '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $qa[0] ) . '</summary><div class="wwdh-faq-a">' . wp_kses_post( $qa[1] ) . '</div></details>';
	}
	echo '</section>';

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(),
	);
	foreach ( $items as $qa ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $qa[1] ),
			),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}, 12 );

add_action( 'wp_head', function () {
	$is_whatsapp = is_singular() && '/whatsapp-mobile-number-database-free-download/' === trailingslashit( strtolower( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ) ) );
	if ( ! ( function_exists( 'is_product' ) && is_product() ) && ! $is_whatsapp ) {
		return;
	}
	echo '<style>.wwdh-faq{max-width:900px;margin:32px auto 24px;padding:0 15px}'
		. '.wwdh-faq h2{font-size:24px;margin:0 0 14px;color:#0b1a3a}'
		. '.wwdh-faq details{border:1px solid #e5e7eb;border-radius:8px;margin:0 0 10px;background:#fff}'
		. '.wwdh-faq summary{cursor:pointer;padding:14px 44px 14px 16px;font-weight:600;color:#0b1a3a;list-style:none;position:relative}'
		. '.wwdh-faq summary::-webkit-details-marker{display:none}'
		. '.wwdh-faq summary:after{content:"+";position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:20px;color:#fc6543}'
		. '.wwdh-faq details[open] summary:after{content:"\2212"}'
		. '.wwdh-faq-a{padding:0 16px 14px;color:#444;line-height:1.6}'
		. '.wwdh-faq-a a{color:#fc6543}</style>' . "\n";
}, 99 );

/*
 * Priority #20 page: /whatsapp-mobile-number-database-free-download/
 * (a WP page/post rather than a WooCommerce product). Adds a 5-question FAQ,
 * FAQPage JSON-LD schema, lawful-use notice and links to top mobile lists.
 */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$path = trailingslashit( strtolower( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ) ) );
	if ( '/whatsapp-mobile-number-database-free-download/' !== $path ) {
		return $content;
	}
	$sample = esc_url( home_url( '/contact-us/' ) );
	$qatar  = esc_url( home_url( '/product/qatar-mobile-numbers-database/' ) );
	$saudi  = esc_url( home_url( '/product/saudi-arabia-companies-database/' ) );
	$afgh   = esc_url( home_url( '/product/afghanistan-companies-database/' ) );

	$items = array(
		array(
			'Can I download a free sample of the WhatsApp mobile number database?',
			'Yes. Use our <a href="' . $sample . '">free sample request form</a> and tell us which country you need, and our team will email you sample records before you buy the full list.',
		),
		array(
			'Which countries are available for mobile number databases?',
			'We supply country-wise mobile and business phone databases across the Middle East, Asia, Europe, Africa and the Americas—including popular lists for <a href="' . $saudi . '">Saudi Arabia</a>, <a href="' . $qatar . '">Qatar</a> and <a href="' . $afgh . '">Afghanistan</a>.',
		),
		array(
			'What format is the WhatsApp mobile number list delivered in?',
			'Files are delivered in spreadsheet format (Excel / CSV) so you can filter by country or region and import them into your CRM or compliant messaging tool.',
		),
		array(
			'How fast do I receive the full database after ordering?',
			'Ready-made country databases are delivered instantly by email after one-time card payment; custom country or industry requests are quoted within one business day.',
		),
		array(
			'What legal and compliance rules apply to WhatsApp and SMS marketing?',
			'You are responsible for following WhatsApp&rsquo;s Business Messaging Policy and local telecom/privacy laws in every target country—including prior consent and opt-out rules under GDPR/PECR (EU and UK), TCPA (US) and local Do-Not-Call registries. Do not send unsolicited bulk messages to EU or UK consumers.',
		),
	);

	$html = '<section class="wwdh-faq" aria-labelledby="wwdh-wa-faq-title"><h2 id="wwdh-wa-faq-title">Frequently asked questions</h2>';
	foreach ( $items as $i => $qa ) {
		$html .= '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $qa[0] ) . '</summary><div class="wwdh-faq-a">' . wp_kses_post( $qa[1] ) . '</div></details>';
	}
	$html .= '</section>';

	$schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $items as $qa ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $qa[1] ) ),
		);
	}
	$html .= '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	return $content . $html;
}, 30 );
