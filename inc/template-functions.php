<?php
/**
 * Template helpers.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function higs_strategic_trimmed_excerpt( $words = 28 ) {
	return wp_trim_words( get_the_excerpt(), absint( $words ), '&hellip;' );
}

function higs_strategic_insights_url() {
	$page_for_posts = (int) get_option( 'page_for_posts' );

	if ( $page_for_posts ) {
		return get_permalink( $page_for_posts );
	}

	return home_url( '/insights/' );
}
