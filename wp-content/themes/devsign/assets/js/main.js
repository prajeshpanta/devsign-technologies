( function () {
	'use strict';
	const reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* The logo screen leaves when the page and its fonts are ready: after a short moment at least, and never later than 2.5 seconds */
	const loader = document.querySelector( '.loader' );
	let logoDone = Promise.resolve(), popupShown = false;
	if ( loader ) {
		const wait = function ( ms ) { return new Promise( function ( resolve ) { window.setTimeout( resolve, ms ); } ); };
		// Two frames later the logo is on the screen for certain, also when the browser starts slowly.
		const painted = new Promise( function ( resolve ) { window.requestAnimationFrame( function () { window.requestAnimationFrame( resolve ); } ); } ).then( function () {
			const paint = performance.getEntriesByName( 'first-contentful-paint' )[ 0 ];
			// With an announcement waiting the logo is short.
			return wait( Math.max( 0, ( document.querySelector( '[data-popup]' ) ? 250 : 800 ) - ( paint ? performance.now() - paint.startTime : 0 ) ) );
		} );
		logoDone = Promise.race( [ Promise.all( [ document.fonts ? document.fonts.ready : 0, painted ] ), wait( 2500 ) ] ).then( function () {
			loader.classList.add( 'is-done' );
			window.setTimeout( function () { loader.remove(); }, 450 );
		} );
	}

	/* On phones the admin bar scrolls away; the header then moves up */
	const header = document.querySelector( '.site-header--sticky' );
	if ( header ) {
		const onScroll = function () { header.classList.toggle( 'is-scrolled', window.scrollY > 20 ); };
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* Mobile navigation */
	const toggle = document.querySelector( '.nav-toggle' );
	const nav = document.getElementById( 'site-nav' );
	if ( toggle && nav ) {
		const setOpen = function ( open ) {
			nav.classList.toggle( 'is-open', open );
			toggle.setAttribute( 'aria-expanded', String( open ) );
			document.documentElement.classList.toggle( 'nav-open', open );
		};
		const isOpen = function () { return nav.classList.contains( 'is-open' ); };
		toggle.addEventListener( 'click', function () { setOpen( ! isOpen() ); } );
		nav.addEventListener( 'click', function ( e ) { if ( e.target.closest( 'a' ) ) { setOpen( false ); } } );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && isOpen() ) { setOpen( false ); toggle.focus(); }
		} );
		nav.addEventListener( 'focusout', function ( e ) {
			if ( isOpen() && e.relatedTarget && ! nav.contains( e.relatedTarget ) && e.relatedTarget !== toggle ) { setOpen( false ); }
		} );
		window.matchMedia( '(min-width: 992px)' ).addEventListener( 'change', function () { setOpen( false ); } );
	}

	/* Back to top */
	const toTop = document.querySelector( '[data-to-top]' );
	if ( toTop ) {
		const update = function () { toTop.classList.toggle( 'is-visible', window.scrollY > 400 ); };
		window.addEventListener( 'scroll', update, { passive: true } );
		toTop.addEventListener( 'click', function () { window.scrollTo( { top: 0, behavior: reduced ? 'auto' : 'smooth' } ); } );
		update();
	}

	/*
	 * "Continue with Google" in the contact form. Google's script loads only when the form comes near the screen.
	 * The server checks the confirmation again, so nothing here has to be trusted.
	 */
	let googleScript = null, googleAnswer = null;
	const loadGoogle = function ( client ) {
		if ( ! googleScript ) {
			googleScript = new Promise( function ( resolve, reject ) {
				const script = document.createElement( 'script' );
				script.src = 'https://accounts.google.com/gsi/client?hl=' + document.documentElement.lang.split( '-' )[ 0 ];
				script.async = true;
				script.onload = function () { if ( window.google && window.google.accounts ) { window.google.accounts.id.initialize( { client_id: client, callback: function ( answer ) { googleAnswer( answer ); } } ); resolve( window.google.accounts.id ); } else { script.onerror(); } };
				script.onerror = function () { googleScript = null; script.remove(); reject(); };
				document.head.append( script );
			} );
		}
		return googleScript;
	};
	const googleCheck = function ( form, report ) {
		const box = form.querySelector( '.google-check' );
		if ( ! box ) { return null; }
		const token = box.querySelector( '[name="google_token"]' );
		const holder = box.querySelector( '.google-check__button' );
		const done = box.querySelector( '.google-check__done' );
		const show = function ( email ) {
			box.classList.toggle( 'is-confirmed', !! email );
			done.hidden = ! email;
			done.querySelector( '.google-check__email' ).textContent = email;
		};
		const confirmed = function ( answer ) {
			let person;
			try {
				const part = answer.credential.split( '.' )[ 1 ].replace( /-/g, '+' ).replace( /_/g, '/' );
				person = JSON.parse( new TextDecoder().decode( Uint8Array.from( window.atob( part ), function ( c ) { return c.charCodeAt( 0 ); } ) ) );
			} catch ( e ) { report( box.dataset.required, false ); return; }
			token.value = answer.credential;
			show( person.email );
			[ [ 'first_name', person.given_name ], [ 'last_name', person.family_name ], [ 'full_name', person.name ] ].forEach( function ( pair ) {
				const input = form.elements[ pair[ 0 ] ];
				if ( input && ! input.value && pair[ 1 ] ) { input.value = pair[ 1 ].slice( 0, input.maxLength ); }
			} );
			report( '', true );
			done.querySelector( 'button' ).focus();
		};
		const draw = function () {
			return loadGoogle( box.dataset.client ).then( function ( id ) {
				if ( ! form.isConnected ) { return; }
				holder.replaceChildren();
				id.renderButton( holder, { type: 'standard', theme: 'outline', size: 'large', text: 'continue_with', shape: 'pill', click_listener: function () { googleAnswer = confirmed; }, width: Math.min( 400, Math.max( 200, holder.clientWidth ) ) } );
			} );
		};
		const reset = function () { token.value = ''; show( '' ); draw().catch( function () {} ); };
		done.querySelector( 'button' ).addEventListener( 'click', reset );
		if ( 'IntersectionObserver' in window ) {
			const near = new IntersectionObserver( function ( entries ) {
				if ( entries.some( function ( entry ) { return entry.isIntersecting; } ) ) { near.disconnect(); draw().catch( function () { report( box.dataset.blocked, false, true ); } ); }
			}, { rootMargin: '600px 0px' } );
			near.observe( box );
		} else { draw().catch( function () {} ); }
		return {
			reset: reset,
			ready: function () {
				if ( token.value ) { return true; }
				report( box.dataset.required, false );
				if ( ! holder.childElementCount ) { draw().catch( function () { report( box.dataset.blocked, false ); } ); }
				return false;
			},
		};
	};

	/**
	 * Everything that belongs to the content of one page. Runs again after each page change.
	 *
	 * @param {AbortSignal} signal Aborted when the visitor leaves the page.
	 */
	const startPage = function ( signal ) {
		/* Animated heading. The static heading stays available to assistive technology. */
		const title = document.querySelector( '[data-typed]' );
		if ( title && ! reduced ) {
			let words = [];
			try { words = JSON.parse( title.dataset.typed ) || []; } catch ( e ) { words = []; }
			if ( words.length ) {
				const target = title.querySelector( '[data-typed-word]' );
				title.querySelector( '.hero__typed' ).hidden = false;
				title.classList.add( 'is-typing' );
				let word = 0, length = 0, deleting = false;
				const tick = function () {
					if ( signal.aborted ) { return; }
					const chars = Array.from( words[ word ] );
					length += deleting ? -1 : 1;
					target.textContent = chars.slice( 0, length ).join( '' );
					let delay = deleting ? 30 : 55;
					if ( ! deleting && length >= chars.length ) {
						if ( 1 === words.length ) { return; }
						deleting = true;
						delay = 1500;
					} else if ( deleting && length <= 0 ) {
						deleting = false;
						word = ( word + 1 ) % words.length;
						delay = 300;
					}
					window.setTimeout( tick, delay );
				};
				window.setTimeout( tick, 500 );
			}
		}

		/* Light that follows the pointer on the cards of the industries. */
		document.querySelectorAll( '[data-glow]' ).forEach( function ( card ) {
			card.addEventListener( 'pointermove', function ( e ) {
				const box = card.getBoundingClientRect();
				card.style.setProperty( '--mx', ( e.clientX - box.left ) + 'px' );
				card.style.setProperty( '--my', ( e.clientY - box.top ) + 'px' );
			}, { passive: true, signal: signal } );
		} );

		/* Industries on the home page: one number (position) places every card; it glides to its goal. */
		const deck = document.querySelector( '[data-deck]' );
		if ( deck ) {
			const track = deck.querySelector( '.deck__track' );
			const cards = Array.from( track.children );
			const dots = Array.from( deck.querySelectorAll( '[data-deck-go]' ) );
			const pause = deck.querySelector( '[data-deck-pause]' );
			const status = document.createElement( 'p' );
			const count = cards.length;
			let position = 0, goal = 0, front = -1, frame = 0, before = 0, seen = false, hover = false, stopped = reduced, drag = null, dragged = false;
			status.className = 'screen-reader-text';
			status.setAttribute( 'role', 'status' );
			deck.append( status );
			pause.hidden = reduced;
			const wrap = function ( value ) { return ( ( value % count ) + count ) % count; };
			const offset = function ( i ) { const o = wrap( i - position ); return o > count / 2 ? o - count : o; };
			const draw = function () {
				cards.forEach( function ( card, i ) {
					const o = offset( i ), far = Math.abs( o );
					card.style.setProperty( '--o', o.toFixed( 4 ) );
					card.style.setProperty( '--d', far.toFixed( 4 ) );
					card.style.visibility = far > 3.4 ? 'hidden' : '';
				} );
				const now = wrap( Math.round( position ) );
				if ( now === front ) { return; }
				front = now;
				cards.forEach( function ( card, i ) {
					card.classList.toggle( 'is-front', i === now );
					card.setAttribute( 'aria-hidden', String( i !== now ) );
					card.querySelector( 'a' ).tabIndex = i === now ? 0 : -1;
				} );
				dots.forEach( function ( dot, i ) { if ( i === now ) { dot.setAttribute( 'aria-current', 'true' ); } else { dot.removeAttribute( 'aria-current' ); } } );
			};
			const tick = function ( time ) {
				frame = 0;
				if ( signal.aborted ) { return; }
				const passed = Math.min( 50, time - before );
				before = time;
				position += ( goal - position ) * ( 1 - Math.exp( -passed / 150 ) );
				if ( Math.abs( goal - position ) < 0.001 ) { position = goal; }
				draw();
				if ( position !== goal ) { frame = window.requestAnimationFrame( tick ); }
			};
			const go = function ( value, say ) {
				goal = value;
				if ( say ) { status.textContent = cards[ wrap( Math.round( goal ) ) ].querySelector( '.deck__title' ).textContent; }
				if ( reduced ) { position = goal; draw(); return; }
				if ( ! frame ) { before = performance.now(); frame = window.requestAnimationFrame( tick ); }
			};
			const goTo = function ( i, say ) { const from = wrap( i - Math.round( goal ) ); go( Math.round( goal ) + ( from > count / 2 ? from - count : from ), say ); };

			deck.addEventListener( 'click', function ( e ) {
				const move = e.target.closest( '[data-deck-move]' ), dot = e.target.closest( '[data-deck-go]' );
				if ( move ) { go( Math.round( goal ) + Number( move.dataset.deckMove ), true ); }
				if ( dot ) { goTo( Number( dot.dataset.deckGo ), true ); }
				if ( e.target.closest( '[data-deck-pause]' ) ) {
					stopped = ! stopped;
					pause.setAttribute( 'aria-pressed', String( stopped ) );
				}
			}, { signal: signal } );
			// A card at the side comes to the front first; the end of a drag is not a click.
			track.addEventListener( 'click', function ( e ) {
				const card = e.target.closest( '.deck__card' );
				if ( ! dragged && ( ! card || card.classList.contains( 'is-front' ) ) ) { return; }
				e.preventDefault();
				e.stopPropagation();
				if ( ! dragged ) { goTo( cards.indexOf( card ), true ); }
			}, { capture: true, signal: signal } );
			deck.addEventListener( 'keydown', function ( e ) {
				const way = { ArrowLeft: -1, ArrowRight: 1 }[ e.key ];
				if ( ! way || e.altKey || e.ctrlKey || e.metaKey ) { return; }
				e.preventDefault();
				const inCard = track.contains( document.activeElement );
				go( Math.round( goal ) + way, true );
				if ( inCard ) { const link = cards[ wrap( goal ) ].querySelector( 'a' ); link.tabIndex = 0; link.focus( { preventScroll: true } ); }
			}, { signal: signal } );

			track.addEventListener( 'dragstart', function ( e ) { e.preventDefault(); }, { signal: signal } );
			track.addEventListener( 'pointerdown', function ( e ) {
				dragged = false;
				if ( e.button || ! e.isPrimary ) { return; }
				drag = { id: e.pointerId, x: e.clientX, from: position, step: cards[ 0 ].offsetWidth * 0.75, last: e.clientX, time: e.timeStamp, speed: 0 };
			}, { signal: signal } );
			window.addEventListener( 'pointermove', function ( e ) {
				if ( ! drag || e.pointerId !== drag.id ) { return; }
				const way = e.clientX - drag.x;
				if ( ! dragged ) {
					if ( Math.abs( way ) < 7 ) { return; }
					dragged = true;
					track.classList.add( 'is-held' );
				}
				const passed = e.timeStamp - drag.time;
				if ( passed > 0 ) { drag.speed = 0.6 * ( e.clientX - drag.last ) / passed + 0.4 * drag.speed; drag.last = e.clientX; drag.time = e.timeStamp; }
				position = goal = drag.from - way / drag.step;
				draw();
			}, { passive: true, signal: signal } );
			[ 'pointerup', 'pointercancel' ].forEach( function ( name ) {
				window.addEventListener( name, function ( e ) {
					if ( ! drag || e.pointerId !== drag.id ) { return; }
					const speed = e.timeStamp - drag.time > 90 ? 0 : drag.speed, step = drag.step;
					drag = null;
					track.classList.remove( 'is-held' );
					if ( dragged ) { go( Math.round( position - Math.max( -1.4, Math.min( 1.4, speed * 180 / step ) ) ), true ); }
				}, { signal: signal } );
			} );

			deck.addEventListener( 'pointerenter', function ( e ) { hover = 'mouse' === e.pointerType; }, { signal: signal } );
			deck.addEventListener( 'pointerleave', function () { hover = false; }, { signal: signal } );
			if ( ! reduced ) {
				const watch = new IntersectionObserver( function ( entries ) { seen = entries[ entries.length - 1 ].isIntersecting; }, { threshold: 0.35 } );
				watch.observe( track );
				const timer = window.setInterval( function () {
					if ( seen && ! hover && ! stopped && ! drag && ! document.hidden && ! deck.querySelector( ':focus-visible' ) ) { go( Math.round( goal ) + 1 ); }
				}, 3800 );
				signal.addEventListener( 'abort', function () { watch.disconnect(); window.clearInterval( timer ); } );
			}
			draw();
		}

		/* Industries page: a card is highlighted only while the mouse or the keyboard is on it. Touch screens have no pointer: there it is the card in the middle of the screen. */
		const cells = Array.from( document.querySelectorAll( '.ind-cell' ) );
		if ( cells.length ) {
			const touch = window.matchMedia( '(hover: none)' );
			let queued = false;
			const set = function ( cell, on ) {
				cell.firstElementChild.classList.toggle( 'is-active', on );
			};
			const only = function ( cell ) { cells.forEach( function ( other ) { set( other, other === cell ); } ); };
			const middle = function () {
				queued = false;
				if ( signal.aborted || ! touch.matches ) { return; }
				const line = window.innerHeight * 0.5;
				cells.forEach( function ( cell ) { const box = cell.getBoundingClientRect(); set( cell, box.top <= line && box.bottom > line ); } );
			};
			const queue = function () { if ( ! queued ) { queued = true; window.requestAnimationFrame( middle ); } };
			cells.forEach( function ( cell ) {
				cell.addEventListener( 'pointerenter', function ( e ) { if ( 'mouse' === e.pointerType ) { only( cell ); } }, { signal: signal } );
				cell.addEventListener( 'pointerleave', function ( e ) { if ( 'mouse' === e.pointerType ) { set( cell, false ); } }, { signal: signal } );
				cell.addEventListener( 'focusin', function ( e ) { if ( e.target.matches( ':focus-visible' ) ) { only( cell ); } }, { signal: signal } );
				cell.addEventListener( 'focusout', function ( e ) { if ( ! touch.matches && ! cell.contains( e.relatedTarget ) && ! cell.matches( ':hover' ) ) { set( cell, false ); } }, { signal: signal } );
			} );
			window.addEventListener( 'scroll', queue, { passive: true, signal: signal } );
			window.addEventListener( 'resize', queue, { signal: signal } );
			queue();
		}

		/*
		 * Popups: open as soon as their picture is there, when the website is opened. Moving between the pages opens none again.
		 * Several take turns, or follow each other. What a visitor has seen is kept in their browser only.
		 */
		const popups = Array.from( document.querySelectorAll( '[data-popup]' ) );
		if ( popups.length && popups[ 0 ].showModal && ! popupShown ) {
			let memory = {};
			try { memory = JSON.parse( window.localStorage.getItem( 'devsign-popups' ) ) || {}; } catch ( e ) {} // Blocked storage: every visit is a first one.
			const seen = memory.seen || {};
			const due = popups.filter( function ( popup ) {
				const last = seen[ popup.dataset.popup ];
				if ( popup.dataset.until && Date.now() > Number( popup.dataset.until ) * 1000 ) { return false; }
				if ( 'once' === popup.dataset.often ) { return ! last; }
				return 'day' !== popup.dataset.often || ! last || new Date( last ).toDateString() !== new Date().toDateString();
			} );
			const queue = 'all' === popups[ 0 ].dataset.mode ? due : ( function () {
				// The one that comes after the one shown last time.
				const ids = popups.map( function ( popup ) { return popup.dataset.popup; } );
				const from = ids.indexOf( memory.last );
				const after = due.find( function ( popup ) { return ids.indexOf( popup.dataset.popup ) > from; } );
				return due.length ? [ after || due[ 0 ] ] : [];
			} )();
			const load = function ( popup ) {
				const picture = popup && popup.querySelector( '.popup__image' );
				if ( ! picture ) { return Promise.resolve(); }
				picture.loading = 'eager';
				return picture.decode();
			};
			const next = function () {
				const popup = queue.shift();
				if ( ! popup ) { return; }
				Promise.all( [ logoDone, load( popup ) ] ).then( function () {
					if ( signal.aborted || document.querySelector( 'dialog[open]' ) ) { return; }
					popupShown = true;
					popup.showModal();
					memory.last = popup.dataset.popup;
					seen[ memory.last ] = Date.now();
					memory.seen = seen;
					try { window.localStorage.setItem( 'devsign-popups', JSON.stringify( memory ) ); } catch ( e ) {}
					load( queue[ 0 ] ).catch( function () {} );
				} ).catch( next ); // Without its picture a popup stays away.
			};
			popups.forEach( function ( popup ) {
				const close = function ( more ) {
					if ( ! popup.open || popup.classList.contains( 'is-leaving' ) ) { return; }
					popup.classList.add( 'is-leaving' );
					window.setTimeout( function () {
						popup.close();
						popup.classList.remove( 'is-leaving' );
						if ( more ) { next(); }
					}, reduced ? 0 : 130 );
				};
				popup.addEventListener( 'click', function ( e ) {
					// Who follows a link has chosen something, so no other popup comes after it.
					if ( e.target.closest( 'a' ) ) { close( false ); } else if ( e.target === popup || e.target.closest( '[data-popup-close]' ) ) { close( true ); }
				}, { signal: signal } );
				popup.addEventListener( 'cancel', function ( e ) { e.preventDefault(); close( true ); }, { signal: signal } );
			} );
			next();
		}

		/* Working process on phones: the slider below the cards moves them, and follows when the cards are swiped. */
		const slider = document.querySelector( '[data-step-slider]' );
		if ( slider ) {
			const row = slider.parentElement.querySelector( '.step-cards' );
			const cards = Array.from( row.children );
			const range = slider.querySelector( 'input' );
			const moves = Array.from( slider.querySelectorAll( '[data-move]' ) );
			const last = cards.length - 1;
			let held = false, settle = 0, target = null;
			// Scroll position of each card. The last ones cannot always reach the left edge.
			const stops = function () {
				const end = row.scrollWidth - row.clientWidth;
				return cards.map( function ( card, i ) { return i === last ? end : Math.min( card.offsetLeft - cards[ 0 ].offsetLeft, end ); } );
			};
			const show = function ( value ) {
				const step = Math.round( value );
				slider.style.setProperty( '--p', ( value / last ).toFixed( 4 ) );
				range.setAttribute( 'aria-valuetext', ( step + 1 ) + ' / ' + cards.length + ': ' + cards[ step ].querySelector( '.step-card__title' ).textContent );
				moves.forEach( function ( button ) { button.setAttribute( 'aria-disabled', String( step === ( '1' === button.dataset.move ? last : 0 ) ) ); } );
			};
			const place = function ( value ) {
				const at = stops(), from = Math.min( Math.floor( value ), last - 1 );
				return at[ from ] + ( at[ from + 1 ] - at[ from ] ) * ( value - from );
			};
			const go = function ( step ) {
				target = Math.max( 0, Math.min( last, step ) );
				range.value = target;
				row.classList.add( 'is-sliding' );
				row.scrollTo( { left: stops()[ target ], behavior: reduced ? 'auto' : 'smooth' } );
				rest();
			};
			const rest = function () {
				window.clearTimeout( settle );
				settle = window.setTimeout( function () { if ( ! held ) { target = null; row.classList.remove( 'is-sliding' ); } }, 160 );
			};
			// While a finger holds the slider it moves freely; with the keyboard it goes step by step.
			range.addEventListener( 'pointerdown', function () { held = true; target = null; range.step = 'any'; row.classList.add( 'is-sliding' ); }, { signal: signal } );
			range.addEventListener( 'input', function () {
				if ( ! held ) { return; }
				show( Number( range.value ) );
				row.scrollLeft = place( Number( range.value ) );
			}, { signal: signal } );
			const release = function () {
				const step = Math.round( Number( range.value ) );
				held = false;
				range.step = '1';
				go( step );
			};
			range.addEventListener( 'change', release, { signal: signal } );
			[ 'pointerup', 'pointercancel' ].forEach( function ( name ) {
				window.addEventListener( name, function () { if ( held ) { window.setTimeout( function () { if ( held ) { release(); } }, 0 ); } }, { signal: signal } );
			} );
			slider.addEventListener( 'click', function ( e ) {
				const button = e.target.closest( '[data-move]' );
				if ( button ) { go( ( null === target ? Math.round( Number( range.value ) ) : target ) + Number( button.dataset.move ) ); }
			}, { signal: signal } );
			row.addEventListener( 'scroll', function () {
				rest();
				if ( held ) { return; }
				const at = stops(), x = row.scrollLeft;
				let from = 0;
				while ( from < last - 1 && x >= at[ from + 1 ] ) { from++; }
				const value = from + Math.max( 0, Math.min( 1, ( x - at[ from ] ) / ( at[ from + 1 ] - at[ from ] || 1 ) ) );
				if ( null === target ) { range.value = Math.round( value ); }
				show( value );
			}, { passive: true, signal: signal } );
			show( 0 );
		}

		/* Hero example: tabs play one after another in an endless loop. It waits only while the pointer or keyboard focus is on the card. */
		const flow = document.querySelector( '[data-flow]' );
		if ( flow ) {
			const tabs = Array.from( flow.querySelectorAll( '[role="tab"]' ) );
			const panels = Array.from( flow.querySelectorAll( '.flow__panel' ) );
			const loops = ! reduced && panels.length > 1;
			let current = 0, timer = 0, due = 0, hovered = false, focused = false;
			const schedule = function () {
				window.clearTimeout( timer );
				if ( ! loops || hovered || focused || signal.aborted ) { return; }
				timer = window.setTimeout( function () { show( ( current + 1 ) % panels.length ); }, Math.max( 1200, due - Date.now() ) );
			};
			const show = function ( index ) {
				current = index;
				tabs.forEach( function ( tab, i ) {
					tab.setAttribute( 'aria-selected', String( i === index ) );
					tab.tabIndex = i === index ? 0 : -1;
				} );
				panels.forEach( function ( panel, i ) { panel.classList.toggle( 'is-active', i === index ); } );
				// Every step and the result appear first, then a pause to read them.
				due = Date.now() + 4200 + panels[ index ].querySelectorAll( '.flow__step' ).length * 750;
				schedule();
			};
			tabs.forEach( function ( tab, i ) {
				tab.addEventListener( 'click', function () { show( i ); } );
				tab.addEventListener( 'keydown', function ( e ) {
					const last = tabs.length - 1;
					const next = { ArrowRight: i === last ? 0 : i + 1, ArrowLeft: i ? i - 1 : last, Home: 0, End: last }[ e.key ];
					if ( undefined === next ) { return; }
					e.preventDefault();
					show( next );
					tabs[ next ].focus();
				} );
			} );
			flow.addEventListener( 'pointerenter', function ( e ) { hovered = 'mouse' === e.pointerType; schedule(); } );
			flow.addEventListener( 'pointerleave', function () { hovered = false; schedule(); } );
			// Only keyboard focus waits: a clicked tab keeps focus after the mouse has left.
			flow.addEventListener( 'focusin', function ( e ) { focused = e.target.matches( ':focus-visible' ); schedule(); } );
			flow.addEventListener( 'focusout', function () { focused = false; schedule(); } );
			if ( loops && 'IntersectionObserver' in window ) {
				const seen = new IntersectionObserver( function ( entries ) {
					if ( ! entries[ 0 ].isIntersecting ) { return; }
					seen.disconnect();
					flow.classList.add( 'is-live' );
					show( current );
				}, { threshold: 0.25 } );
				seen.observe( flow );
			}
		}

		/* Gallery: the browser would load a photo only when it is almost visible, too late for moving rows. */
		const gallery = document.querySelector( '.gallery' );
		if ( gallery && 'IntersectionObserver' in window ) {
			const ahead = new IntersectionObserver( function ( entries ) {
				if ( ! entries[ 0 ].isIntersecting ) { return; }
				ahead.disconnect();
				gallery.querySelectorAll( 'img' ).forEach( function ( img ) { img.loading = 'eager'; } );
			}, { rootMargin: '2500px 0px' } );
			ahead.observe( gallery );
		}

		/* Counters */
		const counters = document.querySelectorAll( '[data-count]' );
		if ( counters.length && ! reduced && 'IntersectionObserver' in window ) {
			const observer = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) { return; }
					observer.unobserve( entry.target );
					const el = entry.target;
					const end = parseFloat( el.dataset.count );
					if ( ! isFinite( end ) ) { return; }
					const decimals = ( el.dataset.count.split( '.' )[ 1 ] || '' ).length;
					let start = null;
					const step = function ( now ) {
						start = start || now;
						const p = Math.min( 1, ( now - start ) / 1000 );
						el.textContent = ( end * p ).toFixed( decimals );
						if ( p < 1 ) { window.requestAnimationFrame( step ); }
					};
					window.requestAnimationFrame( step );
				} );
			}, { threshold: 0.4 } );
			counters.forEach( function ( el ) { observer.observe( el ); } );
		}

		/* Phones have no pointer: the solution card in the middle of the screen is highlighted instead */
		const solutions = document.querySelectorAll( '.sol-card' );
		if ( solutions.length && 'IntersectionObserver' in window && window.matchMedia( '(hover: none) and (max-width: 767px)' ).matches ) {
			const middle = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) { return; }
					solutions.forEach( function ( card ) { card.classList.toggle( 'is-active', card === entry.target ); } );
				} );
			}, { rootMargin: '-45% 0px -54% 0px' } );
			solutions.forEach( function ( card ) { middle.observe( card ); } );
		}

		/* Giving back: the cards pile up while the page scrolls (CSS). Here: where the pile rests, and the cards below getting a little smaller. */
		const pile = document.querySelector( '[data-stack]' );
		if ( pile ) {
			const cards = Array.from( pile.children );
			const intro = pile.parentElement.querySelector( '.giving__intro' );
			let tops = [], starts = [], step = 1, queued = false;
			const draw = function () {
				queued = false;
				const from = pile.getBoundingClientRect().top;
				// How far each card has come over the one before: 0 to 1.
				const come = cards.map( function ( card, i ) { return i ? Math.max( 0, Math.min( 1, 1 - ( from + starts[ i ] - tops[ i ] ) / step ) ) : 0; } );
				let depth = 0;
				for ( let i = cards.length - 1; i >= 0; i-- ) {
					cards[ i ].style.setProperty( '--scale', ( 1 - depth * 0.025 ).toFixed( 4 ) );
					depth += come[ i ];
				}
			};
			const ask = function () { if ( ! queued ) { queued = true; window.requestAnimationFrame( draw ); } };
			const measure = function () {
				pile.classList.remove( 'is-flat' );
				pile.style.removeProperty( '--card' );
				if ( 'sticky' !== window.getComputedStyle( cards[ 0 ] ).position ) { starts = []; return; }
				// All cards as tall as the one with the longest text, so nothing looks out below.
				pile.style.setProperty( '--card', Math.max.apply( null, cards.map( function ( card ) { return card.offsetHeight; } ) ) + 'px' );
				const peek = parseFloat( window.getComputedStyle( pile ).getPropertyValue( '--peek' ) );
				const tall = cards[ cards.length - 1 ].offsetHeight + ( cards.length - 1 ) * peek;
				if ( 'sticky' === window.getComputedStyle( intro ).position ) {
					// Beside the photos: the pile rests at the middle of the left side. On low screens the left side moves up until its photos fit.
					const bar = document.getElementById( 'wpadminbar' ), head = 112 + ( bar ? bar.offsetHeight : 0 );
					const high = intro.offsetHeight, top = Math.min( head + 10, window.innerHeight - high - 20 );
					const rest = Math.max( head, top + ( high - tall ) / 2 );
					intro.style.setProperty( '--intro-top', top + 'px' );
					pile.style.setProperty( '--top', rest + 'px' );
					pile.style.setProperty( '--rest', Math.max( 0, top + high - rest - tall ) + 'px' );
				} else {
					pile.style.removeProperty( '--top' );
					pile.style.removeProperty( '--rest' );
				}
				// Too tall for this screen: the end of a text would stay hidden, so the cards stand in a list.
				if ( parseFloat( window.getComputedStyle( cards[ cards.length - 1 ] ).top ) + cards[ 0 ].offsetHeight > window.innerHeight ) {
					starts = [];
					pile.classList.add( 'is-flat' );
					pile.style.setProperty( '--card', '0px' );
					pile.style.setProperty( '--rest', '0px' );
					return;
				}
				// Places of the cards in the page without the sticking.
				let at = parseFloat( window.getComputedStyle( pile ).paddingTop );
				starts = cards.map( function ( card ) {
					const s = window.getComputedStyle( card ), start = at + parseFloat( s.marginTop );
					at = start + card.offsetHeight + parseFloat( s.marginBottom );
					return start;
				} );
				tops = cards.map( function ( card ) { return parseFloat( window.getComputedStyle( card ).top ); } );
				step = cards[ 0 ].offsetHeight;
				if ( ! reduced ) { ask(); }
			};
			const sizes = new ResizeObserver( measure );
			[ intro ].concat( cards ).forEach( function ( el ) { sizes.observe( el ); } );
			signal.addEventListener( 'abort', function () { sizes.disconnect(); } );
			window.addEventListener( 'resize', measure, { signal: signal } );
			if ( ! reduced ) { window.addEventListener( 'scroll', function () { if ( starts.length ) { ask(); } }, { passive: true, signal: signal } ); }
			// With the keyboard, a covered card comes to the front.
			pile.addEventListener( 'focusin', function ( e ) {
				const i = cards.indexOf( e.target.closest( '.cause' ) );
				if ( starts.length && e.target.matches( ':focus-visible' ) ) { window.scrollBy( { top: pile.getBoundingClientRect().top + starts[ i ] - tops[ i ], behavior: 'instant' } ); }
			} );
		}

		/* Video beside the introduction: plays without sound while it can be seen. It is loaded only when the visitor comes near. */
		const film = document.querySelector( '[data-film]' );
		if ( film ) {
			const video = film.querySelector( 'video' );
			const play = film.querySelector( '[data-film-play]' );
			const sound = film.querySelector( '[data-film-sound]' );
			const volume = film.querySelector( '[data-film-volume]' );
			const saving = navigator.connection && navigator.connection.saveData;
			// With less motion or saved data it waits for the play button.
			let wanted = ! reduced && ! saving, seen = false;
			const start = function () { const run = video.play(); if ( run ) { run.catch( function () {} ); } };
			const tell = function () {
				film.classList.toggle( 'is-playing', ! video.paused );
				play.setAttribute( 'aria-label', video.paused ? play.dataset.play : play.dataset.pause );
			};
			video.controls = false;
			video.muted = true;
			[ 'play', 'pause' ].forEach( function ( name ) { video.addEventListener( name, tell ); } );
			video.addEventListener( 'playing', function () { film.classList.add( 'has-started' ); } );
			play.addEventListener( 'click', function () {
				wanted = video.paused;
				if ( wanted ) { start(); } else { video.pause(); }
			} );
			// The sound button keeps the chosen level; a level of 0 is the same as no sound.
			let level = 70;
			const loud = function ( on ) {
				const now = on ? level : 0;
				video.muted = ! on;
				if ( on ) { video.volume = level / 100; }
				volume.value = now;
				volume.style.setProperty( '--v', now + '%' );
				film.classList.toggle( 'is-loud', on );
				sound.setAttribute( 'aria-pressed', String( on ) );
				if ( on && video.paused ) { wanted = true; start(); }
			};
			sound.addEventListener( 'click', function () { loud( video.muted ); } );
			volume.addEventListener( 'input', function () {
				const now = Number( volume.value );
				if ( now ) { level = now; }
				loud( now > 0 );
			} );
			// iPhones and iPads let only their own side buttons change the level.
			video.volume = 0.5;
			volume.hidden = 0.5 !== video.volume;
			if ( 'IntersectionObserver' in window ) {
				const view = new IntersectionObserver( function ( entries ) {
					seen = entries[ entries.length - 1 ].isIntersecting;
					if ( seen && wanted ) { start(); } else if ( ! seen ) { video.pause(); }
				}, { threshold: 0.2 } );
				view.observe( film );
				signal.addEventListener( 'abort', function () { view.disconnect(); video.pause(); } );
			} else if ( wanted ) { start(); }
		}

		/* Photos that change by themselves. The next photo is loaded first, so nothing flashes. */
		const reel = document.querySelector( '[data-reel]' );
		if ( reel ) {
			const slides = Array.from( reel.querySelectorAll( '.reel__slide' ) );
			const bars = Array.from( reel.querySelectorAll( '.reel__bars button' ) );
			const pause = reel.querySelector( '.reel__pause' );
			let now = 0, turn = 0, from = null;
			const load = function ( i ) {
				const img = slides[ i ].querySelector( 'img' );
				img.loading = 'eager';
				return img.decode().catch( function () {} );
			};
			const setPaused = function ( on ) {
				reel.classList.toggle( 'is-paused', on );
				pause.setAttribute( 'aria-label', on ? pause.dataset.play : pause.dataset.pause );
			};
			const show = function ( to ) {
				const mine = ++turn;
				to = ( to + slides.length ) % slides.length;
				load( to ).then( function () {
					if ( signal.aborted || mine !== turn ) { return; }
					slides[ to ].classList.remove( 'is-moving' );
					void slides[ to ].offsetWidth; // Starts the slow zoom again.
					slides.forEach( function ( slide, i ) {
						slide.classList.toggle( 'is-active', i === to );
						if ( i === to ) { slide.removeAttribute( 'aria-hidden' ); } else { slide.setAttribute( 'aria-hidden', 'true' ); }
					} );
					slides[ to ].classList.add( 'is-moving' );
					bars.forEach( function ( bar, i ) {
						bar.classList.toggle( 'is-done', i < to );
						if ( i === to ) { bar.setAttribute( 'aria-current', 'true' ); } else { bar.removeAttribute( 'aria-current' ); }
					} );
					now = to;
					load( ( to + 1 ) % slides.length );
				} );
			};
			reel.addEventListener( 'animationend', function ( e ) { if ( 'reel-clock' === e.animationName ) { show( now + 1 ); } } );
			bars.forEach( function ( bar, i ) { bar.addEventListener( 'click', function () { if ( i !== now ) { show( i ); } } ); } );
			reel.addEventListener( 'pointerdown', function ( e ) { from = e.target.closest( 'button' ) ? null : e.clientX; } );
			reel.addEventListener( 'pointerup', function ( e ) {
				const way = null === from ? 0 : e.clientX - from;
				from = null;
				if ( Math.abs( way ) > 40 ) { show( now + ( way < 0 ? 1 : -1 ) ); }
			} );
			reel.addEventListener( 'pointercancel', function () { from = null; } );
			reel.addEventListener( 'dragstart', function ( e ) { e.preventDefault(); } );
			if ( reduced || ! ( 'IntersectionObserver' in window ) ) {
				pause.hidden = true; // Nothing moves by itself; the lines still change the photo.
			} else {
				pause.addEventListener( 'click', function () { setPaused( ! reel.classList.contains( 'is-paused' ) ); } );
				reel.classList.add( 'is-away' );
				const watch = new IntersectionObserver( function ( entries ) {
					const seen = entries[ entries.length - 1 ].isIntersecting;
					reel.classList.toggle( 'is-away', ! seen );
					if ( seen && ! reel.classList.contains( 'is-running' ) ) {
						load( 0 ).then( function () { reel.classList.add( 'is-running' ); slides[ now ].classList.add( 'is-moving' ); load( ( now + 1 ) % slides.length ); } );
					}
				}, { threshold: 0.25 } );
				watch.observe( reel );
				signal.addEventListener( 'abort', function () { watch.disconnect(); } );
			}
		}

		/* Contact and application form */
		const form = document.querySelector( '.contact-form' );
		if ( form && window.fetch ) {
			const status = form.querySelector( '.contact-form__status' );
			const button = form.querySelector( '.contact-form__submit' );
			const report = function ( text, ok, quiet ) {
				status.className = 'contact-form__status ' + ( ok ? 'is-success' : 'is-error' );
				status.textContent = text;
				if ( text && ! quiet ) { status.focus(); }
			};
			const google = googleCheck( form, report );
			form.addEventListener( 'submit', function ( e ) {
				e.preventDefault();
				if ( google && ! google.ready() ) { return; }
				const file = form.querySelector( '[type="file"]' );
				if ( file && file.files[ 0 ] && file.files[ 0 ].size > file.dataset.max ) { report( file.dataset.error, false ); return; }
				button.disabled = true;
				fetch( form.dataset.endpoint, { method: 'POST', body: new FormData( form ), credentials: 'omit' } )
					.then( function ( res ) {
						return res.json().then( function ( data ) {
							report( data.message || form.dataset.error, res.ok );
							if ( res.ok ) { form.reset(); }
							if ( google && 401 === res.status ) { google.reset(); }
						} );
					} )
					.catch( function () { report( form.dataset.error, false ); } )
					.finally( function () { button.disabled = false; } );
			} );
		}
	};

	/* Quote request: two steps in a popup. It stays while pages change, and keeps what was typed when it is closed. */
	const quote = document.querySelector( '[data-quote]' );
	if ( quote && quote.showModal && window.fetch ) {
		const form = quote.querySelector( 'form' );
		const scroll = quote.querySelector( '.quote__scroll' );
		const steps = Array.from( quote.querySelectorAll( '.quote__step' ) );
		const tabs = Array.from( quote.querySelectorAll( '[data-step]' ) );
		const done = quote.querySelector( '.quote__done' );
		const status = quote.querySelector( '.quote__status' );
		const back = quote.querySelector( '[data-quote-back]' );
		const send = quote.querySelector( '.quote__foot [type="submit"]' );
		const label = send.querySelector( 'span' );
		let step = 0, sent = false, busy = false, prefilled = '';
		const report = function ( text ) { status.textContent = text; };
		const google = googleCheck( form, report );
		const show = function ( to ) {
			steps.forEach( function ( part, i ) { part.hidden = i !== to; } );
			tabs.forEach( function ( tab, i ) {
				tab.classList.toggle( 'is-done', i < to );
				if ( i === to ) { tab.setAttribute( 'aria-current', 'step' ); } else { tab.removeAttribute( 'aria-current' ); }
			} );
			quote.classList.toggle( 'is-second', to === 1 );
			back.hidden = ! to;
			label.textContent = to ? label.dataset.send : label.dataset.next;
			report( '' );
			step = to;
		};
		const go = function ( to ) {
			if ( to === step ) { return; }
			show( to );
			scroll.scrollTop = 0;
			steps[ to ].focus( { preventScroll: true } );
		};
		const valid = function ( input ) {
			if ( 'phone' === input.name ) { const digits = input.value.replace( /\D/g, '' ).length; return digits > 6 && digits < 16; }
			return input.validity.valid && ( 'checkbox' === input.type || 'radio' === input.type || '' !== input.value.trim() );
		};
		// Shows or removes the message below a field.
		const mark = function ( box, ok ) {
			let note = box.querySelector( '.field__error' );
			const inputs = box.querySelectorAll( 'input, select, textarea' );
			if ( ! ok && ! note ) {
				note = document.createElement( 'p' );
				note.className = 'field__error';
				note.id = 'qe-' + inputs[ 0 ].name;
				note.textContent = box.dataset.error;
				box.append( note );
			} else if ( ok && note ) { note.remove(); }
			inputs.forEach( function ( input ) {
				if ( ok ) { input.removeAttribute( 'aria-invalid' ); input.removeAttribute( 'aria-describedby' ); } else { input.setAttribute( 'aria-invalid', 'true' ); input.setAttribute( 'aria-describedby', note.id ); }
			} );
		};
		const check = function ( part ) {
			const wrong = Array.from( part.querySelectorAll( '[data-error]' ) ).filter( function ( box ) {
				const ok = valid( box.querySelector( '[required]' ) );
				mark( box, ok );
				return ! ok;
			} );
			if ( wrong.length ) {
				wrong[ 0 ].querySelector( '[required]' ).focus( { preventScroll: true } );
				wrong[ 0 ].scrollIntoView( { block: 'center', behavior: reduced ? 'auto' : 'smooth' } );
				return false;
			}
			return true;
		};
		const move = function ( to ) {
			if ( busy || ( to > step && ( ! check( steps[ 0 ] ) || ( google && ! google.ready() ) ) ) ) { return; }
			go( to );
		};
		const close = function () {
			if ( ! quote.open || quote.classList.contains( 'is-leaving' ) ) { return; }
			quote.classList.add( 'is-leaving' );
			window.setTimeout( function () { quote.close(); quote.classList.remove( 'is-leaving' ); }, reduced ? 0 : 150 );
		};
		const openQuote = function ( industry ) {
			if ( sent ) {
				sent = false;
				quote.classList.remove( 'is-sent' );
				done.hidden = true;
				show( 0 );
			}
			const about = form.elements.about;
			const hint = industry ? quoteHint.replace( '%s', industry ) : '';
			if ( ! about.value.trim() || about.value === prefilled ) { about.value = prefilled = hint; }
			const poster = document.querySelector( '[data-popup][open]' );
			if ( poster ) { poster.close(); }
			if ( ! quote.open ) { quote.showModal(); scroll.scrollTop = 0; }
		};
		const quoteHint = form.dataset.hint;
		document.addEventListener( 'click', function ( e ) {
			if ( e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) { return; }
			const link = e.target.closest( '[data-quote-open], a[href$="#request-quote"]' );
			if ( link ) { e.preventDefault(); openQuote( link.dataset.quoteOpen ); }
		} );
		// Only a press that starts on the dark area closes it, not one that ends there while text is being selected.
		let outside = false;
		quote.addEventListener( 'pointerdown', function ( e ) { outside = e.target === quote; } );
		quote.addEventListener( 'click', function ( e ) {
			if ( ( e.target === quote && outside ) || e.target.closest( '[data-quote-close]' ) ) { close(); }
			const tab = e.target.closest( '[data-step]' );
			if ( tab ) { move( Number( tab.dataset.step ) ); }
		} );
		quote.addEventListener( 'cancel', function ( e ) { if ( e.target === quote ) { e.preventDefault(); close(); } } );
		back.addEventListener( 'click', function () { move( 0 ); } );
		[ 'input', 'change' ].forEach( function ( name ) {
			form.addEventListener( name, function ( e ) {
				const box = e.target.closest( '[data-error]' );
				if ( box && box !== form && box.querySelector( '.field__error' ) && valid( box.querySelector( '[required]' ) ) ) { mark( box, true ); }
			} );
		} );
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			if ( ! step ) { move( 1 ); return; }
			if ( busy || ! check( steps[ 1 ] ) ) { return; }
			busy = send.disabled = back.disabled = true;
			label.textContent = label.dataset.wait;
			report( '' );
			fetch( form.dataset.endpoint, { method: 'POST', body: new FormData( form ), credentials: 'omit' } )
				.then( function ( res ) {
					return res.json().then( function ( data ) {
						if ( ! res.ok ) {
							if ( google && 401 === res.status ) { google.reset(); show( 0 ); }
							report( data.message || form.dataset.error );
							return;
						}
						form.reset();
						prefilled = '';
						if ( google ) { google.reset(); }
						sent = true;
						steps.forEach( function ( part ) { part.hidden = true; } );
						done.querySelector( 'p' ).textContent = data.message;
						done.hidden = false;
						quote.classList.add( 'is-sent' );
						scroll.scrollTop = 0;
						done.focus();
					} );
				} )
				.catch( function () { report( form.dataset.error ); } )
				.finally( function () {
					busy = send.disabled = back.disabled = false;
					label.textContent = step ? label.dataset.send : label.dataset.next;
				} );
		} );
		if ( '#request-quote' === window.location.hash ) { logoDone.then( function () { openQuote(); } ); }
	}

	let page = new AbortController();
	startPage( page.signal );

	/*
	 * Page changes without a reload: the new page is fetched and only its content is replaced.
	 * Header, footer, map and floating buttons stay. Anything unusual falls back to a normal page load.
	 */
	const main = document.getElementById( 'content' );
	const footer = document.querySelector( '.site-footer' );
	if ( ! main || ! footer || ! window.fetch || ! window.DOMParser || window.self !== window.top ) { return; }

	const root = document.documentElement;
	const LIFETIME = document.body.classList.contains( 'logged-in' ) ? 60000 : 300000;
	const cache = new Map();
	const positions = new Map();
	const strip = function ( url ) { return url.href.split( '#' )[ 0 ]; };
	let shown = strip( window.location );
	let key = ( window.history.state && window.history.state.key ) || Date.now();
	let visit = 0;

	const progress = document.createElement( 'div' );
	progress.className = 'page-progress';
	const announcer = document.createElement( 'p' );
	announcer.className = 'screen-reader-text';
	announcer.setAttribute( 'role', 'status' );
	document.body.append( progress, announcer );

	const get = function ( url ) {
		const known = cache.get( url );
		if ( known && Date.now() - known.time < LIFETIME ) { return known.page; }
		const request = fetch( url, { credentials: 'same-origin', headers: { Accept: 'text/html' } } ).then( function ( res ) {
			if ( res.status >= 500 || ! ( res.headers.get( 'content-type' ) || '' ).includes( 'text/html' ) || new URL( res.url ).origin !== window.location.origin ) {
				throw new Error( 'not a page' );
			}
			return res.text().then( function ( html ) { return { html: html, url: strip( new URL( res.url ) ) }; } );
		} );
		cache.set( url, { page: request, time: Date.now() } );
		request.catch( function () { cache.delete( url ); } );
		return request;
	};

	/* The address of a link that can be opened without a reload, otherwise null. */
	const internal = function ( link ) {
		if ( ! link || ! link.href || link.closest( '#wpadminbar' ) || link.hasAttribute( 'download' ) || ( link.target && '_self' !== link.target ) ) { return null; }
		const url = new URL( link.href );
		if ( url.origin !== window.location.origin || /^\/wp-|\/feed\/?$|\.[a-z0-9]{2,5}$/i.test( url.pathname ) || /(preview|nonce|replytocom)/i.test( url.search ) ) { return null; }
		return url;
	};

	const file = function ( el ) { return el.getAttribute( 'src' ) || el.getAttribute( 'href' ); };
	const files = function ( doc, what ) { return Array.from( doc.querySelectorAll( what ) ); };

	/* Cloudflare hides email addresses and restores them with a script that only runs on a full page load. */
	const showEmails = function ( next ) {
		const read = function ( code ) {
			const byte = function ( i ) { return parseInt( code.substr( i, 2 ), 16 ); };
			let text = '';
			for ( let i = 2; i < code.length; i += 2 ) { text += '%' + ( '0' + ( byte( i ) ^ byte( 0 ) ).toString( 16 ) ).slice( -2 ); }
			return decodeURIComponent( text );
		};
		files( next, 'a[href*="/cdn-cgi/l/email-protection#"]' ).forEach( function ( el ) { el.setAttribute( 'href', 'mailto:' + read( el.getAttribute( 'href' ).split( '#' )[ 1 ] ) ); } );
		files( next, '.__cf_email__[data-cfemail]' ).forEach( function ( el ) { el.replaceWith( read( el.dataset.cfemail ) ); } );
		files( next, 'script[src*="/cdn-cgi/"]' ).forEach( function ( el ) { el.remove(); } );
	};

	/* True when the new page needs another script, or the site has been updated since this page was opened. */
	const needsReload = function ( next ) {
		const scripts = files( document, 'script[src]' ).map( file );
		return ! next.getElementById( 'content' ) || ! next.querySelector( '.site-footer' ) || next.querySelector( '#content script:not([type="application/ld+json"])' ) ||
			files( next, 'script[src]' ).some( function ( el ) { return ! scripts.includes( file( el ) ); } ) ||
			files( next, 'link[rel="stylesheet"][id]' ).some( function ( el ) {
				const old = document.getElementById( el.id );
				return old && file( old ) !== file( el );
			} );
	};

	/* Some pages have a stylesheet of their own (WordPress blocks). It is loaded before the page is shown. */
	const loadStyles = function ( next ) {
		const present = files( document, 'link[rel="stylesheet"]' ).map( file );
		const own = document.getElementById( 'devsign-css' );
		return Promise.all( files( next, 'link[rel="stylesheet"]' ).filter( function ( el ) { return ! present.includes( file( el ) ); } ).map( function ( el ) {
			return new Promise( function ( resolve ) {
				el.onload = el.onerror = resolve;
				if ( own ) { own.before( el ); } else { document.head.append( el ); }
			} );
		} ) );
	};

	const replace = function ( next ) {
		page.abort();
		page = new AbortController();

		const meta = 'link[rel="canonical"], link[rel="shortlink"], meta[name="description"], meta[name="robots"], meta[property], meta[name^="twitter:"], script[type="application/ld+json"]';
		document.title = next.title;
		document.head.querySelectorAll( meta ).forEach( function ( el ) { el.remove(); } );
		document.head.append.apply( document.head, Array.from( next.head.querySelectorAll( meta ) ) );
		next.querySelectorAll( 'style[id]' ).forEach( function ( style ) {
			const old = document.getElementById( style.id );
			if ( ! old ) { document.head.append( style ); } else if ( old.textContent !== style.textContent ) { old.textContent = style.textContent; }
		} );

		const support = document.body.classList.contains( 'customize-support' ) ? 'customize-support' : 'no-customize-support';
		document.body.className = next.body.className;
		document.body.classList.replace( 'no-customize-support', support );

		// Menus stay in place; only the marking of the current page changes.
		document.querySelectorAll( '[id^="menu-item-"]' ).forEach( function ( item ) {
			const other = next.getElementById( item.id );
			if ( ! other ) { return; }
			item.className = other.className;
			const link = item.querySelector( 'a' );
			if ( other.querySelector( 'a[aria-current]' ) === other.querySelector( 'a' ) ) { link.setAttribute( 'aria-current', 'page' ); } else { link.removeAttribute( 'aria-current' ); }
		} );

		// "Edit page" in the admin bar follows the page.
		const bar = document.getElementById( 'wp-admin-bar-root-default' );
		const edit = document.getElementById( 'wp-admin-bar-edit' );
		const nextEdit = next.getElementById( 'wp-admin-bar-edit' );
		if ( edit && nextEdit ) { edit.replaceWith( nextEdit ); } else if ( edit ) { edit.remove(); } else if ( bar && nextEdit ) { bar.append( nextEdit ); }

		while ( main.nextElementSibling && main.nextElementSibling !== footer ) { main.nextElementSibling.remove(); }
		const nextMain = next.getElementById( 'content' );
		const after = [];
		for ( let el = nextMain.nextElementSibling; el && ! el.matches( '.site-footer' ); el = el.nextElementSibling ) { after.push( el ); }
		main.className = nextMain.className;
		main.replaceChildren.apply( main, Array.from( nextMain.childNodes ) );
		footer.before.apply( footer, after );
	};

	const target = function ( hash ) {
		try { return hash.length > 1 ? document.getElementById( decodeURIComponent( hash.slice( 1 ) ) ) : null; } catch ( e ) { return null; }
	};

	/* Smooth scrolling is meant for links within a page, not for arriving on one. */
	const arriveAt = function ( hash, y ) {
		const el = target( hash );
		if ( undefined === y && el ) { el.scrollIntoView( { behavior: 'instant' } ); } else { window.scrollTo( { top: y || 0, behavior: 'instant' } ); }
	};

	/**
	 * @param {URL}    url  Address.
	 * @param {number} back Scroll position when returning through the browser history.
	 */
	const open = function ( url, back ) {
		const mine = ++visit;
		const returning = undefined !== back;
		const slow = window.setTimeout( function () { progress.classList.add( 'is-loading' ); root.setAttribute( 'aria-busy', 'true' ); }, 120 );
		const done = function () {
			window.clearTimeout( slow );
			if ( mine === visit ) { progress.classList.remove( 'is-loading' ); root.removeAttribute( 'aria-busy' ); }
		};
		const reload = function () { if ( returning ) { window.location.reload(); } else { window.location.assign( url.href ); } };
		return get( strip( url ) ).then( function ( result ) {
			if ( mine !== visit ) { return; }
			const next = new DOMParser().parseFromString( result.html, 'text/html' );
			// A parsed page shows what is meant for visitors without JavaScript.
			next.querySelectorAll( 'noscript' ).forEach( function ( el ) { el.remove(); } );
			showEmails( next );
			if ( needsReload( next ) ) { reload(); return; }
			return loadStyles( next ).then( function () { return change( next, result ); } );
		} ).catch( function () { if ( mine === visit ) { reload(); } } ).finally( done );
		function change( next, result ) {
			const swap = function () {
				if ( mine !== visit ) { return; }
				if ( ! returning ) {
					positions.set( key, window.scrollY );
					key = Date.now();
					window.history.pushState( { key: key }, '', result.url + url.hash );
				}
				shown = result.url;
				replace( next );
				arriveAt( url.hash, back );
				startPage( page.signal );
				main.focus( { preventScroll: true } );
				announcer.textContent = document.title;
				window.setTimeout( function () { if ( ! saving ) { ahead( document.querySelector( '.site-header a[rel="home"]' ) ); } }, 800 );
				document.dispatchEvent( new CustomEvent( 'devsign:page', { detail: { url: result.url } } ) );
			};
			if ( document.startViewTransition && ! reduced && 'visible' === document.visibilityState ) {
				const fade = document.startViewTransition( swap );
				fade.ready.catch( function () {} );
				fade.finished.catch( function () {} );
				return fade.updateCallbackDone;
			}
			swap();
		}
	};

	// Our Work: show one type of project.
	document.addEventListener( 'click', function ( e ) {
		const button = e.target.closest( '[data-work-filter]' );
		if ( ! button ) { return; }
		const kind = button.dataset.workFilter;
		button.parentNode.querySelectorAll( 'button' ).forEach( function ( b ) { b.setAttribute( 'aria-pressed', b === button ? 'true' : 'false' ); } );
		document.querySelectorAll( '.work__grid [data-kind]' ).forEach( function ( card ) { card.hidden = !! kind && card.dataset.kind !== kind; } );
	} );

	document.addEventListener( 'click', function ( e ) {
		if ( e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) { return; }
		const link = e.target.closest( 'a' );
		const url = internal( link );
		if ( ! url ) { return; }
		if ( nav && nav.contains( link ) ) { nav.classList.add( 'is-leaving' ); }
		if ( strip( url ) === shown ) {
			// Already on this page: links to a section are handled by the browser, others go to the top.
			if ( ! url.hash ) { e.preventDefault(); visit++; window.scrollTo( { top: 0, behavior: reduced ? 'auto' : 'smooth' } ); }
			return;
		}
		e.preventDefault();
		open( url );
	} );
	if ( nav ) {
		// A dropdown that was clicked stays hidden until the mouse moves elsewhere or the menu is used again.
		const back = function () { nav.classList.remove( 'is-leaving' ); };
		document.addEventListener( 'pointermove', function ( e ) { if ( e.target !== root && ! nav.contains( e.target ) ) { back(); } }, { passive: true } );
		nav.addEventListener( 'focusin', back );
	}

	// Searches and other plain GET forms.
	document.addEventListener( 'submit', function ( e ) {
		const box = e.target;
		if ( e.defaultPrevented || 'get' !== box.method || box.closest( '#wpadminbar' ) ) { return; }
		const url = new URL( box.action );
		if ( url.origin !== window.location.origin || /^\/wp-/.test( url.pathname ) ) { return; }
		e.preventDefault();
		url.search = new URLSearchParams( new FormData( box ) ).toString();
		open( url );
	} );

	/* Back and forward, including the scroll position */
	window.history.replaceState( Object.assign( {}, window.history.state, { key: key } ), '' );
	let lastY = window.scrollY;
	window.addEventListener( 'scroll', function () { lastY = window.scrollY; }, { passive: true } );
	window.addEventListener( 'popstate', function ( e ) {
		const here = strip( window.location );
		if ( ! e.state || ! e.state.key ) {
			// A link to a section of this page was followed.
			if ( here === shown ) { positions.set( key, lastY ); key = Date.now(); window.history.replaceState( { key: key }, '' ); return; }
		} else {
			positions.set( key, lastY );
			key = e.state.key;
		}
		const y = positions.get( key );
		if ( here === shown ) { visit++; arriveAt( window.location.hash, y ); return; }
		open( new URL( window.location.href ), y || 0 );
	} );
	const manual = function () { window.history.scrollRestoration = 'manual'; };
	if ( 'complete' === document.readyState ) { manual(); } else { window.addEventListener( 'load', manual ); }
	window.addEventListener( 'pageshow', function ( e ) { if ( e.persisted ) { manual(); } } );
	// After a real reload the browser restores the position itself.
	window.addEventListener( 'pagehide', function () { window.history.scrollRestoration = 'auto'; } );

	/* Pages are fetched ahead: as soon as a link is pointed at or touched, and the main menu when the browser is idle. */
	const saving = navigator.connection && ( navigator.connection.saveData || /2g/.test( navigator.connection.effectiveType || '' ) );
	const ahead = function ( link ) {
		const url = internal( link );
		return url && strip( url ) !== shown ? get( strip( url ) ).catch( function () {} ) : Promise.resolve();
	};
	if ( ! saving ) {
		let resting = 0;
		document.addEventListener( 'pointerover', function ( e ) {
			window.clearTimeout( resting );
			const link = 'mouse' === e.pointerType && e.target.closest( 'a' );
			if ( link ) { resting = window.setTimeout( ahead, 50, link ); }
		}, { passive: true } );
		document.addEventListener( 'pointerdown', function ( e ) { ahead( e.target.closest( 'a' ) ); }, { passive: true } );
		document.addEventListener( 'focusin', function ( e ) { if ( e.target.matches( 'a:focus-visible' ) ) { ahead( e.target ); } } );
		window.addEventListener( 'load', function () {
			window.setTimeout( function () {
				// One after another, so that the server is never busy with several at once.
				Array.from( document.querySelectorAll( '.site-nav__list > li > a, .site-header a[rel="home"]' ) ).reduce( function ( queue, link ) {
					return queue.then( function () { return ahead( link ); } );
				}, Promise.resolve() );
			}, 1200 );
		} );
	}
}() );
