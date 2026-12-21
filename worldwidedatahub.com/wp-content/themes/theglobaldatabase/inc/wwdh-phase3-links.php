<?php
/**
 * Phase 3 Stage 2A (21 Dec 2026): internal links point straight at 200 pages.
 *
 * Many product descriptions, hub cards and articles (stored content) still
 * link to URLs that now 301. Instead of editing hundreds of stored posts,
 * internal hrefs are rewritten at render time to the final destination:
 *  - URLs in the WWDH redirect map / unpublished-product rule, followed to the
 *    end with wwdh_final_redirect_target() (wwdh-seo.php);
 *  - a few WordPress-level redirects verified live on 21 Dec: the old
 *    /contact/ page and internal URLs written without the trailing slash.
 * Anchor text, attributes, external links and stored content are unchanged.
 * Redirects WordPress makes by guessing a similar slug (for example a
 * business product guessed to a consumer product) are not followed.
 *
 * The byline fix for posts without an author is in wwdh-byline.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Verified WordPress-level redirects (not in the WWDH map). */
function wwdh_wp_level_link_fixes() {
	return array(
		'/contact/' => '/contact-us/',
	);
}

/* Final internal path for a path that redirects, or '' to leave it alone. */
function wwdh_link_final_path( $path ) {
	static $memo = array();
	if ( isset( $memo[ $path ] ) ) {
		return $memo[ $path ];
	}
	$lower = strtolower( $path );
	$slash = trailingslashit( $lower );
	$fixes = wwdh_wp_level_link_fixes();
	$out   = '';
	if ( isset( $fixes[ $slash ] ) ) {
		$out = $fixes[ $slash ];
	} elseif ( function_exists( 'wwdh_final_redirect_target' ) ) {
		$out = wwdh_final_redirect_target( $slash );
	}
	// Missing trailing slash only (WordPress adds it with a 301).
	if ( '' === $out && $lower !== $slash && ! preg_match( '/\.[a-z0-9]{2,5}$/', $lower ) ) {
		$out = $slash;
	}
	$memo[ $path ] = $out;
	return $out;
}

/*
 * Rewrite internal hrefs in an HTML fragment. $self_anchor (optional): when a
 * redirected link would now point at the page being viewed (a hub card for
 * its own consolidated product), point it at this on-page anchor instead.
 */
function wwdh_fix_internal_links( $html, $self_anchor = '' ) {
	if ( ! is_string( $html ) || false === stripos( $html, 'href' ) ) {
		return $html;
	}
	$home = untrailingslashit( home_url() );
	$host = preg_quote( (string) wp_parse_url( $home, PHP_URL_HOST ), '#' );
	$here = trailingslashit( strtolower( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ) ) ); // phpcs:ignore
	$self_anchor = is_string( $self_anchor ) ? $self_anchor : '';
	return preg_replace_callback(
		'#(\shref=)(["\'])((?:https?:)?//(?:www\.)?' . $host . ')?(/[^"\'?\#\s]*)([^"\']*)\2#i',
		function ( $m ) use ( $home, $here, $self_anchor ) {
			// Only site-root paths: skip protocol-relative hosts other than ours (handled by regex) and wp-admin/assets.
			$path = $m[4];
			if ( 0 === strpos( $path, '//' ) || preg_match( '#^/(wp-admin|wp-content|wp-includes|wp-json)/#i', $path ) ) {
				return $m[0];
			}
			$final = wwdh_link_final_path( $path );
			if ( '' === $final || $final === $path ) {
				return $m[0];
			}
			if ( '' !== $self_anchor && $final === $here ) {
				return $m[1] . $m[2] . $self_anchor . $m[2];
			}
			$prefix = ( '' !== $m[3] ) ? $home : '';
			return $m[1] . $m[2] . $prefix . $final . $m[5] . $m[2];
		},
		$html
	);
}

if ( ! is_admin() ) {
	add_filter( 'the_content', 'wwdh_fix_internal_links', 999 );
	add_filter( 'woocommerce_short_description', 'wwdh_fix_internal_links', 999 );
	add_filter( 'widget_text', 'wwdh_fix_internal_links', 999 );
	add_filter( 'widget_block_content', 'wwdh_fix_internal_links', 999 );
	add_filter( 'previous_post_link', 'wwdh_fix_internal_links', 999 );
	add_filter( 'next_post_link', 'wwdh_fix_internal_links', 999 );
	add_filter( 'term_description', 'wwdh_fix_internal_links', 999 );
}
