<?php
/**
 * Search results.
 *
 * @package HIGSStrategic
 */

get_header();
?>
<main id="primary" class="site-main hs-section">
	<div class="container hs-container">
		<header class="hs-archive-head">
			<p class="hs-eyebrow"><?php esc_html_e( 'Pencarian', 'higs-strategic' ); ?></p>
			<h1><?php printf( esc_html__( 'Hasil untuk %s', 'higs-strategic' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="hs-archive-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/card' );
				endwhile;
				?>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/empty' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
