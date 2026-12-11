<?php
/**
 * Site header.
 *
 * @package jindal
 */

$c = jindal_contact();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
/* Motion flags before first paint: curtain on page change, intro on first visit, failsafe reveal. */
(function () {
	var d = document.documentElement;
	try {
		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) { return; }
		d.classList.add( 'motion' );
		if ( sessionStorage.getItem( 'jindal-nav' ) ) { d.classList.add( 'is-entering' ); }
		else if ( ! sessionStorage.getItem( 'jindal-seen' ) ) { d.classList.add( 'is-preloading' ); }
	} catch ( e ) {}
	setTimeout( function () { d.classList.add( 'is-ready' ); d.classList.remove( 'is-entering', 'is-preloading' ); }, 4000 );
})();
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'no-js' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="curtain" aria-hidden="true">
	<div class="container curtain__inner">
		<span class="curtain__word">Jindal Agencies</span>
		<span class="curtain__count" data-curtain-count>0</span>
	</div>
</div>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Jindal Agencies — home">
			<?php echo jindal_img( jindal_media( 'logo' ), 'full', array( 'class' => 'brand__logo', 'alt' => 'Jindal Agencies', 'loading' => 'eager', 'sizes' => '200px' ) ); // phpcs:ignore ?>
		</a>

		<nav class="site-nav" id="site-nav" aria-label="Primary" data-nav>
			<ul class="site-nav__list">
				<?php foreach ( jindal_nav_items() as $item ) : ?>
					<?php
					if ( '' === $item['slug'] ) {
						continue; // Brand link is "home".
					}
					$current = jindal_is_current( $item );
					?>
					<li class="site-nav__item<?php echo ! empty( $item['children'] ) ? ' has-children' : ''; ?><?php echo $current ? ' is-current' : ''; ?>">
						<a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?><?php echo ! empty( $item['children'] ) ? jindal_icon( 'chevron' ) : ''; // phpcs:ignore ?></a>
						<?php if ( ! empty( $item['children'] ) ) : ?>
							<button class="submenu-toggle" type="button" aria-expanded="false" data-submenu-toggle><?php echo jindal_icon( 'chevron' ); ?><span class="sr-only">Show services</span></button>
							<div class="submenu">
								<ul>
									<?php foreach ( $item['children'] as $child ) : ?>
										<?php $svc = jindal_services()[ $child['slug'] ]; ?>
										<li>
											<a href="<?php echo esc_url( $child['url'] ); ?>">
												<span class="submenu__icon"><?php echo jindal_icon( $svc['icon'] ); ?></span>
												<span><strong><?php echo esc_html( $svc['title'] ); ?></strong><small><?php echo esc_html( $svc['tag'] ); ?></small></span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
								<a class="submenu__all" href="<?php echo esc_url( $item['url'] ); ?>"><span>View all services</span> <?php echo jindal_icon( 'arrow', 'icon--arrow' ); ?></a>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="site-nav__cta">
				<a class="btn btn--secondary" href="tel:<?php echo esc_attr( $c['phone_raw'] ); ?>"><?php echo jindal_icon( 'phone' ); ?> <?php echo esc_html( $c['phone'] ); ?></a>
				<a class="btn btn--primary" href="<?php echo esc_url( 'mailto:' . jindal_contact()['email'] . '?subject=Quote%20request' ); ?>">Get a quote</a>
			</div>
		</nav>

		<div class="header-actions">
			<a class="btn btn--ghost" href="tel:<?php echo esc_attr( $c['phone_raw'] ); ?>"><?php echo esc_html( $c['phone'] ); ?></a>
			<a class="btn btn--primary" href="<?php echo esc_url( 'mailto:' . jindal_contact()['email'] . '?subject=Quote%20request' ); ?>">Get a quote</a>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
				<span class="nav-toggle__bars" aria-hidden="true"><i></i><i></i></span><span class="nav-toggle__open" hidden>
				</span><span class="nav-toggle__close" hidden></span>
				<span class="sr-only">Menu</span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">
