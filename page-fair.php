<?php
	/**
	* Template Name: Fair Page
	*/

	get_header();
?>

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<main class="fair__top">
			<div class="fair__inner">
				<h1 class="fair__title"><span><?php the_title(); ?></span></h1>
			</div>
		</main>

		<div class="section">
			<div class="section__wrapper">
				<div class="fair__descr"><?php echo get_the_formatted_content(); ?></div>
			</div>
		</div>

		<?php
			$fair_map = iob_get_field( 'fair_map' );
			if ( ! empty( $fair_map ) ) :
		?>
			<section class="section-band section-band--alt">
				<div class="section__title__wrapper">
					<h2 class="section__title"><span>Map</span></h2>
				</div>
				<div class="section">
					<div class="section__wrapper">
						<div class="fair__map-frame">
							<img src="<?php echo esc_url( $fair_map ); ?>" alt="Fair Map" class="fair__map">
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; endif; ?>


<?php
	get_footer();
?>
