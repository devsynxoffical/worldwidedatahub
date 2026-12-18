<?php
/**
 * Homepage and product category page SEO (SEO plan section 5, Day 3).
 *
 * - Homepage: title + meta description, and an FAQ section with FAQPage
 *   schema (rendered by wwdh_home_faq() from home-new-template.php).
 * - Main product categories and their regional sub-categories: title, meta
 *   description and a short intro above the product grid. The intro only
 *   shows when the category has no description of its own in wp-admin, so
 *   anything the owner writes there always wins.
 *
 * Copy states only what the site offers: country-wise business, consumer,
 * Whois and special databases; the field list; free sample; instant email
 * delivery. No record counts, accuracy or update-date claims.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Homepage ---------- */

function wwdh_home_meta() {
	return array(
		'B2B Email Lists, Mobile Number & Business Databases',
		'Country-wise B2B email lists, company databases, consumer email lists and mobile number databases. Instant download after payment. Request a free sample.',
	);
}

function wwdh_home_faq_items() {
	$fields = function_exists( 'wwdh_data_fields' ) ? implode( ', ', wwdh_data_fields() ) : 'business name, email and phone number';
	$sample = esc_url( site_url( 'contact-us/' ) );
	return array(
		array(
			'What is a B2B email list?',
			'A B2B email list is a database of business contacts, such as company names, business email addresses and phone numbers, that companies use for sales prospecting and marketing to other businesses.',
		),
		array(
			'Which countries do your databases cover?',
			'We offer country-wise business and company databases, consumer email lists and Whois data for countries across Europe, Asia, the Middle East, Africa, North and South America and Oceania. Browse the categories below or search for a country.',
		),
		array(
			'What information is included in a database?',
			'Records include the following fields where available: ' . esc_html( $fields ) . '. Each product page shows the record count for that database.',
		),
		array(
			'Can I get a free sample before buying?',
			'Yes. Click <strong>Request sample</strong> on any product page or use our <a href="' . $sample . '">contact form</a>, and we will send you sample records so you can check the data first.',
		),
		array(
			'How is the data delivered?',
			'Delivery is instant. After your card payment is confirmed you receive a download link for the file by email.',
		),
		array(
			'Can I use these lists for email marketing?',
			'Yes, for lawful marketing. You are responsible for following the rules where you send messages, such as GDPR and PECR in Europe and the UK or CAN-SPAM in the US: identify yourself and include an easy opt-out in every message.',
		),
	);
}

/* Called from home-new-template.php, right above wwdh_home_faq(). */
function wwdh_home_hubs_section() {
	$hubs = array(
		'/usa-email-list/'          => 'USA Business Email List',
		'/uk-email-list/'           => 'UK Business Email List',
		'/canada-email-list/'       => 'Canada Email List',
		'/australia-email-list/'    => 'Australia Email List',
		'/germany-email-list/'      => 'Germany Business Email List',
		'/france-email-list/'       => 'France Email List',
		'/netherlands-email-list/'  => 'Netherlands Email List',
		'/spain-email-list/'        => 'Spain Email List',
		'/uae-email-list/'          => 'UAE Email List',
		'/dubai-companies-list/'    => 'Dubai Companies List',
		'/saudi-arabia-email-list/' => 'Saudi Arabia Email List',
		'/singapore-email-list/'    => 'Singapore Email List',
		'/brazil-email-list/'       => 'Brazil Email List',
		'/thailand-email-list/'     => 'Thailand Email List',
	);
	$cats = array(
		'/product-category/global-business-data/'         => 'Business Email Databases',
		'/product-category/global-consumer-data/'         => 'Consumer Email Databases',
		'/product-category/special-database/'             => 'Industry & Special Databases',
		'/product-category/whois-database/'               => 'Whois Domain Databases',
		'/whatsapp-mobile-number-database-free-download/' => 'WhatsApp & Mobile Number Lists',
		'/buy-email-list/'                                => 'Buy Custom B2B Email Lists',
	);
	echo '<section class="wwdh-home-hubs"><div class="container">';
	echo '<h2 class="text-center">Browse B2B Email Lists &amp; Databases by Country</h2>';
	echo '<p class="wwdh-hubs-sub text-center">One-time purchase, instant email download, and a free sample before you buy.</p>';
	echo '<div class="wwdh-hubs-grid">';
	foreach ( $hubs as $path => $label ) {
		echo '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</div>';
	if ( function_exists( 'wwdh_home_top_databases' ) ) {
		wwdh_home_top_databases();
	}
	echo '<div class="wwdh-cats-row">';
	foreach ( $cats as $path => $label ) {
		echo '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . ' &rarr;</a>';
	}
	echo '</div></div></section>';
}

/* Called from home-new-template.php, just above the footer section. */
function wwdh_home_faq() {
	$items = wwdh_home_faq_items();
	echo '<section class="wwdh-home-faq bg-grey"><div class="container"><h2 class="text-center">Frequently asked questions</h2>';
	foreach ( $items as $i => $qa ) {
		echo '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $qa[0] ) . '</summary><div class="wwdh-faq-a">' . wp_kses_post( $qa[1] ) . '</div></details>';
	}
	echo '</div></section>';
	$schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $items as $qa ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $qa[1] ) ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}

/* ---------- Product categories ---------- */

/*
 * slug => [title, meta description, intro HTML]. Sub-categories of
 * global-business-data / global-consumer-data use the regional template below.
 */
function wwdh_category_copy() {
	$sample = esc_url( home_url( '/contact-us/' ) );
	$comp   = esc_url( home_url( '/b2b-data-compliance/' ) );
	return array(
		'global-business-data'    => array(
			'Business Email Database by Country – B2B Company Contact Lists',
			'B2B email database and company contact database by country: company names, business emails, phone numbers and addresses. Instant download. Request a free sample.',
			'<p>Find a ready-to-download business email list or company database for the exact country you sell to. WorldWide DataHub organises B2B contact databases by region and country so sales teams, exporters, agencies and SaaS companies can launch outreach without spending weeks building lists manually. Records include structured fields where available—such as Business Name, Contact First Name, Business Email ID, Phone Number, Street Address, State or Region, Fax and Website URL—in spreadsheet format compatible with Excel, Google Sheets and major CRMs.</p>'
			. '<p>Every database is a one-time purchase with no recurring subscription or seat limits, and your download link arrives by email immediately after card checkout. Before you buy, you can <a href="' . $sample . '">request a free sample</a> to verify the columns and formatting for your target market. Explore our most popular country hubs: <a href="' . esc_url( home_url( '/usa-email-list/' ) ) . '">USA</a>, <a href="' . esc_url( home_url( '/uk-email-list/' ) ) . '">UK</a>, <a href="' . esc_url( home_url( '/canada-email-list/' ) ) . '">Canada</a>, <a href="' . esc_url( home_url( '/australia-email-list/' ) ) . '">Australia</a>, <a href="' . esc_url( home_url( '/germany-email-list/' ) ) . '">Germany</a>, <a href="' . esc_url( home_url( '/france-email-list/' ) ) . '">France</a>, <a href="' . esc_url( home_url( '/netherlands-email-list/' ) ) . '">Netherlands</a>, <a href="' . esc_url( home_url( '/uae-email-list/' ) ) . '">UAE</a>, <a href="' . esc_url( home_url( '/saudi-arabia-email-list/' ) ) . '">Saudi Arabia</a> and <a href="' . esc_url( home_url( '/singapore-email-list/' ) ) . '">Singapore</a>.</p>',
		),
		'global-consumer-data'    => array(
			'Consumer Email Database by Country – B2C Email Lists',
			'Consumer email database by country for B2C marketing campaigns, organised across North America, Europe, Asia and the Middle East. Instant download. Request a free sample.',
			'<p>Browse country-wise consumer email lists organised across North America, Europe, Asia, the Middle East, Oceania, Africa and South America for B2C campaigns, retail promotions and market research. Open any country below to see its listed record volume and one-time price, or explore high-demand consumer databases such as our <a href="' . esc_url( home_url( '/product/united-states-consumer-email-database/' ) ) . '">USA Consumer Email Database</a>, <a href="' . esc_url( home_url( '/product/united-arab-consumer-email-database/' ) ) . '">UAE Consumer Email Database</a> and <a href="' . esc_url( home_url( '/product/australia-consumer-email-database/' ) ) . '">Australia Consumer Email Database</a>.</p>'
			. '<p>Files are delivered instantly by email after checkout in CRM-ready spreadsheet format, and you can <a href="' . $sample . '">request a free sample</a> before purchasing. <strong>Use consumer data lawfully:</strong> rules for marketing to private individuals are stricter than B2B. Under EU GDPR, UK GDPR and PECR you generally need prior opt-in consent before emailing consumers; under US CAN-SPAM you must include accurate sender details and an easy opt-out. Review local rules and our <a href="' . $comp . '">data compliance guide</a> before sending.</p>',
		),
		'special-database'        => array(
			'Special Databases: Industry & Niche Contact Lists',
			'Industry and niche contact databases such as forex traders, mortgage brokers, doctors and investors. Instant download. Request a free sample.',
			'<p>Special databases are targeted contact lists built around a specific profession, industry or buyer interest rather than a single country. They are designed for niche B2B and specialist outreach—including high-demand lists such as our <a href="' . esc_url( home_url( '/product/forex-trading-database/' ) ) . '">Forex Traders Email List</a> and <a href="' . esc_url( home_url( '/product/mortgage-brokers-database/' ) ) . '">Mortgage Brokers Email Database</a>, alongside dedicated industry hubs for <a href="' . esc_url( home_url( '/doctors-email-list/' ) ) . '">Doctors</a>, <a href="' . esc_url( home_url( '/real-estate-email-list/' ) ) . '">Real Estate</a>, <a href="' . esc_url( home_url( '/construction-email-list/' ) ) . '">Construction</a>, <a href="' . esc_url( home_url( '/it-companies-email-list/' ) ) . '">IT Companies</a> and <a href="' . esc_url( home_url( '/manufacturing-email-list/' ) ) . '">Manufacturing</a>.</p>'
			. '<p>Open any database below to view its listed record count, included fields and one-time price. Every list is delivered instantly by email after card checkout, with no recurring subscription, and you can <a href="' . $sample . '">request a free sample</a> first to inspect the spreadsheet structure before ordering.</p>',
		),
		'whois-database'          => array(
			'Whois Database by Country | Domain Registration Data',
			'Country-wise Whois databases of registered domains and their public registration details. Instant download after payment. Request a free sample.',
			'<p>Country-wise Whois databases compile registered domain names together with the publicly published registration details associated with them. Digital agencies, web-hosting providers, cybersecurity vendors, SEO teams and B2B researchers use Whois lists to identify active websites, track newly registered businesses and run market analysis across target countries.</p>'
			. '<p>Select a country below to view the listed record volume and one-time price, or browse our <a href="' . esc_url( home_url( '/product-category/global-business-data/' ) ) . '">Business Email Databases</a> if you need full company contact records instead of domain records. Every Whois database is delivered instantly by email after checkout, and you can <a href="' . $sample . '">request a free sample</a> first to check the columns. Always use Whois contact information in line with the privacy and electronic-communications laws of the recipient&rsquo;s country.</p>',
		),
		'mobile-number-databases' => array(
			'Mobile Number Database by Country – Phone Number Lists',
			'Mobile number database by country: business mobile and phone number lists for SMS, WhatsApp and telemarketing campaigns. Instant download. Request a free sample.',
			'<p>Browse country-wise mobile number databases and business phone lists built for B2B telemarketing, sales calling and compliant SMS outreach. Each database is organised by country so regional sales teams can filter contacts by location and import them straight into a dialer or CRM. Popular mobile and phone lists include <a href="' . esc_url( home_url( '/product/saudi-arabia-companies-database/' ) ) . '">Saudi Arabia</a>, <a href="' . esc_url( home_url( '/product/qatar-mobile-numbers-database/' ) ) . '">Qatar</a>, <a href="' . esc_url( home_url( '/product/afghanistan-companies-database/' ) ) . '">Afghanistan</a>, <a href="' . esc_url( home_url( '/product/pakistan-companies-database/' ) ) . '">Pakistan</a> and our <a href="' . esc_url( home_url( '/whatsapp-mobile-number-database-free-download/' ) ) . '">WhatsApp Mobile Number Database</a>.</p>'
			. '<p>All lists are one-time purchases with instant email delivery, and you can <a href="' . $sample . '">request a free sample</a> before buying. <strong>Use mobile numbers lawfully:</strong> follow SMS, WhatsApp and telemarketing regulations in every country you contact, including do-not-call registries (TPS/DND), sender identification and consent rules under GDPR, PECR, TCPA or local telecom laws.</p>',
		),
	);
}

function wwdh_regional_hub_links( $region ) {
	$r     = strtolower( (string) $region );
	$links = array();
	if ( false !== strpos( $r, 'oceania' ) ) {
		$links = array(
			'/australia-email-list/'                   => 'Australia Email List Hub',
			'/product/new-zealand-companies-database/' => 'New Zealand Companies Database',
		);
	} elseif ( false !== strpos( $r, 'north america' ) ) {
		$links = array(
			'/usa-email-list/'    => 'USA Business Email List',
			'/canada-email-list/' => 'Canada Email List',
			'/mexico-email-list/' => 'Mexico Email List',
		);
	} elseif ( false !== strpos( $r, 'europ' ) ) {
		$links = array(
			'/uk-email-list/'          => 'UK Business Email List',
			'/germany-email-list/'     => 'Germany Business Email List',
			'/france-email-list/'      => 'France Email List',
			'/netherlands-email-list/' => 'Netherlands Email List',
			'/spain-email-list/'       => 'Spain Email List',
		);
	} elseif ( false !== strpos( $r, 'asia' ) || false !== strpos( $r, 'middle east' ) ) {
		$links = array(
			'/singapore-email-list/'    => 'Singapore Email List',
			'/uae-email-list/'          => 'UAE Email List',
			'/saudi-arabia-email-list/' => 'Saudi Arabia Email List',
			'/hong-kong-email-list/'    => 'Hong Kong Email List',
			'/malaysia-email-list/'     => 'Malaysia Email List',
			'/thailand-email-list/'     => 'Thailand Email List',
		);
	} elseif ( false !== strpos( $r, 'south america' ) ) {
		$links = array(
			'/brazil-email-list/'                         => 'Brazil Email List',
			'/product/argentina-business-email-database/' => 'Argentina Business Email Database',
		);
	}
	if ( empty( $links ) ) {
		return '';
	}
	$parts = array();
	foreach ( $links as $path => $label ) {
		$parts[] = '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a>';
	}
	return '<p><strong>Featured ' . esc_html( $region ) . ' hubs:</strong> ' . implode( ' &middot; ', $parts ) . '.</p>';
}

function wwdh_regional_copy( $term ) {
	if ( ! $term || empty( $term->parent ) ) {
		return null;
	}
	$parent = get_term( (int) $term->parent, 'product_cat' );
	if ( ! $parent || is_wp_error( $parent ) ) {
		return null;
	}
	$region   = trim( preg_replace( '/\s*(Business|Consumer)\s*Data\s*$/i', '', $term->name ) );
	$hub_html = wwdh_regional_hub_links( $region );
	if ( 'global-business-data' === $parent->slug ) {
		return array(
			$region . ' Business Email Lists & Company Databases',
			$region . ' business email lists and company databases by country, with company names, emails and phone numbers. Instant download. Free sample.',
			'<p>Business email lists and company databases for countries in ' . esc_html( $region ) . '. Open a country to see the record count, fields and price, and request a free sample before you buy. Files are delivered instantly by email after payment.</p>'
			. $hub_html
			. '<p>Looking for another region? See all <a href="' . esc_url( get_term_link( $parent ) ) . '">business databases by country</a>.</p>',
		);
	}
	if ( 'global-consumer-data' === $parent->slug ) {
		return array(
			$region . ' Consumer Email Lists by Country',
			$region . ' consumer email lists by country for B2C campaigns. Instant download after payment. Request a free sample before you buy.',
			'<p>Consumer email lists for countries in ' . esc_html( $region ) . '. Open a country to see the record count and price, and request a free sample first. Follow the consumer marketing rules of each country you target.</p>'
			. $hub_html
			. '<p>See all <a href="' . esc_url( get_term_link( $parent ) ) . '">consumer email lists by country</a>.</p>',
		);
	}
	return null;
}

function wwdh_current_category_copy() {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return null;
	}
	$term = get_queried_object();
	if ( ! $term || empty( $term->slug ) ) {
		return null;
	}
	$copy = wwdh_category_copy();
	if ( function_exists( 'wwdh_w46_category_copy' ) ) {
		$copy = array_merge( $copy, wwdh_w46_category_copy() );
	}
	if ( isset( $copy[ $term->slug ] ) ) {
		return $copy[ $term->slug ];
	}
	if ( in_array( $term->slug, array( 'mobile-number-database', 'mobile-numbers-database', 'mobile-database', 'mobile-number-lists' ), true ) ) {
		return $copy['mobile-number-databases'];
	}
	return wwdh_regional_copy( $term );
}

/* Titles and descriptions (homepage + categories). Priority 20 = after Yoast defaults. */
foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ) as $wwdh_hook ) {
	add_filter( $wwdh_hook, function ( $value ) {
		if ( is_front_page() ) {
			return wwdh_home_meta()[0];
		}
		$c = wwdh_current_category_copy();
		return ( $c && ! is_paged() ) ? $c[0] : $value;
	}, 20 );
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $wwdh_hook ) {
	add_filter( $wwdh_hook, function ( $value ) {
		if ( is_front_page() ) {
			return wwdh_home_meta()[1];
		}
		$c = wwdh_current_category_copy();
		return ( $c && ! is_paged() ) ? $c[1] : $value;
	}, 20 );
}
unset( $wwdh_hook );

/* Intro above the product grid (page 1 only, and only if wp-admin has no description). */
add_action( 'woocommerce_archive_description', function () {
	if ( is_paged() ) {
		return;
	}
	$c = wwdh_current_category_copy();
	if ( ! $c ) {
		return;
	}
	$term = get_queried_object();
	if ( '' !== trim( wp_strip_all_tags( (string) term_description( $term->term_id, 'product_cat' ) ) ) ) {
		return;
	}
	echo '<div class="wwdh-cat-intro">' . wp_kses_post( $c[2] ) . '</div>';
}, 20 );

/* Category FAQs + FAQPage schema below the product grid (page 1 only, Month 2). */
function wwdh_category_faq_items( $term ) {
	if ( ! $term || empty( $term->slug ) ) {
		return array();
	}
	$fields = function_exists( 'wwdh_data_fields' ) ? implode( ', ', wwdh_data_fields() ) : 'Business Name, Email ID, Phone No., Address';
	$sample = esc_url( site_url( 'contact-us/' ) );
	$slug   = $term->slug;
	if ( in_array( $slug, array( 'mobile-number-database', 'mobile-numbers-database', 'mobile-database', 'mobile-number-lists' ), true ) ) {
		$slug = 'mobile-number-databases';
	}

	$map = array(
		'global-business-data' => array(
			array(
				'What is included in a country business email database?',
				'Each country database contains structured B2B company records with fields such as ' . esc_html( $fields ) . '. Open any country page to see its listed record count and one-time price.',
			),
			array(
				'Can I preview a free sample before buying a business email list?',
				'Yes. Click <strong>Request sample</strong> on any product page or use our <a href="' . $sample . '">contact form</a> to receive sample rows before ordering.',
			),
			array(
				'Are these business email lists a one-time purchase?',
				'Yes. Every database is sold as a one-time payment with instant email delivery and no recurring subscription.',
			),
			array(
				'Can I use B2B email databases under GDPR, PECR and CAN-SPAM?',
				'Yes, for lawful B2B outreach. Follow the rules in the country you contact: identify your business clearly, ensure relevance to the recipient&rsquo;s business role, and include an easy opt-out in every message.',
			),
		),
		'global-consumer-data' => array(
			array(
				'How are consumer email lists organised?',
				'Consumer email lists are grouped by region and country for B2C campaigns. Open any country page to see its listed volume, one-time price and sample option.',
			),
			array(
				'Can I request a free sample of a consumer email list?',
				'Yes. Click <strong>Request sample</strong> on any country consumer page or submit our <a href="' . $sample . '">contact form</a> before purchasing.',
			),
			array(
				'What privacy laws apply to consumer email marketing?',
				'Consumer rules are stricter than B2B. Under EU GDPR, UK GDPR and PECR you generally need prior opt-in consent before emailing individuals; under US CAN-SPAM you must include accurate sender details and an easy unsubscribe link.',
			),
		),
		'special-database' => array(
			array(
				'What types of niche and industry databases are available?',
				'Special databases focus on specific professions, industries or buyer segments — including forex traders, mortgage brokers, doctors, real estate professionals, investors and more.',
			),
			array(
				'How do I check the fields and format of a niche list?',
				'Open any database page to see the listed record count and price, then request a <a href="' . $sample . '">free sample</a> to inspect the columns in Excel or CSV.',
			),
			array(
				'How fast is delivery after checkout?',
				'Delivery is instant. Once your one-time card payment is confirmed, you receive a download link by email.',
			),
		),
		'whois-database' => array(
			array(
				'What is a country Whois database?',
				'A Whois database compiles registered domain names by country along with publicly published registration details, used by agencies, web developers and B2B researchers.',
			),
			array(
				'Can I inspect a sample Whois file before buying?',
				'Yes. Request a <a href="' . $sample . '">free sample</a> on any Whois product page to review the columns and format before purchase.',
			),
			array(
				'How should Whois contact data be used?',
				'Always use Whois data in accordance with local privacy and electronic-communications rules in the target country, and honour opt-out requests promptly.',
			),
		),
		'mobile-number-databases' => array(
			array(
				'Which countries have mobile number and phone lists?',
				'We offer country-wise business phone and mobile number lists across the Middle East, Asia, Europe, Africa and the Americas, including high-demand lists for <a href="' . esc_url( home_url( '/product/saudi-arabia-companies-database/' ) ) . '">Saudi Arabia</a>, <a href="' . esc_url( home_url( '/product/qatar-mobile-numbers-database/' ) ) . '">Qatar</a> and <a href="' . esc_url( home_url( '/product/afghanistan-companies-database/' ) ) . '">Afghanistan</a>.',
			),
			array(
				'Can I get a free sample of a mobile number list?',
				'Yes. Request a free sample on any product page or via our <a href="' . $sample . '">contact form</a> before buying.',
			),
			array(
				'What rules apply to SMS and telemarketing campaigns?',
				'You must comply with local telecom, do-not-call (DND/TPS) and consent laws in every destination country, including GDPR/PECR in Europe and the UK and TCPA in the United States.',
			),
		),
	);

	if ( isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}

	if ( ! empty( $term->parent ) ) {
		$parent = get_term( (int) $term->parent, 'product_cat' );
		if ( $parent && ! is_wp_error( $parent ) && isset( $map[ $parent->slug ] ) ) {
			return $map[ $parent->slug ];
		}
	}
	return array();
}

add_action( 'woocommerce_after_shop_loop', function () {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() || is_paged() ) {
		return;
	}
	$term  = get_queried_object();
	$items = wwdh_category_faq_items( $term );
	if ( empty( $items ) ) {
		return;
	}
	echo '<section class="wwdh-cat-faq"><div class="wwdh-cat-faq-inner">';
	echo '<h2>Frequently asked questions &mdash; ' . esc_html( $term->name ) . '</h2>';
	foreach ( $items as $i => $qa ) {
		echo '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $qa[0] ) . '</summary><div class="wwdh-faq-a">' . wp_kses_post( $qa[1] ) . '</div></details>';
	}
	echo '<p class="wwdh-cat-hubs-bar"><strong>Popular country hubs:</strong> '
		. '<a href="' . esc_url( home_url( '/usa-email-list/' ) ) . '">USA</a> &middot; '
		. '<a href="' . esc_url( home_url( '/uk-email-list/' ) ) . '">UK</a> &middot; '
		. '<a href="' . esc_url( home_url( '/canada-email-list/' ) ) . '">Canada</a> &middot; '
		. '<a href="' . esc_url( home_url( '/australia-email-list/' ) ) . '">Australia</a> &middot; '
		. '<a href="' . esc_url( home_url( '/germany-email-list/' ) ) . '">Germany</a> &middot; '
		. '<a href="' . esc_url( home_url( '/france-email-list/' ) ) . '">France</a> &middot; '
		. '<a href="' . esc_url( home_url( '/netherlands-email-list/' ) ) . '">Netherlands</a> &middot; '
		. '<a href="' . esc_url( home_url( '/uae-email-list/' ) ) . '">UAE</a> &middot; '
		. '<a href="' . esc_url( home_url( '/saudi-arabia-email-list/' ) ) . '">Saudi Arabia</a> &middot; '
		. '<a href="' . esc_url( home_url( '/singapore-email-list/' ) ) . '">Singapore</a>'
		. '</p></div></section>';

	$schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
	foreach ( $items as $qa ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $qa[1] ) ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 25 );

add_action( 'wp_head', function () {
	$is_cat = function_exists( 'is_product_category' ) && is_product_category();
	if ( ! is_front_page() && ! $is_cat ) {
		return;
	}
	echo '<style>'
		. '.wwdh-cat-intro{max-width:900px;margin:0 auto;color:#444;line-height:1.7;font-size:15px}'
		. '.wwdh-cat-intro p{margin:0 0 12px}.wwdh-cat-intro a{color:#fc6543;font-weight:600}'
		. '.wwdh-home-hubs{padding:40px 0 32px;background:#fff;border-top:1px solid #eef0f3}'
		. '.wwdh-home-hubs .container{max-width:1040px}'
		. '.wwdh-home-hubs h2{font-size:26px;margin:0 0 8px;color:#0b1a3a}'
		. '.wwdh-hubs-sub{margin:0 0 22px;color:#5b6573;font-size:15px}'
		. '.wwdh-hubs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:10px;margin:0 0 22px}'
		. '.wwdh-hubs-grid a{display:block;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;color:#0b1a3a;font-size:14px;font-weight:600;text-decoration:none;background:#f9fafb}'
		. '.wwdh-hubs-grid a:hover{border-color:#fc6543;color:#fc6543;background:#fff}'
		. '.wwdh-cats-row{display:flex;flex-wrap:wrap;justify-content:center;gap:10px 18px;padding-top:14px;border-top:1px solid #eef0f3}'
		. '.wwdh-cats-row a{color:#fc6543;font-size:14px;font-weight:600;text-decoration:none}'
		. '.wwdh-cats-row a:hover{text-decoration:underline}'
		. '.wwdh-home-faq{padding:40px 0 30px}.wwdh-home-faq .container{max-width:900px}'
		. '.wwdh-home-faq h2{font-size:26px;margin:0 0 18px;color:#0b1a3a}'
		. '.wwdh-home-faq details{border:1px solid #e5e7eb;border-radius:8px;margin:0 0 10px;background:#fff}'
		. '.wwdh-home-faq summary{cursor:pointer;padding:14px 44px 14px 16px;font-weight:600;color:#0b1a3a;list-style:none;position:relative}'
		. '.wwdh-home-faq summary::-webkit-details-marker{display:none}'
		. '.wwdh-home-faq summary:after{content:"+";position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:20px;color:#fc6543}'
		. '.wwdh-home-faq details[open] summary:after{content:"\2212"}'
		. '.wwdh-home-faq .wwdh-faq-a{padding:0 16px 14px;color:#444;line-height:1.6}.wwdh-home-faq .wwdh-faq-a a{color:#fc6543}'
		. '.wwdh-cat-faq{margin:36px 0 20px;padding:24px 20px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px}'
		. '.wwdh-cat-faq-inner{max-width:900px;margin:0 auto}'
		. '.wwdh-cat-faq h2{font-size:22px;margin:0 0 14px;color:#0b1a3a}'
		. '.wwdh-cat-faq details{border:1px solid #e5e7eb;border-radius:8px;margin:0 0 10px;background:#fff}'
		. '.wwdh-cat-faq summary{cursor:pointer;padding:13px 42px 13px 16px;font-weight:600;color:#0b1a3a;list-style:none;position:relative}'
		. '.wwdh-cat-faq summary::-webkit-details-marker{display:none}'
		. '.wwdh-cat-faq summary:after{content:"+";position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:20px;color:#fc6543}'
		. '.wwdh-cat-faq details[open] summary:after{content:"\2212"}'
		. '.wwdh-cat-faq .wwdh-faq-a{padding:0 16px 14px;color:#444;line-height:1.6}.wwdh-cat-faq .wwdh-faq-a a{color:#fc6543}'
		. '.wwdh-cat-hubs-bar{margin:16px 0 0;font-size:14px;color:#374151;line-height:1.7}.wwdh-cat-hubs-bar a{color:#fc6543;font-weight:600;text-decoration:none}.wwdh-cat-hubs-bar a:hover{text-decoration:underline}'
		. '</style>' . "\n";
}, 99 );

/*
 * Organization structured data on the homepage. Uses Yoast's own @id
 * (home_url('/#organization')), so if Yoast also outputs an Organization
 * node Google merges them into one entity instead of seeing two companies.
 * Logo, email and phone come from the same ACF options the header shows.
 */
add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$org = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'@id'      => home_url( '/#organization' ),
		'name'     => 'WorldWide DataHub',
		'url'      => home_url( '/' ),
		'description' => 'Country-wise B2B email lists, company databases, consumer email lists and mobile number databases with instant download.',
	);
	if ( function_exists( 'get_field' ) ) {
		$logo = trim( (string) get_field( 'logo', 'option' ) );
		if ( $logo && filter_var( $logo, FILTER_VALIDATE_URL ) ) {
			$org['logo'] = array( '@type' => 'ImageObject', 'url' => $logo );
		}
		$bar = get_field( 'top_bar', 'option' );
		if ( is_array( $bar ) ) {
			$cp = array( '@type' => 'ContactPoint', 'contactType' => 'sales' );
			$email = trim( wp_strip_all_tags( (string) ( $bar['email'] ?? '' ) ) );
			$phone = trim( wp_strip_all_tags( (string) ( $bar['phone'] ?? '' ) ) );
			if ( is_email( $email ) ) {
				$org['email'] = $email;
				$cp['email']  = $email;
			}
			if ( '' !== $phone ) {
				$org['telephone'] = $phone;
				$cp['telephone']  = $phone;
			}
			if ( count( $cp ) > 2 ) {
				$org['contactPoint'] = array( $cp );
			}
		}
		$same_as = wwdh_brand_profile_urls();
		if ( function_exists( 'have_rows' ) && have_rows( 'header_social', 'option' ) ) {
			while ( have_rows( 'header_social', 'option' ) ) {
				the_row();
				$surl = trim( (string) get_sub_field( 'social_link', 'option' ) );
				if ( $surl && filter_var( $surl, FILTER_VALIDATE_URL ) && 0 === strpos( $surl, 'http' ) ) {
					$same_as[] = $surl;
				}
			}
		}
		if ( ! empty( $same_as ) ) {
			$org['sameAs'] = array_values( array_unique( $same_as ) );
		}
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

	/* WebSite structured data with product SearchAction, merged with Yoast via @id. */
	$site = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => 'WorldWide DataHub',
		'publisher'       => array( '@id' => home_url( '/#organization' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => home_url( '/?s={search_term_string}&post_type=product' ),
			'query-input' => 'required name=search_term_string',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $site, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 30 );

/*
 * Brand profile URLs (off-page plan): Settings > General > "Brand profile URLs".
 * One URL per line (LinkedIn, Crunchbase, directories). Added to Organization
 * sameAs so Google ties the profiles to this site. No code change needed later.
 */
function wwdh_brand_profile_urls() {
	$raw  = (string) get_option( 'wwdh_brand_profiles', '' );
	$urls = array();
	foreach ( preg_split( '/\s+/', $raw ) as $u ) {
		$u = esc_url_raw( trim( $u ) );
		if ( $u && 0 === strpos( $u, 'https://' ) && false === strpos( $u, 'worldwidedatahub.com' ) ) {
			$urls[] = $u;
		}
	}
	return array_values( array_unique( $urls ) );
}
add_action( 'admin_init', function () {
	register_setting( 'general', 'wwdh_brand_profiles', array(
		'type'              => 'string',
		'sanitize_callback' => function ( $v ) {
			$lines = preg_split( '/\s+/', (string) $v );
			$lines = array_filter( array_map( 'esc_url_raw', array_map( 'trim', $lines ) ) );
			return implode( "\n", array_unique( $lines ) );
		},
		'default'           => '',
	) );
	add_settings_field( 'wwdh_brand_profiles', 'Brand profile URLs (schema sameAs)', function () {
		echo '<textarea name="wwdh_brand_profiles" rows="6" class="large-text code" placeholder="https://www.linkedin.com/company/...">' . esc_textarea( (string) get_option( 'wwdh_brand_profiles', '' ) ) . '</textarea>';
		echo '<p class="description">One https:// URL per line: LinkedIn, Crunchbase, Trustpilot, directory listings. Added to the site\'s Organization structured data.</p>';
	}, 'general' );
} );
