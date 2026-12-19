<?php
	get_header();
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
?>

	<main class="event--single__top">
		<div class="event--single__top__wrapper">
			<?php
				$start         = iob_parse_datetime( iob_get_field( 'start_datetime' ) );
				$end           = iob_parse_datetime( iob_get_field( 'end_datetime' ) );
				$location_name = iob_get_field( 'location_name' );
				$categories    = get_the_category_list( ' ' );
			?>

			<?php if ( ! empty( $categories ) ) : ?>
				<div class="event--single__categories">
					<?php echo wp_kses_post( $categories ); ?>
				</div>
			<?php endif; ?>

			<h1 class="event--single__title"><span><?php the_title(); ?></span></h1>

			<div class="event--single__meta">
				<?php
					if ( $start ) {
						$start_month = $start->format( 'F' );
						$start_day   = $start->format( 'jS' );
						$start_time  = $start->format( 'H:i' );
						$date_str    = $start_month . ' ' . $start_day . ', ' . $start_time;

						if ( $end ) {
							$end_month = $end->format( 'F' );
							$end_day   = $end->format( 'jS' );
							$end_time  = $end->format( 'H:i' );

							$date_str .= ' – ';
							if ( $start->format( 'Y-m-d' ) !== $end->format( 'Y-m-d' ) ) {
								$date_str .= $end_month . ' ' . $end_day . ', ' . $end_time;
							} else {
								$date_str .= $end_time;
							}
						}

						echo '<span><i class="fa fa-calendar" aria-hidden="true"></i>' . esc_html( $date_str ) . '</span>';
					}

					if ( ! empty( $location_name ) ) {
						echo '<span><i class="fa fa-map-marker" aria-hidden="true"></i>' . esc_html( (string) $location_name ) . '</span>';
					}
				?>
			</div>
		</div>
	</main>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="event--single__thumb">
			<?php
			the_post_thumbnail(
				'large',
				array( 'class' => 'event--single__img' )
			);
			?>
		</div>
	<?php endif; ?>

	<div class="event--single__wrapper">
		<?php
			$facebook_url = iob_get_field( 'facebook_url' );
			if ( ! empty( $facebook_url ) ) :
		?>
			<a class="button button--facebook" href="<?php echo esc_url( $facebook_url ); ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook" aria-hidden="true"></i> Event Page</a>
		<?php
			endif;
			the_content();
		?>
	</div>

<?php
		endwhile;
	endif;
	get_footer();
?>
