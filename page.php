<?php
/**
 * Pages: routes designed pages and service pages to their templates,
 * everything else gets a clean generic layout.
 *
 * @package jindal
 */

$svc = jindal_current_service();
if ( $svc ) {
	get_template_part( 'template-parts/service', null, array( 'service' => $svc ) );
	return;
}

get_header();
while ( have_posts() ) :
	the_post();
	$parent = wp_get_post_parent_id( get_the_ID() );
	$crumbs = $parent ? array( array( get_the_title( $parent ), get_permalink( $parent ) ) ) : array();
	jindal_page_hero( get_the_title(), '', '', $crumbs );
	?>
	<section class="section">
		<div class="container prose">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
