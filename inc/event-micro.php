<div class="event--micro">
	<?php
		$start = iob_parse_datetime( iob_get_field( 'start_datetime' ) );
		$end   = iob_parse_datetime( iob_get_field( 'end_datetime' ) );

		if ( ! isset( $current_date ) ) {
			$current_date = '';
		}

		if ( $start ) :
			$start_time = $start->format( 'H:i' );
			$end_time   = $end ? $end->format( 'H:i' ) : '';

			if ( $current_date !== $start->format( 'd-m-Y' ) ) :
				$current_date = $start->format( 'd-m-Y' );
	?>
				<h4><?php echo esc_html( $start->format( 'l, F jS' ) ); ?></h4>
			<?php endif; ?>

			<h5><?php echo esc_html( $end_time ? $start_time . ' - ' . $end_time : $start_time ); ?> <a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h5>
	<?php else : ?>
			<h5><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h5>
	<?php endif; ?>
</div>
