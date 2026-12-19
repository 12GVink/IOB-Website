	<?php
		global $img_folder;
		$org_name    = get_theme_mod( 'iob_footer_org_name', 'ID study association' );
		$org_address = get_theme_mod( 'iob_footer_address', "Landbergstraat 15\n2628 CE Delft\nNetherlands" );
		$org_phone   = get_theme_mod( 'iob_footer_phone', '+31 (0) 15 278 3012' );
		$org_email   = get_theme_mod( 'iob_footer_email', 'svid@tudelft.nl' );
		$phone_href  = preg_replace( '/[^0-9+]/', '', (string) $org_phone );
	?>
	<footer class="pri-footer">
		<div class="pri-footer__inner">
			<div class="pri-footer__association pri-footer__col">
				<a class="pri-footer__logo-link" href="https://studieverenigingid.nl/" target="_blank" rel="noopener noreferrer">
					<picture>
						<source srcset="<?php echo esc_url( $img_folder . 'logo-payoff.svg' ); ?>" type="image/svg+xml">
						<img class="pri-footer__logo" alt="ID study association" width="256" height="93"
							srcset="<?php echo esc_url( $img_folder . 'logo-payoff.png' ); ?> 1x,
							<?php echo esc_url( $img_folder . 'logo-payoff@2x.png' ); ?> 2x"
							src="<?php echo esc_url( $img_folder . 'logo-payoff.png' ); ?>">
					</picture>
				</a>
				<p class="pri-footer__paragraph">
					<strong class="pri-footer__name"><?php echo esc_html( $org_name ); ?></strong><br>
					<?php echo nl2br( esc_html( $org_address ) ); ?><br>
					<?php if ( ! empty( $org_phone ) ) : ?>
						<a class="pri-footer__link" href="tel:<?php echo esc_attr( $phone_href ); ?>"><?php echo esc_html( $org_phone ); ?></a><br>
					<?php endif; ?>
					<?php if ( ! empty( $org_email ) ) : ?>
						<a class="pri-footer__link" href="mailto:<?php echo esc_attr( $org_email ); ?>"><?php echo esc_html( $org_email ); ?></a>
					<?php endif; ?>
				</p>
				<p class="pri-footer__paragraph pri-footer__paragraph--small">
					Built by <a class="pri-footer__link" href="https://www.guidovink.com" target="_blank" rel="noopener noreferrer">Guido Vink</a>
				</p>
			</div>

			<div class="pri-footer__sitemap pri-footer__col">
				<h2 class="pri-footer__heading">Sitemap</h2>
				<?php wp_nav_menu( array(
					'theme_location'  => 'sitemap',
					'container'       => 'nav',
					'container_class' => 'sitemap',
					'menu_class'      => 'sitemap__list',
					'walker'          => new Walker_Sitemap(),
					'fallback_cb'     => false,
				) ); ?>
			</div>

			<div class="pri-footer__paragraph pri-footer__col">
				<h2 class="pri-footer__heading">Social media</h2>
				<div class="pri-footer__social-list">
					<?php include get_template_directory() . '/inc/social-buttons.php'; ?>
				</div>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>

	</body>
</html>
