<?php
/**
 * 404 template.
 *
 * @package HIGSStrategic
 */

get_header();
?>
<main id="primary" class="site-main hs-section">
	<div class="container hs-page">
		<header class="hs-page-head">
			<p class="hs-eyebrow"><?php esc_html_e( '404', 'higs-strategic' ); ?></p>
			<h1><?php esc_html_e( 'Halaman ini belum menjadi bagian dari sistem.', 'higs-strategic' ); ?></h1>
		</header>
		<?php get_search_form(); ?>
	</div>
</main>
<?php
get_footer();
