<?php
	get_header();
?>

	<main>
		<div class="event--archive__top">
			<div class="event--archive__inner">
				<h1 class="event--archive__title"><span><?php echo esc_html( single_cat_title( '', false ) ); ?> events</span></h1>
			</div>
		</div>

		<div class="events">

			<?php
				$cat        = get_query_var( 'cat' );
				$currentcat = get_category( $cat );
				$the_query  = null;

				if ( $currentcat && ! is_wp_error( $currentcat ) && ! empty( $currentcat->slug ) ) {
					$args      = array(
						'post_type'      => 'event',
						'order'          => 'DESC',
						'posts_per_page' => -1,
						'category_name'  => $currentcat->slug,
					);
					$the_query = new WP_Query( $args );
				}
			?>

			<?php if ( $the_query && $the_query->have_posts() ) : ?>
				<div class="section">
					<div class="section__wrapper section__wrapper--events">
						<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
							<?php include get_template_directory() . '/inc/event-small.php'; ?>
						<?php endwhile; ?>
					</div>
				</div>
			<?php else : ?>
				<div class="section">
					<div class="section__wrapper">
						<p><?php echo 'No posts in ' . esc_html( single_cat_title( '', false ) ) . ' to display.'; ?></p>
					</div>
				</div>
			<?php endif; ?>

			<?php wp_reset_postdata(); ?>
		</div>
	</main>

<?php
	get_footer();
?>
