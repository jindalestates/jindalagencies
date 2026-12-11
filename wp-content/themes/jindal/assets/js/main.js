( function () {
	'use strict';

	var doc = document.documentElement;
	var body = document.body;
	body.classList.remove( 'no-js' );
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var motion = ! reduce;
	var fine = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var each = function ( sel, fn, root ) { Array.prototype.forEach.call( ( root || document ).querySelectorAll( sel ), fn ); };
	var clamp = function ( v, a, b ) { return Math.max( a, Math.min( b, v ) ); };

	/* ==========================================================
	   Text splitting (words rise out of a mask, characters for wordmarks)
	   ========================================================== */
	function splitWords( el ) {
		var i = 0;
		( function walk( node ) {
			Array.prototype.slice.call( node.childNodes ).forEach( function ( child ) {
				if ( 3 === child.nodeType ) {
					var frag = document.createDocumentFragment();
					child.textContent.split( /(\s+)/ ).forEach( function ( part ) {
						if ( ! part ) { return; }
						if ( /^\s+$/.test( part ) ) { frag.appendChild( document.createTextNode( part ) ); return; }
						var outer = document.createElement( 'span' );
						var inner = document.createElement( 'span' );
						outer.className = 'word';
						inner.className = 'word__in';
						inner.style.setProperty( '--i', i++ );
						inner.textContent = part;
						outer.appendChild( inner );
						frag.appendChild( outer );
					} );
					node.replaceChild( frag, child );
				} else if ( 1 === child.nodeType && ! /^(BR|SVG|IMG)$/i.test( child.tagName ) && ! child.classList.contains( 'word' ) ) {
					walk( child );
				}
			} );
		} )( el );
		el.classList.add( 'ts' );
	}
	function splitChars( el ) {
		var text = el.textContent;
		el.textContent = '';
		text.split( '' ).forEach( function ( ch, i ) {
			var outer = document.createElement( 'span' );
			var inner = document.createElement( 'span' );
			outer.className = 'char';
			inner.className = 'char__in';
			inner.style.setProperty( '--i', i );
			inner.textContent = ch === ' ' ? ' ' : ch;
			outer.appendChild( inner );
			el.appendChild( outer );
		} );
		el.classList.add( 'ts' );
	}
	if ( motion ) {
		each( '.hero__title', function ( el ) { splitWords( el ); el.classList.add( 'ts--ready' ); } );
		each( '.hero__wordmark', function ( el ) { splitChars( el ); el.classList.add( 'ts--ready' ); } );
		each( '.site-footer__wordmark', splitChars );
		each( '.page-hero__title', function ( el ) { splitWords( el ); el.classList.add( 'ts--ready' ); } );
		each( '.section-title, .cta__title, .faq__title, .story__top p, .values__head p, .pledge blockquote, .slide blockquote', function ( el ) { el.classList.add( 'quote-fade' ); } );
	}

	/* ==========================================================
	   Header, menu, tabs, slider, counters
	   ========================================================== */
	var header = document.querySelector( '[data-header]' );

	var toggle = document.querySelector( '[data-nav-toggle]' );
	function setOpen( open ) {
		body.classList.toggle( 'nav-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}
	if ( toggle ) {
		toggle.addEventListener( 'click', function () { setOpen( ! body.classList.contains( 'nav-open' ) ); } );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && body.classList.contains( 'nav-open' ) ) { setOpen( false ); toggle.focus(); }
		} );
		window.addEventListener( 'resize', function () {
			if ( window.innerWidth > 1020 && body.classList.contains( 'nav-open' ) ) { setOpen( false ); }
		} );
	}
	each( '[data-submenu-toggle]', function ( btn ) {
		btn.addEventListener( 'click', function () {
			var open = btn.getAttribute( 'aria-expanded' ) !== 'true';
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( btn.nextElementSibling ) { btn.nextElementSibling.classList.toggle( 'is-open', open ); }
		} );
	} );

	each( '[data-tabs]', function ( wrap ) {
		var tabs = wrap.querySelectorAll( '[data-tab]' );
		function select( key ) {
			Array.prototype.forEach.call( tabs, function ( t ) { t.setAttribute( 'aria-selected', t.dataset.tab === key ? 'true' : 'false' ); } );
			each( '[data-panel]', function ( p ) { p.hidden = p.dataset.panel !== key; }, wrap );
		}
		Array.prototype.forEach.call( tabs, function ( t, i ) {
			t.addEventListener( 'click', function () { select( t.dataset.tab ); } );
			t.addEventListener( 'keydown', function ( e ) {
				var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
				if ( d ) { var n = tabs[ ( i + d + tabs.length ) % tabs.length ]; n.focus(); select( n.dataset.tab ); }
			} );
		} );
	} );

	each( '[data-slider]', function ( slider ) {
		var slides = slider.querySelectorAll( '[data-slide]' );
		var dots = slider.querySelectorAll( '[data-goto]' );
		var idx = 0;
		var timer = null;
		function go( n ) {
			idx = ( n + slides.length ) % slides.length;
			Array.prototype.forEach.call( slides, function ( s, i ) { s.classList.toggle( 'is-active', i === idx ); } );
			Array.prototype.forEach.call( dots, function ( d, i ) { if ( i === idx ) { d.setAttribute( 'aria-current', 'true' ); } else { d.removeAttribute( 'aria-current' ); } } );
		}
		function stop() { clearInterval( timer ); timer = null; }
		function start() {
			stop();
			if ( reduce || slides.length < 2 ) { return; }
			timer = setInterval( function () { go( idx + 1 ); }, 7000 );
		}
		Array.prototype.forEach.call( dots, function ( d ) { d.addEventListener( 'click', function () { go( parseInt( d.dataset.goto, 10 ) ); start(); } ); } );
		var prev = slider.querySelector( '[data-prev]' );
		var next = slider.querySelector( '[data-next]' );
		if ( prev ) { prev.addEventListener( 'click', function () { go( idx - 1 ); } ); }
		if ( next ) { next.addEventListener( 'click', function () { go( idx + 1 ); } ); }
		slider.addEventListener( 'mouseenter', stop );
		slider.addEventListener( 'mouseleave', start );
		slider.addEventListener( 'focusin', stop );
		slider.addEventListener( 'focusout', start );
		start();
	} );

	function runCount( el ) {
		var target = parseInt( el.getAttribute( 'data-count' ), 10 ) || 0;
		var suffix = el.getAttribute( 'data-suffix' ) || '';
		var t0 = null;
		function paint( n ) { el.innerHTML = n.toLocaleString( 'en-US' ) + ( suffix ? '<em>' + suffix + '</em>' : '' ); }
		function step( ts ) {
			if ( null === t0 ) { t0 = ts; }
			var p = Math.min( ( ts - t0 ) / 1800, 1 );
			paint( Math.round( target * ( 1 - Math.pow( 1 - p, 4 ) ) ) );
			if ( p < 1 ) { requestAnimationFrame( step ); }
		}
		paint( 0 );
		requestAnimationFrame( step );
	}

	/* ==========================================================
	   Smooth scrolling (desktop wheel only; touch and keyboard stay native)
	   ========================================================== */
	var smooth = { on: false, target: function () { return window.pageYOffset; }, to: function ( y ) { window.scrollTo( 0, y ); } };
	if ( motion && fine ) {
		( function () {
			var cur = window.pageYOffset;
			var tgt = cur;
			var set = cur;
			var raf = 0;
			var maxY = function () { return Math.max( 0, doc.scrollHeight - window.innerHeight ); };
			function frame() {
				raf = 0;
				cur += ( tgt - cur ) * 0.2;
				if ( Math.abs( tgt - cur ) < 0.5 ) { cur = tgt; }
				set = cur;
				window.scrollTo( 0, cur );
				if ( cur !== tgt ) { raf = requestAnimationFrame( frame ); }
			}
			window.addEventListener( 'scroll', function () {
				var y = window.pageYOffset;
				if ( Math.abs( y - set ) > 2 ) {
					cur = tgt = set = y;
					if ( raf ) { cancelAnimationFrame( raf ); raf = 0; }
				}
			}, { passive: true } );
			smooth.on = true;
			smooth.target = function () { return tgt; };
			smooth.to = function ( y, immediate ) {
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
		} )();
	}

	/* ==========================================================
	   "Why choose us" reel: the section pins and one scroll moves one number
	   ========================================================== */
	var reel = null;
	var why = document.getElementById( 'why' );
	var rows = why ? why.querySelectorAll( '.why__row' ) : [];
	if ( rows.length > 1 && motion ) {
		var list = why.querySelector( '.why__list' );
		var track = document.createElement( 'div' );
		track.className = 'why__track';
		Array.prototype.forEach.call( rows, function ( row ) { track.appendChild( row ); } );
		list.appendChild( track );
		why.style.setProperty( '--steps', rows.length );
		why.classList.add( 'is-reel' );

		var lockedAt = 0;
		var lastAt = 0;
		var lastDelta = 0;
		var swiped = false;
		var touchY = null;
		var stepSize = function () { return ( why.offsetHeight - why.firstElementChild.offsetHeight ) / ( rows.length - 1 ); };
		var startY = function () { return why.getBoundingClientRect().top + window.pageYOffset; };
		var current = function () {
			return clamp( Math.round( ( window.pageYOffset - startY() ) / stepSize() ), 0, rows.length - 1 );
		};
		var render = function () {
			var i = current();
			track.style.transform = 'translateY(' + ( -100 * i ) + '%)';
			Array.prototype.forEach.call( rows, function ( row, n ) { row.classList.toggle( 'is-current', n === i ); } );
		};
		var goTo = function ( y, glide ) {
			lockedAt = Date.now();
			swiped = true;
			if ( smooth.on ) { smooth.to( Math.ceil( y ), ! glide ); } else { window.scrollTo( { top: Math.ceil( y ), behavior: glide ? 'smooth' : 'instant' } ); }
			render();
		};
		/* Returns true when the gesture was used by the reel. dir: 1 down, -1 up. */
		var step = function ( dir, delta, fresh ) {
			if ( body.classList.contains( 'nav-open' ) ) { return false; }
			if ( Date.now() - lockedAt < 420 ) { return true; }
			var y = smooth.target();
			var start = startY();
			var end = start + stepSize() * ( rows.length - 1 );
			if ( y < start - 2 || y > end + 2 ) {
				if ( smooth.on ) { return false; } /* the smooth scroller stops at the edge itself */
				if ( dir > 0 && y < start - 2 && y + delta >= start ) { goTo( start, true ); return true; }
				if ( dir < 0 && y > end + 2 && y - delta <= end ) { goTo( end, true ); return true; }
				return false;
			}
			if ( ! fresh ) { return true; }
			var next = current() + dir;
			if ( next < 0 || next > rows.length - 1 ) { return false; }
			goTo( start + next * stepSize(), false );
			return true;
		};
		reel = {
			wheel: function ( delta ) {
				var now = Date.now();
				var size = Math.abs( delta );
				var fresh = now - lastAt > 180 || ( size > 30 && size > lastDelta * 2 );
				lastAt = now;
				lastDelta = size;
				return step( delta > 0 ? 1 : -1, size, fresh );
			},
			/* Stop the smooth scroller exactly at the reel's edge so each number gets its own scroll. */
			limit: function ( from, to ) {
				var start = startY();
				var end = start + stepSize() * ( rows.length - 1 );
				if ( to > from && from < start - 1 && to > start ) { lockedAt = Date.now(); return start; }
				if ( to < from && from > end + 1 && to < end ) { lockedAt = Date.now(); return end; }
				return to;
			}
		};
		window.addEventListener( 'touchstart', function ( e ) { touchY = e.touches[0].clientY; swiped = false; }, { passive: true } );
		window.addEventListener( 'touchmove', function ( e ) {
			if ( null === touchY || e.touches.length > 1 ) { return; }
			var move = touchY - e.touches[0].clientY;
			if ( ! move ) { return; }
			if ( step( move > 0 ? 1 : -1, Math.abs( move ), ! swiped ) ) { e.preventDefault(); }
		}, { passive: false } );
		window.addEventListener( 'scroll', render, { passive: true } );
		window.addEventListener( 'resize', render );
		render();
	}

	/* One wheel handler: reel first, then the smooth scroller. Nested scroll areas keep their own scrolling. */
	function scrollsInside( el, dy ) {
		while ( el && el !== body && el !== doc && 1 === el.nodeType ) {
			var oy = window.getComputedStyle( el ).overflowY;
			if ( ( 'auto' === oy || 'scroll' === oy ) && el.scrollHeight > el.clientHeight + 1 ) {
				if ( dy > 0 ? el.scrollTop + el.clientHeight < el.scrollHeight - 1 : el.scrollTop > 0 ) { return true; }
			}
			el = el.parentNode;
		}
		return false;
	}
	if ( reel || smooth.on ) {
		window.addEventListener( 'wheel', function ( e ) {
			if ( e.ctrlKey || e.defaultPrevented || body.classList.contains( 'nav-open' ) ) { return; }
			var delta = e.deltaY * ( 1 === e.deltaMode ? 40 : 2 === e.deltaMode ? window.innerHeight : 1 );
			if ( ! delta || scrollsInside( e.target, delta ) ) { return; }
			if ( reel && reel.wheel( delta ) ) { e.preventDefault(); return; }
			if ( ! smooth.on ) { return; }
			e.preventDefault();
			var from = smooth.target();
			var to = from + delta;
			if ( reel ) { to = reel.limit( from, to ); }
			smooth.to( to );
		}, { passive: false } );
	}

	/* Same-page anchors glide with the smooth scroller. */
	function anchorTop( target ) {
		var pad = parseFloat( window.getComputedStyle( doc ).scrollPaddingTop ) || 0;
		return target.getBoundingClientRect().top + window.pageYOffset - pad;
	}

	/* ==========================================================
	   Scroll-linked effects: header, hero, parallax, statement
	   ========================================================== */
	var hero = document.querySelector( '.hero' );
	var statement = document.querySelector( '[data-statement]' );
	var statementWords = [];
	if ( statement ) {
		statement.innerHTML = statement.textContent.trim().split( /\s+/ ).map( function ( w ) {
			return '<span class="w">' + w.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ) + '</span>';
		} ).join( ' ' );
		statementWords = statement.querySelectorAll( '.w' );
	}
	if ( motion ) {
		each( '.service-row__media img, .story__media img, .split__media img, .cta__bg img, .wall__photo img, .service-feature img', function ( img ) {
			img.setAttribute( 'data-parallax', img.closest( '.cta__bg' ) ? '0.12' : '0.07' );
			img.parentNode.style.overflow = 'hidden';
		} );
	}
	var parallax = Array.prototype.slice.call( document.querySelectorAll( '[data-parallax]' ) );
	var lastY = window.pageYOffset;
	var ticking = false;

	function update() {
		ticking = false;
		var y = window.pageYOffset;
		var vh = window.innerHeight;
		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 4 );
			var keep = body.classList.contains( 'nav-open' ) || header.contains( document.activeElement ) || y < 160;
			if ( keep || y < lastY - 3 ) { header.classList.remove( 'is-hidden' ); } else if ( y > lastY + 3 ) { header.classList.add( 'is-hidden' ); }
		}
		lastY = y;
		if ( hero && motion ) {
			hero.style.setProperty( '--hero-p', clamp( y / hero.offsetHeight, 0, 1 ).toFixed( 4 ) );
		}
		if ( motion ) {
			parallax.forEach( function ( img ) {
				var box = img.parentNode.getBoundingClientRect();
				if ( box.bottom < -100 || box.top > vh + 100 ) { return; }
				var c = ( box.top + box.height / 2 - vh / 2 ) / ( vh / 2 + box.height / 2 );
				img.style.translate = '0 ' + ( c * parseFloat( img.dataset.parallax ) * box.height ).toFixed( 1 ) + 'px';
			} );
		}
		if ( statementWords.length ) {
			var r = statement.getBoundingClientRect();
			var p = reduce ? 1 : clamp( ( vh * 0.9 - r.top ) / ( r.height + vh * 0.4 ), 0, 1 );
			var lit = p * ( statementWords.length + 4 );
			Array.prototype.forEach.call( statementWords, function ( w, i ) {
				w.style.opacity = clamp( 0.16 + ( lit - i ) / 4, 0.16, 1 ).toFixed( 3 );
			} );
		}
	}
	function requestUpdate() {
		if ( ! ticking ) { ticking = true; requestAnimationFrame( update ); }
	}
	window.addEventListener( 'scroll', requestUpdate, { passive: true } );
	window.addEventListener( 'resize', requestUpdate );
	update();

	/* ==========================================================
	   Reveal on scroll: fades, split text, image wipes, counters
	   ========================================================== */
	if ( motion ) {
		each( '.work__media, .service-row__media, .story__media, .sectors__media, .wall__photo, .split__media, .service-feature', function ( el ) {
			el.classList.add( 'img-reveal' );
		} );
	}
	var revealables = document.querySelectorAll( '.reveal, .ts:not(.ts--ready), .img-reveal, .stats-band, .quote-fade' );
	var observeReveals = function () {};
	if ( 'IntersectionObserver' in window && motion ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				if ( ! e.isIntersecting ) { return; }
				e.target.classList.add( 'is-in' );
				each( '[data-count]', runCount, e.target );
				io.unobserve( e.target );
			} );
		}, { rootMargin: '0px 0px -10% 0px' } );
		observeReveals = function () {
			observeReveals = function () {};
			Array.prototype.forEach.call( revealables, function ( el ) { io.observe( el ); } );
		};
	} else {
		Array.prototype.forEach.call( revealables, function ( el ) { el.classList.add( 'is-in' ); } );
	}

	/* ==========================================================
	   Kinetic type band: drifts on its own and speeds up with the scroll
	   ========================================================== */
	each( '[data-kinetic]', function ( row ) {
		if ( ! motion ) { return; }
		var track = row.firstElementChild;
		var dir = parseFloat( row.getAttribute( 'data-kinetic' ) ) || -1;
		var x = dir > 0 ? -track.scrollWidth / 2 : 0;
		var prevY = window.pageYOffset;
		var vel = 0;
		var live = false;
		var t = 0;
		function frame( ts ) {
			if ( ! live ) { return; }
			var dt = t ? Math.min( ts - t, 50 ) : 16;
			t = ts;
			var y = window.pageYOffset;
			vel += ( ( y - prevY ) - vel ) * 0.1;
			prevY = y;
			var half = track.scrollWidth / 2;
			x += dir * ( 0.045 * dt + Math.abs( vel ) * 0.6 );
			if ( x <= -half ) { x += half; }
			if ( x > 0 ) { x -= half; }
			track.style.transform = 'translate3d(' + x.toFixed( 2 ) + 'px,0,0)';
			requestAnimationFrame( frame );
		}
		new IntersectionObserver( function ( entries ) {
			live = entries[0].isIntersecting;
			if ( live ) { t = 0; prevY = window.pageYOffset; requestAnimationFrame( frame ); }
		} ).observe( row );
	} );

	/* ==========================================================
	   Services list: a preview image follows the cursor
	   ========================================================== */
	each( '[data-svc-list]', function ( listEl ) {
		var preview = listEl.parentNode.querySelector( '.svc-preview' );
		if ( ! preview || ! fine || ! motion ) { return; }
		var strip = preview.firstElementChild;
		var items = listEl.querySelectorAll( '.svc' );
		var px = 0, py = 0, tx = 0, ty = 0, on = false, raf = 0;
		function frame() {
			var dx = tx - px;
			px += dx * 0.14;
			py += ( ty - py ) * 0.14;
			preview.style.transform = 'translate3d(' + px.toFixed( 1 ) + 'px,' + py.toFixed( 1 ) + 'px,0) rotate(' + clamp( dx * 0.04, -7, 7 ).toFixed( 2 ) + 'deg)';
			raf = ( on || Math.abs( dx ) > 0.5 ) ? requestAnimationFrame( frame ) : 0;
		}
		listEl.addEventListener( 'mousemove', function ( e ) {
			tx = e.clientX - preview.offsetWidth / 2;
			ty = e.clientY - preview.offsetHeight / 2;
			if ( ! on ) { px = tx; py = ty; }
			on = true;
			preview.classList.add( 'is-on' );
			if ( ! raf ) { raf = requestAnimationFrame( frame ); }
		} );
		listEl.addEventListener( 'mouseleave', function () { on = false; preview.classList.remove( 'is-on' ); } );
		Array.prototype.forEach.call( items, function ( item, i ) {
			item.addEventListener( 'mouseenter', function () { strip.style.transform = 'translate3d(0,' + ( -i * preview.offsetHeight ) + 'px,0)'; } );
		} );
	} );

	/* ==========================================================
	   Cursor, magnetic buttons and rolling button labels (mouse only)
	   ========================================================== */
	each( '.btn, .site-nav__item > a', function ( el ) {
		Array.prototype.slice.call( el.childNodes ).forEach( function ( node ) {
			if ( 3 !== node.nodeType || ! node.textContent.trim() ) { return; }
			var text = node.textContent.trim();
			var roll = document.createElement( 'span' );
			roll.className = 'roll';
			roll.setAttribute( 'data-text', text );
			roll.innerHTML = '<span></span>';
			roll.firstChild.textContent = text;
			var lead = /^\s/.test( node.textContent ) ? ' ' : '';
			var tail = /\s$/.test( node.textContent ) ? ' ' : '';
			var frag = document.createDocumentFragment();
			if ( lead ) { frag.appendChild( document.createTextNode( lead ) ); }
			frag.appendChild( roll );
			if ( tail ) { frag.appendChild( document.createTextNode( tail ) ); }
			el.replaceChild( frag, node );
		} );
	} );

	if ( fine && motion ) {
		var cursor = document.createElement( 'div' );
		cursor.className = 'cursor';
		cursor.setAttribute( 'aria-hidden', 'true' );
		cursor.innerHTML = '<span class="cursor__label"></span>';
		body.appendChild( cursor );
		doc.classList.add( 'has-cursor' );
		var label = cursor.firstChild;
		var mx = -100, my = -100, cx = -100, cy = -100, craf = 0;
		var cframe = function () {
			cx += ( mx - cx ) * 0.6;
			cy += ( my - cy ) * 0.6;
			cursor.style.transform = 'translate3d(' + cx.toFixed( 1 ) + 'px,' + cy.toFixed( 1 ) + 'px,0)';
			craf = ( Math.abs( mx - cx ) > 0.1 || Math.abs( my - cy ) > 0.1 ) ? requestAnimationFrame( cframe ) : 0;
		};
		document.addEventListener( 'mousemove', function ( e ) {
			mx = e.clientX;
			my = e.clientY;
			cursor.classList.add( 'is-visible' );
			if ( ! craf ) { craf = requestAnimationFrame( cframe ); }
		}, { passive: true } );
		document.addEventListener( 'mouseleave', function () { cursor.classList.remove( 'is-visible' ); } );
		document.addEventListener( 'mouseover', function ( e ) {
			var t = e.target;
			var view = t.closest( '[data-cursor]' );
			var hide = t.closest( 'input, textarea, select, iframe, .chaty-widget, [class*="chaty"]' );
			var link = t.closest( 'a, button, summary, label, [role="tab"]' );
			cursor.classList.toggle( 'is-view', !! view );
			cursor.classList.toggle( 'is-link', ! view && !! link );
			cursor.classList.toggle( 'is-hidden', !! hide );
			label.textContent = view ? view.getAttribute( 'data-cursor' ) : '';
		} );
		document.addEventListener( 'mousedown', function () { cursor.classList.add( 'is-down' ); } );
		document.addEventListener( 'mouseup', function () { cursor.classList.remove( 'is-down' ); } );

	}
	each( '.svc, .service-row__media, .post-card__media', function ( el ) { el.setAttribute( 'data-cursor', 'View' ); } );

	/* ==========================================================
	   Page curtain: intro on the first visit, wipe between pages
	   ========================================================== */
	var curtain = document.querySelector( '.curtain' );
	function ready() { doc.classList.add( 'is-ready' ); requestUpdate(); observeReveals(); }
	function lift( delay ) {
		setTimeout( function () {
			curtain.classList.add( 'is-lifting' );
			doc.classList.remove( 'is-entering', 'is-preloading' );
			setTimeout( ready, 180 );
			setTimeout( function () { curtain.classList.remove( 'is-lifting' ); }, 1100 );
		}, delay || 0 );
	}
	if ( curtain && motion ) {
		try { sessionStorage.removeItem( 'jindal-nav' ); } catch ( e ) {}
		var count = curtain.querySelector( '[data-curtain-count]' );
		if ( ! doc.classList.contains( 'is-preloading' ) && count ) { count.remove(); }
		if ( doc.classList.contains( 'is-preloading' ) ) {
			var c0 = null;
			var countUp = function ( ts ) {
				if ( null === c0 ) { c0 = ts; }
				var p = Math.min( ( ts - c0 ) / 600, 1 );
				count.textContent = Math.round( 100 * ( 1 - Math.pow( 1 - p, 3 ) ) );
				if ( p < 1 ) { requestAnimationFrame( countUp ); } else { lift( 0 ); }
			};
			try { sessionStorage.setItem( 'jindal-seen', '1' ); } catch ( e ) {}
			requestAnimationFrame( countUp );
		} else if ( doc.classList.contains( 'is-entering' ) ) {
			requestAnimationFrame( function () { lift( 60 ); } );
		} else {
			ready();
		}

		document.addEventListener( 'click', function ( e ) {
			var a = e.target.closest( 'a[href]' );
			if ( ! a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) { return; }
			var url;
			try { url = new URL( a.href, window.location.href ); } catch ( err ) { return; }
			var samePage = url.origin === window.location.origin && url.pathname === window.location.pathname && url.search === window.location.search;
			if ( samePage && url.hash ) {
				var target = document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) );
				if ( target && smooth.on ) {
					e.preventDefault();
					if ( toggle && body.classList.contains( 'nav-open' ) ) { setOpen( false ); }
					smooth.to( anchorTop( target ) );
					history.pushState( null, '', url.hash );
				}
				return;
			}
		} );
		window.addEventListener( 'pageshow', function ( e ) {
			if ( ! e.persisted ) { return; }
			curtain.classList.remove( 'is-covering', 'is-lifting' );
			doc.classList.remove( 'is-entering', 'is-preloading' );
			try { sessionStorage.removeItem( 'jindal-nav' ); } catch ( err ) {}
			ready();
		} );
	} else {
		ready();
	}
} )();
