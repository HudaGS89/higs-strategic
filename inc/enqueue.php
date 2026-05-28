<?php
/**
 * Asset loading.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function higs_strategic_enqueue_assets() {
	wp_enqueue_style( 'higs-strategic-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3' );
	wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), '1.11.3' );
	wp_enqueue_style( 'higs-strategic-main', HIGS_STRATEGIC_URI . '/assets/css/main.css', array( 'bootstrap', 'bootstrap-icons' ), HIGS_STRATEGIC_VERSION );

	wp_enqueue_script( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true );
	wp_enqueue_script( 'gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js', array(), '3.12.5', true );
	wp_enqueue_script( 'higs-strategic-main', HIGS_STRATEGIC_URI . '/assets/js/main.js', array( 'gsap' ), HIGS_STRATEGIC_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'higs_strategic_enqueue_assets' );
