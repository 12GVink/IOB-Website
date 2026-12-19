<?php
	if ( ! check_ajax_referer( 'iob_show_participants', 'participants_nonce', false ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Security verification failed.' ),
			),
			403
		);
	}

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Unauthorized.' ),
			),
			403
		);
	}

	$post_ID = isset( $_POST['post_ID'] ) ? absint( $_POST['post_ID'] ) : 0;

	if ( ! $post_ID || 'event' !== get_post_type( $post_ID ) || ! current_user_can( 'edit_post', $post_ID ) ) {
		wp_send_json(
			array(
				'success'  => false,
				'messages' => array( 'Invalid event or insufficient permissions.' ),
			),
			403
		);
	}

	$response = array();

	// Check if the repeater field has rows of data
	if ( function_exists( 'have_rows' ) && have_rows( 'participant_list', $post_ID ) ) {
		$response[] = array( 'First Name', 'Last Name', 'email address' );

		while ( have_rows( 'participant_list', $post_ID ) ) :
			the_row();

			$first_name = (string) get_sub_field( 'first_name' );
			$last_name  = (string) get_sub_field( 'last_name' );
			$email      = (string) get_sub_field( 'email' );

			$response[] = array( $first_name, $last_name, $email );
		endwhile;
	}

	wp_send_json( $response );
