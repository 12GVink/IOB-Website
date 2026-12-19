<?php
	$now       = new DateTime( 'now', new DateTimeZone( 'Europe/Amsterdam' ) );
	$end_dt    = iob_parse_datetime( iob_get_field( 'end_datetime' ) );
	$is_future = ( $end_dt instanceof DateTime ) && ( $now < $end_dt );

	if ( $is_future ) {
		$participants             = iob_get_field( 'participant_list' );
		$count                    = is_array( $participants ) ? count( $participants ) : 0;
		$max_invited_participants = (int) iob_get_field( 'max_invited_participants' );
		$participant_limit        = (bool) iob_get_field( 'participant_limit' );

		if ( $participant_limit ) :

			if ( $max_invited_participants > 0 && $count >= $max_invited_participants ) {
				?>
				<div class="event-signup__message event-signup__message--failed">
					Unfortunately, this event is full. You'll be able to sign up, but you'll be put on the waiting list.
				</div>
				<?php
			}
			?>

			<form action="#" method="post" enctype="multipart/form-data" class="event-signup">
				<?php
					$post_ID    = get_the_ID();
					$category   = '';
					$categories = get_the_category();
					if ( ! empty( $categories ) && isset( $categories[0]->name ) ) {
						$category = $categories[0]->name;
					}

					$req_fields = array(
						'first_name'   => array( 'First Name', 'text', 'Required' ),
						'last_name'    => array( 'Last Name', 'text', 'Required' ),
						'email'        => array( 'Email', 'email', 'Required' ),
						'phone_number' => array( 'Phone Number', 'tel', 'Required' ),
						'resume'       => array( 'Resumé', 'file', (string) iob_get_field( 'resume' ) ),
						'motivation'   => array( 'Motivation', 'file', (string) iob_get_field( 'motivation' ) ),
						'portfolio'    => array( 'Portfolio', 'file', (string) iob_get_field( 'portfolio' ) ),
					);

					foreach ( $req_fields as $field => $value ) {
						$requirement = $value[2];
						if ( 'Required' === $requirement || 'Optional' === $requirement ) {
							$field_id    = 'event-signup-' . $field;
							$is_required = ( 'Required' === $requirement );
							?>
							<label for="<?php echo esc_attr( $field_id ); ?>">
								<?php echo esc_html( $value[0] ); ?><?php echo $is_required ? ' *' : ''; ?>
							</label>
							<?php if ( ! $is_required ) : ?>
								<p><?php echo esc_html( $value[0] ); ?> is an optional field</p>
							<?php endif; ?>
							<input
								id="<?php echo esc_attr( $field_id ); ?>"
								name="<?php echo esc_attr( $field ); ?>"
								type="<?php echo esc_attr( $value[1] ); ?>"
								<?php echo ( 'file' === $value[1] ) ? 'accept=".pdf,application/pdf"' : ''; ?>
								<?php echo $is_required ? 'required' : ''; ?>
							>
							<?php
						}
					}

					wp_nonce_field( 'iob_event_signup', 'event_signup_nonce' );
				?>

				<input type="hidden" name="post_ID" value="<?php echo absint( $post_ID ); ?>">
				<input type="hidden" name="category" value="<?php echo esc_attr( $category ); ?>">
				<input type="hidden" name="action" value="event_signup">

				<button type="submit" class="button">
					Submit
					<span class="button--loading">&#xf1ce;</span>
					<span class="button--success">&#xf00c;</span>
				</button>
			</form>

		<?php else : ?>
			<div class="event-signup__message event-signup__message--success">
				You don't have to sign up for this event, see you there!
			</div>
		<?php endif; ?>
		<?php
	} else {
		?>
		<div class="event-signup__message event-signup__message--failed">
			This event has already passed, we hope to see you another time.
		</div>
		<?php
	}
