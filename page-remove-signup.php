<?php
	/**
	* Template Name: Remove sign-up page
	*/

	get_header();
?>

<main class="unsubscribe">
	<div class="unsubscribe__inner">
	<?php
		$is_post   = ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === strtoupper( $_SERVER['REQUEST_METHOD'] ) );
		$raw_src   = $is_post ? $_POST : $_GET;
		$action    = isset( $raw_src['action'] ) ? sanitize_key( wp_unslash( $raw_src['action'] ) ) : '';
		$post_ID   = isset( $raw_src['post_ID'] ) ? absint( $raw_src['post_ID'] ) : 0;
		$unique_ID = isset( $raw_src['unique_ID'] ) ? sanitize_text_field( wp_unslash( $raw_src['unique_ID'] ) ) : '';

		$valid_unique_id = ( '' !== $unique_ID && 1 === preg_match( '/^[a-zA-Z0-9_-]{8,64}$/', $unique_ID ) );

		if ( 'delete' === $action && $post_ID > 0 && $valid_unique_id && function_exists( 'have_rows' ) && function_exists( 'delete_row' ) ) {
			$args        = array(
				'p'           => $post_ID,
				'post_type'   => 'event',
				'post_status' => 'publish',
			);
			$delete_post = new WP_Query( $args );

			if ( $delete_post->have_posts() ) {
				while ( $delete_post->have_posts() ) {
					$delete_post->the_post();
					?>
					<div>
						<?php
						$matched_row_index = null;
						$row_index         = 0;

						if ( have_rows( 'participant_list', $post_ID ) ) {
							while ( have_rows( 'participant_list', $post_ID ) ) :
								the_row();
								$row_index++;
								$row_unique_id = (string) get_sub_field( 'unique_ID' );
								if ( '' !== $row_unique_id && hash_equals( $row_unique_id, $unique_ID ) ) {
									$matched_row_index = $row_index;
									break;
								}
							endwhile;
						}

						if ( null !== $matched_row_index ) {
							if ( $is_post ) {
								$nonce = isset( $_POST['remove_signup_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['remove_signup_nonce'] ) ) : '';
								if ( wp_verify_nonce( $nonce, 'iob_remove_signup_' . $post_ID ) ) {
									delete_row( 'participant_list', $matched_row_index, $post_ID );
									?>
									<h1 class="unsubscribe__title">Your subscription was removed from <?php echo esc_html( get_the_title() ); ?>.</h1>
									<h2 class="unsubscribe__sub-title">
										If you did this in error, sign up again <a href="<?php echo esc_url( get_permalink() ); ?>" class="unsubscribe__url">here</a>, or send us an <a class="unsubscribe__url" href="mailto:iob-svid@tudelft.nl">e-mail</a>.
									</h2>
									<?php
								} else {
									?>
									<h1 class="unsubscribe__title">Could not unsubscribe from <?php echo esc_html( get_the_title() ); ?>.</h1>
									<h2 class="unsubscribe__sub-title">
										The security token expired. Please open the unsubscribe link from your e-mail again, or send us an <a class="unsubscribe__url" href="mailto:iob-svid@tudelft.nl">e-mail</a>.
									</h2>
									<?php
								}
							} else {
								?>
								<h1 class="unsubscribe__title">Unsubscribe from <?php echo esc_html( get_the_title() ); ?>?</h1>
								<h2 class="unsubscribe__sub-title">
									Click the button below to confirm removing your sign-up for this event.
								</h2>
								<form method="post" action="">
									<?php wp_nonce_field( 'iob_remove_signup_' . $post_ID, 'remove_signup_nonce' ); ?>
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="post_ID" value="<?php echo absint( $post_ID ); ?>">
									<input type="hidden" name="unique_ID" value="<?php echo esc_attr( $unique_ID ); ?>">
									<button type="submit" class="button">Confirm unsubscribe</button>
								</form>
								<?php
							}
						} else {
							?>
							<h1 class="unsubscribe__title">
								Could not unsubscribe from <?php echo esc_html( get_the_title() ); ?>.
							</h1>
							<h2 class="unsubscribe__sub-title">
								Your unique ID is invalid, if you're not sure whether your request was received,
								send us an <a class="unsubscribe__url" href="mailto:iob-svid@tudelft.nl">e-mail</a>.
							</h2>
							<?php
						}
						?>
					</div>
					<?php
				}
				wp_reset_postdata();
			} else {
				?>
				<h1 class="unsubscribe__title">
					Could not remove signup.
				</h1>
				<h2 class="unsubscribe__sub-title">The value for post_ID is not an event.</h2>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button">Back to home <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
				<?php
			}
		} else {
			?>
			<h1 class="unsubscribe__title">
				Could not remove signup.
			</h1>
			<h2 class="unsubscribe__sub-title">The link is invalid.</h2>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button">Back to home <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
			<?php
		}
	?>
	</div>
</main>

<?php
	get_footer();
?>
