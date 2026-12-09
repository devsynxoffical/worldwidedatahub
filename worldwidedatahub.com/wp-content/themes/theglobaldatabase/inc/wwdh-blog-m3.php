<?php
/**
 * Month 3 Blog SEO (SEO plan sections 6 & 9):
 * Idempotently publishes Blog Articles 5 to 8 (never duplicates or overwrites
 * existing posts), each with a 1-sentence direct answer at the top, verifiable
 * claims only, contextual links to commercial pages, Yoast SEO metadata,
 * automatic Article schema (via wwdh-blog-m2.php), automatic FAQPage schema
 * (via wwdh-aeo.php), and automatic IndexNow ping.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_m3_blog_articles() {
	$biz_cat    = esc_url( home_url( '/product-category/global-business-data/' ) );
	$usa_hub    = esc_url( home_url( '/usa-email-list/' ) );
	$uk_hub     = esc_url( home_url( '/uk-email-list/' ) );
	$de_hub     = esc_url( home_url( '/germany-email-list/' ) );
	$uae_hub    = esc_url( home_url( '/uae-email-list/' ) );
	$sa_hub     = esc_url( home_url( '/saudi-arabia-email-list/' ) );
	$compliance = esc_url( home_url( '/b2b-data-compliance/' ) );
	$about      = esc_url( home_url( '/about-us/' ) );
	$sample     = esc_url( home_url( '/contact-us/' ) );
	$qatar_mob  = esc_url( home_url( '/product/qatar-mobile-numbers-database/' ) );
	$saudi_prod = esc_url( home_url( '/product/saudi-arabia-companies-database/' ) );
	$afgh_prod  = esc_url( home_url( '/product/afghanistan-companies-database/' ) );
	$whatsapp   = esc_url( home_url( '/whatsapp-mobile-number-database-free-download/' ) );

	return array(
		array(
			'slug'    => 'how-to-evaluate-b2b-contact-database-quality',
			'title'   => 'How to Evaluate the Quality of a B2B Contact Database',
			'seo_t'   => 'How to Evaluate the Quality of a B2B Contact Database (' . WWDH_DATA_YEAR . ')',
			'seo_d'   => 'Learn 6 practical ways to check B2B contact database quality before buying: sample testing, field completeness, domain checks, bounce testing and pricing clarity.',
			'content' => '<p><strong>The most reliable way to evaluate a B2B contact database is to inspect a free sample file for field completeness, corporate email domains, regional relevance, and live SMTP reachability before paying for the full list.</strong></p>'
				. '<h2>6 Practical Checks Before Buying Any B2B Database</h2>'
				. '<ol>'
				. '<li><strong>Request a free sample first:</strong> Never buy a blind list. A transparent provider will send sample rows so you can inspect formatting, encoding, and column layout in Excel or Google Sheets.</li>'
				. '<li><strong>Check field completeness:</strong> Verify that essential columns—Business Name, Email ID, Phone Number, Address/Region, and Website—are populated cleanly without broken delimiters.</li>'
				. '<li><strong>Look at email domain mix:</strong> Quality B2B lists contain real company domains alongside business contacts rather than random personal webmail addresses.</li>'
				. '<li><strong>Run a quick verification test on the sample:</strong> Check DNS/MX records and run an email verification check on sample rows to estimate deliverability in your target country.</li>'
				. '<li><strong>Confirm pricing &amp; delivery terms:</strong> Look for clear one-time pricing with instant download and no hidden recurring seat charges.</li>'
				. '<li><strong>Verify compliance transparency:</strong> Reputable providers clearly explain lawful use under GDPR, PECR, and CAN-SPAM rather than making unrealistic promises.</li>'
				. '</ol>'
				. '<h2>Test Country Hubs With a Free Sample</h2>'
				. '<p>You can inspect real sample rows across our top country hubs—including our <a href="' . $usa_hub . '">USA Business Email List</a>, <a href="' . $uk_hub . '">UK Business Email List</a>, <a href="' . $de_hub . '">Germany Business Email List</a>, and <a href="' . $uae_hub . '">UAE Email List</a>—or <a href="' . $sample . '">request a custom sample</a> for any country or industry.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Why should I distrust providers that claim 100% email accuracy?</h3>'
				. '<p>Business contacts change roles, companies close, and mail servers change continuously. No static list can be 100% bounce-free forever, which is why inspecting a sample and verifying before sending is standard best practice.</p>'
				. '<h3>How many sample records do I need to evaluate a database?</h3>'
				. '<p>Even 10 to 50 representative sample rows are enough to check column formatting, field fill rates, country accuracy, and domain quality before ordering.</p>'
				. '<h3>Does a larger record count always mean a better B2B list?</h3>'
				. '<p>No. A focused, well-structured list covering your exact target country and industry typically outperforms a bloated, unfiltered spreadsheet.</p>',
		),
		array(
			'slug'    => 'free-vs-paid-business-email-lists',
			'title'   => 'Free vs Paid Business Email Lists: What You Actually Get',
			'seo_t'   => 'Free vs Paid Business Email Lists: What You Actually Get',
			'seo_d'   => 'Compare free business email lists and PDFs against paid B2B databases: coverage, bounce rates, formatting, and how to use a free sample safely before buying.',
			'content' => '<p><strong>Free business email lists found online are usually outdated, heavily recycled, or incomplete, whereas a paid B2B database—tested via a free sample first—gives you structured, CRM-ready company records for a single one-time price.</strong></p>'
				. '<h2>Free Lists vs. Paid B2B Databases: Side-by-Side</h2>'
				. '<table><thead><tr><th>Factor</th><th>Free Public Lists / PDFs</th><th>Paid Country Database (With Free Sample)</th></tr></thead><tbody>'
				. '<tr><td><strong>Format</strong></td><td>Often unstructured PDFs or messy scraped tables</td><td>Clean Excel / CSV ready for CRM import</td></tr>'
				. '<tr><td><strong>Saturation</strong></td><td>Downloaded and spammed by thousands of senders</td><td>Structured by country/industry with clear fields</td></tr>'
				. '<tr><td><strong>Bounce risk</strong></td><td>High (stale domains &amp; spam traps)</td><td>Testable via free sample + pre-send verification</td></tr>'
				. '<tr><td><strong>Coverage</strong></td><td>Random handful of companies</td><td>Full country or regional business coverage</td></tr>'
				. '</tbody></table>'
				. '<h2>The Smart Middle Ground: Start With a Free Sample</h2>'
				. '<p>If you are searching for a free business email list to test a market, the safest approach is to <a href="' . $sample . '">request a free sample list</a> from a real catalogue. You get to inspect the exact columns and data quality at zero cost, and only upgrade to the full country file—such as our <a href="' . $biz_cat . '">Business Email Databases by Country</a>, <a href="' . $usa_hub . '">USA Email List</a>, or <a href="' . $uk_hub . '">UK Email List</a>—once you confirm it fits your campaign.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Can I download a free sample before paying for a full email list?</h3>'
				. '<p>Yes. WorldWide DataHub provides free sample records on request so you can check the spreadsheet columns and country relevance before buying.</p>'
				. '<h3>Why do free email list PDFs hurt email deliverability?</h3>'
				. '<p>Publicly posted free lists are often years old, full of dead mailboxes and spam traps, and already flagged by spam filters—leading to high bounce rates and domain blacklisting.</p>'
				. '<h3>Are paid B2B databases a subscription or a one-time payment?</h3>'
				. '<p>At WorldWide DataHub, every ready-made country database is a one-time payment with instant email download and no recurring subscription.</p>',
		),
		array(
			'slug'    => 'buying-mobile-number-list-sms-marketing-rules',
			'title'   => 'Buying a Mobile Number List for SMS Marketing: Rules by Country',
			'seo_t'   => 'Buying a Mobile Number List for SMS Marketing: Rules by Country',
			'seo_d'   => 'Understand SMS, telemarketing and WhatsApp outreach rules by country before buying a mobile number list—covering GDPR/PECR, TCPA, DND registries and opt-outs.',
			'content' => '<p><strong>Before running SMS, WhatsApp, or telemarketing campaigns with a mobile number list, you must follow the telecom, consent, and Do-Not-Call (DND) laws of each destination country.</strong></p>'
				. '<h2>Key Mobile &amp; SMS Rules by Region</h2>'
				. '<ul>'
				. '<li><strong>European Union &amp; United Kingdom (GDPR &amp; PECR):</strong> Prior opt-in consent is required for SMS and WhatsApp marketing to individuals and sole traders. For B2B phone calls in the UK, numbers must be screened against the Corporate TPS and TPS registries.</li>'
				. '<li><strong>United States (TCPA):</strong> Automated SMS or autodialed calls to mobile numbers generally require prior express written consent, clear sender identification, and immediate STOP opt-out handling.</li>'
				. '<li><strong>Middle East / GCC (UAE, Saudi Arabia, Qatar):</strong> Telecom regulators (such as TDRA in the UAE, CST in Saudi Arabia, and CRA in Qatar) enforce sender-ID registration, local DND lists, and permitted sending hours.</li>'
				. '<li><strong>Asia-Pacific (Singapore, Australia, India):</strong> Singapore (PDPA/DNC), Australia (Spam Act 2003), and India (TRAI DLT/DND) require screening against national Do-Not-Call registries and registered SMS templates.</li>'
				. '</ul>'
				. '<h2>Explore Country Mobile &amp; Business Phone Databases</h2>'
				. '<p>If you are running compliant B2B outreach or regional sales calling, explore our country databases—including <a href="' . $saudi_prod . '">Saudi Arabia Companies Database</a>, <a href="' . $qatar_mob . '">Qatar Mobile Numbers Database</a>, <a href="' . $afgh_prod . '">Afghanistan Companies Database</a>, and our <a href="' . $whatsapp . '">WhatsApp Mobile Number Database</a>—and <a href="' . $sample . '">request a free sample</a> before ordering.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Can I send unsolicited WhatsApp blasts to EU or UK consumers?</h3>'
				. '<p>No. Unsolicited bulk messaging to EU or UK consumers violates GDPR, PECR, and WhatsApp&rsquo;s Business Messaging Policy. Always obtain valid consent and honour opt-outs immediately.</p>'
				. '<h3>What should I do before calling or texting a country mobile list?</h3>'
				. '<p>Verify the country&rsquo;s Do-Not-Call (DND/TPS) registry requirements, register an approved sender ID where required, and include a clear opt-out instruction in every message.</p>'
				. '<h3>Can I preview a country mobile number list before buying?</h3>'
				. '<p>Yes. Click Request Sample on any product page or use our contact form to inspect sample rows before placing an order.</p>',
		),
		array(
			'slug'    => 'gdpr-pecr-can-spam-b2b-email-marketing',
			'title'   => 'GDPR, PECR and CAN-SPAM: Responsible B2B Email Marketing',
			'seo_t'   => 'GDPR, PECR & CAN-SPAM: Responsible B2B Email Marketing Guide',
			'seo_d'   => 'Practical guide to lawful B2B email marketing under EU GDPR, UK PECR and US CAN-SPAM: legitimate interest, sender identity, opt-outs and data hygiene.',
			'content' => '<p><strong>Responsible B2B email marketing is lawful across major markets when you target relevant business roles, identify your company transparently, honour opt-outs immediately, and follow the specific rules of GDPR, PECR, and CAN-SPAM.</strong></p>'
				. '<h2>How the Three Major Frameworks Compare for B2B</h2>'
				. '<ul>'
				. '<li><strong>EU GDPR &amp; ePrivacy:</strong> B2B outreach must rely on a valid lawful basis (often legitimate interest where national law permits), provide clear privacy notice details, and offer an easy opt-out. National member-state rules vary (for example, Germany&rsquo;s UWG is stricter than France&rsquo;s CNIL B2B guidance).</li>'
				. '<li><strong>UK GDPR &amp; PECR:</strong> Emails to corporate subscribers (limited companies, PLCs, LLPs, public bodies) are permitted without prior opt-in when relevant to the recipient&rsquo;s work role, with clear sender identification and an unsubscribe link. Sole traders and partnerships are treated like consumers and require consent.</li>'
				. '<li><strong>US CAN-SPAM Act:</strong> Permits commercial B2B email without prior opt-in provided headers and subject lines are truthful, a valid physical postal address is included, and unsubscribe requests are honoured within 10 business days.</li>'
				. '</ul>'
				. '<h2>5 Rules for Clean, Compliant B2B Campaigns</h2>'
				. '<ol><li>Keep outreach strictly relevant to the recipient&rsquo;s industry and job role.</li><li>Identify your business name, physical address, and reply-to email clearly.</li><li>Include a one-click unsubscribe link and maintain a permanent suppression list.</li><li>Verify addresses before sending to keep bounce rates low.</li><li>Never market to EU/UK consumers without documented opt-in consent.</li></ol>'
				. '<p>For full details, see our <a href="' . $compliance . '">B2B Data Compliance Guide</a>, learn more on our <a href="' . $about . '">About WorldWide DataHub</a> page, or explore country hubs for <a href="' . $uk_hub . '">UK</a>, <a href="' . $de_hub . '">Germany</a>, <a href="' . $usa_hub . '">USA</a>, and <a href="' . $sa_hub . '">Saudi Arabia</a>.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Is cold B2B email legal under UK GDPR and PECR?</h3>'
				. '<p>Yes, for corporate subscribers (such as limited companies) when the offer is relevant to their business role, you identify your company clearly, and you provide an easy opt-out in every message.</p>'
				. '<h3>Does CAN-SPAM require opt-in consent before sending B2B emails in the US?</h3>'
				. '<p>No. CAN-SPAM is an opt-out law—you may send commercial B2B emails as long as you use honest headers and subject lines, include your physical business address, and honour opt-out requests promptly.</p>'
				. '<h3>Does this article constitute legal advice?</h3>'
				. '<p>No. This guide is an educational overview—always confirm current national regulations or consult a qualified privacy adviser for your specific jurisdiction.</p>',
		),
	);
}

add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_m3_blogs_v1' ) ) {
		return;
	}
	$all_ok = true;
	foreach ( wwdh_m3_blog_articles() as $art ) {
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
		update_option( 'wwdh_m3_blogs_v1', '1', false );
	}
}, 26 );

/* Assign all 8 Month 2-3 SEO guides to the 'blog' category (out of Uncategorized). */
add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_blogs_cat_v1' ) ) {
		return;
	}
	$blog_cat = get_category_by_slug( 'blog' );
	if ( ! $blog_cat || is_wp_error( $blog_cat ) ) {
		return;
	}
	$slugs = array(
		'what-is-a-b2b-email-database',
		'business-email-list-vs-consumer-email-list',
		'how-to-verify-business-email-addresses',
		'what-information-is-included-in-a-company-database',
		'how-to-evaluate-b2b-contact-database-quality',
		'free-vs-paid-business-email-lists',
		'buying-mobile-number-list-sms-marketing-rules',
		'gdpr-pecr-can-spam-b2b-email-marketing',
	);
	foreach ( $slugs as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $p && ! is_wp_error( $p ) ) {
			wp_set_post_categories( $p->ID, array( (int) $blog_cat->term_id ), false );
		}
	}
	update_option( 'wwdh_blogs_cat_v1', '1', false );
}, 30 );
