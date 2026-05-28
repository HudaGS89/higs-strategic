<?php
/**
 * Insight card.
 *
 * @package HIGSStrategic
 */

$is_large = (bool) get_query_var( 'higs_card_large', false );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $is_large ? 'hs-card hs-card--large hs-reveal' : 'hs-card hs-reveal' ); ?>>
	<a class="hs-card__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'higs-strategic-card' ); ?>
		<?php else : ?>
			<span class="hs-card__placeholder"></span>
		<?php endif; ?>
	</a>
	<div class="hs-card__body">
		<?php higs_strategic_category_link(); ?>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( higs_strategic_trimmed_excerpt( $is_large ? 34 : 24 ) ); ?></p>
		<?php higs_strategic_post_meta(); ?>
	</div>
</article>
