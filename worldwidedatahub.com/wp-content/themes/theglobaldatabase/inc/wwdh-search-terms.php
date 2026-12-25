<?php
/**
 * Search-term coverage for list pages (25 Dec ranking review).
 *
 * Search Console shows these pages being found under other names for the
 * same product ("builders email list", "estate agent email database",
 * "Canadian email list") at positions 60 to 95. Each page gets one short
 * section and two FAQ items that use those names plainly, so the page says
 * in words that it is the thing being searched for.
 *
 * Only claims the pages already make are used: same data, filter by country
 * or industry, free sample before buying. No counts, no new promises.
 *
 * slug => array( heading, paragraph 1, paragraph 2, faq 1 q, faq 1 a, faq 2 q, faq 2 a )
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_search_terms_map() {
	return array(
		'construction-email-list' => array(
			'Builders email list, contractors list and construction mailing list',
			'Buyers look for this data under several names: builders email list, builders email addresses, construction company email addresses, construction email database and construction mailing list. They all describe the same thing: business contact records for companies in the construction sector.',
			'You can ask for one country only, for example a UK construction email database, or for several countries together. Tell us the trade (general builders, contractors or building suppliers) and the location in your sample request.',
			'Is a builders email list the same as a construction email list?',
			'Yes. A builders email list is a construction email list narrowed to building firms and contractors. Tell us you want builders only and we select those records.',
			'Can I get a construction email database for the UK only?',
			'Yes. Ask for the UK in your sample request and we send sample records for UK construction companies before you pay.',
		),
		'real-estate-email-list' => array(
			'Estate agent email list and real estate agent database',
			'In the UK, Ireland and Australia this data is usually called an estate agent email list or estate agent email database. In the USA and Canada it is a real estate agent email list or realtor list. It is the same product: business contact records for agencies, brokers and property developers.',
			'Choose the country you sell into and the type of firm you want to reach, and request a free sample first.',
			'Do you have an estate agent email list for the UK?',
			'Yes. Estate agents are the UK name for real estate agents. Ask for the UK in your sample request and we send sample records for UK agencies before you pay.',
			'Is an estate agent email database different from a real estate email list?',
			'No. The names differ by country. Both mean contact records for property agencies, brokers and developers.',
		),
		'doctors-email-list' => array(
			'Doctor email database and physician email list',
			'This list is also searched for as a doctor email database, email lists for doctors, a physician email list or a medical practice mailing list. All of these mean business contact records for doctors, clinics and medical practices.',
			'Tell us the country and, if you need it, the type of practice, and request a free sample before you buy.',
			'Is a doctor email database the same as a doctors email list?',
			'Yes. Both names describe the same business contact records for doctors, clinics and medical practices.',
			'Can I get email lists for doctors in one country only?',
			'Yes. Name the country in your sample request and we send sample records for that country first.',
		),
		'hr-email-list' => array(
			'Email list of HR managers and HR directors',
			'This data is also called an email list of HR managers, an HR managers mailing list or an HR directors email list. Each name means the same thing: business contact records for the people who run human resources in a company.',
			'You can narrow the list by country and by industry. Request a free sample of your segment before you pay.',
			'Do you have an email list of HR managers?',
			'Yes. This page is the email list of HR managers and people directors. Tell us the country and industry you want.',
			'Can I get an HR managers mailing list for one industry?',
			'Yes. Name the industry and country in your sample request and we select those records.',
		),
		'cfo-email-list' => array(
			'Chief financial officer email list and CFO mailing list',
			'A CFO email list is the same as a chief financial officer email list, a list of CFO email addresses, a CFO email database or a CFO mailing list. It holds business contact records for chief financial officers and finance directors.',
			'Choose the countries and industries you sell into and request a free sample first.',
			'Is a chief financial officer email list the same as a CFO email list?',
			'Yes. CFO is short for chief financial officer. The records are the same.',
			'Do CFO email addresses come with company details?',
			'Records can include company name, industry, city and website next to the contact name, job title and business email. Check the fields in the free sample.',
		),
		'cto-email-list' => array(
			'CTO mailing list and chief technology officer email list',
			'A CTO email list is also called a CTO mailing list or a chief technology officer email list. It holds business contact records for chief technology officers and IT directors.',
			'Narrow it by country and industry, and request a free sample of your segment before you buy.',
			'Is a CTO mailing list the same as a CTO email list?',
			'Yes. Both names mean business contact records for chief technology officers and IT directors.',
			'Can I target CTOs in one country?',
			'Yes. Name the country in your sample request and we send sample records for that country first.',
		),
		'ceo-email-list' => array(
			'CEO database and chief executive officer email list',
			'This data is also searched for as a CEO database, a CEO email database or a chief executive officer email list. It holds business contact records for chief executives, founders and business owners.',
			'Choose the countries and industries you want and request a free sample first.',
			'Is a CEO database the same as a CEO email list?',
			'Yes. Both mean business contact records for chief executives, founders and owners, with company details.',
			'Can I get a CEO email database for small companies only?',
			'Tell us the company type you want in your sample request and check the sample before you pay.',
		),
		'canada-email-list' => array(
			'Canadian email list and email database for Canada',
			'A Canada email list is also called a Canadian email list, a Canadian business email list or an email database for Canada. Each name means business contact records for companies in Canada.',
			'You can ask for one province or city, or for the whole country. Request a free sample first, and read the note on Canadian anti-spam rules on this page before you send.',
			'Is a Canadian email list the same as a Canada email list?',
			'Yes. Both names describe the same business contact records for companies in Canada.',
			'Can I get Canadian business email addresses for one province?',
			'Yes. Name the province or city in your sample request and we send sample records for it first.',
		),
		'usa-email-list' => array(
			'American email lists and US business email addresses',
			'A USA email list is also searched for as American email lists, a US business email list or US business email addresses. Each name means business contact records for companies in the United States.',
			'You can ask for one state or city, one industry, or the whole country. Request a free sample of your segment first.',
			'Are American email lists the same as a USA email list?',
			'Yes. Both names describe business contact records for companies in the United States.',
			'Can I buy a USA email list for one state?',
			'Yes. Name the state or city in your sample request and we send sample records for it before you pay.',
		),
		'manufacturing-email-list' => array(
			'Manufacturers email list and manufacturing companies database',
			'This data is also called a manufacturers email list, a manufacturing companies email list or a manufacturing mailing list. It holds business contact records for manufacturers and industrial companies.',
			'Narrow it by country and by the type of product made, and request a free sample first.',
			'Is a manufacturers email list the same as a manufacturing email list?',
			'Yes. Both names mean business contact records for manufacturers and industrial companies.',
			'Can I get manufacturing companies in one country?',
			'Yes. Name the country in your sample request and we send sample records for it first.',
		),
		'restaurant-email-list' => array(
			'Restaurant owners email list and restaurant mailing list',
			'This data is also searched for as a restaurant owners email list, a restaurant email database or a restaurant mailing list. It holds business contact records for restaurants, cafes and food service businesses.',
			'Tell us the country or city you supply and request a free sample before you buy.',
			'Is a restaurant mailing list the same as a restaurant email list?',
			'Yes. Both names mean business contact records for restaurants, cafes and food service businesses.',
			'Can I get a restaurant email database for one city?',
			'Yes. Name the city or country in your sample request and we send sample records for it first.',
		),
		'dubai-companies-list' => array(
			'List of companies in Dubai and Dubai company database',
			'People search for this as a list of companies in Dubai, a Dubai company database, corporate companies in Dubai or simply Dubai companies. This page is that list in a file you can use: company and contact records for businesses in Dubai.',
			'Tell us the industries and areas you want and request a free sample first.',
			'Is this a full list of companies in Dubai?',
			'It is a business database of companies in Dubai that you can filter by industry. Ask for a sample to see the records for your segment before you pay.',
			'Is a Dubai company database different from a UAE email list?',
			'The Dubai list covers companies in Dubai only. The UAE email list covers all emirates.',
		),
		'netherlands-email-list' => array(
			'Dutch company email addresses (e-mailadressen van bedrijven)',
			'A Netherlands email list is also searched for as Dutch company email addresses, a Dutch business email list or, in Dutch, e-mailadressen van bedrijven. Each name means business contact records for companies in the Netherlands.',
			'You can ask for one city or industry, or the whole country. Request a free sample first.',
			'Do you have Dutch company email addresses?',
			'Yes. This page is the business email list for companies in the Netherlands. Name the city or industry you want in your sample request.',
			'Is a Dutch business email list the same as a Netherlands email list?',
			'Yes. Both names describe the same business contact records for companies in the Netherlands.',
		),
		'france-email-list' => array(
			'French business email list and France company emails',
			'A France email list is also called a French business email list or a French company email database. Each name means business contact records for companies in France.',
			'You can ask for one region or industry, or the whole country. Request a free sample first.',
			'Is a French business email list the same as a France email list?',
			'Yes. Both names describe the same business contact records for companies in France.',
			'Can I get France company emails for one region?',
			'Yes. Name the region or city in your sample request and we send sample records for it first.',
		),
		'germany-email-list' => array(
			'German business email list and German company database',
			'A Germany email list is also called a German business email list or a German company database. Each name means business contact records for companies in Germany.',
			'You can ask for one state, city or industry. Request a free sample first, and read the note on German email rules on this page before you send.',
			'Is a German business email list the same as a Germany email list?',
			'Yes. Both names describe the same business contact records for companies in Germany.',
			'Can I get a German company database for one industry?',
			'Yes. Name the industry in your sample request and we send sample records for it first.',
		),
	);
}

/* Returns the page content with the section placed before the FAQ and the two questions added to it. */
function wwdh_landing_search_terms( $post, $content ) {
	$map = wwdh_search_terms_map();
	if ( ! $post || ! isset( $map[ $post->post_name ] ) ) {
		return $content;
	}
	$r   = $map[ $post->post_name ];
	$sec = '<section class="lp-section"><div class="lp-container"><div class="lp-head lp-reveal"><span class="lp-eyebrow">Also known as</span>'
		. '<h2>' . esc_html( $r[0] ) . '</h2></div><div class="lp-note lp-terms"><p>' . esc_html( $r[1] ) . '</p><p>' . esc_html( $r[2] ) . '</p></div></div></section>';
	$faq = '<details class="lp-faq-item"><summary>' . esc_html( $r[3] ) . '</summary><div class="lp-faq-a">' . esc_html( $r[4] ) . '</div></details>'
		. '<details class="lp-faq-item"><summary>' . esc_html( $r[5] ) . '</summary><div class="lp-faq-a">' . esc_html( $r[6] ) . '</div></details>';

	$last = strrpos( $content, '</details>' );
	if ( false !== $last ) {
		$content = substr_replace( $content, '</details>' . $faq, $last, 10 );
	}
	$mark = strpos( $content, '<span class="lp-eyebrow">FAQ</span>' );
	$at   = ( false !== $mark ) ? strrpos( substr( $content, 0, $mark ), '<section' ) : false;
	if ( false !== $at ) {
		return substr_replace( $content, $sec, $at, 0 );
	}
	return $content . $sec;
}

add_action( 'wp_head', function () {
	echo '<style>.lp-terms{background:#f6f8fc;border-color:#dfe6f2;border-left-color:#12355b}.lp-terms p{margin:0 0 8px}</style>' . "\n";
} );
