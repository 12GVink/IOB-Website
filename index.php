<?php
	get_header();
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
?>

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
		endwhile;
	endif;
	get_footer();
?>
