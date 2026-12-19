<?php
	function generate_options_css( $post_id = null ) {
		if ( ! is_string( $post_id ) || 0 !== strpos( $post_id, 'option' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$ss_dir  = get_stylesheet_directory();
		$css_dir = $ss_dir . '/static/css';

		if ( ! is_dir( $css_dir ) ) {
			wp_mkdir_p( $css_dir );
		}

		if ( ! is_writable( $css_dir ) ) {
			return;
		}

		ob_start();
		require $ss_dir . '/inc/custom-option-css.php';
		$css = ob_get_clean();

		if ( is_string( $css ) ) {
			file_put_contents( $css_dir . '/custom-options.css', $css, LOCK_EX );
		}
	}
	add_action( 'acf/save_post', 'generate_options_css', 20 );
