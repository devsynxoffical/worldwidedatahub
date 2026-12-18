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

/*
 * Unique market & use-case context for the Priority 20 products (Month 2,
 * SEO plan section 5). Adds non-templated regional/sector guidance without
 * fabricating record counts or accuracy statistics.
 */
function wwdh_priority_product_context( $product ) {
	$path = trailingslashit( strtolower( (string) wp_parse_url( get_permalink( $product->get_id() ), PHP_URL_PATH ) ) );
	$map  = array(
		'/product/russia-companies-database/' => 'Used by B2B exporters, logistics providers, industrial suppliers and market researchers targeting Russian enterprises across Moscow, Saint Petersburg, Kazan, Novosibirsk and Yekaterinburg. Supports email, phone and CRM prospecting across manufacturing, energy, IT and wholesale trade.',
		'/product/russia-business-email-database/' => 'Built for B2B email outreach to Russian companies and commercial decision-makers. Filter records by city, industry or company size in Excel or your CRM before launching targeted trade or partnership campaigns.',
		'/product/iraq-companies-database/' => 'Designed for B2B suppliers, construction contractors, trading houses and energy-sector service firms reaching companies in Baghdad, Basra, Erbil and Sulaymaniyah with business emails and phone numbers.',
		'/product/afghanistan-companies-database/' => 'Used by regional distributors, telecom and logistics partners, NGOs and B2B exporters looking for business phone numbers, mobile contacts and company emails across Kabul, Herat, Mazar-i-Sharif and Kandahar.',
		'/product/qatar-mobile-numbers-database/' => 'Tailored for B2B sales teams, real estate agencies, event organisers and service providers running phone or SMS outreach in Doha, Al Wakrah and Al Khor. Always check Qatar telecom and consent rules before sending bulk SMS.',
		'/product/saudi-arabia-companies-database/' => 'Built for B2B sales, Vision 2030 contractors, SaaS vendors and exporters targeting companies across Riyadh, Jeddah, Dammam and Khobar. Pair with our <a href="' . esc_url( home_url( '/saudi-arabia-email-list/' ) ) . '">Saudi Arabia Email List hub</a> for custom industry segments.',
		'/product/germany-company-database/' => 'Ideal for DACH-region B2B outreach across Berlin, Munich, Hamburg, Frankfurt and Stuttgart. Suitable for SaaS, industrial manufacturing, engineering and wholesale teams; ensure campaigns follow EU GDPR and German UWG rules.',
		'/product/netherlands-companies-database/' => 'Built for Benelux B2B prospecting across Amsterdam, Rotterdam, Utrecht and Eindhoven. Useful for logistics, fintech, SaaS and trade companies running GDPR-compliant B2B outreach.',
		'/product/france-companies-database/' => 'Supports B2B lead generation across Paris, Lyon, Marseille, Toulouse and Lille. Ideal for software, consulting and export teams targeting French enterprises under EU GDPR and CNIL B2B guidelines.',
		'/product/yemen-company-database/' => 'Used by regional trading companies, shipping firms and B2B wholesalers connecting with businesses in Sanaa, Aden and Taiz using company phone numbers, mobile contacts and emails.',
		'/product/pakistan-companies-database/' => 'Built for B2B outreach across Karachi, Lahore, Islamabad, Faisalabad and Sialkot covering textiles, IT services, manufacturing, pharmaceuticals and trade.',
		'/product/forex-trading-database/' => 'Designed for regulated brokerages, trading-education platforms, signal providers and fintech SaaS teams reaching active forex and CFD market participants. Always follow financial-promotion and marketing rules in each recipient&rsquo;s country.',
		'/product/mortgage-brokers-database/' => 'Tailored for wholesale lenders, CRM vendors, title companies and B2B fintech providers pitching licensed mortgage brokers and loan officers. Segment by region before launching outreach.',
		'/product/united-arab-consumer-email-database/' => 'Organised for B2C retail, hospitality, real estate and e-commerce campaigns targeting consumers in Dubai, Abu Dhabi and Sharjah. Follow UAE Personal Data Protection Law (PDPL) consent and opt-out rules.',
		'/product/united-states-consumer-email-database/' => 'Used for B2C direct marketing, retail promotions and regional campaigns across US states. Ensure every campaign complies with the US CAN-SPAM Act (accurate header, physical address and working opt-out).',
		'/product/united-kingdom-company-database-2/' => 'Built for B2B prospecting across London, Manchester, Birmingham, Leeds, Glasgow and Edinburgh. Corporate B2B outreach in the UK is governed by UK GDPR and PECR; see our <a href="' . esc_url( home_url( '/uk-email-list/' ) ) . '">UK Business Email List hub</a> for custom slices.',
		'/product/canada-companies-database/' => 'Supports B2B sales and partnership outreach across Toronto, Vancouver, Montreal, Calgary and Ottawa. Review Canada&rsquo;s Anti-Spam Legislation (CASL) B2B exemptions before emailing.',
		'/product/australia-consumer-email-database/' => 'Used for B2C campaigns across Sydney, Melbourne, Brisbane, Perth and Adelaide. Ensure consent and unsubscribe compliance under the Australian Spam Act 2003.',
		'/product/singapore-company-database/' => 'Ideal for APAC B2B outreach targeting enterprises, regional headquarters, fintech and trading firms in Singapore. Observe Singapore PDPA and Do Not Call (DNC) rules for phone and SMS campaigns.',
		'/product/belgium-consumer-email-database/' => 'Organised for B2C campaigns and regional promotions across Brussels, Antwerp, Ghent, Charleroi and Liege. Because Belgium is in the EU, ensure consumer outreach follows EU GDPR and Belgian electronic-marketing consent rules.',
		'/product/brazil-database/' => 'Built for B2B and commercial outreach across Sao Paulo, Rio de Janeiro, Belo Horizonte, Curitiba and Brasilia. Pair with our <a href="' . esc_url( home_url( '/brazil-email-list/' ) ) . '">Brazil Email List hub</a> and observe Brazil&rsquo;s LGPD data protection rules.',
		'/product/brazil-trademark-database/' => 'Targeted at IP law firms, brand-protection agencies, exporters and B2B service providers reaching trademark-holding businesses across Brazil. See our <a href="' . esc_url( home_url( '/brazil-email-list/' ) ) . '">Brazil Email List hub</a> for custom segments.',
		'/product/argentina-business-email-database/' => 'Designed for LATAM B2B sales, software vendors, exporters and agencies targeting companies in Buenos Aires, Cordoba, Rosario and Mendoza under Argentina&rsquo;s Personal Data Protection Law.',
		'/product/south-korea-business-email-database/' => 'Designed for exporters, SaaS vendors, electronics and automotive suppliers and agencies targeting Korean companies in Seoul, Busan, Incheon and Daegu. Korean B2B outreach falls under PIPA and the Information and Communications Network Act, so include clear sender details and an opt-out.',
		'/product/sweden-business-email-database/' => 'Supports Nordic B2B prospecting across Stockholm, Gothenburg, Malmo and Uppsala for SaaS, cleantech, manufacturing and consulting teams. Sweden is in the EU, so plan campaigns under EU GDPR and the Swedish Marketing Act.',
		'/product/mexico-email-database/' => 'Built for LATAM B2B sales, nearshoring suppliers, logistics firms and software vendors reaching Mexican companies in Mexico City, Monterrey, Guadalajara and Puebla. Observe Mexico&rsquo;s Federal Law on Protection of Personal Data (LFPDPPP).',
		'/product/sri-lanka-mobile-number-database/' => 'Used by telecom resellers, retail and e-commerce brands, education providers and agencies running SMS and calling campaigns in Colombo, Kandy, Galle and Jaffna. Follow Sri Lanka&rsquo;s Personal Data Protection Act and TRCSL rules before bulk SMS.',
		'/product/malaysia-consumer-email-database/' => 'Organised for B2C retail, e-commerce, education and travel campaigns across Kuala Lumpur, Selangor, Penang and Johor Bahru. Follow Malaysia&rsquo;s Personal Data Protection Act (PDPA) consent and opt-out rules.',
		'/product/switzerland-companies-database/' => 'Built for DACH B2B outreach across Zurich, Geneva, Basel, Bern and Lausanne covering finance, pharma, precision manufacturing and SaaS. Follow Switzerland&rsquo;s revised Federal Act on Data Protection (FADP) and UWG rules. Compare neighbouring markets via our <a href="' . esc_url( home_url( '/germany-email-list/' ) ) . '">Germany</a> and <a href="' . esc_url( home_url( '/france-email-list/' ) ) . '">France</a> hubs.',
		'/product/new-zealand-companies-database/' => 'Designed for APAC exporters, SaaS teams, logistics providers and B2B agencies reaching businesses across Auckland, Wellington, Christchurch and Hamilton. Ensure email outreach follows New Zealand&rsquo;s Unsolicited Electronic Messages Act (UEMA). See also our <a href="' . esc_url( home_url( '/australia-email-list/' ) ) . '">Australia Business Email List</a>.',
		'/product/china-companies-database-2/' => 'Used by sourcing teams, importers, B2B exporters and trade agencies connecting with manufacturers, trading houses and enterprises across Shanghai, Beijing, Shenzhen, Guangzhou and Hangzhou. Observe China&rsquo;s PIPL data compliance requirements.',
		'/product/malaysia-business-directory/' => 'Tailored for B2B sales, software vendors, logistics firms and distributors targeting companies in Kuala Lumpur, Selangor, Penang, Johor Bahru and Sarawak. Pair with our <a href="' . esc_url( home_url( '/malaysia-email-list/' ) ) . '">Malaysia Email List hub</a> and observe Malaysia&rsquo;s PDPA rules.',
		'/product/hong-kong-companies-database/' => 'Ideal for financial services, trading firms, SaaS providers and regional B2B teams targeting enterprises and headquarters in Hong Kong. Follow Hong Kong&rsquo;s PDPO and Unsolicited Electronic Messages Ordinance (UEMO). Explore our <a href="' . esc_url( home_url( '/hong-kong-email-list/' ) ) . '">Hong Kong Email List hub</a>.',
		'/product/cellphone-users-database/' => 'Structured for compliant SMS, phone and multi-channel marketing campaigns where mobile contact numbers are needed. Before running campaigns, review Do-Not-Call registries and local telecom consent rules in our <a href="' . esc_url( home_url( '/buying-mobile-number-list-sms-marketing-rules/' ) ) . '">Mobile Number SMS Rules by Country guide</a>.',
		'/product/ireland-companies-database/' => 'Built for B2B prospecting across Dublin, Cork, Limerick and Galway covering technology, pharma, financial services and export firms. Follow EU GDPR and Irish ePrivacy regulations. Also explore our <a href="' . esc_url( home_url( '/uk-email-list/' ) ) . '">UK Business Email List hub</a>.',
		'/product/canada-consumer-email-database/' => 'Organised for B2C campaigns across Ontario, Quebec, British Columbia and Alberta. Canada&rsquo;s Anti-Spam Legislation (CASL) requires valid express or implied consent and a clear unsubscribe mechanism before emailing individuals. See our <a href="' . esc_url( home_url( '/canada-email-list/' ) ) . '">Canada Email List hub</a> for B2B options.',
		'/product/spain-company-database-2-2/' => 'Supports Southern European B2B sales across Madrid, Barcelona, Valencia, Seville and Bilbao for SaaS, hospitality suppliers, industrial exporters and agencies under EU GDPR and Spain&rsquo;s LSSI. Visit our <a href="' . esc_url( home_url( '/spain-email-list/' ) ) . '">Spain Email List hub</a> for custom slices.',
		'/product/italy-email-list/' => 'Designed for B2B outreach across Milan, Rome, Turin, Bologna and Naples covering manufacturing, fashion, design, logistics and software. Follow EU GDPR and Italian Garante rules for commercial email outreach.',
		// Phase 2 completion (15 Dec).
		'/product/united-states-companies-database/' => 'Built for SaaS, agencies, distributors and B2B service firms reaching companies in all 50 states, from New York and California to Texas and Florida. US commercial email follows the CAN-SPAM Act. Compare every US list on our <a href="' . esc_url( home_url( '/usa-email-list/' ) ) . '">USA Business Email List hub</a>.',
		'/product/monaco-companies-database/' => 'Suited to wealth management, luxury, yachting, real estate and professional-services providers reaching firms in Monte Carlo, Fontvieille and La Condamine. Monaco applies its own data-protection law (Law No. 1.565), aligned with GDPR principles. Explore more in <a href="' . esc_url( home_url( '/product-category/global-business-data/european-business-data/' ) ) . '">European Business Data</a>.',
		'/product/hong-kong-consumer-email-database/' => 'Organised for compliant campaigns across Hong Kong Island, Kowloon and the New Territories. Follow Hong Kong&rsquo;s Personal Data (Privacy) Ordinance and the Unsolicited Electronic Messages Ordinance. For company contacts see the <a href="' . esc_url( home_url( '/hong-kong-email-list/' ) ) . '">Hong Kong Email List hub</a>.',
		'/product/argentina-companies-database/' => 'Organised for compliant B2C campaigns in Buenos Aires, Cordoba, Rosario and Mendoza. Argentina&rsquo;s Personal Data Protection Law (No. 25.326) and the national Do Not Call registry apply to phone outreach. For business contacts browse <a href="' . esc_url( home_url( '/brazil-email-list/' ) ) . '">South American business data</a>.',
		'/product/hospital-database/' => 'Used by medical equipment suppliers, pharma distributors, healthcare IT vendors and staffing agencies reaching hospitals. Pair it with our <a href="' . esc_url( home_url( '/doctors-email-list/' ) ) . '">Doctors Email List</a> for physicians and clinics.',
		'/product/albania-companies-database/' => 'Built for exporters, B2B service providers and investors reaching companies in Tirana, Durres, Vlore and Shkoder. Albania&rsquo;s data-protection law (No. 9887) applies to outreach. Browse more in <a href="' . esc_url( home_url( '/product-category/global-business-data/european-business-data/' ) ) . '">European Business Data</a>.',
		'/product/netherlands-consumer-email-database/' => 'Used for campaigns and research across Amsterdam, Rotterdam, The Hague and Utrecht. The Netherlands is in the EU, so plan outreach under EU GDPR and the Dutch Telecommunications Act. For company-only records see the <a href="' . esc_url( home_url( '/product/netherlands-companies-database/' ) ) . '">Netherlands Companies Database</a> and the <a href="' . esc_url( home_url( '/netherlands-email-list/' ) ) . '">Netherlands Email List hub</a>.',
		'/product/japan-database/' => 'Built for exporters, SaaS vendors and agencies reaching Japanese businesses in Tokyo, Osaka, Nagoya, Yokohama and Fukuoka. Japan&rsquo;s APPI and its Act on Specified Electronic Mail set consent and sender rules, so plan email campaigns carefully. Browse more in <a href="' . esc_url( home_url( '/product-category/global-business-data/asia-business-data/' ) ) . '">Asia Business Data</a>.',
		'/product/italy-business-directory/' => 'Supports B2B prospecting across Milan, Rome, Turin, Naples and Bologna for exporters, manufacturers and service firms. Italy is in the EU: follow EU GDPR and the Italian Privacy Code. Browse more in <a href="' . esc_url( home_url( '/product-category/global-business-data/european-business-data/' ) ) . '">European Business Data</a>.',
		'/product/philippines-companies-database/' => 'Designed for BPO partners, software vendors, distributors and agencies reaching companies in Metro Manila, Cebu, Davao and Clark. Outreach falls under the Philippine Data Privacy Act of 2012. Browse more in <a href="' . esc_url( home_url( '/product-category/global-business-data/asia-business-data/' ) ) . '">Asia Business Data</a>.',
		'/product/kuwait-consumer-email-database/' => 'Organised for retail, real estate, education and service campaigns in Kuwait City, Hawalli, Salmiya and Farwaniya. Follow Kuwait&rsquo;s data privacy regulation and include a clear opt-out. Compare with the <a href="' . esc_url( home_url( '/product/united-arab-consumer-email-database/' ) ) . '">UAE Consumer Email Database</a>.',
		'/product/malaysia-company-database/' => 'Built for APAC B2B sales, exporters and SaaS teams reaching companies in Kuala Lumpur, Penang, Johor Bahru and Shah Alam under Malaysia&rsquo;s Personal Data Protection Act 2010. See our <a href="' . esc_url( home_url( '/malaysia-email-list/' ) ) . '">Malaysia Email List hub</a> for more options.',
		'/product/usa-companies-trademark-database/' => 'Used by B2B sales teams, agencies and SaaS vendors targeting US companies across all states. Every campaign must follow the CAN-SPAM Act (accurate sender details, physical address and a working opt-out). Compare with our <a href="' . esc_url( home_url( '/usa-email-list/' ) ) . '">USA Business Email List hub</a>.',
		'/product/stock-investors-database/' => 'Designed for regulated brokers, research providers, fintech platforms and investor-relations teams. Financial promotions are regulated in most countries, so follow the marketing rules in each recipient&rsquo;s country. Browse more in <a href="' . esc_url( home_url( '/product-category/special-database/' ) ) . '">Special Databases</a>.',
		'/product/doctors-database/' => 'Built for medical device suppliers, pharma marketers, healthcare SaaS vendors and recruiters reaching doctors and clinics. Keep messages relevant to the recipient&rsquo;s practice and include an opt-out. See the <a href="' . esc_url( home_url( '/doctors-email-list/' ) ) . '">Doctors Email List hub</a> and our <a href="' . esc_url( home_url( '/how-to-market-to-doctors-and-healthcare/' ) ) . '">guide to marketing to doctors</a>.',
		'/product/angola-companies-database/' => 'Used by exporters, oil and gas service firms, construction suppliers and investors reaching companies in Luanda, Benguela, Huambo and Lobito. Angola&rsquo;s data protection law (Law 22/11) applies to outreach. Browse more in <a href="' . esc_url( home_url( '/product-category/global-business-data/africa-business-data/' ) ) . '">Africa Business Data</a>.',
		'/product/facebook-database/' => 'Used by digital marketers, agencies and researchers looking for structured social-profile contact records in spreadsheet format. Always follow platform policies and local privacy laws (GDPR, PECR, CAN-SPAM) before contacting individuals. Browse related niche lists in our <a href="' . esc_url( home_url( '/product-category/special-database/' ) ) . '">Special Databases</a> category.',
		'/product/singapore-consumer-email-database-singapore-email-list-database/' => 'Organised for compliant B2C retail, education, finance and e-commerce campaigns in Singapore. Follow Singapore&rsquo;s Personal Data Protection Act (PDPA) and Do Not Call (DNC) rules. Need B2B contacts instead? Visit our <a href="' . esc_url( home_url( '/singapore-email-list/' ) ) . '">Singapore Business Email List hub</a>.',
		'/product/indonesia-companies-database/' => 'Built for APAC B2B sales, exporters, logistics providers and SaaS vendors targeting enterprises across Jakarta, Surabaya, Bandung, Medan and Semarang under Indonesia&rsquo;s Personal Data Protection Law (UU PDP). Also explore our <a href="' . esc_url( home_url( '/singapore-email-list/' ) ) . '">Singapore</a> and <a href="' . esc_url( home_url( '/malaysia-email-list/' ) ) . '">Malaysia</a> hubs.',
		'/product/thailand-consumer-email-database/' => 'Structured for compliant B2C hospitality, retail and e-commerce campaigns across Bangkok, Chiang Mai, Phuket and Pattaya. Ensure consent and opt-out compliance under Thailand&rsquo;s PDPA. Visit our <a href="' . esc_url( home_url( '/thailand-email-list/' ) ) . '">Thailand Email List hub</a> for B2B options.',
		'/product/norway-companies-database/' => 'Tailored for Nordic B2B prospecting across Oslo, Bergen, Trondheim and Stavanger covering maritime, energy, SaaS and industrial engineering. Norway applies EEA GDPR and the Norwegian Marketing Control Act. Compare neighbouring markets via our <a href="' . esc_url( home_url( '/product/sweden-business-email-database/' ) ) . '">Sweden Business Email List</a>.',
		'/product/austria-company-database-2/' => 'Supports DACH B2B outreach across Vienna, Graz, Linz, Salzburg and Innsbruck for SaaS, manufacturing, tourism suppliers and agencies under EU GDPR and Austrian TKG rules. Pair with our <a href="' . esc_url( home_url( '/germany-email-list/' ) ) . '">Germany</a> and <a href="' . esc_url( home_url( '/product/switzerland-companies-database/' ) ) . '">Switzerland</a> databases.',
		'/product/loan-takers-database/' => 'Designed for regulated lenders, refinancing brokers, credit-advisory firms and financial-services marketers. Always observe financial-promotion rules, TCPA, CAN-SPAM and local consent laws in each target country. See also our <a href="' . esc_url( home_url( '/product/mortgage-brokers-database/' ) ) . '">Mortgage Brokers Email Database</a>.',
		'/product/church-and-ministry-database/' => 'Built for B2B suppliers of audio-visual equipment, fundraising software, event services, insurance and facilities management reaching churches and faith-based organisations. Include clear sender details and an easy opt-out in every message.',
		'/product/poland-companies-database/' => 'Ideal for Central European B2B sales across Warsaw, Krakow, Wroclaw, Gdansk and Poznan covering IT outsourcing, logistics, manufacturing and wholesale trade under EU GDPR. Also explore our <a href="' . esc_url( home_url( '/germany-email-list/' ) ) . '">Germany Business Email List hub</a>.',
		'/product/united-arab-companies-database/' => 'Built for B2B sales, contractors, SaaS vendors and exporters targeting companies across Dubai, Abu Dhabi, Sharjah and Ajman. Pair with our <a href="' . esc_url( home_url( '/uae-email-list/' ) ) . '">UAE Email List hub</a> and <a href="' . esc_url( home_url( '/dubai-companies-list/' ) ) . '">Dubai Companies List</a> under UAE PDPL rules.',
	);
	return isset( $map[ $path ] ) ? $map[ $path ] : '';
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
	$sample   = esc_url( site_url( 'contact-us/' ) );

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

	$context = wwdh_priority_product_context( $product );

	echo '<section class="wwdh-facts-sec" aria-labelledby="wwdh-facts-title">';
	echo '<h2 id="wwdh-facts-title">' . esc_html( $short ) . ' &mdash; Key Facts</h2>';
	echo '<p class="wwdh-facts-intro">' . esc_html( $summary ) . '</p>';
	if ( '' !== $context ) {
		echo '<p class="wwdh-facts-intro">' . wp_kses_post( $context ) . '</p>';
	}
	echo '<table class="wwdh-facts-tbl"><tbody>';
	foreach ( $facts as $label => $val ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( $val ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<div class="wwdh-facts-cta">';
	echo '<a class="wwdh-facts-btn sample_request" href="' . $sample . '">Request a Free Sample</a>';
	echo '<span class="wwdh-facts-note">' . esc_html( $compliance ) . '</span>';
	echo '</div></section>';

	/*
	 * Compact, real-data 3-question FAQ + FAQPage schema for the ~970
	 * non-priority products (Month 2 Weeks 1-2, SEO plan section 5).
	 * Priority 19 products already render their full 5-6 question FAQ via
	 * wwdh-faq.php, so we skip them here to avoid duplicate FAQs.
	 */
	if ( ! ( function_exists( 'wwdh_faq_applies' ) && wwdh_faq_applies( $product ) ) ) {
		$q1_a = 'The ' . esc_html( $short ) . ' is a ' . esc_html( strtolower( $type ) ) . ' including fields such as ' . esc_html( $fields ) . ' where available.';
		if ( '' !== $records ) {
			$q1_a .= ' The listed record volume is ' . esc_html( $records ) . '.';
		}
		$q2_a = ( $price > 0 )
			? 'The ' . esc_html( $short ) . ' costs ' . esc_html( $symbol . number_format( $price, 2 ) . ' ' . $currency ) . ' as a one-time purchase with no subscription. You can also <a href="' . $sample . '">request a free sample</a> before buying.'
			: 'You can order the ' . esc_html( $short ) . ' as a one-time purchase or <a href="' . $sample . '">request a free sample</a> first to review the format.';
		$q3_a = 'After your card payment is confirmed, a download link is emailed to you immediately. ' . esc_html( $compliance );

		$mini_faq = array(
			array( 'What fields are included in the ' . $short . '?', $q1_a ),
			array( 'How much does the ' . $short . ' cost and is a free sample available?', $q2_a ),
			array( 'How is the ' . $short . ' delivered?', $q3_a ),
		);

		echo '<section class="wwdh-faq" aria-labelledby="wwdh-tpl-faq-title"><h2 id="wwdh-tpl-faq-title">' . esc_html( $short ) . ' &mdash; Quick FAQ</h2>';
		foreach ( $mini_faq as $i => $qa ) {
			echo '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $qa[0] ) . '</summary><div class="wwdh-faq-a">' . wp_kses_post( $qa[1] ) . '</div></details>';
		}
		echo '</section>';

		$schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
		foreach ( $mini_faq as $qa ) {
			$schema['mainEntity'][] = array(
				'@type'          => 'Question',
				'name'           => $qa[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $qa[1] ) ),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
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
