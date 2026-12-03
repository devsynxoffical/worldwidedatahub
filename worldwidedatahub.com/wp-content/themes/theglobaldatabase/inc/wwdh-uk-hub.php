<?php
/**
 * UK country hub page (/uk-email-list/) — SEO plan Tier 2 / #2 market by impressions.
 *
 * Ensures the published WordPress page `uk-email-list` exists with the
 * `template-data-landing.php` template and Yoast SEO metadata so it works
 * without manual wp-admin setup, while never overwriting edits if the page
 * already exists.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_uk_hub_content() {
	$uk_product = esc_url( home_url( '/product/united-kingdom-company-database-2/' ) );
	$compliance = esc_url( home_url( '/b2b-data-compliance/' ) );
	$usa        = esc_url( home_url( '/usa-email-list/' ) );
	$germany    = esc_url( home_url( '/germany-email-list/' ) );
	$france     = esc_url( home_url( '/france-email-list/' ) );
	$nl         = esc_url( home_url( '/netherlands-email-list/' ) );
	$canada     = esc_url( home_url( '/canada-email-list/' ) );
	$aus        = esc_url( home_url( '/australia-email-list/' ) );

	return '<section class="lp-hero"><div class="lp-container"><div class="lp-hero-grid">'
		. '<div>'
		. '<div class="lp-breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a> &rsaquo; <a href="' . esc_url( home_url( '/product-category/global-business-data/' ) ) . '">Business Email Data</a> &rsaquo; United Kingdom</div>'
		. '<h1>UK Business Email List &amp; <span>Company Database</span></h1>'
		. '<p class="lp-lead">Reach British companies and decision-makers across England, Scotland, Wales and Northern Ireland. One-time purchase with instant download and a free sample before you buy.</p>'
		. '<ul class="lp-checks">'
		. '<li>Company name, business email &amp; phone</li>'
		. '<li>Address, city, county &amp; website</li>'
		. '<li>One-time payment — no subscription</li>'
		. '<li>Free sample records before buying</li>'
		. '</ul>'
		. '<div class="lp-hero-ctas">'
		. '<a class="lp-btn lp-btn-primary" href="#lead-form">Request Free UK Sample <i class="fa fa-arrow-right" aria-hidden="true"></i></a>'
		. '<a class="lp-btn lp-btn-ghost" href="' . $uk_product . '">View Ready-Made UK Database</a>'
		. '</div>'
		. '</div>'
		. '<div>[wwdh_lead_form country="United Kingdom" title="Get a Free UK Sample List" button="Send my free UK sample"]</div>'
		. '</div></div></section>'

		. '<div class="lp-trust"><div class="lp-container"><div class="lp-trust-grid">'
		. '<div class="lp-trust-item"><i class="fa fa-building" aria-hidden="true"></i><div><strong>UK-Wide Coverage</strong><span>London, Manchester, Birmingham, Leeds, Glasgow &amp; more</span></div></div>'
		. '<div class="lp-trust-item"><i class="fa fa-file-excel-o" aria-hidden="true"></i><div><strong>CRM-Ready Format</strong><span>Opens directly in Excel, Google Sheets, HubSpot &amp; Salesforce</span></div></div>'
		. '<div class="lp-trust-item"><i class="fa fa-bolt" aria-hidden="true"></i><div><strong>Instant Delivery</strong><span>Download link emailed immediately after card checkout</span></div></div>'
		. '<div class="lp-trust-item"><i class="fa fa-check-circle" aria-hidden="true"></i><div><strong>Sample First</strong><span>Inspect real UK sample records before you spend a penny</span></div></div>'
		. '</div></div></div>'

		. '<section class="lp-section"><div class="lp-container">'
		. '<div class="lp-head"><span class="lp-eyebrow">What is included</span><h2>Built for B2B Sales, Outreach &amp; Market Research in the UK</h2><p>Whether you sell software, financial services, logistics or wholesale goods into the British market, our UK company database gives your team structured business contact details ready for outreach.</p></div>'
		. '<div class="lp-cards">'
		. '<div class="lp-card lp-reveal"><div class="lp-ico"><i class="fa fa-address-card-o" aria-hidden="true"></i></div><h3>Complete Company Fields</h3><p>Includes Business Name, Contact Name (where available), Business Email ID, Phone Number, Street Address, Town/County and Website URL.</p></div>'
		. '<div class="lp-card lp-reveal"><div class="lp-ico"><i class="fa fa-map-marker" aria-hidden="true"></i></div><h3>Major UK Commercial Hubs</h3><p>Covers Greater London, South East, West Midlands, Greater Manchester, Yorkshire, Scotland, Wales and Northern Ireland.</p></div>'
		. '<div class="lp-card lp-reveal"><div class="lp-ico"><i class="fa fa-sliders" aria-hidden="true"></i></div><h3>Ready-Made or Custom</h3><p>Order the complete <a href="' . $uk_product . '">UK Company Database</a> instantly online, or use the form above to request a custom segment by industry or job role.</p></div>'
		. '</div></div></section>'

		. '<section class="lp-section lp-section-alt"><div class="lp-container">'
		. '<div class="lp-head"><span class="lp-eyebrow">Order options</span><h2>Choose How You Want Your UK Business Data</h2></div>'
		. '<div class="lp-steps">'
		. '<div class="lp-step lp-reveal"><h3>1. Request a Free Sample</h3><p>Tell us your target UK sector or open the ready-made UK database page to review sample rows first.</p></div>'
		. '<div class="lp-step lp-reveal"><h3>2. Check Fields &amp; Fit</h3><p>Verify the spreadsheet layout, fields and regional fit with your CRM or outreach workflow.</p></div>'
		. '<div class="lp-step lp-reveal"><h3>3. One-Time Secure Checkout</h3><p>Pay once securely by card via Stripe — no recurring seats, credits or annual lock-in contracts.</p></div>'
		. '<div class="lp-step lp-reveal"><h3>4. Instant Download</h3><p>Receive your download link by email right after payment confirmation, or receive your custom quote within 1 business day.</p></div>'
		. '</div>'
		. '<div style="margin-top:32px" class="lp-note"><h3>UK GDPR &amp; PECR Compliance Note</h3><p>Under UK GDPR and the Privacy and Electronic Communications Regulations (PECR), B2B email marketing to corporate subscribers (such as <code>@company.co.uk</code> addresses) is permitted on a legitimate-interest basis when relevant to the recipient&rsquo;s business role, provided you clearly identify your company, include a simple opt-out in every message, and screen phone campaigns against the Corporate TPS / TPS registries. Sole traders and partnerships are treated like consumers under PECR. Read our <a href="' . $compliance . '">B2B data compliance guide</a>.</p></div>'
		. '</div></section>'

		. '<section class="lp-section"><div class="lp-container">'
		. '<div class="lp-head"><span class="lp-eyebrow">FAQ</span><h2>UK Business Email List — Frequently Asked Questions</h2></div>'
		. '<div class="lp-faq">'
		. '<details class="lp-faq-item" open><summary>What fields are included in the UK business email list?</summary><div class="lp-faq-a">Records include Business Name, Contact First Name (where available), Address, County/Region, Business Email Address, Phone Number and Website. You can check the exact column layout with a free sample before buying.</div></details>'
		. '<details class="lp-faq-item"><summary>Can I download the UK company database immediately?</summary><div class="lp-faq-a">Yes. You can purchase the ready-made <a href="' . $uk_product . '">United Kingdom Company Database</a> directly through our online checkout and receive an instant email download link once payment is confirmed.</div></details>'
		. '<details class="lp-faq-item"><summary>Can I request a free sample of UK business contacts first?</summary><div class="lp-faq-a">Yes. Fill in the sample request form at the top of this page (or click Request Sample on the UK product page) and our team will email you a free sample file within one business day.</div></details>'
		. '<details class="lp-faq-item"><summary>Is it legal to email UK businesses under UK GDPR and PECR?</summary><div class="lp-faq-a">Under PECR and UK GDPR, sending relevant B2B marketing emails to corporate email addresses (limited companies, PLCs, LLPs and public bodies) is lawful when you have a legitimate business interest, identify your organisation clearly, and provide an easy unsubscribe link in every email. Sole traders and individuals require prior consent.</div></details>'
		. '<details class="lp-faq-item"><summary>Is this a one-time payment or a monthly subscription?</summary><div class="lp-faq-a">Every WorldWide DataHub database is a one-time payment with no recurring subscription fees.</div></details>'
		. '</div></div></section>'

		. '<section class="lp-section lp-section-alt"><div class="lp-container">'
		. '<div class="lp-head"><span class="lp-eyebrow">Explore nearby &amp; English-speaking markets</span><h2>Related Country Email Lists</h2></div>'
		. '<div class="lp-links">'
		. '<a href="' . $uk_product . '">UK Company Database (Shop)</a>'
		. '<a href="' . $usa . '">USA Business Email List</a>'
		. '<a href="' . $canada . '">Canada Business Email List</a>'
		. '<a href="' . $aus . '">Australia Business Email List</a>'
		. '<a href="' . $germany . '">Germany Business Email List</a>'
		. '<a href="' . $france . '">France Email List</a>'
		. '<a href="' . $nl . '">Netherlands Email List</a>'
		. '</div>'
		. '<div style="margin-top:36px" class="lp-cta"><div><h2>Ready to preview the UK Business Email List?</h2><p>Request a free sample now or open the ready-made UK database in our store.</p></div><a class="lp-btn" href="#lead-form">Get Free UK Sample</a></div>'
		. '</div></section>'

		. '<div class="lp-sticky"><a class="lp-btn lp-btn-primary" href="#lead-form">Free UK Sample</a><a class="lp-btn lp-btn-outline" href="' . $uk_product . '">Buy UK List</a></div>';
}

add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_uk_hub_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'uk-email-list', OBJECT, 'page' );
	if ( ! $existing ) {
		$page_id = wp_insert_post( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => 'UK Business Email List & Company Database',
			'post_name'      => 'uk-email-list',
			'post_content'   => wwdh_uk_hub_content(),
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		), true );
		if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
			update_post_meta( $page_id, '_wp_page_template', 'template-data-landing.php' );
			update_post_meta( $page_id, '_yoast_wpseo_title', 'UK Business Email List ' . WWDH_DATA_YEAR . ' – UK Company Database' );
			update_post_meta( $page_id, '_yoast_wpseo_metadesc', 'UK business email list and company database with British company names, business emails and phone numbers. One-time purchase, instant download, free sample.' );
			flush_rewrite_rules( false );
			update_option( 'wwdh_uk_hub_v1', '1', false );
		}
	} else {
		update_option( 'wwdh_uk_hub_v1', '1', false );
	}
}, 20 );
