<?php
/**
 * Page template.
 *
 * @package HIGSStrategic
 */

get_header();
?>
<main id="primary" class="site-main hs-section">
	<div class="container hs-page">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="hs-page-head hs-reveal">
					<p class="hs-eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="hs-article-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
