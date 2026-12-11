<?php
/**
 * Site footer.
 *
 * @package jindal
 */

$c = jindal_contact();
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div>
				<h2 class="site-footer__title">Services</h2>
				<ul class="site-footer__links">
					<?php foreach ( array_slice( jindal_services(), 0, 4, true ) as $slug => $s ) : ?>
						<li><a href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<h2 class="site-footer__title">More services</h2>
				<ul class="site-footer__links">
					<?php foreach ( array_slice( jindal_services(), 4, null, true ) as $slug => $s ) : ?>
						<li><a href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( jindal_url( 'amc-support' ) ); ?>">AMC &amp; Support</a></li>
				</ul>
			</div>
			<div>
				<h2 class="site-footer__title">Company</h2>
				<ul class="site-footer__links">
					<li><a href="<?php echo esc_url( jindal_url( 'about-us' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( jindal_url( 'why-choose-jindal-agencies' ) ); ?>">Why choose us</a></li>
					<li><a href="<?php echo esc_url( jindal_url( 'about-us/clients-testimonials' ) ); ?>">Clients</a></li>
					<li><a href="<?php echo esc_url( jindal_url( 'contact' ) ); ?>">Contact</a></li>
				</ul>
			</div>
			<div>
				<h2 class="site-footer__title">Support</h2>
				<ul class="site-footer__links">
					<li><a href="tel:<?php echo esc_attr( $c['phone_raw'] ); ?>">24/7 helpline</a></li>
					<li><a href="https://wa.me/<?php echo esc_attr( $c['whatsapp'] ); ?>" target="_blank" rel="noopener">WhatsApp <?php echo jindal_icon( 'external' ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>">Email support</a></li><li><a href="https://www.instagram.com/jindalagencies.co.in/" target="_blank" rel="noopener">Instagram <?php echo jindal_icon( 'external' ); ?></a></li>
					<li><a href="<?php echo esc_url( 'mailto:' . jindal_contact()['email'] . '?subject=Quote%20request' ); ?>">Request a quote</a></li>
				</ul>
			</div>
			<div>
				<h2 class="site-footer__title">Visit</h2>
				<ul class="site-footer__links">
					<?php foreach ( $c['address_lines'] as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( $c['map_link'] ); ?>" target="_blank" rel="noopener">Open in Maps <?php echo jindal_icon( 'external' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<div class="site-footer__legal">
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo jindal_img( jindal_media( 'logo' ), 'medium', array( 'class' => 'brand__logo', 'alt' => 'Jindal Agencies' ) ); // phpcs:ignore ?>
				</a>
				<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Jindal Agencies. Official partner for <?php echo esc_html( implode( ', ', jindal_brands() ) ); ?>.</span>
			</div>
			<div class="social"><a href="https://www.instagram.com/jindalagencies.co.in/" target="_blank" rel="noopener" aria-label="Instagram"><?php echo jindal_icon( 'instagram' ); ?></a>
				<a href="https://wa.me/<?php echo esc_attr( $c['whatsapp'] ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo jindal_icon( 'whatsapp' ); ?></a>
				<a href="tel:<?php echo esc_attr( $c['phone_raw'] ); ?>" aria-label="Call"><?php echo jindal_icon( 'phone' ); ?></a>
				<a href="mailto:<?php echo esc_attr( $c['email'] ); ?>" aria-label="Email"><?php echo jindal_icon( 'mail' ); ?></a>
			</div>
		</div>
	</div>
	<p class="site-footer__wordmark" aria-hidden="true">Jindal Agencies</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
