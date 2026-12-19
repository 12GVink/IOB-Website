<?php
get_header();
?>
<main>
	<div class="event--archive__top">
		<div class="event--archive__inner">
			<h1 class="event--archive__title"><span><?php echo esc_html( post_type_archive_title( '', false ) ); ?></span></h1>
		</div>
	</div>

	<div class="events">

		<?php
		$current_date = new DateTime( 'now', new DateTimeZone( 'Europe/Amsterdam' ) );
		$first_past   = true;
		$wrapper_open = false;
		$post_no      = 0;
		?>

		<?php if ( have_posts() ) : ?>
			<div class="section">
				<?php while ( have_posts() ) : the_post(); ?>

					<?php
					$start = iob_parse_datetime( iob_get_field( 'start_datetime' ) );

					if ( $start && $start >= $current_date && $first_past && 0 === $post_no ) :
						$wrapper_open       = true;
						$events_signup_url  = get_theme_mod( 'iob_events_signup_url', 'https://eventix.shop/uaq89ewa' );
						$events_signup_text = get_theme_mod( 'iob_events_signup_text', 'Sign up here!' );
						?>
						<div class="events__section-header">
							<h2 class="section__title"><span>Upcoming Events</span></h2>
							<?php if ( ! empty( $events_signup_url ) && ! empty( $events_signup_text ) ) : ?>
								<a class="button" href="<?php echo esc_url( $events_signup_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $events_signup_text ); ?> <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
							<?php endif; ?>
						</div>
						<div class="section__wrapper section__wrapper--events">
					<?php endif; ?>

					<?php
					if ( ( ! $start || $start < $current_date ) && $first_past ) :
						$first_past = false;
						if ( $wrapper_open ) :
							?>
						</div>
						<?php endif; ?>
						<?php $wrapper_open = true; ?>
						<div class="events__section-header">
							<h2 class="section__title"><span>Past Events</span></h2>
						</div>
						<div class="section__wrapper section__wrapper--events">
					<?php endif; ?>

					<?php
					// Add an order to upcoming events to sort them reverse from how we got them
					if ( $start && $start > $current_date ) {
						$order_override = 'style="order: -' . (int) $post_no . '"';
						$post_no++;
					} else {
						$order_override = '';
					}
					?>

					<?php include get_template_directory() . '/inc/event-small.php'; ?>

				<?php endwhile; ?>
				<?php if ( $wrapper_open ) : ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</main>

	<div class="section">
		<div class="section__wrapper">
			<?php include get_template_directory() . '/inc/pagination.php'; ?>
		</div>
	</div>

<?php
get_footer();
?>
