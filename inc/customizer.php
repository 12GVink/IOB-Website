<?php
	// Theme Customizer settings (editable without code via Appearance -> Customize)

	function iob_customize_register( $wp_customize ) {
		/* 1. Brand, Surface & Accent Colors */
		$wp_customize->add_section( 'iob_colors', array(
			'title'       => 'Theme Colors',
			'description' => 'Customize all brand, accent, tile, button, and background colors across the website.',
			'priority'    => 30,
		) );

		$theme_color_controls = array(
			'accent_color'             => array( 'Accent Color (Header, Date Badge & Diagonal Accents)', '#ed2b83' ),
			'accent--secondary_color'  => array( 'Secondary Accent Color (Activities & CTA Buttons, Title Underlines)', '#ed2b83' ),
			'iob_tile_accent_color'    => array( 'Tile / Card Accent Color (Stats, Event Dates, Categories & Borders)', '#ed2b83' ),
			'iob_social_button_color'  => array( 'Social Media Buttons Color (Instagram, LinkedIn, etc.)', '#5454ff' ),
			'iob_bg_color'             => array( 'Page Background Color', '#fcfcfc' ),
			'iob_surface_color'        => array( 'Tile / Card Background Color', '#ffffff' ),
			'iob_surface_alt_color'    => array( 'Alternate Section Background Color', '#f4f4f6' ),
			'iob_banner_bg_color'      => array( 'Hero & Page Banner Background Color', '#161616' ),
			'iob_footer_bg_color'      => array( 'Footer Background Color', '#222222' ),
		);

		foreach ( $theme_color_controls as $setting_id => $meta ) {
			$wp_customize->add_setting( $setting_id, array(
				'default'           => $meta[1],
				'transport'         => 'refresh',
				'sanitize_callback' => 'sanitize_hex_color',
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting_id . '_control', array(
				'label'    => $meta[0],
				'section'  => 'iob_colors',
				'settings' => $setting_id,
			) ) );
		}

		/* 2. Text Colors (full control over all text across every surface) */
		$wp_customize->add_section( 'iob_text_colors', array(
			'title'       => 'Text Colors',
			'description' => 'Customize the text color for every section, heading, button, badge, and tile across the website.',
			'priority'    => 32,
		) );

		$text_color_controls = array(
			'iob_heading_color'          => array( 'Heading Text Color (Section Titles & Headings)', '#161616' ),
			'iob_text_color'             => array( 'Body Text Color (Paragraphs)', '#161616' ),
			'iob_muted_text_color'       => array( 'Subtle Text Color (Subtitles, Locations, Stat Labels)', '#52525b' ),
			'iob_link_color'             => array( 'Text Link Color', '#ed2b83' ),
			'iob_tile_title_color'       => array( 'Tile / Card Title Color (Companies & Events)', '#161616' ),
			'iob_nav_text_color'         => array( 'Navigation Bar Text Color', '#ffffff' ),
			'iob_hero_text_color'        => array( 'Hero & Page Banner Text Color', '#ffffff' ),
			'iob_accent_text_color'      => array( 'Accent Text Color (Hero Date Badge & Active Pagination)', '#ffffff' ),
			'iob_secondary_text_color'   => array( 'Secondary Text Color (Activities & CTA Buttons)', '#ffffff' ),
			'iob_tile_accent_text_color' => array( 'Tile Badge Text Color (Event Category Pills)', '#ffffff' ),
			'iob_social_text_color'      => array( 'Social Media Buttons Text Color', '#ffffff' ),
			'iob_footer_text_color'      => array( 'Footer Text Color', '#fafafa' ),
		);

		foreach ( $text_color_controls as $setting_id => $meta ) {
			$wp_customize->add_setting( $setting_id, array(
				'default'           => $meta[1],
				'transport'         => 'refresh',
				'sanitize_callback' => 'sanitize_hex_color',
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting_id . '_control', array(
				'label'    => $meta[0],
				'section'  => 'iob_text_colors',
				'settings' => $setting_id,
			) ) );
		}

		/* 3. Content & Buttons (zero-code editing for committee members) */
		$wp_customize->add_section( 'iob_content', array(
			'title'       => 'IOB Buttons & Links',
			'description' => 'Easily update homepage button labels and the external event ticket/sign-up link without editing code.',
			'priority'    => 35,
		) );

		$wp_customize->add_setting( 'iob_hero_cta_text', array(
			'default'           => 'Activities',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'iob_hero_cta_text', array(
			'label'   => 'Homepage Hero Button Text',
			'section' => 'iob_content',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'iob_fair_cta_text', array(
			'default'           => 'Discover the fair',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'iob_fair_cta_text', array(
			'label'   => 'Homepage "The Fair" Button Text',
			'section' => 'iob_content',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'iob_events_signup_url', array(
			'default'           => 'https://eventix.shop/uaq89ewa',
			'transport'         => 'refresh',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'iob_events_signup_url', array(
			'label'       => 'Events Page Sign-up URL',
			'description' => 'Leave empty to hide the sign-up button on the Events overview page.',
			'section'     => 'iob_content',
			'type'        => 'url',
		) );

		$wp_customize->add_setting( 'iob_events_signup_text', array(
			'default'           => 'Sign up here!',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'iob_events_signup_text', array(
			'label'   => 'Events Page Sign-up Button Text',
			'section' => 'iob_content',
			'type'    => 'text',
		) );

		/* 4. Footer Contact Details */
		$wp_customize->add_section( 'iob_footer', array(
			'title'       => 'Footer & Contact Details',
			'description' => 'Update the association contact information shown in the footer.',
			'priority'    => 40,
		) );

		$wp_customize->add_setting( 'iob_footer_org_name', array(
			'default'           => 'ID study association',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'iob_footer_org_name', array(
			'label'   => 'Association Name',
			'section' => 'iob_footer',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'iob_footer_address', array(
			'default'           => "Landbergstraat 15\n2628 CE Delft\nNetherlands",
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( 'iob_footer_address', array(
			'label'   => 'Address',
			'section' => 'iob_footer',
			'type'    => 'textarea',
		) );

		$wp_customize->add_setting( 'iob_footer_phone', array(
			'default'           => '+31 (0) 15 278 3012',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'iob_footer_phone', array(
			'label'   => 'Phone Number',
			'section' => 'iob_footer',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'iob_footer_email', array(
			'default'           => 'svid@tudelft.nl',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_email',
		) );
		$wp_customize->add_control( 'iob_footer_email', array(
			'label'   => 'E-mail Address',
			'section' => 'iob_footer',
			'type'    => 'email',
		) );
	}

	/**
	 * Fetch and sanitize a hex color theme mod with fallback.
	 *
	 * @param string $mod_name Customizer setting ID.
	 * @param string $default  Fallback hex color.
	 * @return string
	 */
	function iob_get_hex_mod( $mod_name, $default ) {
		$value = sanitize_hex_color( get_theme_mod( $mod_name, $default ) );
		return ! empty( $value ) ? $value : $default;
	}

	/**
	 * Compute a safe darkened hover variant of a hex color.
	 *
	 * @param string $hex Base hex color.
	 * @return string
	 */
	function iob_darken_hex( $hex ) {
		$dark = sanitize_hex_color( color_luminance( $hex, -0.14 ) );
		return ! empty( $dark ) ? $dark : $hex;
	}

	// Output Customizer CSS variables
	function iob_customize_css() {
		$accent           = iob_get_hex_mod( 'accent_color', '#ed2b83' );
		$accent_hover     = iob_darken_hex( $accent );
		$secondary        = iob_get_hex_mod( 'accent--secondary_color', '#ed2b83' );
		$secondary_hover  = iob_darken_hex( $secondary );
		$tile_accent      = iob_get_hex_mod( 'iob_tile_accent_color', '#ed2b83' );
		$tile_accent_dark = iob_darken_hex( $tile_accent );
		$social_color     = iob_get_hex_mod( 'iob_social_button_color', '#5454ff' );
		$social_hover     = iob_darken_hex( $social_color );

		$bg_color          = iob_get_hex_mod( 'iob_bg_color', '#fcfcfc' );
		$surface_color     = iob_get_hex_mod( 'iob_surface_color', '#ffffff' );
		$surface_alt_color = iob_get_hex_mod( 'iob_surface_alt_color', '#f4f4f6' );
		$banner_bg_color   = iob_get_hex_mod( 'iob_banner_bg_color', '#161616' );
		$footer_bg_color   = iob_get_hex_mod( 'iob_footer_bg_color', '#222222' );

		$heading_color    = iob_get_hex_mod( 'iob_heading_color', '#161616' );
		$text_color       = iob_get_hex_mod( 'iob_text_color', '#161616' );
		$muted_color      = iob_get_hex_mod( 'iob_muted_text_color', '#52525b' );
		$link_color       = iob_get_hex_mod( 'iob_link_color', '#ed2b83' );
		$link_hover       = iob_darken_hex( $link_color );
		$tile_title       = iob_get_hex_mod( 'iob_tile_title_color', '#161616' );
		$nav_text         = iob_get_hex_mod( 'iob_nav_text_color', '#ffffff' );
		$hero_text        = iob_get_hex_mod( 'iob_hero_text_color', '#ffffff' );
		$accent_text      = iob_get_hex_mod( 'iob_accent_text_color', '#ffffff' );
		$secondary_text   = iob_get_hex_mod( 'iob_secondary_text_color', '#ffffff' );
		$tile_accent_text = iob_get_hex_mod( 'iob_tile_accent_text_color', '#ffffff' );
		$social_text      = iob_get_hex_mod( 'iob_social_text_color', '#ffffff' );
		$footer_text      = iob_get_hex_mod( 'iob_footer_text_color', '#fafafa' );
		?>
		<style type="text/css">
			:root {
				--iob-accent: <?php echo esc_html( $accent ); ?>;
				--iob-accent-hover: <?php echo esc_html( $accent_hover ); ?>;
				--iob-accent-text: <?php echo esc_html( $accent_text ); ?>;
				--iob-secondary: <?php echo esc_html( $secondary ); ?>;
				--iob-secondary-hover: <?php echo esc_html( $secondary_hover ); ?>;
				--iob-secondary-text: <?php echo esc_html( $secondary_text ); ?>;
				--iob-tile-accent: <?php echo esc_html( $tile_accent ); ?>;
				--iob-tile-accent-hover: <?php echo esc_html( $tile_accent_dark ); ?>;
				--iob-tile-accent-text: <?php echo esc_html( $tile_accent_text ); ?>;
				--iob-social-bg: <?php echo esc_html( $social_color ); ?>;
				--iob-social-hover: <?php echo esc_html( $social_hover ); ?>;
				--iob-social-text: <?php echo esc_html( $social_text ); ?>;
				--iob-bg: <?php echo esc_html( $bg_color ); ?>;
				--iob-surface: <?php echo esc_html( $surface_color ); ?>;
				--iob-surface-alt: <?php echo esc_html( $surface_alt_color ); ?>;
				--iob-banner-bg: <?php echo esc_html( $banner_bg_color ); ?>;
				--iob-dark: <?php echo esc_html( $footer_bg_color ); ?>;
				--iob-heading: <?php echo esc_html( $heading_color ); ?>;
				--iob-ink: <?php echo esc_html( $text_color ); ?>;
				--iob-ink-muted: <?php echo esc_html( $muted_color ); ?>;
				--iob-link: <?php echo esc_html( $link_color ); ?>;
				--iob-link-hover: <?php echo esc_html( $link_hover ); ?>;
				--iob-tile-title: <?php echo esc_html( $tile_title ); ?>;
				--iob-nav-text: <?php echo esc_html( $nav_text ); ?>;
				--iob-hero-text: <?php echo esc_html( $hero_text ); ?>;
				--iob-footer-text: <?php echo esc_html( $footer_text ); ?>;
			}
		</style>
		<?php
	}
