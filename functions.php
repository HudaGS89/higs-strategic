<?php
/**
 * HIGS Strategic functions.
 *
 * @package HIGSStrategic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HIGS_STRATEGIC_VERSION', '0.1.0' );
define( 'HIGS_STRATEGIC_DIR', get_template_directory() );
define( 'HIGS_STRATEGIC_URI', get_template_directory_uri() );

$higs_strategic_files = array(
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/menus.php',
	'inc/template-tags.php',
	'inc/template-functions.php',
	'inc/default-categories.php',
);

foreach ( $higs_strategic_files as $higs_strategic_file ) {
	require_once HIGS_STRATEGIC_DIR . '/' . $higs_strategic_file;
}
