<?php
/**
 * Insights archive page.
 *
 * @package HIGSStrategic
 */

get_header();
?>
<main id="primary" class="site-main hs-section">
	<div class="container hs-container">
		<header class="hs-archive-head hs-reveal">
			<p class="hs-eyebrow"><?php esc_html_e( 'Wawasan', 'higs-strategic' ); ?></p>
			<h1><?php esc_html_e( 'Pemikiran bisnis untuk orang yang membangun sistem tahan lama.', 'higs-strategic' ); ?></h1>
			<p><?php esc_html_e( 'Esai, catatan, dan observasi strategis tentang bisnis, sistem digital, dan pengambilan keputusan.', 'higs-strategic' ); ?></p>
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
