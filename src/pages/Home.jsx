import { data, contact, services, urls, quoteHref, pad } from '../data';
import { motion, fine, clamp, smooth, reel, useScroll, useReveal } from '../motion';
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

/* Service index with a preview image that follows the cursor. */
function ServiceRow( { s, n, onEnter } ) {
	return (
		<Reveal as="a" className="svc" href={ s.url } data-cursor="View" onMouseEnter={ onEnter }>
			<span className="svc__num">{ pad( n ) }</span>
			<span className="svc__thumb"><Img image={ s.image.thumb } alt="" sizes="96px" /></span>
			<span className="svc__title">{ s.title }</span>
			<span className="svc__tag">{ s.tag }</span>
			<span className="svc__arrow"><Arrow /></span>
		</Reveal>
	);
}
function ServiceIndex() {
	const preview = useRef( null );
	const state = useRef( { px: 0, py: 0, tx: 0, ty: 0, on: false, raf: 0 } );
	const follow = fine && motion;
	const frame = () => {
		const s = state.current;
		const el = preview.current;
		if ( ! el ) { return; }
		const dx = s.tx - s.px;
		s.px += dx * 0.14;
		s.py += ( s.ty - s.py ) * 0.14;
		el.style.transform = 'translate3d(' + s.px.toFixed( 1 ) + 'px,' + s.py.toFixed( 1 ) + 'px,0) rotate(' + clamp( dx * 0.04, -7, 7 ).toFixed( 2 ) + 'deg)';
		s.raf = s.on || Math.abs( dx ) > 0.5 ? requestAnimationFrame( frame ) : 0;
	};
	const move = ( e ) => {
		if ( ! follow ) { return; }
		const s = state.current;
		const el = preview.current;
		s.tx = e.clientX - el.offsetWidth / 2;
		s.ty = e.clientY - el.offsetHeight / 2;
		if ( ! s.on ) { s.px = s.tx; s.py = s.ty; }
		s.on = true;
		el.classList.add( 'is-on' );
		if ( ! s.raf ) { s.raf = requestAnimationFrame( frame ); }
	};
	const leave = () => { state.current.on = false; preview.current.classList.remove( 'is-on' ); };
	const show = ( i ) => () => {
		if ( follow ) { preview.current.firstElementChild.style.transform = 'translate3d(0,' + -i * preview.current.offsetHeight + 'px,0)'; }
	};
	return (
		<div className="svc-wrap">
			<div className="svc-list" onMouseMove={ move } onMouseLeave={ leave }>
				{ services.map( ( s, i ) => <ServiceRow key={ s.slug } s={ s } n={ i + 1 } onEnter={ show( i ) } /> ) }
			</div>
			<div ref={ preview } className="svc-preview" aria-hidden="true">
				<div className="svc-preview__strip">
					{ services.map( ( s ) => <Img key={ s.slug } image={ s.image.large } alt="" sizes="340px" /> ) }
				</div>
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
		<section className="section section--tint">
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
			<section className="section" id="services">
				<div className="container">
					<div className="section-head">
						<Fade as="h2" className="section-title">Our Services<sup>({ pad( services.length ) })</sup></Fade>
						<p className="section-head__aside">Desktops, laptops and complete IT solutions across India — from a single device to an entire campus.</p>
					</div>
					<ServiceIndex />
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
