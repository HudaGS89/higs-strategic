<?php
/**
 * Footer template.
 *
 * @package HIGSStrategic
 */
?>
<footer class="hs-footer">
	<div class="container hs-container">
		<div class="hs-footer__grid">
			<div>
				<div class="hs-footer__brand"><?php bloginfo( 'name' ); ?></div>
				<p><?php esc_html_e( 'Sistem bisnis, cara berpikir digital, dan wawasan strategis untuk operator modern.', 'higs-strategic' ); ?></p>
			</div>
			<div class="hs-footer__links">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'hs-footer-menu',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
		</div>
		<div class="hs-footer__bottom">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php esc_html_e( 'Minimalisme Editorial Strategis', 'higs-strategic' ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
