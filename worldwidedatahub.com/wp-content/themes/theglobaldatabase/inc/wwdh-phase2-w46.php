<?php
/**
 * Phase 2, Weeks 4–6 (Days 22–45).
 *
 * - Query-matched titles, descriptions and intros for 7 category pages that
 *   earn impressions but had a one-line intro.
 * - Refresh blocks for 8 existing guides, written for the Search Console
 *   queries each one already appears for.
 * - Two new articles (created once): business mailing addresses for direct
 *   mail, and Latin America B2B email lists.
 *
 * @package theglobaldatabase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_w46_u( $path ) {
	return esc_url( home_url( $path ) );
}

function wwdh_w46_a( $path, $label ) {
	return '<a href="' . wwdh_w46_u( $path ) . '">' . $label . '</a>';
}

/* ---------- Category pages: slug => [title, description, intro HTML] ---------- */
function wwdh_w46_category_copy() {
	$y      = WWDH_DATA_YEAR;
	$sample = wwdh_w46_a( '/contact-us/', 'request a free sample' );
	return array(
		'south-america-business-data' => array(
			'South American Business Email List ' . $y . ' – Latin America B2B',
			'South American business email list and Latin American company databases for Brazil, Argentina, Chile, Colombia and more. Instant download, free sample.',
			'<p>Our South American business email lists cover companies across Latin America, with company names, business emails, phone numbers and addresses in spreadsheet format. Start with the largest markets: the ' . wwdh_w46_a( '/brazil-email-list/', 'Brazil business email list' ) . ', the ' . wwdh_w46_a( '/product/argentina-business-email-database/', 'Argentina business email database' ) . ', ' . wwdh_w46_a( '/product/chile-business-email-database/', 'Chile' ) . ', ' . wwdh_w46_a( '/product/colombia-business-email-database/', 'Colombia' ) . ', ' . wwdh_w46_a( '/product/ecuador-business-company-database/', 'Ecuador' ) . ' and ' . wwdh_w46_a( '/product/bolivia-business-email-database/', 'Bolivia' ) . '. For Mexico and Central America, see the ' . wwdh_w46_a( '/mexico-email-list/', 'Mexico email list hub' ) . '.</p>'
			. '<p>Every list is a one-time purchase delivered by email right after payment, and you can ' . $sample . ' first. Each country has its own data protection law, such as Brazil&rsquo;s LGPD, Argentina&rsquo;s Law 25.326 and Colombia&rsquo;s Law 1581 of 2012, so plan outreach country by country. Our guide to ' . wwdh_w46_a( '/latin-america-b2b-email-lists/', 'Latin America B2B email lists' ) . ' explains the differences.</p>',
		),
		'north-america-business-data' => array(
			'North America Business Email List ' . $y . ' – Company Data',
			'North America business email list: USA, Canada, Mexico and Caribbean company databases with emails and phones. Instant download, free sample.',
			'<p>North America business email lists for the USA, Canada, Mexico, Central America and the Caribbean. The biggest lists are the ' . wwdh_w46_a( '/usa-email-list/', 'USA business email list' ) . ', the ' . wwdh_w46_a( '/canada-email-list/', 'Canada email list' ) . ' and the ' . wwdh_w46_a( '/mexico-email-list/', 'Mexico email list' ) . '. Smaller markets include ' . wwdh_w46_a( '/product/bahamas-companies-database/', 'Bahamas' ) . ', ' . wwdh_w46_a( '/product/cayman-companies-database/', 'Cayman Islands' ) . ', ' . wwdh_w46_a( '/product/dominican-companies-database/', 'Dominican Republic' ) . ' and ' . wwdh_w46_a( '/product/guatemala-companies-database/', 'Guatemala' ) . '.</p>'
			. '<p>Records include company name, business email, phone number and address where available. US campaigns follow the CAN-SPAM Act and Canadian campaigns follow CASL; see ' . wwdh_w46_a( '/is-buying-an-email-list-legal-in-canada/', 'is buying an email list legal in Canada' ) . '. One-time price, instant download, and you can ' . $sample . ' first.</p>',
		),
		'oceania-business-data' => array(
			'Oceania Email Database ' . $y . ' – Australia & NZ Business Lists',
			'Oceania email database for Australia, New Zealand, Fiji and Papua New Guinea companies, with business emails and phones. Instant download, free sample.',
			'<p>The Oceania email database groups business lists for Australia, New Zealand and the Pacific Islands. Start with the ' . wwdh_w46_a( '/australia-email-list/', 'Australia email list hub' ) . ', the ' . wwdh_w46_a( '/product/new-zealand-companies-database/', 'New Zealand companies database' ) . ', ' . wwdh_w46_a( '/product/fiji-companies-database/', 'Fiji' ) . ' and ' . wwdh_w46_a( '/product/papua-new-guinea-companies-database/', 'Papua New Guinea' ) . '. Brand-protection and IP firms can also use the ' . wwdh_w46_a( '/product/australia-trademark-database/', 'Australia trademark database' ) . '.</p>'
			. '<p>Australian commercial email must follow the Spam Act 2003 (consent, sender identity and a working unsubscribe); see ' . wwdh_w46_a( '/is-buying-an-email-list-legal-in-australia/', 'is buying an email list legal in Australia' ) . '. Looking for consumers instead? See ' . wwdh_w46_a( '/product-category/global-consumer-data/oceania-consumer-data/', 'Oceania consumer data' ) . '. You can ' . $sample . ' before you buy.</p>',
		),
		'oceania-consumer-data' => array(
			'Oceania Consumer Email Database ' . $y . ' – Australia & Pacific',
			'Oceania consumer email database for B2C campaigns in Australia, New Zealand and Samoa. Instant download after payment, free sample first.',
			'<p>Consumer email lists for Oceania, led by the ' . wwdh_w46_a( '/product/australia-consumer-email-database/', 'Australia consumer email database' ) . ', with ' . wwdh_w46_a( '/product/new-zealand-companies-database/', 'New Zealand' ) . ' and ' . wwdh_w46_a( '/product/samoa-consumer-database/', 'Samoa' ) . ' lists for regional campaigns.</p>'
			. '<p>Marketing to private individuals in Australia needs consent under the Spam Act 2003, and New Zealand applies the Unsolicited Electronic Messages Act 2007. For company contacts, see ' . wwdh_w46_a( '/product-category/global-business-data/oceania-business-data/', 'Oceania business data' ) . '. You can ' . $sample . ' first.</p>',
		),
		'north-america-consumer-data' => array(
			'North America Email List ' . $y . ' – Consumer Database for Sale',
			'North America consumer database for sale: USA, Canada and Mexico consumer email lists for B2C campaigns. Instant download, free sample first.',
			'<p>Consumer data for sale for North America: the ' . wwdh_w46_a( '/product/united-states-consumer-email-database/', 'USA consumer email database' ) . ', the ' . wwdh_w46_a( '/product/canada-consumer-email-database/', 'Canada consumer email database' ) . ' and the ' . wwdh_w46_a( '/product/mexico-consumer-database-2/', 'Mexico consumer database' ) . '. Each list is a spreadsheet you can import into your email tool or CRM.</p>'
			. '<p>US consumer email must follow CAN-SPAM; Canada&rsquo;s CASL generally needs consent before you email individuals. Read ' . wwdh_w46_a( '/business-email-list-vs-consumer-email-list/', 'business vs consumer email lists' ) . ' to pick the right list type, or browse ' . wwdh_w46_a( '/product-category/global-business-data/north-america-business-data/', 'North America business data' ) . '. You can ' . $sample . ' first.</p>',
		),
		'european-consumer-data' => array(
			'Europe Email Database ' . $y . ' – European Consumer Email Lists',
			'Europe email database of consumer email lists by country: Belgium, Austria, Finland, Greece, Italy and more. GDPR-aware use. Free sample first.',
			'<p>Our Europe email database brings together consumer and contact lists by country, including the ' . wwdh_w46_a( '/product/belgium-consumer-email-database/', 'Belgium email list' ) . ', ' . wwdh_w46_a( '/product/austria-company-database-2/', 'Austria' ) . ', ' . wwdh_w46_a( '/product/finland-company-database-2/', 'Finland' ) . ', ' . wwdh_w46_a( '/product/greece-company-database-2/', 'Greece' ) . ' and ' . wwdh_w46_a( '/product/italy-business-directory/', 'Italy' ) . '. Country hubs for the ' . wwdh_w46_a( '/uk-email-list/', 'UK' ) . ', ' . wwdh_w46_a( '/germany-email-list/', 'Germany' ) . ', ' . wwdh_w46_a( '/france-email-list/', 'France' ) . ', ' . wwdh_w46_a( '/netherlands-email-list/', 'Netherlands' ) . ' and ' . wwdh_w46_a( '/spain-email-list/', 'Spain' ) . ' cover business contacts.</p>'
			. '<p>In the EU and UK, emailing consumers generally needs prior opt-in consent under GDPR and the ePrivacy rules (PECR in the UK). Read our ' . wwdh_w46_a( '/gdpr-pecr-can-spam-b2b-email-marketing/', 'GDPR, PECR and CAN-SPAM guide' ) . ' before you send, and ' . $sample . ' to check the columns.</p>',
		),
		'special-database' => array(
			'Industry Email Database Lists ' . $y . ' – Buy Niche Data Lists',
			'Buy niche and industry email database lists: accountants, architects, builders, mortgage brokers, forex traders and more. Free sample first.',
			'<p>Special databases are industry and niche data lists with email addresses, built around a profession rather than a country. Popular lists include the ' . wwdh_w46_a( '/product/accountant-database/', 'accountant database' ) . ', ' . wwdh_w46_a( '/product/architects-database/', 'architects database' ) . ', ' . wwdh_w46_a( '/product/builders-database/', 'builders database' ) . ', ' . wwdh_w46_a( '/product/mortgage-brokers-database/', 'mortgage brokers database' ) . ', ' . wwdh_w46_a( '/product/beauty-companies-database/', 'beauty companies database' ) . ' and the ' . wwdh_w46_a( '/product/forex-trading-database/', 'forex traders email list' ) . '.</p>'
			. '<p>For international email databases by profession, see the industry hubs for ' . wwdh_w46_a( '/doctors-email-list/', 'doctors' ) . ', ' . wwdh_w46_a( '/real-estate-email-list/', 'real estate' ) . ', ' . wwdh_w46_a( '/construction-email-list/', 'construction' ) . ' and ' . wwdh_w46_a( '/it-companies-email-list/', 'IT companies' ) . ', or read ' . wwdh_w46_a( '/choose-b2b-email-list-by-industry/', 'how to choose a B2B email list by industry' ) . '. One-time price, instant download, and you can ' . $sample . ' first.</p>',
		),
	);
}

/* ---------- Guide refresh blocks (inserted before the FAQ section) ---------- */
function wwdh_w46_guide_blocks() {
	return array(
		'business-email-list-vs-consumer-email-list' => '<h2>What is a consumer email list?</h2>'
			. '<p>A consumer email list (also called a consumer list, B2C email list or consumer mailing list) holds contact details for private individuals rather than companies: name, personal email, sometimes a mobile number, city and interests. Retailers, e-commerce brands, travel firms and education providers use consumer lists for promotions. A business email list holds company records instead, such as company name, business email, phone and industry.</p>'
			. '<h3>Consumer mailing lists and the law</h3>'
			. '<p>Rules for consumers are stricter than for companies. In the EU and UK you generally need opt-in consent before emailing a private individual; in the US, CAN-SPAM requires accurate sender details and a working opt-out; Canada&rsquo;s CASL needs consent in most cases. If you sell to companies, a ' . wwdh_w46_a( '/what-is-a-b2b-email-list/', 'B2B email list' ) . ' is the better fit. For B2C campaigns, browse ' . wwdh_w46_a( '/product-category/global-consumer-data/', 'consumer email lists by country' ) . '.</p>',
		'how-to-evaluate-b2b-contact-database-quality' => '<h2>How to check if a B2B contact database has accurate phone numbers</h2>'
			. '<p>Ask the seller for a sample, then test it before you buy the full list:</p>'
			. '<ol><li><strong>Check the format.</strong> Numbers should carry the right country code and length for each country.</li>'
			. '<li><strong>Call or validate a small batch.</strong> Dial 20 to 30 numbers, or run them through a phone validation tool, and count how many connect to the named company.</li>'
			. '<li><strong>Compare with the website.</strong> Spot-check numbers against each company&rsquo;s own contact page.</li>'
			. '<li><strong>Look at mobile coverage by region.</strong> Mobile coverage varies by country, so test each country you plan to call, for example in EMEA.</li>'
			. '<li><strong>Test the CRM import.</strong> Import the sample into your CRM to confirm the columns map cleanly. See ' . wwdh_w46_a( '/import-contact-database-into-crm/', 'how to import a contact database into your CRM' ) . '.</li></ol>'
			. '<p>The same sample also lets you measure email accuracy: run it through a verifier as described in ' . wwdh_w46_a( '/how-to-verify-an-email-list/', 'how to verify an email list' ) . '.</p>',
		'how-to-buy-b2b-email-list-safely' => '<h2>B2B email list purchase: quick checklist</h2>'
			. '<p>Before any B2B email list purchase, check these five points:</p>'
			. '<ul><li><strong>Sample first:</strong> a real sample of the exact country or industry you will buy.</li>'
			. '<li><strong>Fields:</strong> the columns you need (company, email, phone, address, industry, website).</li>'
			. '<li><strong>Source and date:</strong> where the data comes from and when it was last updated.</li>'
			. '<li><strong>Compliant B2B data:</strong> the list fits the email rules of your target country.</li>'
			. '<li><strong>Clear price:</strong> a one-time price with no hidden subscription.</li></ul>'
			. '<p>Ready to buy? Compare ' . wwdh_w46_a( '/buy-email-list/', 'email lists to buy' ) . ', see ' . wwdh_w46_a( '/how-much-does-a-b2b-email-list-cost/', 'how much a B2B email list costs' ) . ', or pick a list by ' . wwdh_w46_a( '/choose-b2b-email-list-by-industry/', 'industry' ) . '.</p>',
		'how-to-find-company-email-addresses' => '<h2>How to find business email addresses for a whole market</h2>'
			. '<p>The methods above work for one company at a time. To find the email addresses of companies across a whole country or industry, a ready-made business email list is faster: it gives you company names, business emails and phone numbers for thousands of firms in one file. Examples include the ' . wwdh_w46_a( '/usa-email-list/', 'USA business email list' ) . ', the ' . wwdh_w46_a( '/uk-email-list/', 'UK email database' ) . ' and the ' . wwdh_w46_a( '/all-databases/', 'full A–Z list of databases' ) . '.</p>'
			. '<h3>Finding mailing addresses for direct mail</h3>'
			. '<p>If you need postal addresses rather than emails, read ' . wwdh_w46_a( '/business-mailing-addresses-for-direct-mail/', 'how to find business mailing addresses for direct mail' ) . '.</p>',
		'cold-email-vs-cold-calling-b2b' => '<h2>Cold email vs cold call: a quick comparison</h2>'
			. '<table><thead><tr><th>Factor</th><th>Cold email</th><th>Cold calling</th></tr></thead><tbody>'
			. '<tr><td>Reach per hour</td><td>Hundreds of contacts</td><td>Tens of contacts</td></tr>'
			. '<tr><td>Cost per contact</td><td>Low</td><td>Higher (staff time)</td></tr>'
			. '<tr><td>Feedback</td><td>Slower, written</td><td>Instant, live conversation</td></tr>'
			. '<tr><td>Data you need</td><td>' . wwdh_w46_a( '/what-is-a-b2b-email-list/', 'Business email list' ) . '</td><td>' . wwdh_w46_a( '/mobile-number-database-country-phone-lists/', 'Phone or mobile number list' ) . '</td></tr>'
			. '</tbody></table>'
			. '<p>Most B2B teams use both: cold emails to open the conversation, then calls to the prospects who engage. Many of our databases include both emails and phone numbers, so one list supports both channels.</p>',
		'how-to-reach-ceos-by-email' => '<h2>Building a C-level executives email list</h2>'
			. '<p>A C-level executives email list collects named contacts with titles such as CEO, CFO, CTO, COO and founder. You can build one by researching company websites and filings, or start from a ready-made list and filter by job title:</p>'
			. '<ul><li>' . wwdh_w46_a( '/ceo-email-list/', 'CEO email list' ) . ' for chief executive officers and company owners</li>'
			. '<li>' . wwdh_w46_a( '/cfo-email-list/', 'CFO email list' ) . ' for finance leaders</li>'
			. '<li>' . wwdh_w46_a( '/cto-email-list/', 'CTO email list' ) . ' for technology leaders</li>'
			. '<li>' . wwdh_w46_a( '/marketing-directors-email-list/', 'marketing directors email list' ) . ' for marketing heads</li></ul>'
			. '<p>Keep messages short, relevant to the executive&rsquo;s role, and include a clear opt-out in every email.</p>',
		'is-buying-an-email-list-legal-in-the-usa' => '<h2>What the CAN-SPAM Act requires in every marketing email</h2>'
			. '<ul><li>Accurate &ldquo;From&rdquo;, &ldquo;To&rdquo; and routing information.</li>'
			. '<li>A subject line that is not deceptive.</li>'
			. '<li>Identification of the message as an ad where required.</li>'
			. '<li>A valid physical postal address for the sender.</li>'
			. '<li>A clear way to opt out, honoured within 10 business days.</li></ul>'
			. '<p>CAN-SPAM is an opt-out law: it does not require prior opt-in consent for commercial email, but you must honour every unsubscribe. Penalties are set per email, so a mistake repeated across a whole list adds up. Other countries are stricter; compare ' . wwdh_w46_a( '/is-buying-an-email-list-legal-in-canada/', 'Canada' ) . ', ' . wwdh_w46_a( '/is-buying-an-email-list-legal-in-the-uk/', 'the UK' ) . ' and ' . wwdh_w46_a( '/is-buying-an-email-list-legal-in-australia/', 'Australia' ) . '.</p>',
		'what-is-a-b2b-email-database' => '<h2>What is B2B data?</h2>'
			. '<p>B2B data is information about businesses and the people who work in them: company name, industry, size, address, website, business email, phone number and, for contact-level data, name and job title. B2B email data is the part used for email outreach. A B2B email database stores that data in a structured, searchable form, usually as a spreadsheet or CRM import.</p>'
			. '<p>Industry-focused B2B email databases are common too, such as a ' . wwdh_w46_a( '/manufacturing-email-list/', 'manufacturing email database' ) . ' or a ' . wwdh_w46_a( '/it-companies-email-list/', 'IT companies email list' ) . '. B2C email databases hold consumer contacts instead; see ' . wwdh_w46_a( '/business-email-list-vs-consumer-email-list/', 'business vs consumer email lists' ) . '.</p>'
			. '<p>A database is the full store of records. The campaign-ready selection you export from it, filtered by country, industry or job title, is a ' . wwdh_w46_a( '/what-is-a-b2b-email-list/', 'B2B email list' ) . '.</p>',
	);
}

add_filter( 'the_content', function ( $content ) {
	if ( ! is_single() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$slug   = get_post_field( 'post_name', get_queried_object_id() );
	$blocks = wwdh_w46_guide_blocks();
	if ( ! isset( $blocks[ $slug ] ) || false !== strpos( $content, 'wwdh-w46-refresh' ) ) {
		return $content;
	}
	$block = '<div class="wwdh-w46-refresh">' . $blocks[ $slug ] . '</div>';
	if ( preg_match( '#<h2[^>]*>\s*(Frequently asked|FAQ)#i', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return substr( $content, 0, $m[0][1] ) . $block . substr( $content, $m[0][1] );
	}
	return $content . $block;
}, 12 );

add_action( 'wp_head', function () {
	if ( is_single() ) {
		echo '<style>.wwdh-w46-refresh table{width:100%;border-collapse:collapse;margin:12px 0}.wwdh-w46-refresh th,.wwdh-w46-refresh td{border:1px solid #e5e7eb;padding:8px;text-align:left}.wwdh-w46-refresh th{background:#f3f4f6}</style>' . "\n";
	}
} );

/* ---------- Two new articles (created once) ---------- */
function wwdh_m5_blog_articles() {
	$sample = wwdh_w46_u( '/contact-us/' );
	return array(
		array(
			'slug'  => 'business-mailing-addresses-for-direct-mail',
			'title' => 'How to Find Business Mailing Addresses for Direct Mail',
			'seo'   => 'How to Find Business Mailing Addresses for Direct Mail',
			'desc'  => 'How to find business mailing addresses for direct mail: sources, address checks, list formats and the rules for B2B postal marketing.',
			'html'  => '<p><strong>Quick answer:</strong> you can find business mailing addresses on company websites and official business registers, or buy a ready-made business database that includes street address, city, state or region and postcode for every company. Before you post anything, clean the addresses against your national postal address file so fewer pieces come back undelivered.</p>'
				. '<h2>Where to find business mailing addresses</h2>'
				. '<ul><li><strong>Company websites:</strong> the contact page or footer usually lists the registered or trading address.</li>'
				. '<li><strong>Business registers:</strong> national company registers publish registered office addresses.</li>'
				. '<li><strong>Trade directories and associations:</strong> member lists often include postal addresses.</li>'
				. '<li><strong>Business databases:</strong> a country or industry list gives you thousands of addresses in one spreadsheet. Most of our ' . wwdh_w46_a( '/product-category/global-business-data/', 'business databases by country' ) . ' include a Street Address and State or Region column.</li></ul>'
				. '<h2>How to prepare a direct mail list</h2>'
				. '<ol><li><strong>Pick the market</strong> by country, region and industry.</li>'
				. '<li><strong>Clean the addresses.</strong> In the US, use CASS-certified software and the USPS National Change of Address (NCOA) service; in the UK, check against Royal Mail&rsquo;s Postcode Address File (PAF).</li>'
				. '<li><strong>Remove duplicates</strong> so one company gets one piece.</li>'
				. '<li><strong>Add a contact name or role</strong> (for example &ldquo;Purchasing Manager&rdquo;) so the mail reaches the right desk.</li>'
				. '<li><strong>Combine channels:</strong> follow up the letter with an email or call. Lists with emails and phones, such as the ' . wwdh_w46_a( '/usa-email-list/', 'USA business email list' ) . ', support all three.</li></ol>'
				. '<h2>Rules for B2B direct mail</h2>'
				. '<p>Postal marketing is generally less restricted than email or SMS, but data protection law still applies when a letter is addressed to a named person. Under UK and EU GDPR, B2B direct mail usually relies on legitimate interests, and you must stop when someone objects. Consumer mail in the UK should be screened against the Mailing Preference Service. In the US, follow USPS rules and honour do-not-mail requests.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>What is the best way to find mailing addresses for many businesses?</h3>'
				. '<p>A business database for your target country or industry is the fastest way. It gives you addresses for thousands of companies in one file, ready to clean and import into your mailing software.</p>'
				. '<h3>Do your databases include postal addresses?</h3>'
				. '<p>Most business databases include Street Address and State or Region fields. Check the field list on each product page, or <a href="' . $sample . '">request a free sample</a> to see the columns.</p>'
				. '<h3>Is B2B direct mail legal under GDPR?</h3>'
				. '<p>Yes, in most cases. B2B direct mail can usually rely on legitimate interests, as long as you tell people how you use their data and stop when they object.</p>'
				. '<h3>How do I reduce returned mail?</h3>'
				. '<p>Clean the list against your national postal address file before printing, remove duplicates and add a contact name or role to each address.</p>',
		),
		array(
			'slug'  => 'latin-america-b2b-email-lists',
			'title' => 'Latin America B2B Email Lists: Brazil, Mexico, Argentina and More',
			'seo'   => 'Latin America B2B Email Lists: Country Guide (' . WWDH_DATA_YEAR . ')',
			'desc'  => 'Latin America B2B email lists by country: Brazil, Mexico, Argentina, Chile and Colombia, with the data protection law for each market.',
			'html'  => '<p><strong>Quick answer:</strong> Latin America B2B email lists are company databases for countries such as Brazil, Mexico, Argentina, Chile and Colombia, with company names, business emails, phone numbers and addresses. Buy one list per country, because each market has its own language, business hubs and data protection law.</p>'
				. '<h2>Latin America B2B email lists by country</h2>'
				. '<table><thead><tr><th>Country</th><th>Main business hubs</th><th>Data protection law</th><th>List</th></tr></thead><tbody>'
				. '<tr><td>Brazil</td><td>Sao Paulo, Rio de Janeiro, Belo Horizonte</td><td>LGPD (Law 13.709/2018)</td><td>' . wwdh_w46_a( '/brazil-email-list/', 'Brazil business email list' ) . '</td></tr>'
				. '<tr><td>Mexico</td><td>Mexico City, Monterrey, Guadalajara</td><td>Federal personal data protection law (LFPDPPP)</td><td>' . wwdh_w46_a( '/mexico-email-list/', 'Mexico email list' ) . '</td></tr>'
				. '<tr><td>Argentina</td><td>Buenos Aires, Cordoba, Rosario</td><td>Law 25.326</td><td>' . wwdh_w46_a( '/product/argentina-business-email-database/', 'Argentina business email database' ) . '</td></tr>'
				. '<tr><td>Chile</td><td>Santiago, Valparaiso, Concepcion</td><td>Personal data protection law</td><td>' . wwdh_w46_a( '/product/chile-business-email-database/', 'Chile business email database' ) . '</td></tr>'
				. '<tr><td>Colombia</td><td>Bogota, Medellin, Cali</td><td>Law 1581 of 2012</td><td>' . wwdh_w46_a( '/product/colombia-business-email-database/', 'Colombia business email database' ) . '</td></tr>'
				. '</tbody></table>'
				. '<p>See every country in ' . wwdh_w46_a( '/product-category/global-business-data/south-america-business-data/', 'South American business data' ) . '.</p>'
				. '<h2>Tips for B2B outreach in Latin America</h2>'
				. '<ul><li><strong>Write in the local language:</strong> Portuguese for Brazil, Spanish for most other markets.</li>'
				. '<li><strong>Segment by city and industry:</strong> each country&rsquo;s business activity clusters in a few hubs.</li>'
				. '<li><strong>Use phone and WhatsApp follow-up</strong> where the recipient has agreed; many lists include phone numbers. See ' . wwdh_w46_a( '/mobile-number-database-country-phone-lists/', 'how country phone lists work' ) . '.</li>'
				. '<li><strong>Respect each country&rsquo;s law:</strong> identify your company clearly, keep the message relevant to the recipient&rsquo;s role and include an opt-out.</li>'
				. '<li><strong>Verify before sending:</strong> run the list through a verifier first. See ' . wwdh_w46_a( '/how-to-verify-an-email-list/', 'how to verify an email list' ) . '.</li></ul>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Which Latin American country should I start with?</h3>'
				. '<p>Brazil and Mexico are the largest economies in the region and usually the first choice. Argentina, Chile and Colombia follow for many B2B sellers.</p>'
				. '<h3>Do Latin America B2B lists include phone numbers?</h3>'
				. '<p>Most country lists include phone numbers along with business emails and addresses. Check the field list on each product page.</p>'
				. '<h3>Can I get a sample of a Latin America list?</h3>'
				. '<p>Yes. <a href="' . $sample . '">Request a free sample</a> for any country before you buy.</p>'
				. '<h3>Is it legal to email companies in Brazil?</h3>'
				. '<p>B2B email in Brazil falls under the LGPD. Use a lawful basis such as legitimate interest, keep messages relevant to the recipient&rsquo;s role and honour every opt-out.</p>',
		),
	);
}

add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_m5_blogs_v1' ) ) {
		return;
	}
	$all_ok   = true;
	$blog_cat = get_category_by_slug( 'blog' );
	foreach ( wwdh_m5_blog_articles() as $art ) {
		if ( get_page_by_path( $art['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_title'     => $art['title'],
			'post_name'      => $art['slug'],
			'post_content'   => $art['html'],
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'post_category'  => ( $blog_cat && ! is_wp_error( $blog_cat ) ) ? array( (int) $blog_cat->term_id ) : array(),
		), true );
		if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
			update_post_meta( $post_id, '_yoast_wpseo_title', $art['seo'] );
			update_post_meta( $post_id, '_yoast_wpseo_metadesc', $art['desc'] );
		} else {
			$all_ok = false;
		}
	}
	if ( $all_ok ) {
		update_option( 'wwdh_m5_blogs_v1', '1', false );
	}
}, 29 );
