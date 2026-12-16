<?php
/**
 * Compatibility with the old "Industrial" theme's companion plugin.
 *
 * The plugin stays active after switching themes and calls classes and
 * functions that only the old theme defines, which caused "critical error" on
 * Live Preview, the Widgets screen and some old pages. These stand-ins keep it
 * from crashing. If you deactivate that plugin, this file does nothing.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

/* Its Customizer settings need the old theme's classes: skip them. */
add_action(
	'wp_loaded',
	function () {
		global $wp_filter;
		if ( class_exists( 'BoldThemes_Customize_Default' ) || empty( $wp_filter['customize_register'] ) ) {
			return;
		}
		foreach ( $wp_filter['customize_register']->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $callback ) {
				$function = $callback['function'];
				if ( is_string( $function ) && str_starts_with( $function, 'boldthemes_' ) ) {
					remove_action( 'customize_register', $function, $priority );
				}
			}
		}
	},
	0
);

if ( ! function_exists( 'boldthemes_get_option' ) ) {
	function boldthemes_get_option() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_rwmb_meta' ) ) {
	function boldthemes_rwmb_meta() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_get_icon_html' ) ) {
	function boldthemes_get_icon_html() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_get_image_html' ) ) {
	function boldthemes_get_image_html() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_get_media_html' ) ) {
	function boldthemes_get_media_html() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_get_button_html' ) ) {
	function boldthemes_get_button_html( $icon = '', $url = '', $text = '' ) {
		return is_string( $url ) && is_string( $text ) && '' !== $text ? '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>' : '';
	}
}
if ( ! function_exists( 'boldthemes_get_heading_html' ) ) {
	function boldthemes_get_heading_html( $superheadline = '', $headline = '', $subheadline = '' ) {
		$html = '';
		if ( is_string( $headline ) && '' !== $headline ) {
			$html .= '<h2>' . wp_kses_post( $headline ) . '</h2>';
		}
		if ( is_string( $subheadline ) && '' !== $subheadline ) {
			$html .= '<p>' . wp_kses_post( $subheadline ) . '</p>';
		}
		return $html;
	}
}
if ( ! function_exists( 'boldthemes_get_id_by_slug' ) ) {
	function boldthemes_get_id_by_slug( $slug = '' ) {
		$page = $slug ? get_page_by_path( $slug ) : null;
		return $page ? $page->ID : 0;
	}
}
if ( ! function_exists( 'boldthemes_get_permalink_by_slug' ) ) {
	function boldthemes_get_permalink_by_slug( $slug = '' ) {
		return $slug;
	}
}
if ( ! function_exists( 'boldthemes_get_posts_data' ) ) {
	function boldthemes_get_posts_data() {
		return array();
	}
}
if ( ! function_exists( 'boldthemes_get_share_html' ) ) {
	function boldthemes_get_share_html() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_get_share_link' ) ) {
	function boldthemes_get_share_link() {
		return '';
	}
}
if ( ! function_exists( 'boldthemes_share_html' ) ) {
	function boldthemes_share_html() {
		return '';
	}
}
