<?php
	get_header();
?>
	<main class="page-404">
		<div class="page-404__inner">
			<h1 class="page-404__title">Help! You've hit an error 404.</h1>
			<h2 class="page-404__sub-title">It's probably our fault, let's get you back on track.</h2>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button">Back to home <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
		</div>
	</main>
<?php
	get_footer();
?>
