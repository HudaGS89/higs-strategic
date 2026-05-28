<?php
/**
 * Header template.
 *
 * @package HIGSStrategic
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'higs-strategic' ); ?></a>
<header class="hs-header" data-hs-header>
	<nav class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Primary navigation', 'higs-strategic' ); ?>">
		<div class="container hs-container">
			<a class="hs-brand navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php
				if ( has_custom_logo() ) :
					the_custom_logo();
				else :
					bloginfo( 'name' );
				endif;
				?>
			</a>
			<button class="navbar-toggler hs-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#hsPrimaryNav" aria-controls="hsPrimaryNav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'higs-strategic' ); ?>">
				<i class="bi bi-list"></i>
			</button>
			<div class="collapse navbar-collapse" id="hsPrimaryNav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav ms-auto hs-nav',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
				<a class="hs-nav-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Diskusi', 'higs-strategic' ); ?></a>
			</div>
		</div>
	</nav>
</header>
