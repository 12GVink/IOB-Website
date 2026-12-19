<?php
	get_header();
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$hero_bg_url = get_the_post_thumbnail_url( get_the_ID(), 'front-page-hero' );
?>

	<section class="section section--hero">
		<div class="section--hero__background"<?php echo $hero_bg_url ? ' style="background-image: url(\'' . esc_url( $hero_bg_url ) . '\');"' : ''; ?>></div>
		<div class="section--hero__inner">
			<div class="section--hero__container">
				<?php
					$image = iob_get_field( 'front_page_logo' );
					if ( is_array( $image ) && ! empty( $image['url'] ) ) :
				?>
					<img src="<?php echo esc_url( $image['url'] ); ?>"
						alt="Logo Industrial Design Engineering Business Fair"
						class="section--hero__logo">
				<?php endif; ?>

				<h1 class="section--hero__title"><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></h1>

				<?php
					$fair_start_dt = iob_parse_datetime( iob_get_field( 'fair_start_date', 'option' ), 'd/m/Y' );
					$fair_end_dt   = iob_parse_datetime( iob_get_field( 'fair_end_date', 'option' ), 'd/m/Y' );

					if ( $fair_start_dt && $fair_end_dt ) :
						$fair_start_month = $fair_start_dt->format( 'F' );
						$fair_start_day   = $fair_start_dt->format( 'jS' );
						$fair_end_month   = $fair_end_dt->format( 'F' );
						$fair_end_day     = $fair_end_dt->format( 'jS' );
						$is_consecutive   = ( (int) $fair_start_dt->diff( $fair_end_dt )->days === 1 );
				?>
					<p class="section--hero__date">
						<i class="fa fa-calendar" aria-hidden="true"></i>
						<?php
							echo esc_html( $fair_start_month . ' ' . $fair_start_day . ' ' );
							echo $is_consecutive ? '&amp;' : 'to';
							echo ' ';
							if ( $fair_start_month !== $fair_end_month ) {
								echo esc_html( $fair_end_month . ' ' );
							}
							echo esc_html( $fair_end_day );
						?>
					</p>
				<?php endif; ?>

				<?php
					$query = new WP_Query( array(
						'post_type'      => 'event',
						'posts_per_page' => 1,
						'fields'         => 'ids',
					) );
					if ( $query->have_posts() ) :
						$event_archive_link = get_post_type_archive_link( 'event' );
						$hero_cta_text      = get_theme_mod( 'iob_hero_cta_text', 'Activities' );
						if ( $event_archive_link && ! empty( $hero_cta_text ) ) :
				?>
					<div class="section--hero__actions">
						<a href="<?php echo esc_url( $event_archive_link ); ?>" class="button button--signup"><?php echo esc_html( $hero_cta_text ); ?> <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				<?php
						endif;
					endif;
					wp_reset_postdata();
				?>
			</div>

			<?php
				$tagline = get_bloginfo( 'description' );
				if ( ! empty( $tagline ) ) :
			?>
				<div class="section--hero__container section--hero__container--kick">
					<h2 class="section--hero__kickstart"><?php echo esc_html( $tagline ); ?></h2>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- *************** -->
	<!-- FAIR STATISTICS -->
	<!-- *************** -->

	<?php if ( function_exists( 'have_rows' ) && have_rows( 'stats_repeat_group' ) ) : ?>
	<section class="section section--stats">
		<div class="section__wrapper">
			<?php while ( have_rows( 'stats_repeat_group' ) ) : the_row(); ?>
				<div class="section--stats__group">
					<h3 class="stat__value"><?php echo esc_html( (string) get_sub_field( 'stat_value' ) ); ?>+</h3>
					<h4 class="stat__description"><?php echo esc_html( (string) get_sub_field( 'stat_description' ) ); ?></h4>
				</div>
			<?php endwhile; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- ****** -->
	<!-- FAIR -->
	<!-- ****** -->

	<section class="section-band">
		<div class="section__title__wrapper section__title__wrapper--narrow">
			<h2 class="section__title"><span>The Fair</span></h2>
		</div>
		<div class="section">
			<div class="section__wrapper section__wrapper--fair">
				<div class="fair-intro__body">
					<?php the_content(); ?>
				</div>
				<?php
					$fair_page = get_page_by_path( 'fair' );
					if ( ! $fair_page ) {
						$fair_query = new WP_Query( array(
							'post_type'      => 'page',
							'post_status'    => 'publish',
							'title'          => 'fair',
							'posts_per_page' => 1,
						) );
						if ( $fair_query->have_posts() ) {
							$fair_page = $fair_query->posts[0];
						}
						wp_reset_postdata();
					}
					if ( $fair_page instanceof WP_Post ) :
						$fair_cta_text = get_theme_mod( 'iob_fair_cta_text', 'Discover the fair' );
				?>
					<div class="section__link__wrapper">
						<a href="<?php echo esc_url( get_permalink( $fair_page ) ); ?>" class="button"><?php echo esc_html( $fair_cta_text ); ?> <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- ********* -->
	<!-- COMPANIES -->
	<!-- ********* -->

	<?php
		$args = array(
			'post_type'      => 'company',
			'posts_per_page' => 8,
			'orderby'        => 'publish_date',
			'order'          => 'DESC',
		);
		$loop = new WP_Query( $args );
		if ( $loop->have_posts() ) :
	?>
	<section class="section-band section-band--alt">
		<div class="section__title__wrapper">
			<h2 class="section__title"><span>The Companies</span></h2>
		</div>
		<div class="section">
			<div class="section__wrapper section__wrapper--companies">
				<?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
					<?php include get_template_directory() . '/inc/company-small.php'; ?>
				<?php endwhile; ?>
				<?php
					$company_archive_link = get_post_type_archive_link( 'company' );
					if ( $company_archive_link ) :
				?>
				<div class="section__link__wrapper">
					<a href="<?php echo esc_url( $company_archive_link ); ?>" class="button">See all companies <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
		endif;
		wp_reset_postdata();
	?>

	<!-- ****** -->
	<!-- EVENTS -->
	<!-- ****** -->

	<?php
		$today         = current_time( 'Ymd' );
		$upcoming_loop = new WP_Query( array(
			'post_type'      => 'event',
			'posts_per_page' => 3,
			'meta_query'     => array(
				array(
					'key'     => 'start_datetime',
					'compare' => '>=',
					'value'   => $today,
					'type'    => 'DATE',
				),
			),
			'orderby'        => 'start_datetime',
			'order'          => 'ASC',
		) );
		if ( $upcoming_loop->have_posts() ) :
	?>
	<section class="section-band">
		<div class="section__title__wrapper">
			<h2 class="section__title"><span>Upcoming Events</span></h2>
		</div>
		<div class="section">
			<div class="section__wrapper section__wrapper--events">
				<?php while ( $upcoming_loop->have_posts() ) : $upcoming_loop->the_post(); ?>
					<?php include get_template_directory() . '/inc/event-small.php'; ?>
				<?php endwhile; ?>
				<?php
					$event_archive_link = get_post_type_archive_link( 'event' );
					if ( $event_archive_link ) :
				?>
				<div class="section__link__wrapper">
					<a href="<?php echo esc_url( $event_archive_link ); ?>" class="button">See all events <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
		endif;
		wp_reset_postdata();
	?>

<?php
		endwhile;
	endif;
	get_footer();
?>
