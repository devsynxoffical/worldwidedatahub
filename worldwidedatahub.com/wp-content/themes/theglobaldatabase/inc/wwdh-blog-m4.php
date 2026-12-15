<?php
/**
 * Phase 2 articles 9 to 12 (Week 4 and Days 31-60). Same rules as Months 2-3:
 * published once, never duplicates or overwrites an existing post, direct
 * answer first, no invented statistics, links to the commercial pages each
 * topic supports, Yoast title/description. Article and FAQPage schema and the
 * IndexNow ping come from wwdh-blog-m2.php and wwdh-aeo.php.
 *
 * Topic note: the plan's "How to Buy a Business Email List" already exists as
 * /how-to-buy-b2b-email-list-safely/, so article 9 covers business email lists
 * vs Whois databases instead (both are sold here, no page explains the choice).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_m4_blog_articles() {
	$u = function ( $p ) {
		return esc_url( home_url( $p ) );
	};
	$sample = $u( '/contact-us/' );

	return array(
		array(
			'slug'  => 'business-email-list-vs-whois-database',
			'title' => 'Business Email List vs Whois Database: Which One Do You Need?',
			'seo_t' => 'Business Email List vs Whois Database: Which to Buy',
			'seo_d' => 'Business email list or Whois database? Compare the fields, freshness, best uses and limits of each, and pick the right data for your outreach.',
			'content' => '<p><strong>Choose a business email list when you want to reach established companies by industry, city or job title. Choose a Whois database when you want to reach the owners of websites and domains, especially recently registered ones.</strong></p>'
				. '<h2>What is a business email list?</h2>'
				. '<p>A <a href="' . $u( '/what-is-a-b2b-email-list/' ) . '">business email list</a> is a set of company records: company name, business email, phone or mobile number, address, industry and website, sometimes with a contact name and job title. It is organised around companies, so you can filter it by country, region and sector. Examples are our <a href="' . $u( '/usa-email-list/' ) . '">USA business email list</a> and the <a href="' . $u( '/product-category/global-business-data/' ) . '">business data by region</a>.</p>'
				. '<h2>What is a Whois database?</h2>'
				. '<p>Whois is the public lookup system for domain registrations. A Whois database collects registration records: the domain name, the registrar, creation and expiry dates, and, where the registrant has not used privacy protection, the registrant name, organisation, email, phone and address. Since GDPR came into force in 2018, many registries and registrars redact personal registrant details, so the share of records with full contact fields varies by country and domain extension. Browse our <a href="' . $u( '/product-category/whois-database/' ) . '">Whois databases</a> by country.</p>'
				. '<h2>Side-by-side comparison</h2>'
				. '<table><thead><tr><th>Question</th><th>Business email list</th><th>Whois database</th></tr></thead><tbody>'
				. '<tr><td>Organised around</td><td>Companies</td><td>Domain names</td></tr>'
				. '<tr><td>Typical fields</td><td>Company, email, phone, address, industry, website</td><td>Domain, registrar, dates, registrant contact where published</td></tr>'
				. '<tr><td>Best filter</td><td>Country, industry, job title</td><td>Country, domain extension, registration date</td></tr>'
				. '<tr><td>Strength</td><td>Reaching established businesses in a sector</td><td>Spotting new businesses and websites early</td></tr>'
				. '<tr><td>Limit</td><td>Contacts change roles over time</td><td>Privacy redaction removes many personal fields</td></tr>'
				. '</tbody></table>'
				. '<h2>When a business email list is the better choice</h2>'
				. '<ul><li>You sell to a defined industry, such as manufacturers, restaurants or construction firms.</li>'
				. '<li>You need decision makers by role, for example a <a href="' . $u( '/cfo-email-list/' ) . '">CFO email list</a> or <a href="' . $u( '/hr-email-list/' ) . '">HR email list</a>.</li>'
				. '<li>You plan phone or WhatsApp follow-up and need business phone numbers.</li></ul>'
				. '<h2>When a Whois database is the better choice</h2>'
				. '<ul><li>You offer web design, hosting, SEO, logos or other services that a new website owner needs.</li>'
				. '<li>You want to reach businesses in their first weeks, before they appear in directories.</li>'
				. '<li>You research which companies own which domains in a market.</li></ul>'
				. '<h2>Can you combine them?</h2>'
				. '<p>Yes. Many agencies use Whois data to find new websites, then match the domain against a business list to add company details and a phone number. Match on the website domain, remove duplicates, and run an <a href="' . $u( '/how-to-verify-an-email-list/' ) . '">email list verification</a> pass before sending.</p>'
				. '<h2>Use either one lawfully</h2>'
				. '<p>The same rules apply to both: identify yourself, keep messages relevant to the recipient’s business, include a working opt-out and honour it. In the EU and UK that means GDPR and PECR; in the US, the CAN-SPAM Act. Our <a href="' . $u( '/gdpr-pecr-can-spam-b2b-email-marketing/' ) . '">guide to GDPR, PECR and CAN-SPAM</a> covers the details.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Is Whois data still available after GDPR?</h3>'
				. '<p>Domain, registrar and date fields are still published. Personal registrant details are often redacted, especially for individuals in the EU, while many company registrations still show organisation contact details.</p>'
				. '<h3>Which is better for B2B sales?</h3>'
				. '<p>For reaching established companies by industry or job title, a business email list. For reaching new website owners, a Whois database.</p>'
				. '<h3>Can I get a sample of each?</h3>'
				. '<p>Yes. <a href="' . $sample . '">Request a free sample</a> of any business list or Whois database before you buy.</p>',
		),
		array(
			'slug'  => 'mobile-number-database-country-phone-lists',
			'title' => 'Mobile Number Databases: How Country Phone Lists Are Built and Used',
			'seo_t' => 'Mobile Number Database: How Country Phone Lists Work',
			'seo_d' => 'How country mobile number lists are built, which fields they hold, how to check number quality, and the SMS, WhatsApp and Do Not Call rules by country.',
			'content' => '<p><strong>A mobile number database is a list of mobile numbers for one country, usually with a company or contact name, city and email. Providers build them from published business sources, format every number with its country code, and remove invalid entries. You use it for SMS, WhatsApp Business and calling campaigns, under each country’s marketing rules.</strong></p>'
				. '<h2>What a country mobile number list contains</h2>'
				. '<ul><li><strong>Mobile number</strong> in international format (for example +974 for Qatar or +94 for Sri Lanka).</li>'
				. '<li><strong>Name</strong> of the company or contact, and often the business category.</li>'
				. '<li><strong>Location:</strong> city or region.</li>'
				. '<li><strong>Email and website</strong> where available.</li></ul>'
				. '<p>Business mobile lists, such as the <a href="' . $u( '/product/qatar-mobile-numbers-database/' ) . '">Qatar mobile number list</a> or the <a href="' . $u( '/product/saudi-arabia-companies-database/' ) . '">Saudi Arabia companies database with mobiles</a>, are organised by company. Consumer lists are organised by individual and carry stricter consent rules.</p>'
				. '<h2>How country phone lists are built</h2>'
				. '<ol><li><strong>Collection</strong> from published business information: company websites, business directories, trade listings and other public sources.</li>'
				. '<li><strong>Formatting</strong> of every number to the international E.164 standard: plus sign, country code, then the national number without the leading zero.</li>'
				. '<li><strong>Validation</strong> against each country’s numbering plan, so landlines, short numbers and impossible prefixes are flagged.</li>'
				. '<li><strong>De-duplication</strong> so the same number does not appear twice.</li></ol>'
				. '<h2>How to check the quality of a mobile list</h2>'
				. '<ul><li>Ask for a free sample and check that numbers carry the correct country code and mobile prefixes.</li>'
				. '<li>Run an HLR (home location register) lookup on the sample to see which numbers are active on a network.</li>'
				. '<li>Check the city and category mix against your target market.</li></ul>'
				. '<h2>How mobile lists are used</h2>'
				. '<ul><li><strong>SMS campaigns</strong> through a bulk SMS provider with sender ID registration where required.</li>'
				. '<li><strong>WhatsApp Business</strong>, where Meta’s policies require that people have agreed to receive messages from you. See our <a href="' . $u( '/whatsapp-mobile-number-database-free-download/' ) . '">WhatsApp number list</a> page.</li>'
				. '<li><strong>Telemarketing and sales calls</strong> to businesses.</li></ul>'
				. '<h2>Do Not Call registers and SMS rules</h2>'
				. '<p>Many countries keep a register of numbers that must not receive marketing calls or texts, for example the US National Do Not Call Registry, the UK’s TPS and CTPS, Singapore’s DNC Registry and India’s NCPR under TRAI. Clean your list against the relevant register before you call or text, and always include a way to opt out. Our guide to <a href="' . $u( '/buying-mobile-number-list-sms-marketing-rules/' ) . '">SMS marketing rules by country</a> covers each market in more detail.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Is a free mobile number list download safe to use?</h3>'
				. '<p>Free downloads are usually old, unformatted and unvalidated. A free sample from a paid list lets you check quality before you pay.</p>'
				. '<h3>What format do mobile numbers come in?</h3>'
				. '<p>A spreadsheet with numbers in international format, ready for SMS platforms and CRMs.</p>'
				. '<h3>Which countries do you cover?</h3>'
				. '<p>Browse the <a href="' . $u( '/product-category/global-business-data/' ) . '">business databases by region</a>, including lists for <a href="' . $u( '/product/sri-lanka-mobile-number-database/' ) . '">Sri Lanka</a>, <a href="' . $u( '/product/afghanistan-companies-database/' ) . '">Afghanistan</a> and <a href="' . $u( '/product/pakistan-companies-database/' ) . '">Pakistan</a>, or <a href="' . $sample . '">ask for a country</a>.</p>',
		),
		array(
			'slug'  => 'choose-b2b-email-list-by-industry',
			'title' => 'How to Choose a B2B Email List by Industry',
			'seo_t' => 'How to Choose a B2B Email List by Industry (' . WWDH_DATA_YEAR . ')',
			'seo_d' => 'Pick the right B2B email list for your industry: define the sector with SIC or NAICS codes, choose job titles, size the list and test a sample first.',
			'content' => '<p><strong>To choose a B2B email list by industry, define your target sector precisely (ideally with SIC or NAICS codes), decide which job titles buy from you, narrow by country and company size, then test a free sample before you buy.</strong></p>'
				. '<h2>1. Define the industry precisely</h2>'
				. '<p>“Healthcare” or “construction” covers very different buyers. Industry classification codes help: SIC codes (used in the UK and US), NAICS codes (US, Canada and Mexico) and NACE codes (EU) split each sector into specific activities, such as general contractors versus building material suppliers. Write down the two or three sub-sectors you actually sell to.</p>'
				. '<h2>2. Choose the job titles that buy</h2>'
				. '<table><thead><tr><th>Industry</th><th>Typical buyers</th><th>Start here</th></tr></thead><tbody>'
				. '<tr><td>Manufacturing</td><td>Plant managers, procurement, operations directors</td><td><a href="' . $u( '/manufacturing-email-list/' ) . '">Manufacturing email list</a></td></tr>'
				. '<tr><td>Construction</td><td>Builders, contractors, project managers</td><td><a href="' . $u( '/construction-email-list/' ) . '">Construction email list</a></td></tr>'
				. '<tr><td>Real estate</td><td>Estate agents, brokers, developers</td><td><a href="' . $u( '/real-estate-email-list/' ) . '">Real estate agent email list</a></td></tr>'
				. '<tr><td>Hospitality</td><td>Restaurant owners and managers</td><td><a href="' . $u( '/restaurant-email-list/' ) . '">Restaurant email list</a></td></tr>'
				. '<tr><td>Healthcare</td><td>Doctors, clinic owners, hospital buyers</td><td><a href="' . $u( '/doctors-email-list/' ) . '">Doctors email list</a></td></tr>'
				. '<tr><td>Technology</td><td>CTOs, IT directors, founders</td><td><a href="' . $u( '/it-companies-email-list/' ) . '">IT companies email list</a></td></tr>'
				. '</tbody></table>'
				. '<p>If you sell across industries to one function, filter by role instead: the <a href="' . $u( '/hr-email-list/' ) . '">HR email list</a>, <a href="' . $u( '/cfo-email-list/' ) . '">CFO email list</a>, <a href="' . $u( '/ceo-email-list/' ) . '">CEO email list</a>, <a href="' . $u( '/cto-email-list/' ) . '">CTO email list</a> or <a href="' . $u( '/marketing-directors-email-list/' ) . '">marketing directors email list</a>.</p>'
				. '<h2>3. Narrow by country and company size</h2>'
				. '<p>Rules and buying habits differ by market, so start with one or two countries, for example the <a href="' . $u( '/usa-email-list/' ) . '">USA</a>, <a href="' . $u( '/uk-email-list/' ) . '">UK</a> or <a href="' . $u( '/germany-email-list/' ) . '">Germany</a>. Within a country, filter by city or region and, where available, by employee count, so a small agency is not pitched an enterprise product.</p>'
				. '<h2>4. Size the list to your team</h2>'
				. '<p>A list is only useful if you can work it. Estimate how many contacts your team can email and follow up each week, then buy a list that matches a few months of that capacity. A smaller, well-targeted list usually performs better than a large general one.</p>'
				. '<h2>5. Test a sample before you buy</h2>'
				. '<p>Ask for sample records from the exact segment you will buy. Check that companies really belong to your sub-sector, that emails use company domains and that phone numbers have the right country code. Our guide to <a href="' . $u( '/how-to-evaluate-b2b-contact-database-quality/' ) . '">evaluating database quality</a> lists the checks.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>Should I buy an industry list or a job-title list?</h3>'
				. '<p>Buy an industry list when your product serves one sector. Buy a job-title list when you serve one function in many sectors. Many buyers combine both, for example CFOs at manufacturers.</p>'
				. '<h3>Can a list be filtered by industry and city?</h3>'
				. '<p>Yes. <a href="' . $sample . '">Tell us the industry, city and titles</a> and we will send a matching sample and a price.</p>'
				. '<h3>What is a SIC code?</h3>'
				. '<p>A Standard Industrial Classification code is a number that identifies a company’s main business activity. It makes industry filters precise.</p>',
		),
		array(
			'slug'  => 'import-contact-database-into-crm',
			'title' => 'How to Import a Contact Database into Your CRM (Step by Step)',
			'seo_t' => 'How to Import a Contact Database into Your CRM',
			'seo_d' => 'Import a purchased contact database into your CRM: clean the file, save as UTF-8 CSV, map fields, remove duplicates, tag the source and verify before sending.',
			'content' => '<p><strong>To import a contact database into your CRM, clean the spreadsheet, save it as a UTF-8 CSV, map each column to a CRM field, remove duplicates, tag every record with its source, and verify emails before your first campaign.</strong></p>'
				. '<h2>Step 1: Clean the file</h2>'
				. '<ul><li>Keep one header row and one record per row.</li>'
				. '<li>Split full names into first and last name if your CRM uses separate fields.</li>'
				. '<li>Put phone numbers in international format (+country code), so dialers and SMS tools read them correctly.</li>'
				. '<li>Remove empty rows and columns you will not use.</li></ul>'
				. '<h2>Step 2: Save as UTF-8 CSV</h2>'
				. '<p>CRMs such as HubSpot, Salesforce, Zoho CRM and Pipedrive import CSV files. Save as “CSV UTF-8” so names with accents or non-Latin characters (German, Arabic, Portuguese) import without broken symbols.</p>'
				. '<h2>Step 3: Map fields</h2>'
				. '<table><thead><tr><th>Database column</th><th>Typical CRM field</th></tr></thead><tbody>'
				. '<tr><td>Company name</td><td>Company / Account name</td></tr>'
				. '<tr><td>Business email</td><td>Email</td></tr>'
				. '<tr><td>Phone / mobile</td><td>Phone / Mobile phone</td></tr>'
				. '<tr><td>Website</td><td>Company domain</td></tr>'
				. '<tr><td>City, country</td><td>City, Country</td></tr>'
				. '<tr><td>Industry</td><td>Industry</td></tr>'
				. '</tbody></table>'
				. '<p>Create custom fields for anything without a match before you import, rather than dropping the data.</p>'
				. '<h2>Step 4: Remove duplicates</h2>'
				. '<p>Most CRMs de-duplicate contacts by email address and companies by domain. Check for existing customers and open deals first, so a new campaign does not reach them by mistake.</p>'
				. '<h2>Step 5: Tag the source</h2>'
				. '<p>Add a “Lead source” value (for example the list name and purchase date) to every imported record. It lets you measure which list produces replies, meetings and sales, and makes it easy to remove the batch later.</p>'
				. '<h2>Step 6: Verify, then send in batches</h2>'
				. '<p>Run the email column through a verification tool before your first send. See <a href="' . $u( '/how-to-verify-an-email-list/' ) . '">how to verify an email list</a>. Start with small batches, watch bounces and replies, and keep a suppression list of everyone who opts out.</p>'
				. '<h2>Frequently asked questions</h2>'
				. '<h3>What file format do purchased databases come in?</h3>'
				. '<p>Spreadsheet formats that open in Excel or Google Sheets and save to CSV for any CRM.</p>'
				. '<h3>How many records can I import at once?</h3>'
				. '<p>It depends on the CRM and plan, so check your CRM’s import limits. Large files can be split into several CSVs.</p>'
				. '<h3>Where do I find a database to import?</h3>'
				. '<p>Browse <a href="' . $u( '/all-databases/' ) . '">all databases A to Z</a>, or start from the <a href="' . $u( '/buy-email-list/' ) . '">B2B email lists by country</a>, and <a href="' . $sample . '">request a free sample</a>.</p>',
		),
	);
}

add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_m4_blogs_v1' ) ) {
		return;
	}
	$all_ok   = true;
	$blog_cat = get_category_by_slug( 'blog' );
	foreach ( wwdh_m4_blog_articles() as $art ) {
		if ( get_page_by_path( $art['slug'], OBJECT, 'post' ) ) {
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
			'post_category'  => ( $blog_cat && ! is_wp_error( $blog_cat ) ) ? array( (int) $blog_cat->term_id ) : array(),
		), true );
		if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
			update_post_meta( $post_id, '_yoast_wpseo_title', $art['seo_t'] );
			update_post_meta( $post_id, '_yoast_wpseo_metadesc', $art['seo_d'] );
		} else {
			$all_ok = false;
		}
	}
	if ( $all_ok ) {
		update_option( 'wwdh_m4_blogs_v1', '1', false );
	}
}, 28 );
