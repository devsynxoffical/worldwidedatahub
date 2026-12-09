<?php
/**
 * Trust & Policy pages (SEO plan section 10 & Weeks 9-10).
 *
 * Idempotently publishes a clear /refund-policy/ page (Digital Delivery &
 * Refund Policy) if one does not already exist, so buyers and search engines
 * see transparent purchase, sample-first, and support terms sitewide.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_refund_policy_content() {
	$contact    = esc_url( home_url( '/contact-us/' ) );
	$privacy    = esc_url( home_url( '/privacy-policy/' ) );
	$compliance = esc_url( home_url( '/b2b-data-compliance/' ) );

	return '<p><strong>Because WorldWide DataHub supplies instantly downloadable digital data files, please review a free sample before ordering; if a delivered file is corrupted, incomplete, or fails to download, our support team will replace or resolve it promptly.</strong></p>'
		. '<h2>1. Free Sample Before You Buy</h2>'
		. '<p>We offer a free sample for every country and niche database in our catalogue. Before placing an order, we encourage every customer to <a href="' . $contact . '">request a free sample</a> to verify the columns, file format (Excel / CSV compatible), and regional fit for their campaign or CRM.</p>'
		. '<h2>2. Instant Digital Delivery</h2>'
		. '<p>Ready-made databases are delivered automatically by email as a download link as soon as your one-time card payment via Stripe is confirmed. If you do not see the email within a few minutes, check your spam/junk folder or contact our team with your order number.</p>'
		. '<h2>3. Refunds, Replacements &amp; Support</h2>'
		. '<ul>'
		. '<li><strong>Download or technical issues:</strong> If your download link expires, fails to open, or the file is corrupted or unreadable, contact us within 7 days of purchase and we will send a working replacement file immediately.</li>'
		. '<li><strong>Wrong file delivered:</strong> If the delivered database does not match the product ordered, we will deliver the correct database or issue a refund.</li>'
		. '<li><strong>Duplicate charge:</strong> Accidental duplicate payments for the same order are refunded in full upon verification.</li>'
		. '<li><strong>Downloaded digital files:</strong> Once a matching digital database has been downloaded and accessed, orders are generally non-refundable because digital data cannot be returned. This is why we provide free samples before purchase.</li>'
		. '</ul>'
		. '<h2>4. How to Contact Support</h2>'
		. '<p>For order help, replacement download links, or billing questions, email <strong>sales@worldwidedatahub.com</strong> or submit a message via our <a href="' . $contact . '">Contact Us</a> page with your order number. You can also review our <a href="' . $privacy . '">Privacy Policy</a> and <a href="' . $compliance . '">B2B Data Compliance Guide</a>.</p>';
}

add_action( 'init', function () {
	if ( '1' === get_option( 'wwdh_refund_page_v1' ) ) {
		return;
	}
	$existing = get_page_by_path( 'refund-policy', OBJECT, 'page' );
	if ( ! $existing ) {
		$page_id = wp_insert_post( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => 'Refund & Digital Delivery Policy',
			'post_name'      => 'refund-policy',
			'post_content'   => wwdh_refund_policy_content(),
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		), true );
		if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
			update_post_meta( $page_id, '_yoast_wpseo_title', 'Refund & Digital Delivery Policy | WorldWide DataHub' );
			update_post_meta( $page_id, '_yoast_wpseo_metadesc', 'Read WorldWide DataHub refund, replacement and instant digital delivery terms for country email lists and company databases. Request a free sample before buying.' );
			update_option( 'wwdh_refund_page_v1', '1', false );
		}
	} else {
		update_option( 'wwdh_refund_page_v1', '1', false );
	}
}, 28 );
