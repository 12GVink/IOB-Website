<?php
global $img_folder;
$theme_version = wp_get_theme()->get( 'Version' );
$accent_color  = sanitize_hex_color( get_theme_mod( 'accent_color', '#ed2b83' ) );
if ( empty( $accent_color ) ) {
	$accent_color = '#ed2b83';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="theme-color" content="<?php echo esc_attr( $accent_color ); ?>">

		<?php wp_head(); ?>
	</head>

	<body <?php body_class(); ?>>
	<?php
	if ( function_exists( 'wp_body_open' ) ) {
		wp_body_open();
	}
	?>

	<header class="bies <?php echo is_front_page() ? 'bies--front-page' : ''; ?>">
		<div class="bies__inner">
			<a class="bies__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<picture>
					<source srcset="<?php echo esc_url( $img_folder . 'logo-mark.svg?' . rawurlencode( (string) $theme_version ) ); ?>" type="image/svg+xml">
					<img class="bies__image" alt="ID" width="96" height="96"
						srcset="<?php echo esc_url( $img_folder . 'logo-mark.png?' . rawurlencode( (string) $theme_version ) ); ?> 1x,
							<?php echo esc_url( $img_folder . 'logo-mark@2x.png?' . rawurlencode( (string) $theme_version ) ); ?> 2x"
						src="<?php echo esc_url( $img_folder . 'logo-mark.png?' . rawurlencode( (string) $theme_version ) ); ?>">
				</picture>
			</a>

			<nav class="primary-menu" id="primary-navigation" aria-label="Primary Navigation">
				<?php wp_nav_menu( array(
					'theme_location' => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'primary-menu__list',
					'fallback_cb'    => false,
				) ); ?>
			</nav>

			<button type="button" class="js-menu-toggle menu-toggle" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle menu">
				<span class="menu-toggle__bars" aria-hidden="true"></span>
			</button>
		</div>
	</header>
