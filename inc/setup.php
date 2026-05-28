<?php
/**
 * Theme setup.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function higs_strategic_setup() {
	load_theme_textdomain( 'higs-strategic', HIGS_STRATEGIC_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 72, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	add_image_size( 'higs-strategic-featured', 1280, 860, true );
	add_image_size( 'higs-strategic-card', 720, 520, true );
}
add_action( 'after_setup_theme', 'higs_strategic_setup' );
