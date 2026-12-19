<?php
	// Dynamic Darken Colors
	function color_luminance( $hex, $percent ) {
		if ( ! is_string( $hex ) ) {
			return '#000000';
		}

		// Validate hex string
		$hex = preg_replace( '/[^0-9a-f]/i', '', $hex );
		if ( ! is_string( $hex ) || ( strlen( $hex ) !== 3 && strlen( $hex ) !== 6 ) ) {
			return '#000000';
		}

		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		$percent = (float) $percent;
		$new_hex = '#';

		// Convert to decimal and change luminosity
		for ( $i = 0; $i < 3; $i++ ) {
			$dec      = hexdec( substr( $hex, $i * 2, 2 ) );
			$dec      = (int) round( min( max( 0, $dec + $dec * $percent ), 255 ) );
			$new_hex .= str_pad( dechex( $dec ), 2, '0', STR_PAD_LEFT );
		}

		return $new_hex;
	}
