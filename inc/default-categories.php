<?php
/**
 * Default editorial categories for this platform.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function higs_strategic_create_default_categories() {
	$categories = array(
		'Wawasan Bisnis'         => 'Strategi, sistem, operasi, dan kematangan bisnis.',
		'Kepribadian & Berpikir' => 'Pengambilan keputusan, observasi, perilaku, dan mental model.',
		'Sistem Digital'         => 'AI, workflow, otomasi, sistem media, dan struktur digital.',
		'Catatan'                => 'Observasi singkat dan catatan lapangan yang elegan.',
	);

	foreach ( $categories as $name => $description ) {
		if ( ! term_exists( $name, 'category' ) ) {
			wp_insert_term( $name, 'category', array( 'description' => $description ) );
		}
	}
}
add_action( 'after_switch_theme', 'higs_strategic_create_default_categories' );
