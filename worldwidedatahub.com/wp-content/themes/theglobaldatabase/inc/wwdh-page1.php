<?php
/**
 * Page-1 push (Dec 2026).
 *
 * Pages that Search Console shows on page 2-3 (positions 11-40) or on page 1
 * with low CTR get extra crawlable internal links with keyword-rich anchors
 * from every page of the site (footer row) and from the homepage. Internal
 * links are the strongest on-site signal for moving a page from page 2 to
 * page 1.
 *
 * @package theglobaldatabase
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Target URL => anchor text (the search term the page should rank for). */
function wwdh_page1_targets() {
	return array(
		'/whatsapp-mobile-number-database-free-download/'   => 'WhatsApp number list',
		'/product/qatar-mobile-numbers-database/'           => 'Qatar mobile number list',
		'/product/saudi-arabia-companies-database/'         => 'Saudi Arabia companies database',
		'/product/sri-lanka-mobile-number-database/'       => 'Sri Lanka mobile number list',
		'/product/iraq-companies-database/'                 => 'Iraq companies database',
		'/product/pakistan-companies-database/'             => 'Pakistan companies database',
		'/product/afghanistan-companies-database/'          => 'Afghanistan phone number list',
		'/product/united-arab-consumer-email-database/'     => 'UAE consumer email list',
		'/product/forex-trading-database/'                  => 'Forex traders email list',
		'/product/united-states-consumer-email-database/'   => 'USA consumer email list',
		'/product/united-kingdom-company-database-2/'       => 'UK business email list',
		'/product/south-korea-business-email-database/'     => 'South Korea business email list',
		'/product/belgium-consumer-email-database/'         => 'Belgium email list',
		'/product/brazil-database/'                         => 'Brazil email list',
		'/product/germany-company-database/'                => 'Germany business email list',
		'/product/sweden-business-email-database/'          => 'Sweden business email list',
		'/product/mexico-email-database/'                   => 'Mexico business email list',
		'/product/malaysia-consumer-email-database/'        => 'Malaysia email list',
		'/product/netherlands-companies-database/'          => 'Netherlands business email list',
	);
}

/* Tier 4 head terms (Month 3): each maps to one target page (full URLs). */
function wwdh_head_term_targets() {
	$mobile = home_url( '/whatsapp-mobile-number-database-free-download/' );
	foreach ( array( 'mobile-number-databases', 'mobile-number-database', 'mobile-numbers-database', 'mobile-database', 'mobile-number-lists' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$mobile = $link;
				break;
			}
		}
	}
	return array(
		home_url( '/product-category/global-business-data/' ) => 'Business email database',
		home_url( '/buy-email-list/' )                         => 'Buy business email list',
		home_url( '/product-category/global-consumer-data/' ) => 'Consumer email database',
		$mobile                                                => 'Mobile number database',
	);
}

/* Sitewide footer row, printed in footer.php under "Popular email lists". */
function wwdh_footer_top_databases() {
	$o = '<div class="wwdh-hubs wwdh-top-db"><div class="container"><p class="footer-title">Top databases</p><ul>';
	foreach ( wwdh_head_term_targets() as $url => $label ) {
		$o .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	foreach ( wwdh_page1_targets() as $path => $label ) {
		$o .= '<li><a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return $o . '</ul></div></div>';
}

/* Homepage block, called from wwdh_home_hubs_section(). */
function wwdh_home_top_databases() {
	echo '<h3 class="text-center wwdh-top-db-title">Most Popular Databases</h3>';
	echo '<div class="wwdh-hubs-grid">';
	foreach ( wwdh_page1_targets() as $path => $label ) {
		echo '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( ucfirst( $label ) ) . '</a>';
	}
	echo '</div>';
}

add_action( 'wp_head', function () {
	echo '<style>.wwdh-top-db{padding-top:0}.wwdh-top-db-title{margin:28px 0 14px;font-size:22px}</style>' . "\n";
} );
