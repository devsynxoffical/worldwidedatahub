<?php
/**
 * Template Name: Data Landing Page
 * Template Post Type: page
 *
 * Full-width SEO landing page. Sections are written in the page content
 * using lp-* classes (see css/landing.css). FAQ items written as
 * <details class="lp-faq-item"><summary>Q</summary><div class="lp-faq-a">A</div></details>
 * are output as FAQPage structured data automatically.
 *
 * @package theglobaldatabase
 */

get_header();

while ( have_posts() ) :
	the_post();
	// Section HTML is hand-built. Render it directly: no wpautop, and no page
	// builder (SiteOrigin) override for older pages switched to this template.
	$wwdh_content = do_shortcode( shortcode_unautop( get_the_content() ) );
	// Direct-answer block and key facts go right after the hero section, followed by live country store products.
	$wwdh_answer = function_exists( 'wwdh_landing_answer_block' ) ? wwdh_landing_answer_block( get_post() ) : '';
	$wwdh_prods  = function_exists( 'wwdh_landing_country_products' ) ? wwdh_landing_country_products( get_post() ) : '';
	$wwdh_ind    = function_exists( 'wwdh_landing_industry_products' ) ? wwdh_landing_industry_products( get_post() ) : '';
	$wwdh_lead   = function_exists( 'wwdh_landing_lead_section' ) ? wwdh_landing_lead_section( get_post(), $wwdh_content ) : '';
	$wwdh_inject = $wwdh_answer . $wwdh_prods . $wwdh_ind . $wwdh_lead;
	if ( $wwdh_inject ) {
		$wwdh_hero_end = strpos( $wwdh_content, '</section>' );
		if ( false !== $wwdh_hero_end ) {
			$wwdh_content = substr_replace( $wwdh_content, '</section>' . $wwdh_inject, $wwdh_hero_end, 10 );
		}
	}
	// Other names buyers search for (inc/wwdh-search-terms.php).
	if ( function_exists( 'wwdh_landing_search_terms' ) ) {
		$wwdh_content = wwdh_landing_search_terms( get_post(), $wwdh_content );
	}
	// Internal links straight to their final 200 URL (inc/wwdh-phase3-links.php).
	if ( function_exists( 'wwdh_fix_internal_links' ) ) {
		$wwdh_content = wwdh_fix_internal_links( $wwdh_content, ( false !== strpos( $wwdh_content, 'id="lead-form"' ) ) ? '#lead-form' : '' );
	}
	?>
	<main id="primary" class="site-main lp-page">
		<?php echo $wwdh_content; // phpcs:ignore WordPress.Security.EscapeOutput -- post content filtered by the_content. ?>
	</main>
	<?php
	// FAQPage schema from the FAQ section.
	if ( preg_match_all( '#<details[^>]*class="[^"]*lp-faq-item[^"]*"[^>]*>\s*<summary[^>]*>(.*?)</summary>\s*<div[^>]*class="[^"]*lp-faq-a[^"]*"[^>]*>(.*?)</div>\s*</details>#s', $wwdh_content, $m, PREG_SET_ORDER ) ) {
		$faq = array();
		foreach ( $m as $row ) {
			$faq[] = array(
				'@type'          => 'Question',
				'name'           => trim( wp_strip_all_tags( $row[1] ) ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => trim( wp_strip_all_tags( $row[2] ) ),
				),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $faq,
		), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	}
	if ( function_exists( 'wwdh_landing_service_schema' ) ) {
		echo wwdh_landing_service_schema( get_post() ); // phpcs:ignore
	}
	if ( function_exists( 'wwdh_landing_breadcrumb_schema' ) ) {
		echo wwdh_landing_breadcrumb_schema( get_post() ); // phpcs:ignore
	}
endwhile;

get_footer();
