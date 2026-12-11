<?php
/**
 * Why choose us.
 *
 * @package jindal
 */

get_header();
jindal_page_hero( 'Why Choose Jindal Agencies', 'Let Jindal Agencies be the IT team that eliminates all your technology problems.', 'Our difference' );
?>

<section class="section">
	<div class="container">
		<div class="card-grid card-grid--4">
			<?php foreach ( jindal_reasons() as $r ) : ?>
				<div class="card">
					<span class="card__icon"><?php echo jindal_icon( $r[0] ); ?></span>
					<h3><?php echo esc_html( $r[1] ); ?></h3>
					<p><?php echo esc_html( $r[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--flush" aria-label="In numbers">
	<div class="container" style="padding-inline: 0;">
		<div class="stats-band">
			<div><strong>30+</strong><span>years of experience</span></div>
			<div><strong>5,000+</strong><span>devices deployed</span></div>
			<div><strong>24/7</strong><span>helpline</span></div>
			<div><strong>5</strong><span>leading brand partnerships</span></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container split">
		<div class="split__media">
			<?php echo jindal_img( jindal_media( 'workspace' ), 'large', array( 'class' => 'rounded-img', 'sizes' => '(min-width: 1000px) 540px, 100vw' ) ); // phpcs:ignore ?>
		</div>
		<div class="split__copy">
			<h2 class="section-title section-title--sm">Purchase, leasing or bundled packages</h2>
			<p>Tailor-made configurations and procurement models. We also offer buyback and certified refurbished options.</p>
			<ul class="check-list">
				<li><?php echo jindal_icon( 'check' ); ?> Tailor-made configurations</li>
				<li><?php echo jindal_icon( 'check' ); ?> Enterprise-scale fulfilment, quick delivery</li>
				<li><?php echo jindal_icon( 'check' ); ?> Warranty handling and buyback</li>
			</ul>
			<a class="btn btn--primary" href="<?php echo esc_url( jindal_url( 'contact' ) ); ?>#enquiry">Talk to our team <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
