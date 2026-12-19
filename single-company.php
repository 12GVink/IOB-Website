<?php
	get_header();
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$company_type = iob_get_field( 'company_type' );
			$company_url  = iob_get_field( 'company_url' );
?>

	<main class="company--single__top">
		<div class="company--single__top__wrapper">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="company--single__thumb">
					<?php
					the_post_thumbnail(
						'large',
						array( 'class' => 'company--single__img' )
					);
					?>
				</div>
			<?php endif; ?>

			<div class="company--single__meta">
				<h1 class="company--single__title"><?php the_title(); ?></h1>
				<?php if ( ! empty( $company_type ) ) : ?>
					<span class="company--single__type"><?php echo esc_html( (string) $company_type ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $company_url ) ) : ?>
				<div class="company--single__url">
					<a target="_blank" rel="noopener noreferrer" class="button"
						href="<?php echo esc_url( $company_url ); ?>">
						<i class="fa fa-link" aria-hidden="true"></i> Company Website
					</a>
				</div>
			<?php endif; ?>
		</div>
	</main>

	<div class="company--single__wrapper">
		<?php the_content(); ?>
	</div>

<?php
		endwhile;
	endif;
	get_footer();
?>
