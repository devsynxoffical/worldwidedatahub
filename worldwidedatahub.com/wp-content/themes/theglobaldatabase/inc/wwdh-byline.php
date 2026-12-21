<?php
/**
 * Phase 3 Stage 2A (21 Dec 2026): byline for posts created by code.
 *
 * Ten posts created by code have no author (ID 0). The theme byline printed
 * an empty name linking to /author/, which is a 404. Posts with a real author
 * are unchanged. Posts without one show the brand name used across the site
 * (and in the Organization schema) as plain text, with no link and no new
 * author profile. Loaded before inc/template-tags.php, whose version of this
 * function is wrapped in function_exists().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function theglobaldatabase_posted_by() {
	$id   = (int) get_the_author_meta( 'ID' );
	$name = get_the_author();
	if ( $id > 0 && '' !== $name ) {
		$who = '<a class="url fn n" href="' . esc_url( get_author_posts_url( $id ) ) . '">' . esc_html( $name ) . '</a>';
	} else {
		$who = '<span class="fn n">WorldWide DataHub</span>';
	}
	/* translators: %s: post author. */
	$byline = sprintf( esc_html_x( 'by %s', 'post author', 'theglobaldatabase' ), '<span class="author vcard">' . $who . '</span>' );
	echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
