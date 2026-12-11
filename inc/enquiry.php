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

/** Render the enquiry form. */
function jindal_enquiry_form( $args = array() ) {
	$args   = wp_parse_args( $args, array( 'selected' => '', 'compact' => false ) );
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$opts   = array();
	foreach ( jindal_services() as $s ) {
		$opts[] = $s['title'];
	}
	$opts[] = 'AMC & Support';
	$opts[] = 'Something else';
	ob_start();
	?>
	<form class="form<?php echo $args['compact'] ? ' form--compact' : ''; ?>" id="enquiry" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( 'sent' === $status ) : ?>
			<div class="notice notice--ok" role="status"><?php echo jindal_icon( 'check' ); ?> Thank you — we’ve received your enquiry and will call you back shortly.</div>
		<?php elseif ( 'invalid' === $status ) : ?>
			<div class="notice notice--err" role="alert">Please add your name and a phone number or email so we can reach you.</div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="notice notice--err" role="alert">Something went wrong. Please try again, or call us on <?php echo esc_html( jindal_contact( 'phone' ) ); ?>.</div>
		<?php endif; ?>
		<input type="hidden" name="action" value="jindal_enquiry">
		<?php wp_nonce_field( 'jindal_enquiry', 'jindal_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label>Website <input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></div>
		<div class="form__grid">
			<label class="field"><span>Name <em>*</em></span><input type="text" name="name" required autocomplete="name"></label>
			<label class="field"><span>Phone <em>*</em></span><input type="tel" name="phone" required autocomplete="tel" inputmode="tel"></label>
			<label class="field"><span>Email</span><input type="email" name="email" autocomplete="email"></label>
			<label class="field"><span>Organisation</span><input type="text" name="organisation" autocomplete="organization"></label>
			<label class="field field--full"><span>I’m interested in</span>
				<select name="service">
					<option value="">Choose a service</option>
					<?php foreach ( $opts as $o ) : ?>
						<option <?php selected( $args['selected'], $o ); ?>><?php echo esc_html( $o ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<?php if ( ! $args['compact'] ) : ?>
				<label class="field field--full"><span>How can we help?</span><textarea name="message" rows="4" placeholder="e.g. 40 laptops for a new computer lab, CCTV for two floors, AMC for our office…"></textarea></label>
			<?php endif; ?>
		</div>
		<button class="btn btn--primary btn--block" type="submit">Request a call back <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></button>
		<p class="form__note">Prefer to talk? Call <?php echo esc_html( jindal_contact( 'phone' ) ); ?>. Your details are only used to respond to this enquiry.</p>
	</form>
	<?php
	return ob_get_clean();
}
