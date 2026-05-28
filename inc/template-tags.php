<?php
/**
 * Template tags.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function higs_strategic_post_meta() {
	printf(
		'<div class="hs-meta"><span>%1$s</span><span>%2$s</span><span>%3$s</span></div>',
		esc_html( get_the_date( 'M j, Y' ) ),
		esc_html( get_the_author() ),
		esc_html( higs_strategic_reading_time() )
	);
}

function higs_strategic_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );

	return sprintf(
		esc_html( _n( '%s min read', '%s min read', $minutes, 'higs-strategic' ) ),
		number_format_i18n( $minutes )
	);
}

function higs_strategic_category_link() {
	$categories = get_the_category();

	if ( empty( $categories ) ) {
		return;
	}

	printf(
		'<a class="hs-kicker" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $categories[0] ) ),
		esc_html( $categories[0]->name )
	);
}
