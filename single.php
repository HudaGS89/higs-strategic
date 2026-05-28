<?php
/**
 * Single post template.
 *
 * @package HIGSStrategic
 */

get_header();
?>
<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'hs-article' ); ?>>
			<header class="hs-article-head hs-reveal">
				<div class="container">
					<?php higs_strategic_category_link(); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="hs-article-dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<?php higs_strategic_post_meta(); ?>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container hs-article-image">
					<?php the_post_thumbnail( 'higs-strategic-featured' ); ?>
				</div>
			<?php endif; ?>

			<div class="container hs-article-shell">
				<div class="hs-article-content">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
					<?php the_tags( '<div class="hs-tags">', '', '</div>' ); ?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
