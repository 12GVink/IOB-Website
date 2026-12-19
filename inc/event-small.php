<article class="event--small"<?php echo ! empty( $order_override ) ? ' ' . $order_override : ''; ?>>
	<a class="event--small__media" href="<?php echo esc_url( get_permalink() ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large' ); ?>
		<?php else : ?>
			<div class="event--small__placeholder" aria-hidden="true">
				<i class="fa fa-calendar" aria-hidden="true"></i>
			</div>
		<?php endif; ?>
	</a>

	<div class="event--small__body">
		<?php
			$start         = iob_parse_datetime( iob_get_field( 'start_datetime' ) );
			$end           = iob_parse_datetime( iob_get_field( 'end_datetime' ) );
			$location_name = iob_get_field( 'location_name' );

			if ( $start ) :
				$start_month = $start->format( 'F' );
				$start_day   = $start->format( 'jS' );
				$start_time  = $start->format( 'H:i' );
				$date_text   = $start_month . ' ' . $start_day . ', ' . $start_time;

				if ( $end ) {
					$end_month  = $end->format( 'F' );
					$end_day    = $end->format( 'jS' );
					$end_time   = $end->format( 'H:i' );
					$date_text .= ' – ';
					if ( $start->format( 'Y-m-d' ) !== $end->format( 'Y-m-d' ) ) {
						$date_text .= $end_month . ' ' . $end_day . ', ' . $end_time;
					} else {
						$date_text .= $end_time;
					}
				}
		?>
			<time class="event--small__date"><?php echo esc_html( $date_text ); ?></time>
		<?php endif; ?>

		<h3 class="event--small__title">
			<a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a>
		</h3>

		<?php if ( ! empty( $location_name ) ) : ?>
			<p class="event--small__location">
				<i class="fa fa-map-marker" aria-hidden="true"></i>
				<?php echo esc_html( (string) $location_name ); ?>
			</p>
		<?php endif; ?>
	</div>
</article>
