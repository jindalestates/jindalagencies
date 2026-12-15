import { data, contact, services, urls, quoteHref, pad } from '../data';
import { motion, fine, clamp, smooth, reel, pager, useScroll, useReveal } from '../motion';
import { cx, Icon, Arrow, Img, Words, Chars, Reveal, Fade, LinkArrow } from '../ui';
import { EnquiryForm } from '../form';
import { Cta } from '../chrome';

const { useEffect, useRef, useState } = window.wp.element;

function Hero() {
	const ref = useRef( null );
	useScroll( () => {
		if ( motion ) { ref.current.style.setProperty( '--hero-p', clamp( window.pageYOffset / ref.current.offsetHeight, 0, 1 ).toFixed( 4 ) ); }
	} );
	const ts = motion && 'ts ts--ready';
	return (
		<section ref={ ref } className="hero" aria-label="Introduction">
			<Img image={ data.media.hero } className="hero__img" fetchpriority="high" alt="" sizes="100vw" eager />
			<div className="hero__shade" aria-hidden="true" />
			<div className="container hero__inner">
				<div className="hero__copy">
					<h1 className={ cx( 'hero__title', ts ) }><Words text="Your IT partner for supply, installation and AMC." /></h1>
					<p className="hero__lead">Computers, CCTV, interactive displays, networking and power equipment — supplied and supported across India.</p>
					<LinkArrow href={ quoteHref }>Get a quote</LinkArrow>
				</div>
				<p className={ cx( 'hero__wordmark', ts ) } aria-hidden="true"><Chars text="Jindal Agencies" /></p>
			</div>
			<span className="hero__scroll" aria-hidden="true">Scroll</span>
		</section>
	);
}

/* Words light up as the paragraph is read. */
function Statement( { text } ) {
	const ref = useRef( null );
	useScroll( () => {
		const r = ref.current.getBoundingClientRect();
		const vh = window.innerHeight;
		const words = ref.current.children;
		const p = motion ? clamp( ( vh * 0.9 - r.top ) / ( r.height + vh * 0.4 ), 0, 1 ) : 1;
		const lit = p * ( words.length + 4 );
		Array.from( words ).forEach( ( w, i ) => { w.style.opacity = clamp( 0.16 + ( lit - i ) / 4, 0.16, 1 ).toFixed( 3 ); } );
	} );
	return (
		<p ref={ ref } className="intro__text" data-statement="">
			{ text.split( ' ' ).map( ( w, i ) => <Fragment key={ i }><span className="w">{ w }</span> </Fragment> ) }
		</p>
	);
}

function Counter( { to, suffix, run } ) {
	const [ n, setN ] = useState( to );
	useEffect( () => {
		if ( ! run || ! motion ) { return undefined; }
		let start = null;
		let raf = requestAnimationFrame( function step( ts ) {
			if ( null === start ) { start = ts; }
			const p = Math.min( ( ts - start ) / 1800, 1 );
			setN( Math.round( to * ( 1 - Math.pow( 1 - p, 4 ) ) ) );
			if ( p < 1 ) { raf = requestAnimationFrame( step ); }
		} );
		return () => cancelAnimationFrame( raf );
	}, [ run ] );
	return <strong>{ n.toLocaleString( 'en-US' ) }<em>{ suffix }</em></strong>;
}

function Stats() {
	const [ ref, inView ] = useReveal();
	return (
		<div ref={ ref } className={ cx( 'stats-band', inView && 'is-in' ) }>
			<div><Counter to={ 30 } suffix="+" run={ inView } /><span>Years of experience</span></div>
			<div><Counter to={ 5000 } suffix="+" run={ inView } /><span>Devices deployed Pan-India</span></div>
			<div><strong>24/7</strong><span>Dedicated support helpline</span></div>
		</div>
	);
}

/* Huge type that drifts and speeds up with the scroll. */
function KineticRow( { words, dir, outline } ) {
	const ref = useRef( null );
	useEffect( () => {
		if ( ! motion ) { return undefined; }
		const track = ref.current.firstElementChild;
		let x = dir > 0 ? -track.scrollWidth / 2 : 0;
		let prevY = window.pageYOffset;
		let vel = 0, live = false, t = 0, raf = 0;
		const frame = ( ts ) => {
			if ( ! live ) { return; }
			const dt = t ? Math.min( ts - t, 50 ) : 16;
			t = ts;
			const y = window.pageYOffset;
			vel += ( y - prevY - vel ) * 0.1;
			prevY = y;
			const half = track.scrollWidth / 2;
			x += dir * ( 0.045 * dt + Math.abs( vel ) * 0.6 );
			if ( x <= -half ) { x += half; }
			if ( x > 0 ) { x -= half; }
			track.style.transform = 'translate3d(' + x.toFixed( 2 ) + 'px,0,0)';
			raf = requestAnimationFrame( frame );
		};
		const io = new IntersectionObserver( ( entries ) => {
			live = entries[ 0 ].isIntersecting;
			cancelAnimationFrame( raf );
			if ( live ) { t = 0; prevY = window.pageYOffset; raf = requestAnimationFrame( frame ); }
		} );
		io.observe( ref.current );
		return () => { io.disconnect(); cancelAnimationFrame( raf ); };
	}, [] );
	return (
		<div ref={ ref } className={ cx( 'kinetic__row', outline && 'kinetic__row--outline' ) }>
			<div className="kinetic__track">
				{ [ ...words, ...words ].map( ( w, i ) => <Fragment key={ i }><span>{ w }</span><i /></Fragment> ) }
			</div>
		</div>
	);
}

/* Services as a scroll-driven stack: the stage stays pinned while each service slides through diagonally. */
function ServiceShowcase() {
	const root = useRef( null );
	useScroll( () => {
		const el = root.current;
		if ( ! el || ! motion ) { return; }
		const room = el.offsetHeight - el.firstElementChild.offsetHeight;
		if ( room <= 0 ) { return; }
		const p = clamp( -el.getBoundingClientRect().top / room, 0, 1 ) * ( services.length - 1 );
		el.querySelectorAll( '.show__item' ).forEach( ( item, i ) => {
			const d = i - p;
			const away = Math.abs( d );
			item.style.setProperty( '--d', d.toFixed( 4 ) );
			item.style.setProperty( '--away', Math.min( away, 1 ).toFixed( 4 ) );
			item.style.visibility = away > 1.6 ? 'hidden' : 'visible';
			item.classList.toggle( 'is-active', away < 0.5 );
		} );
	} );
	/* Reel-style paging: one wheel push, swipe or key press moves exactly one service. */
	useEffect( () => {
		if ( ! motion ) { return undefined; }
		const last = services.length - 1;
		const measure = () => {
			const el = root.current;
			const top = el.getBoundingClientRect().top + window.pageYOffset;
			const room = el.offsetHeight - el.firstElementChild.offsetHeight;
			return { top, room, step: room / last };
		};
		const here = () => ( smooth.on ? smooth.target() : window.pageYOffset );
		const jump = ( y ) => window.scrollTo( { top: y, behavior: 'instant' } );
		let raf = 0;
		let landed = 0;
		const stop = () => { cancelAnimationFrame( raf ); raf = 0; };
		/* One quick eased glide that starts at full speed, like a reel snapping into place. */
		const glide = ( y, ms ) => {
			stop();
			if ( smooth.on ) { smooth.to( window.pageYOffset, true ); }
			const from = window.pageYOffset;
			let start = null;
			const frame = ( now ) => {
				if ( null === start ) { start = now; }
				const t = clamp( ( now - start ) / ( ms || 600 ), 0, 1 );
				jump( from + ( y - from ) * ( 1 - Math.pow( 1 - t, 3 ) ) );
				if ( t < 1 ) { raf = requestAnimationFrame( frame ); } else { raf = 0; landed = performance.now(); }
			};
			raf = requestAnimationFrame( frame );
		};
		/* Move one service up or down from where the page is now. False when the page should scroll normally. */
		const move = ( down ) => {
			const { top, room, step } = measure();
			const y = here();
			const end = top + room;
			const inside = y > top - 2 && y < end + 2;
			const entering = down ? y < top - 2 && y + innerHeight * 0.4 >= top : y > end + 2 && y - innerHeight * 0.4 <= end;
			if ( ! inside && ! entering ) { return false; }
			let to;
			if ( entering ) {
				to = down ? 0 : last;
			} else {
				const at = ( y - top ) / step;
				to = down ? Math.floor( at + 0.02 ) + 1 : Math.ceil( at - 0.02 ) - 1;
				if ( to < 0 || to > last ) { return false; }
			}
			glide( top + to * step );
			return true;
		};
		/* Wheel and trackpad. Trackpad momentum (rapid, fading events) is swallowed; a mouse notch is its own step. */
		let wheelAt = 0;
		let size = 0;
		const page = ( delta ) => {
			const now = performance.now();
			const amount = Math.abs( delta );
			const swallow = raf || ( now - wheelAt < 120 && amount <= size * 2.5 ) || now - landed < 100;
			wheelAt = now;
			size = amount;
			if ( raf ) { return true; }
			if ( swallow ) {
				const { top, room } = measure();
				const y = here();
				return y > top - 2 && y < top + room + 2;
			}
			return move( delta > 0 );
		};
		/* Touch: the service follows the finger; letting go snaps to the next one on a flick or a short drag. */
		let drag = null;
		const touchStart = ( e ) => {
			drag = null;
			if ( 1 !== e.touches.length ) { return; }
			const { top, room } = measure();
			const y = window.pageYOffset;
			if ( y < top - 2 || y > top + room + 2 ) { return; }
			stop();
			drag = { x: e.touches[ 0 ].clientX, y: e.touches[ 0 ].clientY, at: performance.now(), base: y, dy: 0, mode: '' };
		};
		const touchMove = ( e ) => {
			if ( ! drag ) { return; }
			const dy = e.touches[ 0 ].clientY - drag.y;
			const dx = e.touches[ 0 ].clientX - drag.x;
			const { top, room, step } = measure();
			if ( ! drag.mode ) {
				if ( Math.abs( dy ) < 6 && Math.abs( dx ) < 6 ) { return; }
				const at = ( drag.base - top ) / step;
				const leaving = ( dy < 0 && at >= last - 0.01 ) || ( dy > 0 && at <= 0.01 );
				drag.mode = Math.abs( dx ) > Math.abs( dy ) || leaving ? 'free' : 'reel';
			}
			if ( 'reel' !== drag.mode ) { return; }
			if ( e.cancelable ) { e.preventDefault(); }
			drag.dy = dy;
			jump( clamp( drag.base - dy * step / ( window.innerHeight * 0.7 ), top, top + room ) );
		};
		const touchEnd = () => {
			const d = drag;
			drag = null;
			if ( ! d || 'reel' !== d.mode ) { return; }
			const { top, step } = measure();
			const from = Math.round( ( d.base - top ) / step );
			const flick = Math.abs( d.dy ) / Math.max( performance.now() - d.at, 1 ) > 0.3 || Math.abs( d.dy ) > window.innerHeight * 0.12;
			const to = clamp( flick ? from + ( d.dy < 0 ? 1 : -1 ) : from, 0, last );
			glide( top + to * step, 450 );
		};
		/* Keyboard: arrows, page keys and space page through the services too. */
		const keys = ( e ) => {
			if ( e.defaultPrevented || e.altKey || e.ctrlKey || e.metaKey || ( e.target.closest && e.target.closest( 'input, textarea, select, [contenteditable]' ) ) ) { return; }
			const down = ( 'ArrowDown' === e.key || 'PageDown' === e.key || ( ' ' === e.key && ! e.shiftKey ) );
			const up = ( 'ArrowUp' === e.key || 'PageUp' === e.key || ( ' ' === e.key && e.shiftKey ) );
			if ( ! down && ! up ) { return; }
			const { top, room } = measure();
			const y = here();
			if ( y < top - 2 || y > top + room + 2 ) { return; }
			if ( raf || performance.now() - landed < 100 || move( down ) ) { e.preventDefault(); }
		};
		/* Scrollbar drag and anything else that leaves the page between services: settle on the nearest one. */
		let timer = 0;
		let prev = window.pageYOffset;
		let dir = 1;
		const settle = () => {
			if ( drag || raf ) { return; }
			const { top, step } = measure();
			const at = ( window.pageYOffset - top ) / step;
			if ( at <= -0.4 || at >= last + 0.4 || ( at < 0 && dir < 0 ) || ( at > last && dir > 0 ) ) { return; }
			const to = clamp( Math.round( at ), 0, last );
			if ( Math.abs( to - at ) * step > 2 ) { glide( top + to * step, 400 ); }
		};
		const onScroll = () => {
			const y = window.pageYOffset;
			if ( y !== prev ) { dir = y > prev ? 1 : -1; prev = y; }
			clearTimeout( timer );
			timer = setTimeout( settle, 160 );
		};
		pager.current = page;
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'touchstart', touchStart, { passive: true } );
		window.addEventListener( 'touchmove', touchMove, { passive: false } );
		window.addEventListener( 'touchend', touchEnd, { passive: true } );
		window.addEventListener( 'touchcancel', touchEnd, { passive: true } );
		window.addEventListener( 'keydown', keys );
		return () => {
			pager.current = null;
			stop();
			clearTimeout( timer );
			window.removeEventListener( 'scroll', onScroll );
			window.removeEventListener( 'touchstart', touchStart );
			window.removeEventListener( 'touchmove', touchMove );
			window.removeEventListener( 'touchend', touchEnd );
			window.removeEventListener( 'touchcancel', touchEnd );
			window.removeEventListener( 'keydown', keys );
		};
	}, [] );
	/* Keyboard users: bring the focused service to the centre. */
	const bring = ( i ) => () => {
		const el = root.current;
		if ( ! motion || el.querySelectorAll( '.show__item' )[ i ].classList.contains( 'is-active' ) ) { return; }
		const room = el.offsetHeight - el.firstElementChild.offsetHeight;
		smooth.to( el.getBoundingClientRect().top + window.pageYOffset + room * i / ( services.length - 1 ), true );
	};
	return (
		<div ref={ root } className={ cx( 'show', ! motion && 'show--static' ) } style={ { '--n': services.length } }>
			<div className="show__stage">
				{ services.map( ( s, i ) => (
					<article key={ s.slug } className={ cx( 'show__item', 0 === i && 'is-active' ) } style={ { '--d': i, '--away': Math.min( i, 1 ) } }>
						<h3 className="show__title">{ s.title }</h3>
						<div className="show__card">
							<a className="show__media" href={ s.url } tabIndex={ -1 } aria-hidden="true"><Img image={ s.image.large } alt="" sizes="(max-width: 900px) 80vw, 560px" /></a>
							<a className="show__go" href={ s.url } aria-label={ 'View ' + s.title } onFocus={ bring( i ) }><Arrow /></a>
						</div>
						<p className="show__text"><span className="show__count">{ pad( i + 1 ) } / { pad( services.length ) }</span>{ s.short || s.intro }</p>
					</article>
				) ) }
			</div>
		</div>
	);
}

function Clients() {
	const group = ( hidden ) => (
		<ul className="marquee__group" aria-hidden={ hidden || undefined }>
			{ data.clients.map( ( c ) => <li key={ c.name } title={ hidden ? undefined : c.name }><Img image={ c.image } alt={ hidden ? '' : c.name } /></li> ) }
		</ul>
	);
	return (
		<section className="section section--tint" style={ { paddingBlock: '3.5rem' } }>
			<div className="container">
				<p className="logo-strip__caption">Trusted by schools, hospitals and businesses</p>
				<div className="marquee" aria-label="Clients"><div className="marquee__track">{ group( false ) }{ group( true ) }</div></div>
			</div>
		</section>
	);
}

/* "Why choose us": the section pins and one scroll moves one number. */
function WhyRow( { r, i, current } ) {
	return (
		<Reveal className={ cx( 'why__row', current && 'is-current' ) }>
			<span className="why__num">/0{ i + 1 }</span>
			<div><h3>{ r[ 1 ] }</h3><p>{ r[ 2 ] }</p></div>
		</Reveal>
	);
}
function Why() {
	const rows = data.reasons.slice( 0, 4 );
	const on = motion && rows.length > 1;
	const section = useRef( null );
	const [ active, setActive ] = useState( 0 );

	useEffect( () => {
		if ( ! on ) { return undefined; }
		const why = section.current;
		let lockedAt = 0, lastAt = 0, lastDelta = 0, swiped = false, touchY = null;
		const stepSize = () => ( why.offsetHeight - why.firstElementChild.offsetHeight ) / ( rows.length - 1 );
		const startY = () => why.getBoundingClientRect().top + window.pageYOffset;
		const current = () => clamp( Math.round( ( window.pageYOffset - startY() ) / stepSize() ), 0, rows.length - 1 );
		const render = () => setActive( current() );
		const goTo = ( y, glide ) => {
			lockedAt = Date.now();
			swiped = true;
			if ( smooth.on ) { smooth.to( Math.ceil( y ), ! glide ); } else { window.scrollTo( { top: Math.ceil( y ), behavior: glide ? 'smooth' : 'instant' } ); }
			render();
		};
		/* Returns true when the gesture was used by the reel. dir: 1 down, -1 up. */
		const step = ( dir, delta, fresh ) => {
			if ( document.body.classList.contains( 'nav-open' ) ) { return false; }
			if ( Date.now() - lockedAt < 420 ) { return true; }
			const y = smooth.target();
			const start = startY();
			const end = start + stepSize() * ( rows.length - 1 );
			if ( y < start - 2 || y > end + 2 ) {
				if ( smooth.on ) { return false; }
				if ( dir > 0 && y < start - 2 && y + delta >= start ) { goTo( start, true ); return true; }
				if ( dir < 0 && y > end + 2 && y - delta <= end ) { goTo( end, true ); return true; }
				return false;
			}
			if ( ! fresh ) { return true; }
			const next = current() + dir;
			if ( next < 0 || next > rows.length - 1 ) { return false; }
			goTo( start + next * stepSize(), false );
			return true;
		};
		reel.current = {
			wheel( delta ) {
				const now = Date.now();
				const size = Math.abs( delta );
				const fresh = now - lastAt > 180 || ( size > 30 && size > lastDelta * 2 );
				lastAt = now;
				lastDelta = size;
				return step( delta > 0 ? 1 : -1, size, fresh );
			},
			/* Stop the smooth scroller exactly at the reel's edge so each number gets its own scroll. */
			limit( from, to ) {
				const start = startY();
				const end = start + stepSize() * ( rows.length - 1 );
				if ( to > from && from < start - 1 && to > start ) { lockedAt = Date.now(); return start; }
				if ( to < from && from > end + 1 && to < end ) { lockedAt = Date.now(); return end; }
				return to;
			},
		};
		const touchStart = ( e ) => { touchY = e.touches[ 0 ].clientY; swiped = false; };
		const touchMove = ( e ) => {
			if ( null === touchY || e.touches.length > 1 ) { return; }
			const move = touchY - e.touches[ 0 ].clientY;
			if ( move && step( move > 0 ? 1 : -1, Math.abs( move ), ! swiped ) ) { e.preventDefault(); }
		};
		window.addEventListener( 'touchstart', touchStart, { passive: true } );
		window.addEventListener( 'touchmove', touchMove, { passive: false } );
		window.addEventListener( 'scroll', render, { passive: true } );
		window.addEventListener( 'resize', render );
		render();
		return () => {
			reel.current = null;
			window.removeEventListener( 'touchstart', touchStart );
			window.removeEventListener( 'touchmove', touchMove );
			window.removeEventListener( 'scroll', render );
			window.removeEventListener( 'resize', render );
		};
	}, [] );

	const items = rows.map( ( r, i ) => <WhyRow key={ r[ 1 ] } r={ r } i={ i } current={ on && i === active } /> );
	return (
		<section ref={ section } className={ cx( 'section section--dark', on && 'is-reel' ) } id="why" style={ on ? { '--steps': rows.length } : undefined }>
			<div className="container why">
				<div className="why__head">
					<Fade as="h2" className="section-title">Why choose us</Fade>
					<p className="lead">Let Jindal Agencies be the IT team that eliminates all your technology problems.</p>
					<LinkArrow href={ urls.why }>Learn More</LinkArrow>
				</div>
				<div className="why__list">
					{ on ? <div className="why__track" style={ { transform: `translateY(${ -100 * active }%)` } }>{ items }</div> : items }
				</div>
			</div>
		</section>
	);
}

function Sectors() {
	const sectors = data.sectors;
	const [ key, setKey ] = useState( sectors[ 0 ].key );
	const list = useRef( null );
	const onKey = ( e, i ) => {
		const d = 'ArrowRight' === e.key ? 1 : 'ArrowLeft' === e.key ? -1 : 0;
		if ( ! d ) { return; }
		const n = ( i + d + sectors.length ) % sectors.length;
		list.current.children[ n ].focus();
		setKey( sectors[ n ].key );
	};
	return (
		<section className="section" id="sectors">
			<div className="container sectors">
				<div>
					{ sectors.map( ( s ) => (
						<div key={ s.key } className="tab-panel" id={ 'panel-' + s.key } role="tabpanel" aria-labelledby={ 'tab-' + s.key } hidden={ s.key !== key }>
							<Fade as="h2" className="section-title">{ s.title }</Fade>
							<p className="lead">{ s.text }</p>
						</div>
					) ) }
					<div ref={ list } className="tabs" role="tablist" aria-label="Who we serve">
						{ sectors.map( ( s, i ) => (
							<button key={ s.key } type="button" role="tab" id={ 'tab-' + s.key } aria-controls={ 'panel-' + s.key } aria-selected={ s.key === key } onClick={ () => setKey( s.key ) } onKeyDown={ ( e ) => onKey( e, i ) }>{ s.label }</button>
						) ) }
					</div>
					{ sectors.map( ( s ) => (
						<ul key={ s.key } className="check-list tab-panel" hidden={ s.key !== key }>
							{ s.items.map( ( it ) => <li key={ it }><Icon name="check" /> { it }</li> ) }
						</ul>
					) ) }
				</div>
				<Reveal className="sectors__media" wipe>
					{ sectors.map( ( s ) => <div key={ s.key } className="tab-panel" hidden={ s.key !== key }><Img image={ s.image } sizes="(min-width: 1000px) 620px, 100vw" /></div> ) }
				</Reveal>
			</div>
		</section>
	);
}

function Testimonials() {
	const quotes = data.testimonials;
	const [ index, setIndex ] = useState( 0 );
	const [ paused, setPaused ] = useState( false );
	const go = ( n ) => setIndex( ( n + quotes.length ) % quotes.length );
	useEffect( () => {
		if ( paused || ! motion || quotes.length < 2 ) { return undefined; }
		const timer = setTimeout( () => go( index + 1 ), 7000 );
		return () => clearTimeout( timer );
	}, [ index, paused ] );
	return (
		<section className="section section--tint section--quotes">
			<div className="container">
				<div className="section-head"><div><Fade as="h2" className="section-title">What Our Clients Say</Fade></div></div>
				<div className="quote-slider" onMouseEnter={ () => setPaused( true ) } onMouseLeave={ () => setPaused( false ) } onFocus={ () => setPaused( true ) } onBlur={ () => setPaused( false ) }>
					<div className="quote-slider__art" aria-hidden="true" />
					<div>
						{ quotes.map( ( q, i ) => (
							<figure key={ q[ 1 ] } className={ cx( 'slide', i === index && 'is-active' ) }>
								<Fade as="blockquote">“{ q[ 0 ] }”</Fade>
								<figcaption><strong>{ q[ 1 ] }</strong><span>{ q[ 2 ] }</span></figcaption>
							</figure>
						) ) }
						<div className="slider-nav">
							<div className="slider-dots">
								{ quotes.map( ( q, i ) => <button key={ q[ 1 ] } type="button" aria-label={ 'Show testimonial from ' + q[ 1 ] } aria-current={ i === index ? 'true' : undefined } onClick={ () => go( i ) } /> ) }
							</div>
							<div className="slider-arrows">
								<button type="button" aria-label="Previous testimonial" onClick={ () => go( index - 1 ) }><Icon name="chevron-left" /></button>
								<button type="button" aria-label="Next testimonial" onClick={ () => go( index + 1 ) }><Icon name="chevron-right" /></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	);
}

export default function Home() {
	return (
		<Fragment>
			<Hero />
			<section className="section" id="about">
				<div className="container">
					<div className="intro">
						<LinkArrow className="intro__link" href={ urls.about }>Read Our Story</LinkArrow>
						<Statement text="Welcome to Jindal Agencies, a name synonymous with trust, quality and reliability in the IT, security and electronic infrastructure sector." />
					</div>
					<Stats />
				</div>
			</section>
			<section className="kinetic" aria-hidden="true">
				<KineticRow dir={ -1 } words={ [ 'Supply', 'Installation', 'AMC', 'Repairs', 'Support' ] } />
				<KineticRow dir={ 1 } words={ services.map( ( s ) => s.tag ) } outline />
			</section>
			<section className="section section--dark show-section" id="services">
				<div className="container">
					<div className="section-head">
						<Fade as="h2" className="section-title">Our Services<sup>({ pad( services.length ) })</sup></Fade>
						<p className="section-head__aside">Desktops, laptops and complete IT solutions across India — from a single device to an entire campus.</p>
					</div>
				</div>
				<ServiceShowcase />
				<div className="container">
					<p className="work-more"><LinkArrow href={ urls.services }>See All Services</LinkArrow></p>
				</div>
			</section>
			<Clients />
			<Why />
			<Sectors />
			<Testimonials />
			<section className="section" id="assessment">
				<div className="container split">
					<div>
						<Fade as="h2" className="section-title">Request a call back</Fade>
						<p className="lead">Call us on { contact.phone } or send your requirement, and our team will get back to you.</p>
					</div>
					<div className="form-card">
						<h3 className="form-card__title">Send us your requirement</h3>
						<EnquiryForm />
					</div>
				</div>
			</section>
			<Cta />
		</Fragment>
	);
}
