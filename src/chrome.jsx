/* Header, footer, page heading, closing call-to-action and cursor. */
import { data, contact, services, urls, quoteHref } from './data';
import { motion, fine, doc, useScroll, useReveal } from './motion';
import { cx, Icon, Arrow, Img, ParallaxImg, Roll, Words, Chars, Fade } from './ui';

const { useEffect, useRef, useState } = window.wp.element;

const nav = [
	{ label: 'Services', url: urls.services, slug: 'our-services', children: services },
	{ label: 'AMC & Support', url: urls.amc, slug: 'amc-support' },
	{ label: 'About', url: urls.about, slug: 'about-us' },
	{ label: 'Why Us', url: urls.why, slug: 'why-choose-jindal-agencies' },
	{ label: 'Clients', url: urls.clients, slug: 'clients-testimonials' },
	{ label: 'Contact', url: urls.contact, slug: 'contact' },
];
const tel = 'tel:' + contact.phone_raw;

export function Header() {
	const [ open, setOpen ] = useState( false );
	const [ sub, setSub ] = useState( false );
	const [ scroll, setScroll ] = useState( { scrolled: false, hidden: false } );
	const header = useRef( null );
	const toggle = useRef( null );
	const lastY = useRef( window.pageYOffset );

	useScroll( () => {
		const y = window.pageYOffset;
		const keep = document.body.classList.contains( 'nav-open' ) || ( header.current && header.current.contains( document.activeElement ) ) || y < 160;
		const moved = y - lastY.current;
		lastY.current = y;
		setScroll( ( s ) => ( { scrolled: y > 4, hidden: keep || moved < -3 ? false : moved > 3 ? true : s.hidden } ) );
	} );

	useEffect( () => {
		document.body.classList.toggle( 'nav-open', open );
		if ( ! open ) { return undefined; }
		const key = ( e ) => { if ( 'Escape' === e.key ) { setOpen( false ); toggle.current.focus(); } };
		const resize = () => { if ( window.innerWidth > 1020 ) { setOpen( false ); } };
		const anchor = ( e ) => { if ( e.target.closest( 'a[href*="#"]' ) ) { setOpen( false ); } };
		document.addEventListener( 'keydown', key );
		document.addEventListener( 'click', anchor, true );
		window.addEventListener( 'resize', resize );
		return () => {
			document.removeEventListener( 'keydown', key );
			document.removeEventListener( 'click', anchor, true );
			window.removeEventListener( 'resize', resize );
		};
	}, [ open ] );

	return (
		<header ref={ header } className={ cx( 'site-header', scroll.scrolled && 'is-scrolled', scroll.hidden && 'is-hidden' ) }>
			<div className="container site-header__inner">
				<a className="brand" href={ urls.home } aria-label="Jindal Agencies — home">
					<Img image={ data.media.logo } className="brand__logo" alt="Jindal Agencies" sizes="200px" eager />
				</a>
				<nav className="site-nav" id="site-nav" aria-label="Primary">
					<ul className="site-nav__list">
						{ nav.map( ( item ) => {
							const current = data.current === item.slug || ( item.children && item.children.some( ( c ) => c.slug === data.current ) );
							return (
								<li key={ item.slug } className={ cx( 'site-nav__item', item.children && 'has-children', current && 'is-current' ) }>
									<a href={ item.url } aria-current={ current ? 'page' : undefined }><Roll text={ item.label } />{ item.children && <Icon name="chevron" /> }</a>
									{ item.children && (
										<Fragment>
											<button className="submenu-toggle" type="button" aria-expanded={ sub } onClick={ () => setSub( ! sub ) }><Icon name="chevron" /><span className="sr-only">Show services</span></button>
											<div className={ cx( 'submenu', sub && 'is-open' ) }>
												<ul>
													{ item.children.map( ( s ) => (
														<li key={ s.slug }>
															<a href={ s.url }>
																<span className="submenu__icon"><Icon name={ s.icon } /></span>
																<span><strong>{ s.title }</strong><small>{ s.tag }</small></span>
															</a>
														</li>
													) ) }
												</ul>
												<a className="submenu__all" href={ item.url }><span>View all services</span> <Arrow /></a>
											</div>
										</Fragment>
									) }
								</li>
							);
						} ) }
					</ul>
					<div className="site-nav__cta">
						<a className="btn btn--secondary" href={ tel }><Icon name="phone" /> <Roll text={ contact.phone } /></a>
						<a className="btn btn--primary" href={ quoteHref }><Roll text="Get a quote" /></a>
					</div>
				</nav>
				<div className="header-actions">
					<a className="btn btn--ghost" href={ tel }><Roll text={ contact.phone } /></a>
					<a className="btn btn--primary" href={ quoteHref }><Roll text="Get a quote" /></a>
					<button ref={ toggle } className="nav-toggle" type="button" aria-expanded={ open } aria-controls="site-nav" onClick={ () => setOpen( ! open ) }>
						<span className="nav-toggle__bars" aria-hidden="true"><i /><i /></span>
						<span className="sr-only">Menu</span>
					</button>
				</div>
			</div>
		</header>
	);
}

const Ext = ( { href, children } ) => <a href={ href } target="_blank" rel="noopener">{ children } <Icon name="external" /></a>;
const instagram = 'https://www.instagram.com/jindalagencies.co.in/';

export function Footer() {
	const [ ref, inView ] = useReveal();
	const list = ( items ) => <ul className="site-footer__links">{ items.map( ( item, i ) => <li key={ i }>{ item }</li> ) }</ul>;
	const service = ( s ) => <a href={ s.url }>{ s.title }</a>;
	const wa = 'https://wa.me/' + contact.whatsapp;
	const columns = [
		[ 'Services', services.slice( 0, 4 ).map( service ) ],
		[ 'More services', [ ...services.slice( 4 ).map( service ), <a href={ urls.amc }>AMC &amp; Support</a> ] ],
		[ 'Company', [ <a href={ urls.about }>About</a>, <a href={ urls.why }>Why choose us</a>, <a href={ urls.clients }>Clients</a>, <a href={ urls.contact }>Contact</a> ] ],
		[ 'Support', [ <a href={ tel }>24/7 helpline</a>, <Ext href={ wa }>WhatsApp</Ext>, <a href={ 'mailto:' + contact.email }>Email support</a>, <Ext href={ instagram }>Instagram</Ext>, <a href={ quoteHref }>Request a quote</a> ] ],
		[ 'Visit', [ ...contact.address_lines, <Ext href={ contact.map_link }>Open in Maps</Ext> ] ],
	];
	return (
		<footer className="site-footer">
			<div className="container">
				<div className="site-footer__grid">
					{ columns.map( ( [ title, items ] ) => <div key={ title }><h2 className="site-footer__title">{ title }</h2>{ list( items ) }</div> ) }
				</div>
				<div className="site-footer__bottom">
					<div className="site-footer__legal">
						<a className="brand" href={ urls.home }><Img image={ data.media.logo } className="brand__logo" alt="Jindal Agencies" /></a>
						<span>© { data.year } Jindal Agencies. Official partner for { data.brands.join( ', ' ) }.</span>
						<span className="site-footer__policies"><a href={ urls.privacy }>Privacy Policy</a><a href={ urls.disclaimer }>Disclaimer</a></span>
					</div>
					<div className="social">
						<a href={ instagram } target="_blank" rel="noopener" aria-label="Instagram"><Icon name="instagram" /></a>
						<a href={ wa } target="_blank" rel="noopener" aria-label="WhatsApp"><Icon name="whatsapp" /></a>
						<a href={ tel } aria-label="Call"><Icon name="phone" /></a>
						<a href={ 'mailto:' + contact.email } aria-label="Email"><Icon name="mail" /></a>
					</div>
				</div>
			</div>
			<p ref={ ref } className={ cx( 'site-footer__wordmark', motion && 'ts', inView && 'is-in' ) } aria-hidden="true"><Chars text="Jindal Agencies" /></p>
		</footer>
	);
}

export function PageHero( { title, crumbs = [], image, subtitle } ) {
	return (
		<section className={ cx( 'page-hero', image && 'page-hero--media' ) }>
			<div className="hero__bg" aria-hidden="true" />
			<div className="container page-hero__inner">
				<div className="page-hero__copy">
				<nav className="breadcrumb" aria-label="Breadcrumb">
					<ol>
						{ [ [ 'Home', urls.home ], ...crumbs ].map( ( [ label, url ] ) => <li key={ url }><a href={ url }>{ label }</a></li> ) }
						<li aria-current="page">{ title }</li>
					</ol>
				</nav>
				<h1 className={ cx( 'page-hero__title', motion && 'ts ts--ready' ) }><Words text={ title } /></h1>
				{ subtitle && <p className="page-hero__sub">{ subtitle }</p> }
				</div>
				{ image && <div className="page-hero__media"><Img image={ image } alt="" sizes="(max-width: 760px) 100vw, 50vw" eager /></div> }
			</div>
		</section>
	);
}

export function Cta() {
	const image = { src: urls.theme + '/assets/img/cta-repair.webp', width: 1200, height: 800 };
	return (
		<section className="section section--dark cta cta--photo">
			<div className="cta__bg" aria-hidden="true"><ParallaxImg image={ image } alt="" strength={ 0.12 } /></div>
			<div className="container cta__inner">
				<Fade as="h2" className="cta__title">Looking for a reliable IT partner?</Fade>
				<div className="cta__actions">
					<a className="btn btn--light btn--lg" href={ urls.contact + '#enquiry' }><Roll text="Contact us" /> <Arrow /></a>
					<a className="btn btn--outline-light btn--lg" href={ tel }><Roll text={ contact.phone } /></a>
				</div>
			</div>
		</section>
	);
}

/* Circle that follows the mouse (desktop only). */
export function Cursor() {
	const ref = useRef( null );
	const label = useRef( null );
	useEffect( () => {
		const cursor = ref.current;
		if ( ! cursor ) { return; }
		doc.classList.add( 'has-cursor' );
		let mx = -100, my = -100, x = -100, y = -100, raf = 0;
		const frame = () => {
			x += ( mx - x ) * 0.6;
			y += ( my - y ) * 0.6;
			cursor.style.transform = 'translate3d(' + x.toFixed( 1 ) + 'px,' + y.toFixed( 1 ) + 'px,0)';
			raf = Math.abs( mx - x ) > 0.1 || Math.abs( my - y ) > 0.1 ? requestAnimationFrame( frame ) : 0;
		};
		document.addEventListener( 'mousemove', ( e ) => {
			mx = e.clientX;
			my = e.clientY;
			cursor.classList.add( 'is-visible' );
			if ( ! raf ) { raf = requestAnimationFrame( frame ); }
		}, { passive: true } );
		document.addEventListener( 'mouseleave', () => cursor.classList.remove( 'is-visible' ) );
		document.addEventListener( 'mouseover', ( e ) => {
			const view = e.target.closest( '[data-cursor]' );
			cursor.classList.toggle( 'is-view', !! view );
			cursor.classList.toggle( 'is-link', ! view && !! e.target.closest( 'a:not(.show__media), button, summary, label, [role="tab"]' ) );
			cursor.classList.toggle( 'is-hidden', !! e.target.closest( 'input, textarea, select, iframe, [class*="chaty"]' ) );
			label.current.textContent = view ? view.getAttribute( 'data-cursor' ) : '';
		} );
		document.addEventListener( 'mousedown', () => cursor.classList.add( 'is-down' ) );
		document.addEventListener( 'mouseup', () => cursor.classList.remove( 'is-down' ) );
	}, [] );
	if ( ! fine || ! motion ) { return null; }
	return <div ref={ ref } className="cursor" aria-hidden="true"><span ref={ label } className="cursor__label" /></div>;
}
