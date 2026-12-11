<?php
/**
 * Not found.
 *
 * @package jindal
 */

get_header();
?>
<section class="section notfound">
	<div class="container notfound__inner">
		<p class="eyebrow">Error 404</p>
		<h1 class="section-title">We couldn’t find that page</h1>
		<p class="lead">It may have moved. Try one of these instead, or call us on <a href="tel:<?php echo esc_attr( jindal_contact( 'phone_raw' ) ); ?>"><?php echo esc_html( jindal_contact( 'phone' ) ); ?></a>.</p>
		<div class="hero__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to homepage</a>
			<a class="btn btn--outline" href="<?php echo esc_url( jindal_url( 'our-services' ) ); ?>">View services</a>
			<a class="btn btn--outline" href="<?php echo esc_url( jindal_url( 'contact' ) ); ?>">Contact us</a>
		</div>
	</div>
</section>
<?php
get_footer();
