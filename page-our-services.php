<?php
/**
 * Services overview.
 *
 * @package jindal
 */

get_header();
jindal_page_hero( 'Our Services', 'Desktops, laptops and complete IT solutions across India — from a single device to an entire campus.', 'What we offer' );
?>

<section class="section">
	<div class="container">
		<div class="service-list">
			<?php $n = 0; foreach ( jindal_services() as $slug => $s ) : $n++; ?>
				<article class="service-row<?php echo 0 === $n % 2 ? ' service-row--flip' : ''; ?>">
					<a class="service-row__media" href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>" tabindex="-1" aria-hidden="true">
						<?php echo jindal_img( $s['image'], 'medium_large', array( 'sizes' => '(min-width: 1000px) 520px, 100vw' ) ); // phpcs:ignore ?>
					</a>
					<div class="service-row__body">
						<p class="service-row__tag"><span><?php echo esc_html( str_pad( (string) $n, 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $s['tag'] ); ?></p>
						<h2 class="section-title section-title--sm"><a href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>"><?php echo esc_html( $s['title'] ); ?></a></h2>
						<p><?php echo esc_html( $s['intro'] ); ?></p>
						<ul class="check-list check-list--compact">
							<?php foreach ( $s['items'] as $item ) : ?>
								<li><?php echo jindal_icon( 'check' ); ?> <?php echo esc_html( $item[0] ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="btn btn--outline" href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>">View details <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container amc-teaser">
		<div>
			<h2 class="section-title section-title--sm">Annual Maintenance Contract</h2>
			<p>Preventive and comprehensive AMC plans covering computers, laptops, CCTV, projectors, interactive LEDs, networking and power equipment.</p>
		</div>
		<a class="btn btn--primary btn--lg" href="<?php echo esc_url( jindal_url( 'amc-support' ) ); ?>">View AMC plans <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
