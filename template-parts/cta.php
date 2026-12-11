<?php
/**
 * Closing call-to-action.
 *
 * @package jindal
 */

$c  = jindal_contact();
$bg = get_template_directory_uri() . '/assets/img/cta-repair.webp';
?>
<section class="section section--dark cta cta--photo">
	<div class="cta__bg" aria-hidden="true"><img src="<?php echo esc_url( $bg ); ?>" alt="" width="1200" height="800" loading="lazy" decoding="async"></div>
	<div class="container cta__inner">
		<h2 class="cta__title">Looking for a reliable IT partner?</h2>
		<div class="cta__actions">
			<a class="btn btn--light btn--lg" href="<?php echo esc_url( jindal_url( 'contact' ) ); ?>#enquiry">Contact us <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
			<a class="btn btn--outline-light btn--lg" href="tel:<?php echo esc_attr( $c['phone_raw'] ); ?>"><?php echo esc_html( $c['phone'] ); ?></a>
		</div>
	</div>
</section>
