<?php
/**
 * The only template: a document shell. React (src/) renders every view.
 *
 * @package jindal
 */

if ( ! function_exists( 'jindal_app_data' ) ) {
	/* Core files failed to load (see the notice in wp-admin): show a plain page, never a fatal error. */
	status_header( 503 );
	echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . esc_html( get_bloginfo( 'name' ) ) . '</title></head><body style="font-family:sans-serif;padding:3rem;max-width:40rem;margin:auto"><h1>' . esc_html( get_bloginfo( 'name' ) ) . '</h1><p>We are updating our website. Please call +91 98210 12221 or email hitesh@jindalagencies.co.in.</p></body></html>';
	exit;
}
$data = jindal_app_data();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
/* Motion flags before first paint: intro on first visit, failsafe reveal. */
(function () {
	var d = document.documentElement;
	try {
		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) { return; }
		d.classList.add( 'motion' );
		if ( ! sessionStorage.getItem( 'jindal-seen' ) ) { d.classList.add( 'is-preloading' ); }
	} catch ( e ) {}
	setTimeout( function () { d.classList.add( 'is-ready' ); d.classList.remove( 'is-preloading' ); }, 4000 );
})();
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="curtain" aria-hidden="true">
	<div class="container curtain__inner">
		<span class="curtain__word">Jindal Agencies</span>
		<span class="curtain__count">0</span>
	</div>
</div>
<div id="jindal-root"></div>
<noscript>
	<div class="container prose" style="padding-block: 4rem;">
		<h1><?php echo esc_html( is_front_page() ? get_bloginfo( 'name' ) : wp_get_document_title() ); ?></h1>
		<p><?php echo esc_html( jindal_meta_description() ); ?></p>
		<p>Call <?php echo esc_html( jindal_contact( 'phone' ) ); ?> or email <?php echo esc_html( jindal_contact( 'email' ) ); ?>.</p>
		<ul>
			<?php foreach ( jindal_nav_items() as $item ) : ?>
				<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</noscript>
<script>window.jindalData = <?php echo wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>;</script>
<?php wp_footer(); ?>
</body>
</html>
