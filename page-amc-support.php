<?php
/**
 * AMC & Support.
 *
 * @package jindal
 */

get_header();
$amc = jindal_amc();
jindal_page_hero( 'Annual Maintenance Contracts & Support', 'Preventive and comprehensive AMC plans covering computers, laptops, CCTV, projectors, interactive LEDs, networking and power equipment.', 'AMC & Support' );
?>

<section class="section">
	<div class="container">
		<div class="section-head">
			<div>
				<h2 class="section-title">What every AMC includes</h2>
			</div>
			<p class="section-head__aside">Covers computers, laptops, CCTV, projectors, interactive LEDs, networking and power equipment.</p>
		</div>
		<div class="card-grid card-grid--3">
			<?php foreach ( $amc['commitments'] as $item ) : ?>
				<div class="card">
					<span class="card__icon"><?php echo jindal_icon( $item[0] ); ?></span>
					<h3><?php echo esc_html( $item[1] ); ?></h3>
					<p><?php echo esc_html( $item[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head section-head--center">
			<h2 class="section-title">Preventive and comprehensive cover</h2>
		</div>
		<?php get_template_part( 'template-parts/plans' ); ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head section-head--center">
			<h2 class="section-title">Why organisations sign an AMC with us</h2>
		</div>
		<div class="card-grid card-grid--3">
			<?php foreach ( $amc['benefits'] as $b ) : ?>
				<div class="card card--plain">
					<h3><?php echo esc_html( $b[0] ); ?></h3>
					<p><?php echo esc_html( $b[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
