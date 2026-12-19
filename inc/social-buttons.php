<?php
	if ( function_exists( 'have_rows' ) && have_rows( 'social_button_repeater', 'option' ) ) :
		$allowed_icon_html = array(
			'i' => array(
				'class'       => array(),
				'aria-hidden' => array(),
			),
		);

		while ( have_rows( 'social_button_repeater', 'option' ) ) :
			the_row();
			$social_link = (string) get_sub_field( 'social_link' );
			$social_name = (string) get_sub_field( 'social_name' );
			$social_icon = (string) get_sub_field( 'social_icon' );
			$social_slug = sanitize_html_class( $social_name );
?>

				<a href="<?php echo esc_url( $social_link ); ?>" class="button button--social button--<?php echo esc_attr( $social_slug ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo wp_kses( $social_icon, $allowed_icon_html ); ?> <?php echo esc_html( $social_name ); ?>
				</a>

<?php
		endwhile;
	endif;
