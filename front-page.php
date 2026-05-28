<?php
/**
 * Editorial homepage.
 *
 * @package HIGSStrategic
 */

get_header();

$featured = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);

$notes = new WP_Query(
	array(
		'posts_per_page'      => 4,
		'category_name'       => 'catatan,notes',
		'ignore_sticky_posts' => true,
	)
);
?>
<main id="primary" class="site-main">
	<section class="hs-hero hs-reveal">
		<div class="container hs-container">
			<div class="hs-hero__grid">
				<div class="hs-hero__copy">
					<p class="hs-eyebrow"><?php esc_html_e( 'HiGS Media Tama', 'higs-strategic' ); ?></p>
					<h1><?php esc_html_e( 'Sistem bisnis, cara berpikir digital, dan wawasan strategis untuk operator modern.', 'higs-strategic' ); ?></h1>
					<p><?php esc_html_e( 'Platform editorial personal untuk keputusan yang lebih tajam, sistem yang lebih matang, dan pemikiran bisnis yang bertumbuh dalam jangka panjang.', 'higs-strategic' ); ?></p>
					<div class="hs-actions">
						<a class="hs-button hs-button--solid" href="<?php echo esc_url( higs_strategic_insights_url() ); ?>"><?php esc_html_e( 'Baca Wawasan', 'higs-strategic' ); ?></a>
						<a class="hs-button hs-button--ghost" href="<?php echo esc_url( home_url( '/focus/' ) ); ?>"><?php esc_html_e( 'Lihat Fokus', 'higs-strategic' ); ?></a>
					</div>
				</div>
				<div class="hs-signal-card" aria-hidden="true">
					<div class="hs-signal-card__line"></div>
					<div class="hs-signal-card__grid">
						<span></span><span></span><span></span><span></span>
						<span></span><span></span><span></span><span></span>
						<span></span><span></span><span></span><span></span>
					</div>
					<div class="hs-signal-card__quote"><?php esc_html_e( 'Sistem perlu matang sebelum skala menjadi tahan lama.', 'higs-strategic' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="hs-section">
		<div class="container hs-container">
			<div class="hs-section-head">
				<p class="hs-eyebrow"><?php esc_html_e( 'Wawasan Pilihan', 'higs-strategic' ); ?></p>
				<h2><?php esc_html_e( 'Sudut pandang yang lebih tajam untuk kematangan bisnis.', 'higs-strategic' ); ?></h2>
			</div>
			<div class="hs-featured-grid">
				<?php
				if ( $featured->have_posts() ) :
					$index = 0;
					while ( $featured->have_posts() ) :
						$featured->the_post();
						$index++;
						set_query_var( 'higs_card_large', 1 === $index );
						get_template_part( 'template-parts/content/card' );
					endwhile;
					wp_reset_postdata();
				else :
					get_template_part( 'template-parts/content/empty' );
				endif;
				?>
			</div>
		</div>
	</section>

	<section class="hs-philosophy hs-reveal">
		<div class="container hs-container">
			<p><?php esc_html_e( 'Sebagian besar bisnis tidak gagal karena kekurangan ide. Mereka gagal karena sistemnya tidak pernah matang.', 'higs-strategic' ); ?></p>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sections/focus-grid' ); ?>

	<section class="hs-section hs-notes">
		<div class="container hs-container">
			<div class="hs-section-head">
				<p class="hs-eyebrow"><?php esc_html_e( 'Catatan Pilihan', 'higs-strategic' ); ?></p>
				<h2><?php esc_html_e( 'Observasi singkat yang tetap berguna.', 'higs-strategic' ); ?></h2>
			</div>
			<div class="hs-note-grid">
				<?php
				if ( $notes->have_posts() ) :
					while ( $notes->have_posts() ) :
						$notes->the_post();
						get_template_part( 'template-parts/content/note' );
					endwhile;
					wp_reset_postdata();
				else :
					get_template_part( 'template-parts/sections/note-placeholders' );
				endif;
				?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
