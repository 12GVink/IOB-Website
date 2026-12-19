<article class="company--small">
	<a href="<?php echo esc_url( get_permalink() ); ?>" class="company--small__thumb">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium' ); ?>
		<?php else : ?>
			<span class="company--small__placeholder"><?php the_title(); ?></span>
		<?php endif; ?>
	</a>

	<?php if ( is_archive() ) : ?>
		<div class="company--small__body">
			<h2 class="company--small__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
			<?php
				$company_type = iob_get_field( 'company_type' );
				if ( ! empty( $company_type ) ) :
			?>
				<span class="company--small__type"><?php echo esc_html( (string) $company_type ); ?></span>
			<?php endif; ?>
			<a href="<?php echo esc_url( get_permalink() ); ?>" class="company--small__link">Read more <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
		</div>
	<?php endif; ?>
</article>
