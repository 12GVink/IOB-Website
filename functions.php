<?php
	// Custom post types
	include get_template_directory() . '/inc/event-post-type.php';
	include get_template_directory() . '/inc/company-post-type.php';

	// Custom Fields
	include get_template_directory() . '/inc/front-page-custom-fields.php';
	include get_template_directory() . '/inc/event-custom-fields.php';
	include get_template_directory() . '/inc/event-custom-fields-participants.php';
	include get_template_directory() . '/inc/company-custom-fields.php';
	include get_template_directory() . '/inc/fair-custom-fields.php';
	include get_template_directory() . '/inc/dynamic-darken.php';
	include get_template_directory() . '/inc/contact-custom-fields.php';
	include get_template_directory() . '/inc/option-custom-fields.php';
	include get_template_directory() . '/inc/save-custom-css.php';

	// Theme includes
	include get_template_directory() . '/inc/walkers.php';
	include get_template_directory() . '/inc/customizer.php';

	add_action( 'after_setup_theme', 'custom_theme_setup' );
	add_action( 'wp_enqueue_scripts', 'iob_enqueue_assets' );
	add_action( 'customize_register', 'iob_customize_register' );
	add_action( 'wp_head', 'iob_customize_css' );
	add_action( 'wp_ajax_nopriv_event_signup', 'event_signup' );
	add_action( 'wp_ajax_event_signup', 'event_signup' );
	add_action( 'wp_ajax_show_participants', 'show_participants' );
	add_action( 'phpmailer_init', 'php_send_from_match' );

	function custom_theme_setup() {
		add_theme_support( 'post-thumbnails' ); // Allow posts to have thumbnails
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
		add_theme_support( 'title-tag' ); // Fix the document title tag
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-color-palette', array(
			array(
				'name'  => 'IOB Magenta',
				'slug'  => 'iob-magenta',
				'color' => '#ed2b83',
			),
			array(
				'name'  => 'ID Dark',
				'slug'  => 'id-dark',
				'color' => '#161616',
			),
			array(
				'name'  => 'White',
				'slug'  => 'white',
				'color' => '#ffffff',
			),
			array(
				'name'  => 'Light Surface',
				'slug'  => 'light-surface',
				'color' => '#fcfcfc',
			),
			array(
				'name'  => 'ID Blue',
				'slug'  => 'id-blue',
				'color' => '#5454ff',
			),
			array(
				'name'  => 'ID Teal',
				'slug'  => 'id-teal',
				'color' => '#00c7c4',
			),
		) );

		register_nav_menus( array(
			'primary-menu' => 'Primary Menu',
			'sitemap'      => 'Footer Sitemap',
		) );

		// Add image sizes
		add_image_size( 'front-page-hero', 1920, 1080, true );
	}

	function iob_enqueue_assets() {
		$theme_info    = wp_get_theme();
		$theme_version = $theme_info->get( 'Version' );
		$template_uri  = get_template_directory_uri();
		$template_dir  = get_template_directory();

		wp_enqueue_style(
			'mulish',
			'https://fonts.googleapis.com/css2?family=Mulish:wght@300;400;500;600;700;800;900&display=swap',
			array(),
			null
		);

		wp_enqueue_style(
			'fontawesome',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css',
			array(),
			'4.7.0'
		);

		wp_enqueue_style(
			'main',
			$template_uri . '/static/css/main.css',
			array(),
			$theme_version
		);

		$custom_css_path = $template_dir . '/static/css/custom-options.css';
		if ( file_exists( $custom_css_path ) ) {
			wp_enqueue_style(
				'custom-styles',
				$template_uri . '/static/css/custom-options.css',
				array( 'main' ),
				filemtime( $custom_css_path )
			);
		}

		wp_enqueue_script(
			'scripts',
			$template_uri . '/static/js/main.js',
			array( 'jquery' ),
			$theme_version,
			true
		);

		$localized_data = array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
		);

		if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
			$localized_data['participantsNonce'] = wp_create_nonce( 'iob_show_participants' );
		}

		wp_localize_script(
			'scripts',
			'wpjs_object',
			$localized_data
		);
	}

	/**
	 * Safely fetch an ACF field value even if ACF is inactive.
	 *
	 * @param string     $selector     Field name or key.
	 * @param int|string $post_id      Post ID or 'option'.
	 * @param bool       $format_value Whether to format the value.
	 * @return mixed
	 */
	function iob_get_field( $selector, $post_id = false, $format_value = true ) {
		if ( ! function_exists( 'get_field' ) ) {
			return null;
		}
		return get_field( $selector, $post_id, $format_value );
	}

	/**
	 * Safely parse an ACF date or datetime string into a DateTime object.
	 *
	 * @param mixed       $value         Raw ACF value.
	 * @param string|null $format        Optional explicit DateTime format (e.g. 'd/m/Y').
	 * @param string      $timezone_name Target timezone identifier.
	 * @return DateTime|null
	 */
	function iob_parse_datetime( $value, $format = null, $timezone_name = 'Europe/Amsterdam' ) {
		if ( empty( $value ) || ! is_string( $value ) ) {
			return null;
		}

		try {
			$timezone = new DateTimeZone( $timezone_name );

			if ( null !== $format ) {
				$dt = DateTime::createFromFormat( $format, $value, $timezone );
				return ( $dt instanceof DateTime ) ? $dt : null;
			}

			$dt = DateTime::createFromFormat( 'd-m-Y H:i', $value, $timezone );
			if ( $dt instanceof DateTime ) {
				return $dt;
			}

			$dt = new DateTime( $value );
			$dt->setTimezone( $timezone );
			return $dt;
		} catch ( Exception $e ) {
			return null;
		}
	}

	// Disable posts
	function remove_posts_menu() {
		remove_menu_page( 'edit.php' );
	}
	add_action( 'admin_menu', 'remove_posts_menu' );

	function event_signup() {
		include get_template_directory() . '/inc/event-signup.php';
		wp_die();
	}

	function show_participants() {
		include get_template_directory() . '/inc/show-participants.php';
		wp_die();
	}

	function get_the_formatted_content( $more_link_text = '(more...)', $stripteaser = 0, $more_file = '' ) {
		$content = get_the_content( $more_link_text, $stripteaser, $more_file );
		$content = apply_filters( 'the_content', $content );
		$content = str_replace( ']]>', ']]&gt;', $content );
		return $content;
	}

	function php_send_from_match( $phpmailer ) {
		$phpmailer->Sender = $phpmailer->From;
	}

	/* Create a variable for the image folder, so templates can reference static/img consistently. */
	$img_folder = get_template_directory_uri() . '/static/img/';
