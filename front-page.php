<?php
/**
 * Homepage — editorial layout; all copy comes from the existing site content (inc/data.php).
 *
 * @package jindal
 */

get_header();
$c       = jindal_contact();
$quotes  = jindal_testimonials();
$sectors = jindal_sectors();
?>

<!-- Hero -->
<section class="hero" aria-label="Introduction">
	<?php echo jindal_img( jindal_media( 'hero' ), 'full', array( 'class' => 'hero__img', 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	<div class="hero__shade" aria-hidden="true"></div>
	<div class="container hero__inner">
		<div class="hero__copy">
			<h1 class="hero__title">Your IT partner for supply, installation and AMC.</h1>
			<p class="hero__lead">Computers, CCTV, interactive displays, networking and power equipment — supplied and supported across India.</p>
			<a class="link-arrow" href="<?php echo esc_url( 'mailto:' . jindal_contact()['email'] . '?subject=Quote%20request' ); ?>">Get a quote <?php echo jindal_icon( 'external' ); ?></a>
		</div>
		<p class="hero__wordmark" aria-hidden="true">Jindal Agencies</p>
	</div>
	<span class="hero__scroll" aria-hidden="true">Scroll</span>
</section>

<!-- About -->
<section class="section" id="about">
	<div class="container">
		<div class="intro">
			<a class="link-arrow intro__link" href="<?php echo esc_url( jindal_url( 'about-us' ) ); ?>">Read Our Story <?php echo jindal_icon( 'external' ); ?></a>
			<p class="intro__text" data-statement>Welcome to Jindal Agencies, a name synonymous with trust, quality and reliability in the IT, security and electronic infrastructure sector.</p>
		</div>
		<div class="stats-band">
			<div><strong data-count="30" data-suffix="+">30<em>+</em></strong><span>Years of experience</span></div>
			<div><strong data-count="5000" data-suffix="+">5,000<em>+</em></strong><span>Devices deployed Pan-India</span></div>
			<div><strong>24/7</strong><span>Dedicated support helpline</span></div>
		</div>
	</div>
</section>

<!-- What we do (kinetic type) -->
<section class="kinetic" aria-hidden="true">
	<div class="kinetic__row" data-kinetic="-1">
		<div class="kinetic__track">
			<?php for ( $k = 0; $k < 2; $k++ ) : ?>
				<?php foreach ( array( 'Supply', 'Installation', 'AMC', 'Repairs', 'Support' ) as $word ) : ?>
					<span><?php echo esc_html( $word ); ?></span><i></i>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
	<div class="kinetic__row kinetic__row--outline" data-kinetic="1">
		<div class="kinetic__track">
			<?php for ( $k = 0; $k < 2; $k++ ) : ?>
				<?php foreach ( jindal_services() as $s ) : ?>
					<span><?php echo esc_html( $s['tag'] ); ?></span><i></i>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- Services -->
<?php $services = jindal_services(); ?>
<section class="section" id="services">
	<div class="container">
		<div class="section-head">
			<h2 class="section-title">Our Services<sup>(<?php echo esc_html( str_pad( (string) count( $services ), 2, '0', STR_PAD_LEFT ) ); ?>)</sup></h2>
			<p class="section-head__aside">Desktops, laptops and complete IT solutions across India — from a single device to an entire campus.</p>
		</div>
		<div class="svc-wrap">
			<div class="svc-list" data-svc-list>
				<?php $n = 0; foreach ( $services as $slug => $s ) : $n++; ?>
					<a class="svc reveal" href="<?php echo esc_url( jindal_service_url( $slug ) ); ?>">
						<span class="svc__num"><?php echo esc_html( str_pad( (string) $n, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="svc__thumb"><?php echo jindal_img( $s['image'], 'medium', array( 'alt' => '', 'sizes' => '96px' ) ); // phpcs:ignore ?></span>
						<span class="svc__title"><?php echo esc_html( $s['title'] ); ?></span>
						<span class="svc__tag"><?php echo esc_html( $s['tag'] ); ?></span>
						<span class="svc__arrow"><?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="svc-preview" aria-hidden="true">
				<div class="svc-preview__strip">
					<?php foreach ( $services as $s ) : ?>
						<?php echo jindal_img( $s['image'], 'large', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '340px' ) ); // phpcs:ignore ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<p class="work-more"><a class="link-arrow" href="<?php echo esc_url( jindal_url( 'our-services' ) ); ?>">See All Services <?php echo jindal_icon( 'external' ); ?></a></p>
	</div>
</section>

<!-- Clients -->
<section class="section section--tint" style="padding-block: 3.5rem;">
	<div class="container">
		<p class="logo-strip__caption">Trusted by schools, hospitals and businesses</p>
		<div class="marquee" aria-label="Clients">
			<div class="marquee__track">
				<ul class="marquee__group">
					<?php foreach ( jindal_clients() as $cl ) : ?>
						<li title="<?php echo esc_attr( $cl[1] ); ?>"><?php echo jindal_img( $cl[0], 'medium', array( 'alt' => $cl[1] ) ); // phpcs:ignore ?></li>
					<?php endforeach; ?>
				</ul>
				<ul class="marquee__group" aria-hidden="true">
					<?php foreach ( jindal_clients() as $cl ) : ?>
						<li><?php echo jindal_img( $cl[0], 'medium', array( 'alt' => '' ) ); // phpcs:ignore ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- Why us -->
<section class="section section--dark" id="why">
	<div class="container why">
		<div class="why__head">
			<h2 class="section-title">Why choose us</h2>
			<p class="lead">Let Jindal Agencies be the IT team that eliminates all your technology problems.</p>
			<a class="link-arrow" href="<?php echo esc_url( jindal_url( 'why-choose-jindal-agencies' ) ); ?>">Learn More <?php echo jindal_icon( 'external' ); ?></a>
		</div>
		<div class="why__list">
			<?php foreach ( array_slice( jindal_reasons(), 0, 4 ) as $i => $r ) : ?>
				<div class="why__row reveal">
					<span class="why__num">/0<?php echo (int) ( $i + 1 ); ?></span>
					<div>
						<h3><?php echo esc_html( $r[1] ); ?></h3>
						<p><?php echo esc_html( $r[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Sectors (tabs) -->
<section class="section" id="sectors">
	<div class="container sectors" data-tabs>
		<div>
			<?php $first = true; foreach ( $sectors as $key => $sec ) : ?>
				<div class="tab-panel" data-panel="<?php echo esc_attr( $key ); ?>" id="panel-<?php echo esc_attr( $key ); ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<h2 class="section-title"><?php echo esc_html( $sec['title'] ); ?></h2>
					<p class="lead"><?php echo esc_html( $sec['text'] ); ?></p>
				</div>
			<?php $first = false; endforeach; ?>
			<div class="tabs" role="tablist" aria-label="Who we serve">
				<?php $first = true; foreach ( $sectors as $key => $sec ) : ?>
					<button type="button" role="tab" id="tab-<?php echo esc_attr( $key ); ?>" aria-controls="panel-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $sec['label'] ); ?></button>
				<?php $first = false; endforeach; ?>
			</div>
			<?php $first = true; foreach ( $sectors as $key => $sec ) : ?>
				<ul class="check-list tab-panel" data-panel="<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>>
					<?php foreach ( $sec['items'] as $it ) : ?>
						<li><?php echo jindal_icon( 'check' ); ?> <?php echo esc_html( $it ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php $first = false; endforeach; ?>
		</div>
		<div class="sectors__media">
			<?php $first = true; foreach ( $sectors as $key => $sec ) : ?>
				<div class="tab-panel" data-panel="<?php echo esc_attr( $key ); ?>"<?php echo $first ? '' : ' hidden'; ?>><?php echo jindal_img( $sec['image'], 'large', array( 'sizes' => '(min-width: 1000px) 620px, 100vw' ) ); // phpcs:ignore ?></div>
			<?php $first = false; endforeach; ?>
		</div>
	</div>
</section>

<!-- Testimonials -->
<section class="section section--tint">
	<div class="container">
		<div class="section-head">
			<div>
				<h2 class="section-title">What Our Clients Say</h2>
			</div>
		</div>
		<div class="quote-slider" data-slider>
			<div class="quote-slider__art" aria-hidden="true"></div>
			<div>
				<?php foreach ( $quotes as $i => $q ) : ?>
					<figure class="slide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide>
						<blockquote>“<?php echo esc_html( $q[0] ); ?>”</blockquote>
						<figcaption><strong><?php echo esc_html( $q[1] ); ?></strong><span><?php echo esc_html( $q[2] ); ?></span></figcaption>
					</figure>
				<?php endforeach; ?>
				<div class="slider-nav">
					<div class="slider-dots">
						<?php foreach ( $quotes as $i => $q ) : ?>
							<button type="button" data-goto="<?php echo (int) $i; ?>" aria-label="Show testimonial from <?php echo esc_attr( $q[1] ); ?>"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>></button>
						<?php endforeach; ?>
					</div>
					<div class="slider-arrows">
						<button type="button" data-prev aria-label="Previous testimonial"><?php echo jindal_icon( 'chevron-left' ); ?></button>
						<button type="button" data-next aria-label="Next testimonial"><?php echo jindal_icon( 'chevron-right' ); ?></button>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Enquiry -->
<section class="section" id="assessment">
	<div class="container split">
		<div>
			<h2 class="section-title">Request a call back</h2>
			<p class="lead">Call us on <?php echo esc_html( $c['phone'] ); ?> or send your requirement, and our team will get back to you.</p>
		</div>
		<div class="form-card">
			<h3 class="form-card__title">Send us your requirement</h3>
			<?php echo jindal_enquiry_form(); // phpcs:ignore ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
