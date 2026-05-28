<?php
/**
 * Menu registration.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function higs_strategic_register_menus() {
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'higs-strategic' ),
			'footer'  => esc_html__( 'Footer Navigation', 'higs-strategic' ),
			'social'  => esc_html__( 'Social Links', 'higs-strategic' ),
		)
	);
}
add_action( 'after_setup_theme', 'higs_strategic_register_menus' );
