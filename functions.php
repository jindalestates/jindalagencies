<?php
/**
 * Jindal Agencies theme.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

define( 'JINDAL_VERSION', '1.0.0' );

require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/icons.php';
require_once __DIR__ . '/inc/enquiry.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		register_nav_menus(
			array(
				'primary' => __( 'Primary navigation', 'jindal' ),
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		$dir = get_template_directory();
		wp_enqueue_style( 'jindal-fonts', 'https://fonts.googleapis.com/css2?family=Mona+Sans:wght@300..800&display=swap', array(), null );
		wp_enqueue_style( 'jindal', $uri . '/assets/css/main.css', array( 'jindal-fonts' ),JINDAL_VERSION . '.' . filemtime( $dir . '/assets/css/main.css' ) );
		wp_enqueue_script( 'jindal', $uri . '/assets/js/main.js', array(), JINDAL_VERSION . '.' . filemtime( $dir . '/assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

		// The theme renders its own layouts; drop block-library CSS on pages that don't use blocks.
		if ( jindal_is_designed_page() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	20
);

/**
 * The redesigned pages don't use the old page builder, and its saved custom CSS
 * (e.g. `input { width: 500px !important }`) breaks the new layout. Drop its
 * assets on those pages only; legacy pages keep them.
 */
add_action(
	'wp_print_styles',
	function () {
		if ( ! jindal_is_designed_page() ) {
			return;
		}
		$styles = wp_styles();
		foreach ( $styles->queue as $handle ) {
			$src = $styles->registered[ $handle ]->src ?? '';
			if ( str_starts_with( $handle, 'bt_bb' ) || ( is_string( $src ) && str_contains( $src, '/plugins/bold-page-builder/' ) ) ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	100
);

/**
 * Clean meta description. The old pages store page-builder shortcodes in
 * post_content, which SEO plugins otherwise turn into "[bt_section …]" snippets.
 */
function jindal_meta_description() {
	$default = 'Jindal Agencies — Mumbai-based IT partner for 30+ years. Laptops, desktops, CCTV, interactive displays, networking, EPABX, UPS and AMC support across India.';
	if ( is_front_page() ) {
		return $default;
	}
	$svc = jindal_current_service();
	if ( $svc ) {
		return $svc['short'];
	}
	$pages = array(
		'our-services'               => 'IT products and services from Jindal Agencies: computers & laptops, interactive displays, CCTV, EPABX, UPS, networking and certified refurbished hardware.',
		'amc-support'                => 'Preventive and comprehensive Annual Maintenance Contracts for computers, laptops, CCTV, projectors and interactive LEDs, with guaranteed response times.',
		'about-us'                   => 'Established over 30 years ago in Mumbai, Jindal Agencies serves businesses, hospitals, schools and individuals across India with reliable IT infrastructure.',
		'why-choose-jindal-agencies' => '30+ years of expertise, Pan-India reach, 24/7 support, certified engineers and partnerships with Apple, Dell, HP, ASUS and Lenovo.',
		'clients-testimonials'       => 'Schools, hospitals and businesses that trust Jindal Agencies — and what they say about our IT solutions and support.',
		'contact'                    => 'Contact Jindal Agencies, Mahavir Chambers, Samuel Street, Mumbai. Call +91 98210 12221 or send your requirement online.',
	);
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $pages[ $slug ] ) ) {
			return $pages[ $slug ];
		}
	}
	if ( is_singular() ) {
		$text = get_post_field( 'post_content', get_queried_object_id() );
		$text = preg_replace( '/\[\/?[a-z_0-9]+[^\]]*\]/i', ' ', (string) $text );
		$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) );
		if ( '' !== $text ) {
			return wp_trim_words( $text, 28, '…' );
		}
	}
	return $default;
}

add_filter( 'aioseo_description', 'jindal_meta_description', 99 );
add_filter(
	'aioseo_facebook_tags',
	function ( $tags ) {
		$tags['og:description'] = jindal_meta_description();
		return $tags;
	},
	99
);
add_filter(
	'aioseo_twitter_tags',
	function ( $tags ) {
		$tags['twitter:description'] = jindal_meta_description();
		return $tags;
	},
	99
);

add_action(
	'wp_head',
	function () {
		echo '<meta name="theme-color" content="#14213d">' . "\n";
		if ( ! defined( 'AIOSEO_VERSION' ) && ! defined( 'WPSEO_VERSION' ) ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( jindal_meta_description() ) );
		}
	},
	1
);

/** Page path => template slug for pages this theme designs itself. */
function jindal_designed_slugs() {
	return array( 'about-us', 'why-choose-jindal-agencies', 'our-services', 'amc-support', 'clients-testimonials', 'contact' );
}

function jindal_is_designed_page() {
	if ( is_front_page() ) {
		return true;
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		return in_array( $slug, jindal_designed_slugs(), true ) || isset( jindal_services()[ $slug ] );
	}
	return false;
}

/** Service data for the current page, if it is a service page. */
function jindal_current_service() {
	if ( ! is_page() ) {
		return null;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$all  = jindal_services();
	return isset( $all[ $slug ] ) ? array_merge( $all[ $slug ], array( 'slug' => $slug ) ) : null;
}

/** URL of a page by path, falling back to home. */
function jindal_url( $path ) {
	if ( '' === $path || '/' === $path ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function jindal_service_url( $slug ) {
	return jindal_url( 'our-services/' . $slug );
}

/** Responsive image from the media library, with a graceful fallback. */
function jindal_img( $id, $size = 'large', $attr = array() ) {
	$attr = wp_parse_args( $attr, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, $size, false, $attr );
	}
	return '';
}

function jindal_img_url( $id, $size = 'large' ) {
	$src = $id ? wp_get_attachment_image_url( $id, $size ) : '';
	return $src ? $src : '';
}

/** Primary navigation structure (used when no menu is assigned). */
function jindal_nav_items() {
	$services = array();
	foreach ( jindal_services() as $slug => $s ) {
		$services[] = array( 'label' => $s['title'], 'url' => jindal_service_url( $slug ), 'slug' => $slug );
	}
	return array(
		array( 'label' => 'Home', 'url' => home_url( '/' ), 'slug' => '' ),
		array( 'label' => 'Services', 'url' => jindal_url( 'our-services' ), 'slug' => 'our-services', 'children' => $services ),
		array( 'label' => 'AMC & Support', 'url' => jindal_url( 'amc-support' ), 'slug' => 'amc-support' ),
		array( 'label' => 'About', 'url' => jindal_url( 'about-us' ), 'slug' => 'about-us' ),
		array( 'label' => 'Why Us', 'url' => jindal_url( 'why-choose-jindal-agencies' ), 'slug' => 'why-choose-jindal-agencies' ),
		array( 'label' => 'Clients', 'url' => jindal_url( 'about-us/clients-testimonials' ), 'slug' => 'clients-testimonials' ),
		array( 'label' => 'Contact', 'url' => jindal_url( 'contact' ), 'slug' => 'contact' ),
	);
}

function jindal_is_current( $item ) {
	if ( '' === $item['slug'] ) {
		return is_front_page();
	}
	if ( ! is_page() ) {
		return false;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( $slug === $item['slug'] ) {
		return true;
	}
	if ( ! empty( $item['children'] ) ) {
		foreach ( $item['children'] as $child ) {
			if ( $child['slug'] === $slug ) {
				return true;
			}
		}
	}
	return false;
}

/** Page header with title, lead and breadcrumb. */
function jindal_page_hero( $title, $lead = '', $eyebrow = '', $crumbs = array() ) {
	set_query_var( 'jindal_hero', compact( 'title', 'lead', 'eyebrow', 'crumbs' ) );
	get_template_part( 'template-parts/page-hero' );
}

/** Keep the old builder's raw shortcodes out of excerpts and generic pages if the plugin is off. */
add_filter(
	'the_content',
	function ( $content ) {
		if ( ! shortcode_exists( 'bt_section' ) && str_contains( $content, '[bt_' ) ) {
			$content = preg_replace( '/\[\/?bt_[^\]]*\]/', '', $content );
		}
		return $content;
	},
	5
);

/** Body classes. */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( jindal_is_designed_page() ) {
			$classes[] = 'is-designed';
		}
		return $classes;
	}
);
