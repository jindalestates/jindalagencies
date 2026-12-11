<?php
/**
 * Inner-page header.
 *
 * @package jindal
 */

$h = get_query_var( 'jindal_hero' );
if ( ! is_array( $h ) ) {
	return;
}
$crumbs = array_merge( array( array( 'Home', home_url( '/' ) ) ), $h['crumbs'] ?? array() );
?>
<section class="page-hero">
	<div class="hero__bg" aria-hidden="true"></div>
	<div class="container">
		<nav class="breadcrumb" aria-label="Breadcrumb">
			<ol>
				<?php foreach ( $crumbs as $crumb ) : ?>
					<li><a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a></li>
				<?php endforeach; ?>
				<li aria-current="page"><?php echo esc_html( $h['title'] ); ?></li>
			</ol>
		</nav>
		<h1 class="page-hero__title"><?php echo esc_html( $h['title'] ); ?></h1>
	</div>
</section>
