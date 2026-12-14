/* Shared motion engine: environment flags, "page is ready", smooth scrolling and the wheel handler. */
const { useEffect, useRef, useState } = window.wp.element;

export const doc = document.documentElement;
export const motion = ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
export const fine = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
export const clamp = ( v, a, b ) => Math.max( a, Math.min( b, v ) );

/* ---------- Ready: set once the intro curtain has lifted ---------- */
let isReady = false;
const waiting = new Set();
export function setReady() {
	doc.classList.add( 'is-ready' );
	isReady = true;
	waiting.forEach( ( fn ) => fn() );
	waiting.clear();
	window.dispatchEvent( new Event( 'scroll' ) );
}
export function whenReady( fn ) {
	if ( isReady ) { fn(); } else { waiting.add( fn ); }
	return () => waiting.delete( fn );
}

/* ---------- Hooks ---------- */
/** [ref, inView]: inView turns true once the element scrolls into view. */
export function useReveal() {
	const ref = useRef( null );
	const [ inView, setInView ] = useState( ! motion );
	useEffect( () => {
		if ( ! motion ) { return undefined; }
		let io;
		const cancel = whenReady( () => {
			io = new IntersectionObserver( ( entries ) => {
				if ( entries.some( ( e ) => e.isIntersecting ) ) { setInView( true ); io.disconnect(); }
			}, { rootMargin: '0px 0px -10% 0px' } );
			if ( ref.current ) { io.observe( ref.current ); }
		} );
		return () => { cancel(); if ( io ) { io.disconnect(); } };
	}, [] );
	return [ ref, inView ];
}

/** Runs fn on scroll and resize, at most once a frame. */
export function useScroll( fn ) {
	useEffect( () => {
		let queued = false;
		const run = () => { queued = false; fn(); };
		const request = () => { if ( ! queued ) { queued = true; requestAnimationFrame( run ); } };
		window.addEventListener( 'scroll', request, { passive: true } );
		window.addEventListener( 'resize', request );
		fn();
		return () => { window.removeEventListener( 'scroll', request ); window.removeEventListener( 'resize', request ); };
	}, [] );
}

/** Image drifts inside its frame as the page scrolls. */
export function useParallax( strength ) {
	const ref = useRef( null );
	useScroll( () => {
		const img = ref.current;
		if ( ! img || ! motion ) { return; }
		img.parentNode.style.overflow = 'hidden';
		const vh = window.innerHeight;
		const box = img.parentNode.getBoundingClientRect();
		if ( box.bottom < -100 || box.top > vh + 100 ) { return; }
		const c = ( box.top + box.height / 2 - vh / 2 ) / ( vh / 2 + box.height / 2 );
		img.style.translate = '0 ' + ( c * strength * box.height ).toFixed( 1 ) + 'px';
	} );
	return ref;
}

/* ---------- Smooth scrolling (desktop wheel only; touch and keyboard stay native) ---------- */
export const smooth = { on: false, target: () => window.pageYOffset, to: ( y ) => window.scrollTo( 0, y ) };
/* The "Why choose us" reel registers itself here so it gets wheel events first. */
export const reel = { current: null };
/* The services showcase registers here to move one service per wheel gesture. */
export const pager = { current: null };

function startSmooth() {
	let cur = window.pageYOffset;
	let tgt = cur;
	let set = cur;
	let raf = 0;
	const maxY = () => Math.max( 0, doc.scrollHeight - window.innerHeight );
	const frame = () => {
		raf = 0;
		cur += ( tgt - cur ) * 0.2;
		if ( Math.abs( tgt - cur ) < 0.5 ) { cur = tgt; }
		set = cur;
		window.scrollTo( 0, cur );
		if ( cur !== tgt ) { raf = requestAnimationFrame( frame ); }
	};
	window.addEventListener( 'scroll', () => {
		const y = window.pageYOffset;
		if ( Math.abs( y - set ) > 2 ) {
			cur = tgt = set = y;
			if ( raf ) { cancelAnimationFrame( raf ); raf = 0; }
		}
	}, { passive: true } );
	smooth.on = true;
	smooth.target = () => tgt;
	smooth.to = ( y, immediate ) => {
		tgt = clamp( y, 0, maxY() );
		if ( immediate ) {
			if ( raf ) { cancelAnimationFrame( raf ); raf = 0; }
			cur = set = tgt;
			window.scrollTo( 0, tgt );
		} else if ( ! raf ) {
			raf = requestAnimationFrame( frame );
		}
	};
	doc.classList.add( 'has-smooth' );
}

/* Nested scroll areas keep their own scrolling. */
function scrollsInside( el, dy ) {
	while ( el && el !== document.body && el !== doc && 1 === el.nodeType ) {
		const oy = window.getComputedStyle( el ).overflowY;
		if ( ( 'auto' === oy || 'scroll' === oy ) && el.scrollHeight > el.clientHeight + 1 ) {
			if ( dy > 0 ? el.scrollTop + el.clientHeight < el.scrollHeight - 1 : el.scrollTop > 0 ) { return true; }
		}
		el = el.parentNode;
	}
	return false;
}

export function startMotion() {
	/* The WhatsApp button rises while a big wordmark sits under it. */
	const wordmarks = () => document.querySelectorAll( '.hero__wordmark, .site-footer__wordmark' );
	const lift = () => {
		const vh = window.innerHeight;
		const under = Array.from( wordmarks() ).some( ( w ) => {
			const r = w.getBoundingClientRect();
			return r.top < vh && r.bottom > vh - 260;
		} );
		doc.classList.toggle( 'wa-raised', under );
	};
	window.addEventListener( 'scroll', lift, { passive: true } );
	window.addEventListener( 'resize', lift );
	lift();

	if ( motion && fine ) { startSmooth(); }

	window.addEventListener( 'wheel', ( e ) => {
		if ( ! pager.current && ! reel.current && ! smooth.on ) { return; }
		if ( e.ctrlKey || e.defaultPrevented || document.body.classList.contains( 'nav-open' ) ) { return; }
		const delta = e.deltaY * ( 1 === e.deltaMode ? 40 : 2 === e.deltaMode ? window.innerHeight : 1 );
		if ( ! delta || scrollsInside( e.target, delta ) ) { return; }
		if ( pager.current && pager.current( delta ) ) { e.preventDefault(); return; }
		if ( reel.current && reel.current.wheel( delta ) ) { e.preventDefault(); return; }
		if ( ! smooth.on ) { return; }
		e.preventDefault();
		const from = smooth.target();
		let to = from + delta;
		if ( reel.current ) { to = reel.current.limit( from, to ); }
		smooth.to( to );
	}, { passive: false } );

	/* Same-page anchors glide. */
	document.addEventListener( 'click', ( e ) => {
		const a = e.target.closest( 'a[href]' );
		if ( ! a || ! smooth.on || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) { return; }
		const url = new URL( a.href, window.location.href );
		if ( url.origin !== window.location.origin || url.pathname !== window.location.pathname || url.search !== window.location.search || ! url.hash ) { return; }
		const target = document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) );
		if ( ! target ) { return; }
		e.preventDefault();
		const gap = parseFloat( window.getComputedStyle( doc ).scrollPaddingTop ) || 0;
		smooth.to( target.getBoundingClientRect().top + window.pageYOffset - gap );
		window.history.pushState( null, '', url.hash );
	} );
}

/* ---------- Intro curtain (first visit of a session) ---------- */
export function runCurtain() {
	const curtain = document.querySelector( '.curtain' );
	if ( ! curtain || ! motion ) { setReady(); return; }
	const count = curtain.querySelector( '.curtain__count' );
	if ( ! doc.classList.contains( 'is-preloading' ) ) {
		if ( count ) { count.remove(); }
		setReady();
		return;
	}
	try { window.sessionStorage.setItem( 'jindal-seen', '1' ); } catch ( e ) {}
	let start = null;
	const step = ( ts ) => {
		if ( null === start ) { start = ts; }
		const p = Math.min( ( ts - start ) / 600, 1 );
		count.textContent = Math.round( 100 * ( 1 - Math.pow( 1 - p, 3 ) ) );
		if ( p < 1 ) { requestAnimationFrame( step ); return; }
		curtain.classList.add( 'is-lifting' );
		doc.classList.remove( 'is-preloading' );
		setTimeout( setReady, 180 );
		setTimeout( () => curtain.classList.remove( 'is-lifting' ), 1100 );
	};
	requestAnimationFrame( step );
}
