<?php
/**
 * Month 2 Blog SEO (SEO plan sections 6 & 9):
 * 1. Article JSON-LD structured data on all single blog posts.
 * 2. Idempotently publishes Month 2 blog articles 1 to 4 (never duplicates
 *    or overwrites existing posts), each with a 1-sentence direct answer at
 *    the top, contextual internal links to commercial pages, Yoast SEO
 *    title/meta, and a "Frequently asked questions" section that wwdh-aeo.php
 *    automatically turns into FAQPage schema.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Article schema on single blog posts ---------- */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$post = get_queried_object();
	if ( ! $post || empty( $post->ID ) ) {
		return;
	}
	$desc = get_post_meta( $post->ID, '_yoast_wpseo_metadesc', true );
	if ( ! $desc ) {
		$desc = wp_trim_words( wp_strip_all_tags( $post->post_content ), 28, '...' );
	}
	$schema = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
		'description'      => wp_strip_all_tags( (string) $desc ),
		'url'              => get_permalink( $post ),
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id'   => get_permalink( $post ),
		),
		'datePublished'    => get_the_date( 'c', $post ),
		'dateModified'     => get_the_modified_date( 'c', $post ),
		'author'           => array(
			'@type' => 'Organization',
			'name'  => 'WorldWide DataHub',
			'url'   => home_url( '/' ),
		),
		'publisher'        => array(
			'@type' => 'Organization',
			'@id'   => home_url( '/#organization' ),
			'name'  => 'WorldWide DataHub',
			'url'   => home_url( '/' ),
		),
	);
	$thumb = get_the_post_thumbnail_url( $post->ID, 'full' );
	if ( $thumb ) {
		$schema['image'] = $thumb;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 25 );

/* ---------- Month 2 blog articles 1–4 ---------- */
function wwdh_m2_blog_articles() {
	$biz_cat    = esc_url( home_url( '/product-category/global-business-data/' ) );
	$con_cat    = esc_url( home_url( '/product-category/global-consumer-data/' ) );
	$usa_hub    = esc_url( home_url( '/usa-email-list/' ) );
	$uk_hub     = esc_url( home_url( '/uk-email-list/' ) );
	$de_hub     = esc_url( home_url( '/germany-email-list/' ) );
	$sa_hub     = esc_url( home_url( '/saudi-arabia-email-list/' ) );
	$compliance = esc_url( home_url( '/b2b-data-compliance/' ) );
	$sample     = esc_url( home_url( '/contact-us/' ) );
	$uk_prod    = esc_url( home_url( '/product/united-kingdom-company-database-2/' ) );
	$de_prod    = esc_url( home_url( '/product/germany-company-database/' ) );
	$ru_prod    = esc_url( home_url( '/product/russia-companies-database/' ) );
	$sa_prod    = esc_url( home_url( '/product/saudi-arabia-companies-database/' ) );

	return array(
		array(
			'slug'     => 'what-is-a-b2b-email-database',
			'title'    => 'What Is a B2B Email Database and How Does It Work?',
			'seo_t'    => 'What Is a B2B Email Database & How Does It Work? (' . WWDH_DATA_YEAR . ')',
			'seo_d'    => 'Learn what a B2B email database is, which company fields it includes, how sales teams use it safely, and how to test a free sample before buying.',
			'content'  => '<p><strong>A B2B email database is a structured collection of business contact records—such as company names, work email addresses, phone numbers, and locations—used by sales and marketing teams to reach other businesses.</strong></p>'
				. '<h2>How a B2B Email Database Works</h2>'
				. '<p>Instead of spending weeks researching companies one by one, B2B teams download a spreadsheet (CSV or Excel) organised by country or industry and filter it by city, sector, or company profile. The filtered rows are then imported into a CRM or outreach tool for targeted email, phone, or multi-channel prospecting.</p>'
				. '<p>You can explore ready-made country files in our <a href="' . $biz_cat . '">Business Email Databases by Country</a> catalogue, or start with our dedicated <a href="' . $usa_hub . '">USA Business Email List</a> and <a href="' . $uk_hub . '">UK Business Email List</a> hubs.</p>'
				. '<h2>What Fields Are Typically Included?</h2>'
				. '<ul><li>Company or business name</li><li>Contact first name (where available)</li><li>Business email address</li><li>Office phone or mobile number</li><li>Street address, state/county, and country</li><li>Company website URL</li></ul>'
				. '<h2>Best Practices Before You Launch Outreach</h2>'
				. '<ul><li><strong>Inspect a sample first:</strong> Always <a href="' . $sample . '">request a free sample</a> to verify the columns match your CRM before paying.</li><li><strong>Segment before sending:</strong> Split your list by region and industry so every message is relevant to the recipient&rsquo;s business role.</li><li><strong>Follow local B2B laws:</strong> Identify your company clearly, include a one-click unsubscribe link, and review GDPR, PECR, and CAN-SPAM rules in our <a href="' . $compliance . '">B2B data compliance guide</a>.</li></ul>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>What is the difference between a B2B email database and a SaaS subscription tool?</h3>'
				. '<p>A downloadable B2B email database is a one-time purchase you own as a spreadsheet with no monthly seat fees or credit limits, whereas SaaS platforms charge recurring subscriptions.</p>'
				. '<h3>Can I test a B2B email database before buying?</h3>'
				. '<p>Yes. Reputable providers let you request free sample records so you can check the column structure, formatting, and relevance before placing an order.</p>'
				. '<h3>Which countries are most popular for B2B email lists?</h3>'
				. '<p>High-demand markets include the United States, United Kingdom, Canada, Australia, Germany, France, Netherlands, UAE, Saudi Arabia, and Singapore.</p>',
		),
		array(
			'slug'     => 'business-email-list-vs-consumer-email-list',
			'title'    => 'Business Email List vs Consumer Email List: Key Differences',
			'seo_t'    => 'Business Email List vs Consumer Email List: Key Differences',
			'seo_d'    => 'Compare B2B business email lists vs B2C consumer email lists across data fields, use cases, legal rules (GDPR, PECR, CAN-SPAM) and campaign results.',
			'content'  => '<p><strong>A business email list targets companies and professionals at work (B2B), whereas a consumer email list targets private individuals for personal purchases (B2C)—and the two carry very different data fields and legal rules.</strong></p>'
				. '<h2>Side-by-Side Comparison</h2>'
				. '<table><thead><tr><th>Factor</th><th>Business Email List (B2B)</th><th>Consumer Email List (B2C)</th></tr></thead><tbody>'
				. '<tr><td><strong>Audience</strong></td><td>Companies, buyers, managers, directors</td><td>Individual consumers and households</td></tr>'
				. '<tr><td><strong>Typical fields</strong></td><td>Company name, business email, office phone, address, website</td><td>Personal email, city/region, country</td></tr>'
				. '<tr><td><strong>Email domains</strong></td><td>Corporate domains (e.g. name@company.com)</td><td>Personal webmail (e.g. Gmail, Outlook, Yahoo)</td></tr>'
				. '<tr><td><strong>EU/UK legal rule</strong></td><td>Legitimate interest allowed for corporate subscribers under PECR/GDPR with clear opt-out</td><td>Prior opt-in consent generally required under GDPR and PECR</td></tr>'
				. '</tbody></table>'
				. '<h2>When to Choose a Business Email List</h2>'
				. '<p>Choose a <a href="' . $biz_cat . '">Business Email Database</a> if you sell software, wholesale goods, logistics, manufacturing supplies, consulting, or any product bought by organisations. B2B outreach works best with personalised, relevant offers sent in manageable batches.</p>'
				. '<h2>When to Choose a Consumer Email List</h2>'
				. '<p>Choose a <a href="' . $con_cat . '">Consumer Email List</a> for retail, hospitality, local services, or consumer promotions—only after verifying the consent and opt-out rules in each country you target. Read our <a href="' . $compliance . '">data compliance overview</a> before launching B2C campaigns.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Are legal rules stricter for consumer email lists than business email lists?</h3>'
				. '<p>Yes. In the EU and UK, GDPR and PECR generally require prior consent before emailing private individuals, whereas relevant B2B emails to corporate addresses may rely on legitimate interest with an easy opt-out.</p>'
				. '<h3>Can I buy both B2B and B2C lists by country?</h3>'
				. '<p>Yes. WorldWide DataHub organises both business databases and consumer email lists by country and region, with a free sample available before purchase.</p>',
		),
		array(
			'slug'     => 'how-to-verify-business-email-addresses',
			'title'    => 'How to Verify Business Email Addresses Before a Campaign',
			'seo_t'    => 'How to Verify Business Email Addresses Before a Campaign',
			'seo_d'    => 'Step-by-step checklist to verify business email addresses before sending B2B campaigns: syntax checks, MX records, SMTP verification, and bounce protection.',
			'content'  => '<p><strong>Verifying business email addresses before a campaign means checking syntax, domain DNS/MX records, and mailbox reachability so you avoid hard bounces and protect your sender reputation.</strong></p>'
				. '<h2>Why Email Verification Matters Before Every Send</h2>'
				. '<p>Business contacts change jobs, companies rebrand, and domains expire throughout the year. Sending to unverified addresses increases bounce rates, which can trigger spam filters at Google Workspace and Microsoft 365 and hurt deliverability for your entire domain.</p>'
				. '<h2>5-Step B2B Email Verification Checklist</h2>'
				. '<ol><li><strong>Deduplicate and clean formatting:</strong> Remove duplicate rows, trailing spaces, and malformed addresses in Excel or Google Sheets.</li><li><strong>Check domain &amp; MX records:</strong> Confirm each corporate domain is active and configured to receive mail.</li><li><strong>Run an SMTP verification pass:</strong> Use a reputable email-verification tool to flag invalid mailboxes, catch-all domains, and disposable addresses.</li><li><strong>Separate role-based addresses:</strong> Keep generic inboxes (<code>info@</code>, <code>sales@</code>) in a separate segment from direct contacts so you can tailor the copy.</li><li><strong>Warm up and send in batches:</strong> Start with smaller daily sends from a properly authenticated domain (SPF, DKIM, and DMARC configured).</li></ol>'
				. '<h2>Test Your Target Market With a Free Sample First</h2>'
				. '<p>Before buying any country list—whether our <a href="' . $de_prod . '">Germany Company Database</a>, <a href="' . $uk_prod . '">UK Company Database</a>, or <a href="' . $sa_prod . '">Saudi Arabia Companies Database</a>—you can <a href="' . $sample . '">request a free sample</a> and run your own verification check on the sample rows.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>How often should I verify a B2B email list?</h3>'
				. '<p>Verify any list right before launching a new campaign, and re-verify contacts that have not been emailed in the past 60 to 90 days.</p>'
				. '<h3>What is a catch-all business email domain?</h3>'
				. '<p>A catch-all domain accepts mail for any address at that domain, making it impossible to confirm an individual mailbox via SMTP alone. Send to catch-all addresses cautiously in small batches.</p>'
				. '<h3>Do I still need SPF, DKIM and DMARC if my list is verified?</h3>'
				. '<p>Yes. List verification reduces bounces, while SPF, DKIM, and DMARC authenticate your sending domain so receiving servers trust your messages.</p>',
		),
		array(
			'slug'     => 'what-information-is-included-in-a-company-database',
			'title'    => 'What Information Is Included in a Company Database?',
			'seo_t'    => 'What Information Is Included in a Company Database? (Fields Guide)',
			'seo_d'    => 'See the exact columns included in a B2B company database—business name, email, phone, address, and website—plus how to format and filter it for your CRM.',
			'content'  => '<p><strong>A B2B company database typically includes each business&rsquo;s name, contact name (where available), business email address, phone or mobile number, street address, state or region, and website URL in a CRM-ready spreadsheet.</strong></p>'
				. '<h2>Standard Columns in a Company Contact Database</h2>'
				. '<ul><li><strong>Business Name:</strong> The registered or trading name of the company.</li><li><strong>First Name / Contact:</strong> Contact person details where available.</li><li><strong>Email ID:</strong> Corporate email address for B2B outreach.</li><li><strong>Phone No. / Mobile:</strong> Office landline or business mobile number for sales calls or compliant SMS.</li><li><strong>Address &amp; State/Region:</strong> Physical location so you can filter by city, state, or regional territory.</li><li><strong>Fax &amp; Website:</strong> Additional reference fields to research a prospect before calling or emailing.</li></ul>'
				. '<h2>How Sales &amp; Marketing Teams Use These Fields</h2>'
				. '<p>Having both email and phone/location columns in one file lets you run coordinated outreach—filtering by city for local reps, checking company websites to personalise first lines, and syncing directly into HubSpot, Salesforce, Zoho, or Pipedrive.</p>'
				. '<p>Explore live country databases to see listed volumes and prices, including our <a href="' . $ru_prod . '">Russia Companies Database</a>, <a href="' . $de_hub . '">Germany Business Email List</a>, <a href="' . $uk_hub . '">UK Business Email List</a>, <a href="' . $usa_hub . '">USA Business Email List</a>, and <a href="' . $sa_hub . '">Saudi Arabia Email List</a>.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>What file format are company databases delivered in?</h3>'
				. '<p>Databases are delivered as downloadable spreadsheet files compatible with Microsoft Excel, Google Sheets, and all major CRM import tools.</p>'
				. '<h3>Can I see the exact columns before paying?</h3>'
				. '<p>Yes. You can <a href="' . $sample . '">request a free sample</a> for any country or niche database to inspect the exact columns before you buy.</p>'
				. '<h3>Does every row have every single field filled?</h3>'
				. '<p>Fields are populated wherever available for a given business; requesting a free sample is the best way to check field fill rates for your target country.</p>',
		),
	);
}

add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_m2_blogs_v1' ) ) {
		return;
	}
	$all_ok = true;
	foreach ( wwdh_m2_blog_articles() as $art ) {
		$existing = get_page_by_path( $art['slug'], OBJECT, 'post' );
		if ( $existing ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_title'     => $art['title'],
			'post_name'      => $art['slug'],
			'post_content'   => $art['content'],
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		), true );
		if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
			update_post_meta( $post_id, '_yoast_wpseo_title', $art['seo_t'] );
			update_post_meta( $post_id, '_yoast_wpseo_metadesc', $art['seo_d'] );
		} else {
			$all_ok = false;
		}
	}
	if ( $all_ok ) {
		update_option( 'wwdh_m2_blogs_v1', '1', false );
	}
}, 25 );

/*
 * Blog-to-commercial internal linking & related guides box (SEO plan section 7:
 * Blog -> Hub / Product / Category, plus cross-links between guides).
 */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$current_slug = get_post_field( 'post_name', get_queried_object_id() );
	$guides       = array(
		'what-is-a-b2b-email-database'                       => 'What Is a B2B Email Database and How Does It Work?',
		'business-email-list-vs-consumer-email-list'         => 'Business Email List vs Consumer Email List: Key Differences',
		'how-to-verify-business-email-addresses'             => 'How to Verify Business Email Addresses Before a Campaign',
		'what-information-is-included-in-a-company-database' => 'What Information Is Included in a Company Database?',
		'how-to-evaluate-b2b-contact-database-quality'       => 'How to Evaluate the Quality of a B2B Contact Database',
		'free-vs-paid-business-email-lists'                  => 'Free vs Paid Business Email Lists: What You Actually Get',
		'buying-mobile-number-list-sms-marketing-rules'      => 'Buying a Mobile Number List for SMS Marketing: Rules by Country',
		'gdpr-pecr-can-spam-b2b-email-marketing'             => 'GDPR, PECR and CAN-SPAM: Responsible B2B Email Marketing',
	);
	$links = '';
	foreach ( $guides as $slug => $label ) {
		if ( $slug === $current_slug ) {
			continue;
		}
		$links .= '<li><a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	$box  = '<aside class="wwdh-blog-cta">';
	$box .= '<h3>Explore Ready-Made Databases &amp; Free Samples</h3>';
	$box .= '<p>Compare country-wise <a href="' . esc_url( home_url( '/product-category/global-business-data/' ) ) . '">Business Email Databases</a> and <a href="' . esc_url( home_url( '/product-category/global-consumer-data/' ) ) . '">Consumer Email Lists</a>, or start with a popular country hub: '
		. '<a href="' . esc_url( home_url( '/usa-email-list/' ) ) . '">USA</a> &middot; '
		. '<a href="' . esc_url( home_url( '/uk-email-list/' ) ) . '">UK</a> &middot; '
		. '<a href="' . esc_url( home_url( '/australia-email-list/' ) ) . '">Australia</a> &middot; '
		. '<a href="' . esc_url( home_url( '/canada-email-list/' ) ) . '">Canada</a> &middot; '
		. '<a href="' . esc_url( home_url( '/germany-email-list/' ) ) . '">Germany</a> &middot; '
		. '<a href="' . esc_url( home_url( '/france-email-list/' ) ) . '">France</a> &middot; '
		. '<a href="' . esc_url( home_url( '/netherlands-email-list/' ) ) . '">Netherlands</a> &middot; '
		. '<a href="' . esc_url( home_url( '/uae-email-list/' ) ) . '">UAE</a> &middot; '
		. '<a href="' . esc_url( home_url( '/saudi-arabia-email-list/' ) ) . '">Saudi Arabia</a> &middot; '
		. '<a href="' . esc_url( home_url( '/singapore-email-list/' ) ) . '">Singapore</a>.</p>';
	$box .= '<p><a class="wwdh-blog-cta-btn" href="' . esc_url( home_url( '/contact-us/' ) ) . '">Request a Free Sample &rarr;</a></p>';
	if ( $links ) {
		$box .= '<p class="wwdh-blog-rel-title"><strong>Related guides:</strong></p><ul class="wwdh-blog-rel">' . $links . '</ul>';
	}
	$box .= '</aside>';
	return $content . $box;
}, 20 );

add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	echo '<style>'
		. '.wwdh-blog-cta{margin:32px 0 12px;padding:22px 20px;background:#f8fafc;border:1px solid #e5e7eb;border-left:4px solid #fc6543;border-radius:8px}'
		. '.wwdh-blog-cta h3{margin:0 0 8px;font-size:19px;color:#0b1a3a}'
		. '.wwdh-blog-cta p{margin:0 0 12px;color:#374151;line-height:1.6;font-size:14.5px}'
		. '.wwdh-blog-cta a{color:#fc6543;font-weight:600}'
		. '.wwdh-blog-cta-btn{display:inline-block;background:#fc6543;color:#fff!important;padding:9px 18px;border-radius:40px;text-decoration:none!important}'
		. '.wwdh-blog-cta-btn:hover{background:#e55230}'
		. '.wwdh-blog-rel-title{margin:10px 0 6px!important}'
		. '.wwdh-blog-rel{margin:0;padding-left:18px}.wwdh-blog-rel li{margin:4px 0}'
		. '</style>' . "\n";
}, 99 );
