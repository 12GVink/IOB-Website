<?php
	/**
	* Template Name: Contact Page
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
				<div class="contact__social">
					<?php include get_template_directory() . '/inc/social-buttons.php'; ?>
				</div>
			</div>
		</div>


	<!-- ********* -->
	<!-- COMMITTEE -->
	<!-- ********* -->

	<?php
		$committee_image = iob_get_field( 'committee_image' );
		$committee_info  = iob_get_field( 'committee_info' );
		if ( $committee_image || $committee_info ) :
	?>
		<div class="section__title__wrapper">
			<h2 class="section__title"><span>The Committee</span></h2>
		</div>
		<div class="section">
			<div class="section__wrapper section__wrapper--committee">
				<?php
					if ( $committee_image ) {
						echo wp_get_attachment_image(
							(int) $committee_image,
							'large',
							false,
							array( 'class' => 'committee__image' )
						);
					}
					if ( ! empty( $committee_info ) ) {
						echo '<div class="committee__info">' . wp_kses_post( $committee_info ) . '</div>';
					}
				?>
			</div>
		</div>
	<?php endif; ?>

	<?php endwhile; endif; ?>

<?php
	get_footer();
?>
