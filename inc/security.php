<?php
/**
 * Security and privacy hardening.
 *
 * Hides the information attackers use to target a WordPress site (version
 * numbers, admin user names), closes the XML-RPC brute-force door and sends
 * standard browser security headers. Everything here is safe for normal
 * visitors and for logged-in editors.
 *
 * Turn the whole file off with: add_filter( 'jindal_harden', '__return_false' );
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'jindal_harden', 1 );

if ( ! function_exists( 'jindal_harden' ) ) {
function jindal_harden() {
	if ( ! apply_filters( 'jindal_harden', true ) ) {
		return;
	}

	/* ---------- No theme/plugin file editor in the admin ---------- */
	if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
		define( 'DISALLOW_FILE_EDIT', true );
	}

	/* ---------- Don't advertise versions ---------- */
	remove_action( 'wp_head', 'wp_generator' );
	add_filter( 'the_generator', '__return_empty_string' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	$strip_wp_version = function ( $src ) {
		if ( is_string( $src ) && str_contains( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
			$src = remove_query_arg( 'ver', $src );
		}
		return $src;
	};
	add_filter( 'style_loader_src', $strip_wp_version, 9999 );
	add_filter( 'script_loader_src', $strip_wp_version, 9999 );

	/* ---------- XML-RPC off (brute-force and pingback abuse) ---------- */
	add_filter( 'xmlrpc_enabled', '__return_false' );
	add_filter( 'xmlrpc_methods', '__return_empty_array' );
	add_filter( 'pings_open', '__return_false', 9999 );
	add_filter(
		'wp_headers',
		function ( $headers ) {
			unset( $headers['X-Pingback'] );
			return $headers;
		}
	);
	add_action(
		'init',
		function () {
			if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
				status_header( 403 );
				exit;
			}
		},
		0
	);

	/* ---------- Don't reveal admin user names ---------- */
	// REST API user list is only for logged-in users.
	add_filter(
		'rest_endpoints',
		function ( $endpoints ) {
			if ( is_user_logged_in() ) {
				return $endpoints;
			}
			foreach ( array_keys( $endpoints ) as $route ) {
				if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
					unset( $endpoints[ $route ] );
				}
			}
			return $endpoints;
		}
	);
	// ?author=1 and /author/name/ would redirect to (and reveal) the login name.
	add_action(
		'template_redirect',
		function () {
			if ( is_user_logged_in() ) {
				return;
			}
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( is_author() || isset( $_GET['author'] ) ) {
				wp_safe_redirect( home_url( '/' ), 301 );
				exit;
			}
		},
		0
	);
	add_filter( 'redirect_canonical', function ( $redirect, $requested ) {
		return preg_match( '/[?&]author=/', (string) $requested ) && ! is_user_logged_in() ? false : $redirect;
	}, 10, 2 );
	// oEmbed responses include the author's name and profile link.
	add_filter(
		'oembed_response_data',
		function ( $data ) {
			unset( $data['author_name'], $data['author_url'] );
			return $data;
		}
	);
	// Keep users out of the XML sitemap.
	add_filter(
		'wp_sitemaps_add_provider',
		function ( $provider, $name ) {
			return 'users' === $name ? false : $provider;
		},
		10,
		2
	);
	// Same message for a wrong user name and a wrong password.
	add_filter(
		'login_errors',
		function () {
			return __( 'The login details are incorrect.', 'jindal' );
		}
	);

	/* ---------- Browser security headers (front end) ---------- */
	add_action(
		'send_headers',
		function () {
			if ( headers_sent() ) {
				return;
			}
			if ( function_exists( 'header_remove' ) ) {
				header_remove( 'X-Powered-By' );
			}
			header( 'X-Content-Type-Options: nosniff' );
			header( 'X-Frame-Options: SAMEORIGIN' );
			header( 'Referrer-Policy: strict-origin-when-cross-origin' );
			header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()' );
			header( 'Cross-Origin-Opener-Policy: same-origin-allow-popups' );
			if ( is_ssl() ) {
				header( 'Strict-Transport-Security: max-age=15552000' );
			}
		}
	);

	/* ---------- Emoji script: an extra request (and a CDN call on old browsers) the site doesn't need ---------- */
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
}
