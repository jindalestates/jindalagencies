<?php
/**
 * About.
 *
 * @package jindal
 */

get_header();
jindal_page_hero( 'About Jindal Agencies', 'A name synonymous with trust, quality and reliability in IT, security and electronic infrastructure — for over 30 years.', 'Our story' );
$values = array(
	array( 'shield', 'Integrity', 'Every interaction conducted with honesty and transparency.' ),
	array( 'users', 'Customer focus', 'Your needs first, with solutions tailored to them.' ),
	array( 'star', 'Excellence', 'The highest standards in every product and service.' ),
	array( 'clock', 'Reliability', 'Systems that stay up and running, backed by committed support.' ),
);
?>

<section class="section">
	<div class="container">
		<div class="story__top">
			<h2 class="section-title">Welcome to Jindal Agencies</h2>
			<p>Established over 30 years ago, Jindal Agencies has grown from its roots in Mumbai into a leading provider for businesses, healthcare facilities, educational institutions and individuals across India.</p>
		</div>
		<figure class="story__media reveal">
			<?php echo jindal_img( jindal_media( 'about' ), 'full', array( 'loading' => 'eager', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
		</figure>
		<div class="story__cols">
			<div class="story__col reveal">
				<span>/01</span>
				<p>Our journey began with a clear vision: to provide seamless, high-performance and secure technology that truly empowers our clients. We believe robust IT infrastructure is the backbone of modern success — and our mission is to keep yours running at its peak.</p>
			</div>
			<div class="story__col reveal">
				<span>/02</span>
				<p>Our certified pre-sales and deployment engineers handle everything from the first consultation to post-installation support. With more than 5,000 devices supplied and deployed Pan-India, our track record speaks for itself.</p>
			</div>
			<div class="story__col reveal">
				<span>/03</span>
				<p>We are more than a supplier — we are your strategic partner in navigating modern technology, keeping your systems future-ready and secure.</p>
			</div>
		</div>
	</div>
</section>

<section class="section section--dark">
	<div class="container pledge">
		<figure class="reveal">
			<blockquote>“Our three decades in this industry have taught us that true success comes from genuine partnerships and an unwavering commitment to client satisfaction. We built Jindal Agencies on these principles, and they continue to guide every solution we deliver.”</blockquote>
			<figcaption><strong>Hitesh R. Jindal</strong><span>Founder, Jindal Agencies</span></figcaption>
		</figure>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="values__head">
			<h2 class="section-title">Our values</h2>
			<p>“Coming together is a beginning. Being together is success.”</p>
		</div>
		<ol class="values">
			<?php foreach ( $values as $i => $v ) : ?>
				<li class="value reveal" tabindex="0">
					<div class="value__inner">
						<?php foreach ( array( 'front', 'back' ) as $side ) : ?>
							<div class="value__face value__face--<?php echo esc_attr( $side ); ?>"<?php echo 'back' === $side ? ' aria-hidden="true"' : ''; ?>>
								<span class="value__num">/0<?php echo (int) ( $i + 1 ); ?></span>
								<div class="value__body">
									<h3><?php echo esc_html( $v[1] ); ?></h3>
									<p><?php echo esc_html( $v[2] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
