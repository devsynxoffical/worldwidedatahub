<?php
/**
 * Shared product template upgrade for all ~970+ products (SEO plan section 5).
 *
 * Adds a structured "Database overview & key facts" block on single product
 * pages built strictly from real product data: product title, country,
 * category/data type, live ACF record count (when present), live WooCommerce
 * price, included fields, instant email delivery, a B2B/B2C compliance note,
 * and a clear free-sample CTA.
 *
 * Using real per-product data improves content depth and conversions across
 * the whole catalogue without creating thin doorway text.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_product_data_type( $product ) {
	$name = strtolower( wp_strip_all_tags( (string) $product->get_name() ) );
	$id   = $product->get_id();
	if ( false !== strpos( $name, 'consumer' ) || has_term( 'global-consumer-data', 'product_cat', $id ) ) {
		return 'Consumer email database (B2C)';
	}
	if ( false !== strpos( $name, 'mobile' ) || false !== strpos( $name, 'phone' ) || false !== strpos( $name, 'whatsapp' ) ) {
		return 'Mobile & phone number database';
	}
	if ( false !== strpos( $name, 'whois' ) || has_term( 'whois-database', 'product_cat', $id ) ) {
		return 'Domain Whois database';
	}
	if ( has_term( 'special-database', 'product_cat', $id ) ) {
		return 'Industry & niche contact database';
	}
	return 'Business email & company database (B2B)';
}

function wwdh_product_is_consumer( $product ) {
	$name = strtolower( wp_strip_all_tags( (string) $product->get_name() ) );
	return ( false !== strpos( $name, 'consumer' ) ) || has_term( 'global-consumer-data', 'product_cat', $product->get_id() );
}

add_action( 'woocommerce_after_single_product_summary', function () {
	global $product;
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$short    = function_exists( 'wwdh_faq_short_name' ) ? wwdh_faq_short_name( $product ) : wp_strip_all_tags( $product->get_name() );
	$country  = function_exists( 'wwdh_product_country' ) ? wwdh_product_country( $product->get_name() ) : '';
	$type     = wwdh_product_data_type( $product );
	$records  = function_exists( 'get_field' ) ? trim( wp_strip_all_tags( (string) get_field( 'product_record', $product->get_id() ) ) ) : '';
	$fields   = function_exists( 'wwdh_data_fields' ) ? implode( ', ', wwdh_data_fields() ) : 'Business Name, Email ID, Phone No., Address';
	$price    = (float) $product->get_price();
	$currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD';
	$symbol   = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$';
	$sample   = esc_url( site_url( 'contact-us' ) );

	$facts = array();
	$facts['Database'] = $short;
	$facts['Data type'] = $type;
	if ( '' !== $country ) {
		$facts['Coverage'] = preg_match( '/^united arab/i', $country ) ? 'United Arab Emirates (UAE)' : $country;
	}
	if ( '' !== $records ) {
		$facts['Listed records'] = $records;
	}
	if ( $price > 0 ) {
		$facts['Price'] = $symbol . number_format( $price, 2 ) . ' ' . $currency . ' (one-time purchase, no subscription)';
	}
	$facts['Included fields'] = $fields;
	$facts['Delivery']        = 'Instant download link sent by email after payment';
	$facts['Free sample']     = 'Available on request before purchase';

	$summary = 'The ' . $short . ' is a ready-to-download ' . strtolower( $type );
	if ( '' !== $country ) {
		$summary .= ' focused on ' . ( preg_match( '/^united arab/i', $country ) ? 'the United Arab Emirates' : $country );
	}
	$summary .= '. ';
	if ( '' !== $records ) {
		$summary .= 'The listed volume is ' . $records . '. ';
	}
	$summary .= 'Every purchase is a one-time payment with instant email delivery, and you can request a free sample first to inspect the format and fields.';

	if ( wwdh_product_is_consumer( $product ) ) {
		$compliance = 'Lawful use: Consumer marketing rules are stricter than B2B. In the EU and UK (GDPR/PECR) you generally need prior consent before emailing individuals; in the US (CAN-SPAM) always include sender identification and a working opt-out.';
	} else {
		$compliance = 'Lawful use: Intended for compliant business outreach. Follow applicable rules where you send campaigns (GDPR/PECR in the EU and UK, CAN-SPAM in the US, and local telecom/DND rules for phone and SMS) and honour opt-outs promptly.';
	}

	echo '<section class="wwdh-facts-sec" aria-labelledby="wwdh-facts-title">';
	echo '<h2 id="wwdh-facts-title">' . esc_html( $short ) . ' &mdash; Key Facts</h2>';
	echo '<p class="wwdh-facts-intro">' . esc_html( $summary ) . '</p>';
	echo '<table class="wwdh-facts-tbl"><tbody>';
	foreach ( $facts as $label => $val ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( $val ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<div class="wwdh-facts-cta">';
	echo '<a class="wwdh-facts-btn sample_request" href="' . $sample . '">Request a Free Sample</a>';
	echo '<span class="wwdh-facts-note">' . esc_html( $compliance ) . '</span>';
	echo '</div></section>';
}, 11 );

add_action( 'wp_head', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	echo '<style>'
		. '.wwdh-facts-sec{max-width:900px;margin:28px auto 16px;padding:22px 20px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px}'
		. '.wwdh-facts-sec h2{font-size:22px;margin:0 0 10px;color:#0b1a3a}'
		. '.wwdh-facts-intro{margin:0 0 16px;color:#374151;line-height:1.65;font-size:15px}'
		. '.wwdh-facts-tbl{width:100%;border-collapse:collapse;background:#fff;border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;margin:0 0 16px}'
		. '.wwdh-facts-tbl th,.wwdh-facts-tbl td{padding:10px 14px;border-bottom:1px solid #eef0f3;text-align:left;font-size:14px;vertical-align:top}'
		. '.wwdh-facts-tbl tr:last-child th,.wwdh-facts-tbl tr:last-child td{border-bottom:0}'
		. '.wwdh-facts-tbl th{width:30%;color:#0b1a3a;font-weight:600;background:#f9fafb}'
		. '.wwdh-facts-tbl td{color:#374151}'
		. '.wwdh-facts-cta{display:flex;flex-wrap:wrap;align-items:center;gap:14px}'
		. '.wwdh-facts-btn{display:inline-block;background:#fc6543;color:#fff!important;padding:10px 20px;border-radius:40px;font-weight:600;font-size:15px;text-decoration:none!important}'
		. '.wwdh-facts-btn:hover{background:#e55230}'
		. '.wwdh-facts-note{flex:1 1 280px;font-size:12.5px;color:#5b6573;line-height:1.5}'
		. '@media(max-width:600px){.wwdh-facts-tbl th{width:38%}}'
		. '</style>' . "\n";
}, 99 );
