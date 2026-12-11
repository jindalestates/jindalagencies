<?php
/**
 * Contact.
 *
 * @package jindal
 */

get_header();
$c = jindal_contact();
jindal_page_hero( 'Contact us', 'Call, email or visit our Mumbai office. We are open 10:00 AM to 6:00 PM, and our 24/7 helpline is there for urgent support.', 'Get in touch' );
?>

<section class="section">
	<div class="container contact-layout">
		<div class="contact-cards">
			<a class="contact-card" href="tel:<?php echo esc_attr( $c['phone_raw'] ); ?>">
				<span class="contact-card__icon"><?php echo jindal_icon( 'phone' ); ?></span>
				<span><small>Primary helpline</small><strong><?php echo esc_html( $c['phone'] ); ?></strong><em>Also <?php echo esc_html( $c['phone_2'] ); ?></em></span>
			</a>
			<a class="contact-card" href="https://wa.me/<?php echo esc_attr( $c['whatsapp'] ); ?>" target="_blank" rel="noopener">
				<span class="contact-card__icon contact-card__icon--wa"><?php echo jindal_icon( 'whatsapp' ); ?></span>
				<span><small>WhatsApp</small><strong>Chat with us</strong><em>Quick questions &amp; quotes</em></span>
			</a>
			<a class="contact-card" href="mailto:<?php echo esc_attr( $c['email'] ); ?>">
				<span class="contact-card__icon"><?php echo jindal_icon( 'mail' ); ?></span>
				<span><small>Email — enquiries &amp; support</small><strong class="break"><?php echo esc_html( $c['email'] ); ?></strong></span>
			</a>
			<div class="contact-card">
				<span class="contact-card__icon"><?php echo jindal_icon( 'clock' ); ?></span>
				<span><small>Office hours</small><strong><?php echo esc_html( $c['hours'] ); ?></strong><em>24/7 helpline for urgent support: <?php echo esc_html( $c['phone'] ); ?></em></span>
			</div>
			<a class="contact-card" href="<?php echo esc_url( $c['map_link'] ); ?>" target="_blank" rel="noopener">
				<span class="contact-card__icon"><?php echo jindal_icon( 'pin' ); ?></span>
				<span><small>Mumbai office</small><strong><?php echo esc_html( $c['address_lines'][0] ); ?></strong><em><?php echo esc_html( $c['address_lines'][1] . ', ' . $c['address_lines'][2] ); ?></em></span>
			</a>
		</div>

		<div class="form-card">
			<h2 class="form-card__title">Send us your requirement</h2>
			<?php echo jindal_enquiry_form(); // phpcs:ignore ?>
		</div>
	</div>
</section>

<section class="section map">
	<div class="container">
		<iframe title="Jindal Agencies office location — Mahavir Chambers, Samuel Street, Mumbai" src="<?php echo esc_url( $c['map_embed'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</div>
</section>

<section class="section">
	<div class="container faq">
		<div>
			<h2 class="faq__title"><strong>Good questions,</strong> straight answers.</h2>
		</div>
		<?php get_template_part( 'template-parts/faq' ); ?>
	</div>
</section>

<?php
get_footer();
