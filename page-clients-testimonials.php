<?php
/**
 * Clients & testimonials — editorial layout.
 *
 * @package jindal
 */

get_header();
jindal_page_hero( 'Clients & Testimonials', 'Trusted by schools, hospitals and businesses for over 30 years.', 'Our clients', array( array( 'About', jindal_url( 'about-us' ) ) ) );

$quotes = jindal_testimonials();
$photos = array_values( jindal_services() );
/* Three columns of tiles: array( type, index ). */
$columns = array(
	array( array( 'light', 0 ), array( 'photo', 0 ) ),
	array( array( 'photo', 1 ), array( 'dark', 2 ), array( 'light', 4 ) ),
	array( array( 'light', 1 ), array( 'photo', 2 ), array( 'light', 3 ) ),
);
/* Any further testimonials are added to the columns in turn. */
for ( $i = 5; $i < count( $quotes ); $i++ ) {
	$columns[ $i % 3 ][] = array( 'light', $i );
}
?>

<section class="section">
	<div class="container">
		<h2 class="section-title voices__title">What our clients say</h2>
		<div class="wall">
			<?php foreach ( $columns as $column ) : ?>
				<div class="wall__col">
					<?php foreach ( $column as $tile ) : ?>
						<?php if ( 'photo' === $tile[0] && isset( $photos[ $tile[1] ] ) ) : ?>
							<div class="wall__photo reveal"><?php echo jindal_img( $photos[ $tile[1] ]['image'], 'large', array( 'alt' => $photos[ $tile[1] ]['title'], 'sizes' => '(min-width: 900px) 420px, 100vw' ) ); // phpcs:ignore ?></div>
						<?php elseif ( 'photo' !== $tile[0] && isset( $quotes[ $tile[1] ] ) ) : ?>
							<figure class="wall__card reveal<?php echo 'dark' === $tile[0] ? ' wall__card--dark' : ''; ?>">
								<blockquote><?php echo esc_html( $quotes[ $tile[1] ][0] ); ?></blockquote>
								<figcaption><strong><?php echo esc_html( $quotes[ $tile[1] ][1] ); ?></strong><span><?php echo esc_html( $quotes[ $tile[1] ][2] ); ?></span></figcaption>
							</figure>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container">
		<h2 class="section-title voices__title">Our clients</h2>
		<ul class="client-wall" aria-label="Clients">
			<?php foreach ( jindal_clients() as $cl ) : ?>
				<li>
					<span class="client-wall__logo"><?php echo jindal_img( $cl[0], 'medium', array( 'alt' => '' ) ); // phpcs:ignore ?></span>
					<span class="client-wall__name"><?php echo esc_html( $cl[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
