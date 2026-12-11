<?php
/**
 * Single service page.
 *
 * @package jindal
 */

$s = $args['service'];
get_header();
jindal_page_hero( $s['title'], $s['intro'], $s['tag'], array( array( 'Services', jindal_url( 'our-services' ) ) ) );
?>

<section class="section">
	<div class="container service-layout">
		<div class="service-layout__main">
			<div class="service-feature window">
				<div class="window__bar">
					<div class="window__dots" aria-hidden="true"><span></span><span></span><span></span></div>
					<div class="window__url"><?php echo jindal_icon( $s['icon'] ); ?> <?php echo esc_html( $s['tag'] ); ?></div>
				</div>
				<div class="window__body">
					<?php echo jindal_img( $s['image'], 'large', array( 'loading' => 'eager', 'sizes' => '(min-width: 1000px) 760px, 100vw' ) ); // phpcs:ignore ?>
				</div>
			</div>
			<p class="label"><?php echo esc_html( $s['label'] ); ?> <?php echo jindal_icon( 'chevron-right' ); ?></p>
			<h2 class="section-title section-title--sm">What you get with Jindal Agencies</h2>
			<div class="offer-grid">
				<?php foreach ( $s['items'] as $i => $item ) : ?>
					<div class="offer">
						<span class="offer__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3><?php echo esc_html( $item[0] ); ?></h3>
						<p><?php echo esc_html( $item[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="assurance">
				<span class="assurance__icon"><?php echo jindal_icon( 'shield' ); ?></span>
				<div>
					<h3>Annual Maintenance Contract</h3>
					<p>Add this service to an <a href="<?php echo esc_url( jindal_url( 'amc-support' ) ); ?>">Annual Maintenance Contract</a> for preventive maintenance, health checks and repairs.</p>
				</div>
			</div>
		</div>

		<aside class="service-layout__aside">
			<div class="form-card form-card--sticky">
				<h3 class="form-card__title">Get a quote for <?php echo esc_html( $s['title'] ); ?></h3>
				<?php echo jindal_enquiry_form( array( 'selected' => $s['title'], 'compact' => true ) ); // phpcs:ignore ?>
			</div>
			<nav class="side-nav" aria-label="Other services">
				<h3 class="side-nav__title">Other services</h3>
				<ul>
					<?php foreach ( jindal_services() as $slug => $o ) : ?>
						<?php if ( $slug === $s['slug'] ) { continue; } ?>
						<li><a href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>"><?php echo jindal_icon( $o['icon'] ); ?> <?php echo esc_html( $o['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</aside>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
