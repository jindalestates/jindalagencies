<?php
/**
 * Jindal Agencies theme.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'JINDAL_VERSION' ) ) {
	define( 'JINDAL_VERSION', '1.2.25' );
}

/**
 * Safe loader. If one of the theme's files is missing or throws an error, the
 * problem is recorded and shown to administrators as a notice in wp-admin
 * instead of taking the whole site down.
 */
$GLOBALS['jindal_boot_errors'] = array();
if ( ! function_exists( 'jindal_load' ) ) {
	function jindal_load( $name ) {
		$path = __DIR__ . '/inc/' . $name . '.php';
		if ( ! is_readable( $path ) ) {
			$GLOBALS['jindal_boot_errors'][] = 'inc/' . $name . '.php is missing: the theme upload is incomplete.';
			return false;
		}
		try {
			require_once $path;
			return true;
		} catch ( \Throwable $e ) {
			$GLOBALS['jindal_boot_errors'][] = 'inc/' . $name . '.php: ' . $e->getMessage() . ' (line ' . $e->getLine() . ')';
			error_log( 'Jindal theme: ' . end( $GLOBALS['jindal_boot_errors'] ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return false;
		}
	}
}

/* Keeps the old theme's leftover plugin from crashing this one. */
jindal_load( 'compat' );

/* Core files render the site; the rest are optional extras. */
$jindal_core_ok = jindal_load( 'data' ) && jindal_load( 'app' );
jindal_load( 'enquiry' );
jindal_load( 'security' );
jindal_load( 'legal' );

add_action(
	'admin_notices',
	function () {
		if ( empty( $GLOBALS['jindal_boot_errors'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p><strong>Jindal Agencies theme problem:</strong><br>' . esc_html( implode( ' | ', $GLOBALS['jindal_boot_errors'] ) ) . '</p></div>';
	}
);

/* Without the core files nothing below can work; stop here (index.php shows a plain page). */
if ( ! $jindal_core_ok ) {
	return;
}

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
		wp_enqueue_script( 'jindal', $uri . '/assets/build/app.js', array( 'wp-element' ), JINDAL_VERSION . '.' . filemtime( $dir . '/assets/build/app.js' ), true );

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
/**
 * The redesigned pages render everything themselves. Old page-builder,
 * cost-calculator, "Industrial" and Contact Form 7 scripts and styles are
 * unused there and only slow the page down; legacy pages keep them.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! jindal_is_designed_page() ) {
			return;
		}
		$unused = array( '/plugins/bold-page-builder/', '/plugins/bt_cost_calculator/', '/plugins/industrial/', '/plugins/contact-form-7/' );
		foreach ( array( wp_scripts(), wp_styles() ) as $deps ) {
			foreach ( (array) $deps->queue as $handle ) {
				$src = $deps->registered[ $handle ]->src ?? '';
				if ( ! is_string( $src ) ) {
					continue;
				}
				foreach ( $unused as $path ) {
					if ( str_contains( $src, $path ) ) {
						$deps instanceof WP_Scripts ? wp_dequeue_script( $handle ) : wp_dequeue_style( $handle );
					}
				}
			}
		}
	},
	999
);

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
if ( ! function_exists( 'jindal_meta_description' ) ) {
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
if ( ! function_exists( 'jindal_designed_slugs' ) ) {
function jindal_designed_slugs() {
	return array( 'about-us', 'why-choose-jindal-agencies', 'our-services', 'amc-support', 'clients-testimonials', 'contact' );
}
}

if ( ! function_exists( 'jindal_is_designed_page' ) ) {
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
}

/** Service data for the current page, if it is a service page. */
if ( ! function_exists( 'jindal_current_service' ) ) {
function jindal_current_service() {
	if ( ! is_page() ) {
		return null;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$all  = jindal_services();
	return isset( $all[ $slug ] ) ? array_merge( $all[ $slug ], array( 'slug' => $slug ) ) : null;
}
}

/** URL of a page by path, falling back to home. */
if ( ! function_exists( 'jindal_url' ) ) {
function jindal_url( $path ) {
	if ( '' === $path || '/' === $path ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}
}

if ( ! function_exists( 'jindal_service_url' ) ) {
function jindal_service_url( $slug ) {
	return jindal_url( 'our-services/' . $slug );
}
}

/** Primary navigation structure (used when no menu is assigned). */
if ( ! function_exists( 'jindal_nav_items' ) ) {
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
