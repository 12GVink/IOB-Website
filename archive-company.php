<?php
	/**
	* Template Name: Company Archive Page
	*/

	get_header();
?>
	<main class="company--archive__top">
		<div class="company--archive__inner">
			<h1 class="company--archive__title"><span><?php echo esc_html( post_type_archive_title( '', false ) ); ?></span></h1>
		</div>
	</main>

	<?php
		$args = array(
			'post_type'      => 'company',
			'posts_per_page' => -1,
			'orderby'        => 'publish_date',
			'order'          => 'DESC',
		);
		$loop = new WP_Query( $args );
		if ( $loop->have_posts() ) :
	?>

	<div class="section">
		<div class="section__wrapper section__wrapper--companies">
			<?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
				<?php include get_template_directory() . '/inc/company-small.php'; ?>
			<?php endwhile; ?>
		</div>
	</div>

	<?php
		endif;
		wp_reset_postdata();
	?>
<?php
	get_footer();
?>
