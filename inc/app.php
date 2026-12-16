<?php
/**
 * Data handed to the React app. Content lives in inc/data.php; this file resolves
 * links and media-library images for the current request.
 *
 * @package jindal
 */

defined( 'ABSPATH' ) || exit;

/** A media-library image as React props, or null if it is missing. */
if ( ! function_exists( 'jindal_image' ) ) {
function jindal_image( $id, $size = 'large' ) {
	/* A string is a file bundled in the theme, e.g. 'assets/img/x.jpg' (no media library entry needed). */
	if ( is_string( $id ) && '' !== $id ) {
		$file = get_template_directory() . '/' . ltrim( $id, '/' );
		if ( ! is_file( $file ) ) {
			return null;
		}
		$size_info = getimagesize( $file );
		return array(
			'src'    => get_template_directory_uri() . '/' . ltrim( $id, '/' ),
			'width'  => $size_info ? (int) $size_info[0] : 0,
			'height' => $size_info ? (int) $size_info[1] : 0,
			'alt'    => '',
		);
	}
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return null;
	}
	$src = wp_get_attachment_image_src( $id, $size );
	if ( ! $src ) {
		return null;
	}
	$image = array(
		'src'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
		'alt'    => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
	);
	$srcset = wp_get_attachment_image_srcset( $id, $size );
	if ( $srcset ) {
		$image['srcSet'] = $srcset;
	}
	return $image;
}
}

/** Which React view renders this request. */
if ( ! function_exists( 'jindal_view' ) ) {
function jindal_view() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_404() ) {
		return 'notfound';
	}
	if ( is_page() ) {
		if ( jindal_current_service() ) {
			return 'service';
		}
		$views = array(
			'about-us'                   => 'about',
			'amc-support'                => 'amc',
			'clients-testimonials'       => 'clients',
			'contact'                    => 'contact',
			'our-services'               => 'services',
			'why-choose-jindal-agencies' => 'why',
		);
		$slug  = get_post_field( 'post_name', get_queried_object_id() );
		return $views[ $slug ] ?? 'generic';
	}
	return is_singular() ? 'generic' : 'archive';
}
}

/** Title, content and posts for pages the theme does not design itself. */
if ( ! function_exists( 'jindal_page_data' ) ) {
function jindal_page_data( $view ) {
	$page = array( 'title' => '', 'crumbs' => array(), 'html' => '', 'posts' => array(), 'pagination' => '' );
	if ( 'generic' === $view ) {
		while ( have_posts() ) {
			the_post();
			$page['title'] = wp_specialchars_decode( get_the_title(), ENT_QUOTES );
			$parent        = wp_get_post_parent_id( get_the_ID() );
			if ( $parent ) {
				$page['crumbs'][] = array( wp_specialchars_decode( get_the_title( $parent ), ENT_QUOTES ), get_permalink( $parent ) );
			}
			ob_start();
			if ( ! is_page() && has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'class' => 'rounded-img' ) );
			}
			the_content();
			$page['html'] = ob_get_clean();
		}
		rewind_posts();
	} elseif ( 'archive' === $view ) {
		$page['title'] = is_search() ? sprintf( 'Search results for “%s”', get_search_query( false ) ) : ( is_home() ? 'News & updates' : wp_strip_all_tags( get_the_archive_title() ) );
		while ( have_posts() ) {
			the_post();
			$page['posts'][] = array(
				'title'   => wp_specialchars_decode( get_the_title(), ENT_QUOTES ),
				'url'     => get_permalink(),
				'date'    => get_the_date(),
				'excerpt' => wp_specialchars_decode( wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 24 ), ENT_QUOTES ),
				'image'   => jindal_image( get_post_thumbnail_id(), 'medium_large' ),
			);
		}
		rewind_posts();
		$page['pagination'] = get_the_posts_pagination();
	}
	return $page;
}
}

if ( ! function_exists( 'jindal_app_data' ) ) {
function jindal_app_data() {
	$view     = jindal_view();
	$services = array();
	foreach ( jindal_services() as $slug => $s ) {
		$s['slug']  = $slug;
		$s['url']   = jindal_service_url( $slug );
		if ( ! empty( $s['brands'] ) ) {
			$s['brands'] = array_map(
				function ( $b ) {
					return array( 'name' => $b[0], 'src' => get_template_directory_uri() . '/' . $b[1] );
				},
				$s['brands']
			);
		}
		$s['image'] = array(
			'thumb' => jindal_image( $s['image'], 'medium' ),
			'card'  => jindal_image( $s['image'], 'medium_large' ),
			'large' => jindal_image( $s['image'], 'large' ),
		);
		/* Optional header photo that differs from the card photo (a bundled theme file). */
		if ( ! empty( $s['header'] ) ) {
			$s['image']['header'] = jindal_image( $s['header'], 'large' );
		}
		$services[] = $s;
	}
	$sectors = array();
	foreach ( jindal_sectors() as $key => $sector ) {
		$sector['key']   = $key;
		$sector['image'] = jindal_image( $sector['image'], 'large' );
		$sectors[]       = $sector;
	}
	$clients = array();
	foreach ( jindal_clients() as $client ) {
		$clients[] = array( 'name' => $client[1], 'image' => jindal_image( $client[0], 'medium' ) );
	}
	$service = jindal_current_service();
	// phpcs:ignore WordPress.Security.NonceVerification
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : '';

	return array(
		'view'         => $view,
		'current'      => is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '',
		'service'      => $service ? $service['slug'] : '',
		'contact'      => jindal_contact(),
		'services'     => $services,
		'sectors'      => $sectors,
		'clients'      => $clients,
		'reasons'      => jindal_reasons(),
		'amc'          => jindal_amc(),
		'testimonials' => jindal_testimonials(),
		'faqs'         => jindal_faqs(),
		'brands'       => jindal_brands(),
		'media'        => array(
			'logo'      => jindal_image( jindal_media( 'logo' ), 'full' ),
			'hero'      => jindal_image( jindal_media( 'hero' ), 'full' ),
			'about'     => jindal_image( jindal_media( 'about' ), 'full' ),
			'workspace' => jindal_image( jindal_media( 'workspace' ), 'large' ),
		),
		'urls'         => array(
			'home'     => home_url( '/' ),
			'services' => jindal_url( 'our-services' ),
			'amc'      => jindal_url( 'amc-support' ),
			'about'    => jindal_url( 'about-us' ),
			'why'      => jindal_url( 'why-choose-jindal-agencies' ),
			'clients'  => jindal_url( 'about-us/clients-testimonials' ),
			'contact'    => jindal_url( 'contact' ),
			'privacy'    => jindal_url( 'privacy-policy' ),
			'disclaimer' => jindal_url( 'disclaimer' ),
			'theme'    => get_template_directory_uri(),
		),
		'form'         => array(
			'action' => admin_url( 'admin-post.php' ),
			'status' => $status,
		),
		'year'         => gmdate( 'Y' ),
		'page'         => jindal_page_data( $view ),
	);
}
}
