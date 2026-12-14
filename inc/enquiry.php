<?php
/**
 * Enquiry / quote form.
 *
 * Every submission is saved as a private "Enquiry" in the admin (so nothing
 * is lost if email delivery fails) and emailed to the business address.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'jindal_enquiry',
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'jindal' ),
					'singular_name' => __( 'Enquiry', 'jindal' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/** Where enquiries are emailed. Filterable. */
function jindal_enquiry_recipient() {
	return apply_filters( 'jindal_enquiry_recipient', jindal_contact( 'email' ) );
}

function jindal_enquiry_handle() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'enquiry', $back );

	if ( ! isset( $_POST['jindal_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jindal_nonce'] ) ), 'jindal_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#enquiry' );
		exit;
	}

	// Honeypot: bots fill every field.
	if ( ! empty( $_POST['company_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$org     = sanitize_text_field( wp_unslash( $_POST['organisation'] ?? '' ) );
	$service = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( '' === $name || ( '' === $phone && ! is_email( $email ) ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'invalid', $back ) . '#enquiry' );
		exit;
	}

	$body = implode(
		"\n",
		array(
			'Name: ' . $name,
			'Phone: ' . $phone,
			'Email: ' . $email,
			'Organisation: ' . $org,
			'Interested in: ' . $service,
			'',
			$message,
			'',
			'Sent from: ' . $back,
		)
	);

	wp_insert_post(
		array(
			'post_type'    => 'jindal_enquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $name, $service ? $service : 'General enquiry' ),
			'post_content' => $body,
		)
	);

	$headers = array();
	if ( is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	wp_mail( jindal_enquiry_recipient(), 'New website enquiry: ' . ( $service ? $service : 'General' ), $body, $headers );

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
	exit;
}
add_action( 'admin_post_nopriv_jindal_enquiry', 'jindal_enquiry_handle' );
add_action( 'admin_post_jindal_enquiry', 'jindal_enquiry_handle' );
