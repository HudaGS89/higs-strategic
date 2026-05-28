<?php
/**
 * Category/date archive.
 *
 * @package HIGSStrategic
 */

get_header();
?>
<main id="primary" class="site-main hs-section">
	<div class="container hs-container">
		<header class="hs-archive-head hs-reveal">
			<p class="hs-eyebrow"><?php esc_html_e( 'Arsip', 'higs-strategic' ); ?></p>
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<p>', '</p>' ); ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="hs-archive-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					set_query_var( 'higs_card_large', false );
					get_template_part( 'template-parts/content/card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'hs-pagination' ) ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/empty' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
