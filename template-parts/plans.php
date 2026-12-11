<?php
/**
 * AMC plan cards (no invented prices — every plan is quoted on the assets covered).
 *
 * @package jindal
 */

$quote = 'mailto:' . jindal_contact()['email'] . '?subject=Quote%20request';
?>
<div class="plans">
	<div class="plan reveal">
		<h3 class="plan__name">Preventive AMC</h3>
		<p class="plan__desc">Scheduled preventive maintenance and health checks.</p>
		<p class="plan__price">Custom quote<small>Based on the assets covered</small></p>
		<a class="btn btn--secondary btn--block" href="<?php echo esc_url( $quote ); ?>">Request a quote <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
		<ul class="check-list">
			<li><?php echo jindal_icon( 'check' ); ?> Scheduled preventive maintenance</li>
			<li><?php echo jindal_icon( 'check' ); ?> Performance audits &amp; health checks</li>
			<li><?php echo jindal_icon( 'check' ); ?> Software &amp; firmware updates</li>
			<li><?php echo jindal_icon( 'check' ); ?> On-call &amp; remote assistance</li>
		</ul>
	</div>
	<div class="plan plan--featured reveal">
		<span class="plan__flag">Most complete</span>
		<h3 class="plan__name">Comprehensive AMC</h3>
		<p class="plan__desc">Everything in Preventive, plus repairs and spare parts.</p>
		<p class="plan__price">Custom quote<small>Based on the assets covered</small></p>
		<a class="btn btn--primary btn--block" href="<?php echo esc_url( $quote ); ?>">Request a quote <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
		<ul class="check-list">
			<li><?php echo jindal_icon( 'check' ); ?> Everything in Preventive AMC</li>
			<li><?php echo jindal_icon( 'check' ); ?> Hardware troubleshooting &amp; repairs</li>
			<li><?php echo jindal_icon( 'check' ); ?> Spare-part replacement</li>
			<li><?php echo jindal_icon( 'check' ); ?> Prompt on-site technical support</li>
			<li><?php echo jindal_icon( 'check' ); ?> Guaranteed response times</li>
		</ul>
	</div>
	<div class="plan reveal">
		<h3 class="plan__name">Multi-site &amp; institutions</h3>
		<p class="plan__desc">For institutions and multi-site organisations across India.</p>
		<p class="plan__price">Let’s talk<small>Tailored to your locations</small></p>
		<a class="btn btn--secondary btn--block" href="<?php echo esc_url( $quote ); ?>">Talk to us <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
		<ul class="check-list">
			<li><?php echo jindal_icon( 'check' ); ?> Everything in Comprehensive AMC</li>
			<li><?php echo jindal_icon( 'check' ); ?> Pan-India engineer coverage</li>
			<li><?php echo jindal_icon( 'check' ); ?> Networking &amp; power equipment</li>
			<li><?php echo jindal_icon( 'check' ); ?> Dedicated support team</li>
		</ul>
	</div>
</div>
<p class="plans-note">Not sure which plan fits? Call <a href="tel:<?php echo esc_attr( jindal_contact( 'phone_raw' ) ); ?>"><?php echo esc_html( jindal_contact( 'phone' ) ); ?></a> and we’ll help you choose.</p>
