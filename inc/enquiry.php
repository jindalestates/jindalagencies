<?php
/**
 * Enquiry / quote form.
 *
 * Every submission is saved as a private "Enquiry" in the admin (so nothing
 * is lost if email delivery fails) and emailed to the business address as a
 * formatted HTML message with a plain-text fallback.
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
if ( ! function_exists( 'jindal_enquiry_recipient' ) ) {
function jindal_enquiry_recipient() {
	return apply_filters( 'jindal_enquiry_recipient', jindal_contact( 'email' ) );
}
}

/**
 * Optional SMTP, so mail is delivered reliably instead of landing in spam.
 * Add to wp-config.php (any SMTP account, e.g. the company mailbox):
 *   define( 'JINDAL_SMTP_HOST', 'smtp.example.com' );
 *   define( 'JINDAL_SMTP_PORT', 587 );
 *   define( 'JINDAL_SMTP_SECURE', 'tls' );   // 'tls', 'ssl' or '' for none
 *   define( 'JINDAL_SMTP_USER', 'user@example.com' );
 *   define( 'JINDAL_SMTP_PASS', 'password' );
 *   define( 'JINDAL_SMTP_FROM', 'user@example.com' ); // optional, defaults to the user
 * If an SMTP plugin is already active, leave these out and it takes over.
 */
add_action(
	'phpmailer_init',
	function ( $mailer ) {
		if ( ! defined( 'JINDAL_SMTP_HOST' ) || ! JINDAL_SMTP_HOST ) {
			return;
		}
		$mailer->isSMTP();
		$mailer->Host       = JINDAL_SMTP_HOST;
		$mailer->Port       = defined( 'JINDAL_SMTP_PORT' ) ? (int) JINDAL_SMTP_PORT : 587;
		$mailer->SMTPSecure = defined( 'JINDAL_SMTP_SECURE' ) ? JINDAL_SMTP_SECURE : 'tls';
		if ( defined( 'JINDAL_SMTP_USER' ) && JINDAL_SMTP_USER ) {
			$mailer->SMTPAuth = true;
			$mailer->Username = JINDAL_SMTP_USER;
			$mailer->Password = defined( 'JINDAL_SMTP_PASS' ) ? JINDAL_SMTP_PASS : '';
		}
		$from = defined( 'JINDAL_SMTP_FROM' ) && JINDAL_SMTP_FROM ? JINDAL_SMTP_FROM : ( defined( 'JINDAL_SMTP_USER' ) ? JINDAL_SMTP_USER : '' );
		if ( is_email( $from ) ) {
			$mailer->setFrom( $from, wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . ' website', false );
		}
	}
);

add_action(
	'wp_mail_failed',
	function ( $error ) {
		error_log( 'Jindal enquiry mail failed: ' . $error->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}
);

/** Short text, trimmed to a sane length. */
if ( ! function_exists( 'jindal_enquiry_clean' ) ) {
function jindal_enquiry_clean( $key, $max = 200, $multiline = false ) {
	$value = wp_unslash( $_POST[ $key ] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$value = is_scalar( $value ) ? (string) $value : '';
	$value = $multiline ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $max ) : substr( $value, 0, $max );
}
}

/** The enquiry as a styled HTML email. */
if ( ! function_exists( 'jindal_enquiry_html' ) ) {
function jindal_enquiry_html( $f ) {
	$row = function ( $label, $value_html ) {
		return '<tr><td style="padding:10px 16px;width:150px;color:#6a6a6a;font-size:13px;vertical-align:top;border-bottom:1px solid #eee">' . esc_html( $label ) . '</td><td style="padding:10px 16px;font-size:15px;color:#0a0a0a;vertical-align:top;border-bottom:1px solid #eee">' . $value_html . '</td></tr>';
	};
	$dash  = '<span style="color:#a6a6a6">—</span>';
	$rows  = $row( 'Name', '<strong>' . esc_html( $f['name'] ) . '</strong>' );
	$rows .= $row( 'Phone', $f['phone'] ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $f['phone'] ) ) . '" style="color:#0048b0;text-decoration:none">' . esc_html( $f['phone'] ) . '</a>' : $dash );
	$rows .= $row( 'Email', is_email( $f['email'] ) ? '<a href="mailto:' . esc_attr( $f['email'] ) . '" style="color:#0048b0;text-decoration:none">' . esc_html( $f['email'] ) . '</a>' : $dash );
	$rows .= $row( 'Organisation', $f['org'] ? esc_html( $f['org'] ) : $dash );
	$rows .= $row( 'Interested in', $f['service'] ? esc_html( $f['service'] ) : $dash );
	$rows .= $row( 'Message', $f['message'] ? nl2br( esc_html( $f['message'] ) ) : $dash );

	$reply = is_email( $f['email'] ) ? '<a href="mailto:' . esc_attr( $f['email'] ) . '?subject=' . rawurlencode( 'Re: your enquiry to Jindal Agencies' ) . '" style="display:inline-block;margin-top:20px;padding:11px 22px;border-radius:99px;background:#0a0a0a;color:#fff;font-size:14px;text-decoration:none">Reply to ' . esc_html( $f['name'] ) . '</a>' : '';

	return '<!doctype html><html><body style="margin:0;padding:24px;background:#f2f2f2;font-family:Arial,Helvetica,sans-serif">'
		. '<div style="max-width:620px;margin:0 auto;background:#fff;border:1px solid #e4e4e4;border-radius:6px;overflow:hidden">'
		. '<div style="padding:20px 24px;background:#0a0a0a;color:#fff"><div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#a6a6a6">Jindal Agencies website</div><div style="font-size:20px;margin-top:4px">New enquiry</div></div>'
		. '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse">' . $rows . '</table>'
		. '<div style="padding:8px 24px 24px;font-size:12px;color:#8a8a8a">' . $reply
		. '<p style="margin:20px 0 0">Received ' . esc_html( wp_date( 'j M Y, g:i a' ) ) . ' from <a href="' . esc_url( $f['page'] ) . '" style="color:#8a8a8a">' . esc_html( $f['page'] ) . '</a>. Also saved under Enquiries in the WordPress admin.</p></div>'
		. '</div></body></html>';
}
}

/** The same enquiry as plain text, for mail apps that do not show HTML. */
if ( ! function_exists( 'jindal_enquiry_text' ) ) {
function jindal_enquiry_text( $f ) {
	return implode(
		"\n",
		array(
			'New website enquiry',
			'',
			'Name: ' . $f['name'],
			'Phone: ' . $f['phone'],
			'Email: ' . $f['email'],
			'Organisation: ' . $f['org'],
			'Interested in: ' . $f['service'],
			'',
			'Message:',
			$f['message'],
			'',
			'Sent from: ' . $f['page'],
		)
	);
}
}

/** The form posts the page as a path ("/our-services/"); emails want the full address. */
if ( ! function_exists( 'jindal_enquiry_absolute' ) ) {
function jindal_enquiry_absolute( $url ) {
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		$origin = preg_replace( '#^(https?://[^/]+).*#', '$1', home_url() );
		return $origin . $url;
	}
	return $url;
}
}

/**
 * The visitor's address, for rate limiting only (never stored or emailed).
 * Behind Cloudflare or a proxy every request comes from the proxy, so use the
 * address it forwards; otherwise all visitors would share one limit.
 */
if ( ! function_exists( 'jindal_enquiry_visitor_ip' ) ) {
function jindal_enquiry_visitor_ip() {
	foreach ( array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR' ) as $header ) {
		if ( ! empty( $_SERVER[ $header ] ) ) {
			$ip = trim( explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) ) )[0] );
			if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				return $ip;
			}
		}
	}
	return '';
}
}

if ( ! function_exists( 'jindal_enquiry_handle' ) ) {
function jindal_enquiry_handle() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'enquiry', $back );
	$done = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'enquiry', $status, $back ) . '#enquiry' );
		exit;
	};

	// Honeypot: bots fill every field. (No nonce: cached pages would carry an expired one.)
	if ( ! empty( $_POST['company_website'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$done( 'sent' );
	}

	// A handful of enquiries per visitor per hour is plenty.
	$key   = 'jindal_enq_' . md5( jindal_enquiry_visitor_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= 10 ) {
		$done( 'error' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$f = array(
		'name'    => jindal_enquiry_clean( 'name', 120 ),
		'phone'   => jindal_enquiry_clean( 'phone', 40 ),
		'email'   => sanitize_email( jindal_enquiry_clean( 'email', 200 ) ),
		'org'     => jindal_enquiry_clean( 'organisation', 160 ),
		'service' => jindal_enquiry_clean( 'service', 120 ),
		'message' => jindal_enquiry_clean( 'message', 3000, true ),
		'page'    => jindal_enquiry_absolute( $back ),
	);

	if ( '' === $f['name'] || ( '' === $f['phone'] && ! is_email( $f['email'] ) ) ) {
		$done( 'invalid' );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'jindal_enquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $f['name'], $f['service'] ? $f['service'] : 'General enquiry' ),
			'post_content' => jindal_enquiry_text( $f ),
		)
	);

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( is_email( $f['email'] ) ) {
		$headers[] = 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', ',' ), ' ', $f['name'] ) . ' <' . $f['email'] . '>';
	}
	$subject = 'New website enquiry: ' . ( $f['service'] ? $f['service'] : 'General' ) . ' — ' . $f['name'];

	$alt = function ( $mailer ) use ( $f ) {
		$mailer->AltBody = jindal_enquiry_text( $f );
	};
	$from_name = function () {
		return 'Jindal Agencies website';
	};
	$mail_error = '';
	$catch      = function ( $error ) use ( &$mail_error ) {
		$mail_error = $error->get_error_message();
	};
	add_action( 'phpmailer_init', $alt );
	add_filter( 'wp_mail_from_name', $from_name );
	add_action( 'wp_mail_failed', $catch );
	$sent = wp_mail( jindal_enquiry_recipient(), $subject, jindal_enquiry_html( $f ), $headers );
	remove_action( 'phpmailer_init', $alt );
	remove_filter( 'wp_mail_from_name', $from_name );
	remove_action( 'wp_mail_failed', $catch );

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_jindal_mail_sent', $sent ? 'yes' : 'no' );
		if ( ! $sent ) {
			update_post_meta( $post_id, '_jindal_mail_error', $mail_error ? $mail_error : 'wp_mail() returned false.' );
		}
	}

	// The enquiry is saved in the admin either way, so the visitor is never told it was lost.
	$done( ( $sent || $post_id ) ? 'sent' : 'error' );
}
}
/* Enquiries list: an "Email" column shows whether each enquiry was emailed, and why not. */
add_filter(
	'manage_jindal_enquiry_posts_columns',
	function ( $columns ) {
		$columns['jindal_mail'] = __( 'Email', 'jindal' );
		return $columns;
	}
);
add_action(
	'manage_jindal_enquiry_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'jindal_mail' !== $column ) {
			return;
		}
		$sent = get_post_meta( $post_id, '_jindal_mail_sent', true );
		if ( 'yes' === $sent ) {
			echo '<span style="color:#15803d">&#10003; Sent by the server</span>';
		} elseif ( 'no' === $sent ) {
			echo '<span style="color:#b91c1c">&#10007; Not sent</span><br><small>' . esc_html( (string) get_post_meta( $post_id, '_jindal_mail_error', true ) ) . '</small>';
		} else {
			echo '&mdash;';
		}
	},
	10,
	2
);
add_action(
	'admin_notices',
	function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'edit-jindal_enquiry' !== $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info"><p>"Sent by the server" means WordPress handed the email over for delivery. If it is not in the inbox, check spam and set up SMTP, DKIM and DMARC for the domain (see the theme README).</p></div>';
	}
);

add_action( 'admin_post_nopriv_jindal_enquiry', 'jindal_enquiry_handle' );
add_action( 'admin_post_jindal_enquiry', 'jindal_enquiry_handle' );
