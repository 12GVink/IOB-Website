<?php
	$response = array();
	$errors   = array();

	if ( ! check_ajax_referer( 'iob_event_signup', 'event_signup_nonce', false ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Security verification failed. Please refresh the page and try again.' ),
			),
			403
		);
	}

	if ( ! function_exists( 'get_field' ) || ! function_exists( 'add_row' ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Event registration is temporarily unavailable.' ),
			),
			500
		);
	}

	$field_key = 'field_5a1181b250f6d';
	$post_ID   = isset( $_POST['post_ID'] ) ? absint( $_POST['post_ID'] ) : 0;

	if ( ! $post_ID || 'event' !== get_post_type( $post_ID ) || 'publish' !== get_post_status( $post_ID ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Invalid event selected.' ),
			),
			400
		);
	}

	if ( ! get_field( 'participant_limit', $post_ID ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Sign-up is not enabled for this event.' ),
			),
			400
		);
	}

	$now    = new DateTime( 'now', new DateTimeZone( 'Europe/Amsterdam' ) );
	$end_dt = iob_parse_datetime( get_field( 'end_datetime', $post_ID ) );
	if ( $end_dt && $now >= $end_dt ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'This event has already passed.' ),
			),
			400
		);
	}

	$event_title  = get_the_title( $post_ID );
	$first_name   = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last_name    = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$email        = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone_number = isset( $_POST['phone_number'] ) ? sanitize_text_field( wp_unslash( $_POST['phone_number'] ) ) : '';

	if ( '' === $first_name ) {
		$errors[] = 'Your First Name field can not be empty';
	}
	if ( '' === $last_name ) {
		$errors[] = 'Your Last Name field can not be empty';
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors[] = 'Please provide a valid Email address';
	}
	if ( '' === $phone_number ) {
		$errors[] = 'Your Phone Number field can not be empty';
	}

	// Check e-mail for duplicate (case-insensitive)
	$participant_emails = array();
	if ( function_exists( 'have_rows' ) && have_rows( 'participant_list', $post_ID ) ) {
		while ( have_rows( 'participant_list', $post_ID ) ) :
			the_row();
			$existing_email = get_sub_field( 'email' );
			if ( is_string( $existing_email ) && '' !== $existing_email ) {
				$participant_emails[] = strtolower( trim( $existing_email ) );
			}
		endwhile;
	}

	if ( '' !== $email && in_array( strtolower( trim( $email ) ), $participant_emails, true ) ) {
		$errors[] = 'You have already signed up for this event, check your e-mail! If this is not the case, send us an e-mail at events@iobdelft.com, we\'ll get you sorted.';
	}

	// Strict validation for allowed public file upload fields (PDF only)
	$file_configs = array(
		'resume'     => array(
			'pretty_name' => 'Resumé',
			'required'    => (string) get_field( 'resume', $post_ID ),
			'max_bytes'   => 10 * 1024 * 1024, // 10 MB
		),
		'motivation' => array(
			'pretty_name' => 'Motivation',
			'required'    => (string) get_field( 'motivation', $post_ID ),
			'max_bytes'   => 10 * 1024 * 1024, // 10 MB
		),
		'portfolio'  => array(
			'pretty_name' => 'Portfolio',
			'required'    => (string) get_field( 'portfolio', $post_ID ),
			'max_bytes'   => 25 * 1024 * 1024, // 25 MB
		),
	);

	$allowed_mimes   = array( 'pdf' => 'application/pdf' );
	$validated_files = array();

	foreach ( $file_configs as $file_key => $config ) {
		$is_enabled  = in_array( $config['required'], array( 'Optional', 'Required' ), true );
		$is_required = ( 'Required' === $config['required'] );

		if ( ! $is_enabled ) {
			continue;
		}

		$has_file = isset( $_FILES[ $file_key ] ) && is_array( $_FILES[ $file_key ] );
		$err_code = $has_file && isset( $_FILES[ $file_key ]['error'] ) ? (int) $_FILES[ $file_key ]['error'] : UPLOAD_ERR_NO_FILE;

		if ( UPLOAD_ERR_NO_FILE === $err_code ) {
			if ( $is_required ) {
				$errors[] = 'Your ' . $config['pretty_name'] . ' field can not be empty';
			}
			continue;
		}

		if ( UPLOAD_ERR_OK !== $err_code ) {
			$errors[] = 'There was an error uploading your ' . $config['pretty_name'] . ' file. Please check the file size and try again.';
			continue;
		}

		$file = $_FILES[ $file_key ];

		if ( empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) ) {
			$errors[] = 'Invalid upload for ' . $config['pretty_name'] . '.';
			continue;
		}

		if ( ! isset( $file['size'] ) || (int) $file['size'] <= 0 || (int) $file['size'] > $config['max_bytes'] ) {
			$max_mb   = (int) ( $config['max_bytes'] / ( 1024 * 1024 ) );
			$errors[] = 'Your ' . $config['pretty_name'] . ' file must be smaller than ' . $max_mb . 'MB.';
			continue;
		}

		$original_name = isset( $file['name'] ) ? sanitize_file_name( wp_unslash( $file['name'] ) ) : '';
		$checked_type  = wp_check_filetype_and_ext( $file['tmp_name'], $original_name, $allowed_mimes );

		if ( empty( $checked_type['ext'] ) || 'pdf' !== strtolower( $checked_type['ext'] ) || 'application/pdf' !== $checked_type['type'] ) {
			$errors[] = 'Your ' . $config['pretty_name'] . ' file must be a valid PDF document.';
			continue;
		}

		// Verify PDF magic header (%PDF-)
		$handle = fopen( $file['tmp_name'], 'rb' );
		$header = $handle ? fread( $handle, 5 ) : '';
		if ( $handle ) {
			fclose( $handle );
		}
		if ( '%PDF-' !== $header ) {
			$errors[] = 'Your ' . $config['pretty_name'] . ' file does not appear to be a valid PDF document.';
			continue;
		}

		$validated_files[ $file_key ] = $file;
	}

	$files = array(
		'resume'     => '',
		'motivation' => '',
		'portfolio'  => '',
	);

	// Only move validated files to WordPress media if all validations passed
	if ( empty( $errors ) && ! empty( $validated_files ) ) {
		if ( ! function_exists( 'wp_handle_upload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$upload_overrides = array(
			'test_form' => false,
			'mimes'     => $allowed_mimes,
		);

		foreach ( $validated_files as $filedescr => $file ) {
			$uploaded = wp_handle_upload( $file, $upload_overrides );

			if ( is_array( $uploaded ) && ! empty( $uploaded['file'] ) && empty( $uploaded['error'] ) ) {
				$filename      = $uploaded['file'];
				$filetype      = wp_check_filetype( basename( $filename ), $allowed_mimes );
				$wp_upload_dir = wp_upload_dir();
				$safe_title    = sanitize_text_field(
					$filedescr . '_' . $first_name . '-' . $last_name . '_' . preg_replace( '/\.[^.]+$/', '', basename( $filename ) )
				);

				$attachment = array(
					'guid'           => $wp_upload_dir['url'] . '/' . basename( $filename ),
					'post_mime_type' => ! empty( $filetype['type'] ) ? $filetype['type'] : 'application/pdf',
					'post_title'     => $safe_title,
					'post_content'   => '',
					'post_status'    => 'inherit',
				);

				$attachment_id = wp_insert_attachment( $attachment, $filename, $post_ID );

				if ( is_wp_error( $attachment_id ) || 0 === (int) $attachment_id ) {
					$errors[] = 'There was an error moving your file, please send us an e-mail.';
				} else {
					$files[ $filedescr ] = (int) $attachment_id;
				}
			} else {
				$upload_error = ( is_array( $uploaded ) && ! empty( $uploaded['error'] ) )
					? sanitize_text_field( $uploaded['error'] )
					: 'There was an error uploading your file.';
				$errors[] = $upload_error;
			}
		}
	}

	if ( ! empty( $errors ) ) {
		$response['success']  = false;
		$response['messages'] = $errors;
		wp_send_json( $response );
	}

	$unique_ID = bin2hex( random_bytes( 8 ) );

	$new_signup_row = array(
		'field_5a1182a650f6e' => $first_name,          // first name
		'field_5a1182d050f6f' => $last_name,           // last name
		'field_5a1182e150f70' => $email,               // email
		'field_5a11831f50f71' => $phone_number,        // phone number
		'field_5a11834e50f72' => $files['resume'],     // resume
		'field_5a1183a250f73' => $files['motivation'], // motivation
		'field_5a1183e050f74' => $files['portfolio'],  // portfolio
		'field_5a1d7c37cfcc0' => $unique_ID,           // unique identifier to allow sign-up deletion
	);

	$update = add_row( $field_key, $new_signup_row, $post_ID );

	if ( false === $update ) {
		$response['success']  = false;
		$response['messages'] = array( 'Something went wrong while saving your registration. Please try again.' );
		wp_send_json( $response );
	}

	$unsub_link = add_query_arg(
		array(
			'action'    => 'delete',
			'post_ID'   => $post_ID,
			'unique_ID' => $unique_ID,
		),
		home_url( '/unsubscribe/' )
	);

	$msg  = '<html><body>';
	$msg .= 'Hi ' . esc_html( $first_name ) . ', <br><br>';
	$msg .= 'You were subscribed to ' . esc_html( $event_title ) . '<br>';
	$msg .= 'If you no longer wish to attend this event, click <a href="' . esc_url( $unsub_link ) . '">here</a>. <br><br>';
	$msg .= 'Kind regards, <br>IDE Business Fair';
	$msg .= '</body></html>';

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: IDE Business Fair <events@iobdelft.com>',
	);

	$subject = 'Signed up for: ' . sanitize_text_field( str_replace( array( "\r", "\n" ), '', wp_strip_all_tags( $event_title ) ) );

	wp_mail( $email, $subject, $msg, $headers );

	$response['success']  = true;
	$response['messages'] = 'Signup received successfully!';

	wp_send_json( $response );
