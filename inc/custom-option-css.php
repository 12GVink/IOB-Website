<?php
	if ( function_exists( 'have_rows' ) && have_rows( 'social_button_repeater', 'option' ) ) :
		while ( have_rows( 'social_button_repeater', 'option' ) ) :
			the_row();
			$social_name  = sanitize_html_class( (string) get_sub_field( 'social_name' ) );
			$social_color = sanitize_hex_color( (string) get_sub_field( 'social_color' ) );

			if ( '' === $social_name || empty( $social_color ) ) {
				continue;
			}

			$social_hover = sanitize_hex_color( color_luminance( $social_color, -0.15 ) );
			if ( empty( $social_hover ) ) {
				$social_hover = $social_color;
			}
?>
.button.button--<?php echo $social_name; ?> {
	background: <?php echo $social_color; ?>;
}

.button.button--<?php echo $social_name; ?>:hover,
.button.button--<?php echo $social_name; ?>:focus {
	background: <?php echo $social_hover; ?>;
}
<?php
		endwhile;
	endif;
