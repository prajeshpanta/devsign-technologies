/*
 * Client reviews on a globe. The globe turns to the client whose review is shown; photos can be hovered, clicked and
 * reached with the keyboard, and the globe can be dragged. It is drawn on a plain 2D canvas, so it looks the same with
 * and without a graphics card. main.js changes pages without a reload, so the section starts again on each of them.
 *
 * The map comes from cobe 2.2.1, https://github.com/shuding/cobe, MIT License, Copyright (c) 2021 Shu Ding.
 */
( function () {
	'use strict';

	/* Points spread evenly over the sphere; one bit for each says whether it is on land. */
	const POINTS = 18000;
	const LAND = '////////////7///t7f21tbb2vtbb2vrbe2trb21pLb21pJeWtdLentJL+ntLb28BpfwdnZezpvbuTNrb+LN7LnZvbd/9vbe9tvbv/t7f//v79/tvbc/9/f/9t7f//t7f3/v/f/tvb8/9///9tT/n9vfd2/u/8/t7b83tbfn9tbfn9rbf3Nq70/t/bs1tffn9tTdn5r7d2dq7k/tqTk5NWfm3NTcnZazc2ZK7s7piTk7LWfn/NTcnZMTc2ZKzs75CTkzL2fm3IycnZMTc3Zezs75OTk7b2fk/LycnbdTcnbezs75eTk7b6fk7LycnbNzcnbOzsr5eTk7Z+fl7LyclbPzcnZOzsvZOTk7Z2fl7JydlZPzcnZOzsvZYTsrJ+fl7JydlbPDclZOzsrZMTsrJ8flrJycl7NjclbOTorZMTkqZ8flrJycFbNjclZOzsrZMTkvJ6fFrJycF7NjckZMzorZeTknJkfFrJycFRPzck5MjsoZeTkjJmfFrJyclbOzckZMjMoZeTknJ2fljJwclROyYkZOjspZOTknI2bljIwYlROyck5GzsoZOTEiI2TFjIyYlRNyck5OysoZGTEiJ2TFjJyYlZNyYl5MyIhZGTEnJuXErJyQFbMyYl5OyIhZGTEvJuXErIiQF7MyYl5MyIhZGSErJmXkrJiUF7MyQlZMyshZOSEvJmXErJiUlZNyQlZMyshZOSkvJ2WErJyUlZNyUlZOyshZOSkrJ2WkrJyUkbNyUlZOykhZOSkpZ+WkpJyUlZJyUlJOykhJOSkpZ+WkpJyUlZJyUlJKykhBOSkpZcWkpJyUlYJyUlKKikhJOSkpBeWkpJyUkZJyUlIKikhJKSkrBeWgpJSUl5JyUFJKykhJOSgrJeWgpJQUh5JSUFJKykBJKSkqJaWgpJSVg5JyUFZKykBJKSsqJSWopJSUiZJSFlRKSkRJKSkDJaWorJSUiZJSEhbKSlBJCSkTJSUgKJSUgJISEhbKSkBYCQlDJaUgKJSUgJISEqbKSkBQKClDJSUgPJSUgKBSEoLKSkBYKAkBZSUkPJSVgKBQEgLKSkBIKAkBZaUgFJSVgKBQEgLCSkBoKCsBAaUoBJSVgJBQFAJCSkEoKAsBIaEoBJSVgNBQFAJCQlEIKCkBIaEoBISUgtBQFAJCQlEICCkBIaEgBISUghAQUAJCQ1EICCgFISEgBISGohBQUgJCU0gICgkFISgkBISkohAUUgJCU0gICklFIagkBIWkgBAU0oJCUEgJCk1FISikBIWikBAUkoJCUEkJCk0BISgkBYWgkBAUkgJCUEkJCkUBoSgkBYSgkhYUigJCUUgKCEEFISgkBYSgkBYQigJSUUkKAEElKCgEBYCikBQQggpSUQkKAEElKQgEBaCiEhQAggpQEQgKQEElKAAEFaCiEhQAggJQEQgKQEElKAAEFaCiEBQAggpQEQgKQEUlKAAUFaCiUBSAggpQESgqQEUhqAAFFaAiEBSAigJQESoqQEUBKAAFBaIiEBSAigJQESoqQEUhKAABBaAiFFSAigJQACoKREUoqBABBaAiVFSIikJQASpKQMUoqBAVJaJAVBSIilBQIQpKRMEoqBAVJaJAVJSAghFQIQpKQMGoKAAFIaBAFJSAglFRIQpCQIUoKAEFI6AAFIyAglFQAgpGQIUoKAEFo6AAFISAClFQAipGQIEoKAEVo6AAFISAClFQAipGRAEoCAEFoqAEFIyAAlBQAgpCQQEoGAEFoqAEFISCAlAwAgpAQQEoCAEFoKAEFISCAlAwAgpAQYEoCAEFoCAEFIiCAlEQAgpAQYEoCAUFoCAEFIiCQlEQAgpAQYkoAAUFoiAEFIiCQlEAAgpAQYkoEAWFoiBEFICCQlEgCgpAQYkoAAWFoiBEFICCQlEgCgpEQYgoEAWFokBUFIiCUlEgCgpFAYgoEAWFokBEFIgCUlEgCgpFgYgoEAWFokBEFIgCEFEgCgpFgYgoEAWgokBEFIgCEVEgCghFgYgoEAWiokBEFIoCEVEgKghFgYgoEAUiokBUFIoDEVEgKgRFgYgoEAUiokBUAIoCEVEgKgREgagoEAUiokBUCIoCEVEgKkREgagwFAUCokBUCIoCEVEgCgREgagQFAUiokBUCIgCEXEgCgREgagQEAUiokBUCIgCETEgCgREgagQEAUi4kAUCIgCESEgCgREgagQEAUiYkAUCIgCUSEgCgREgSgQEAUiYkAUCIgCUSEgCgTEgCgQEAUiQkAUCIgCUSAgCkTEgCgQEAUiQkAUCIgAUSAgCgSEgCgQEAEiQAAUCIgAUCAgCkSEACgQEAEiQAAUCIgBECAACkSEAAgQAAEgQAAUAIgBUCAAAgCAAAgQAAEgQAAEAAABECAEAkCAAAgAAAEgQAgEAAABECAAAkCAAAgAAAMgQAgEAAABEAAAAgCAEAgAAAAgAAAEAAAAEAAAAgAAEAgAAAAgAAAEAAAgEAAAAgAAEAgAAAIgAAAEAAAAEAAAAgAAEAgAAAIgAAAEAAAAEAAABAAAAAgAAAAgAAgAAAAAEAAAAAAAAAgAAAAAAAgAAAAAEAAAAAAAEAgAAAAgAAAAAAAAEAAAAEAAAAgAAAAgAAAAAAAAEAAAAEAAAAgAAAAgAAAAAAAAEAAAAEAAAAAAAAAgAAAAAAAAEAAAAEAAAAAAAAAgAAAAAAAAAAAAAEAAAAAAAQAAAAAAgAAAAAAAAAAAAAAAAQAAAAAAgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAgQAAAAAAAECAAAEAIAAAQACAgBACAiJQQECJSQkBICAkZKSElZaSEnJSQk3JSUl5KSEl5aS0v7aWlvLSWlvfSel7eS8v7eS0/7+f1/fyen/fz837+38//+X///+////3/////////////////////////////';
	const land = ( function () {
		const bits = window.atob( LAND );
		const list = [];
		for ( let i = 0; i < POINTS; i++ ) {
			if ( ! ( bits.charCodeAt( i >> 3 ) & 1 << ( i & 7 ) ) ) { continue; }
			const y = 1 - ( 2 * i + 1 ) / POINTS;
			const r = Math.sqrt( 1 - y * y );
			const a = i * Math.PI * ( 3 - Math.sqrt( 5 ) );
			list.push( r * Math.cos( a ), y, r * Math.sin( a ) );
		}
		return new Float32Array( list );
	} )();

	const init = function ( signal ) {
		const root = document.querySelector( '[data-reviews]' );
		const box = root && root.querySelector( '[data-globe]' );
		if ( ! box ) { return; }

		const RADIUS = 0.8; // Of half the canvas; the circle in the stylesheet has the same size.
		const THETA = 0.3; // Tilt towards the visitor.
		const TURN = 1200;
		const INTERVAL = 6000;
		const HOLD = 12000; // After a click the review stays this long.
		const TAU = Math.PI * 2;
		const motion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		const host = box.querySelector( '[data-globe-canvas]' );
		const cards = Array.from( root.querySelectorAll( '[data-review]' ) );
		const stack = root.querySelector( '[data-review-stack]' );
		const number = root.querySelector( '[data-review-number]' );
		const grid = root.querySelector( '.reviews__grid' );
		const leader = root.querySelector( '.reviews__leader' );
		const line = root.querySelector( '[data-leader-line]' );
		const end = root.querySelector( '[data-leader-end]' );
		const clamp = function ( v ) { return Math.min( 1, Math.max( 0, v ) ); };
		const smooth = function ( t ) { return t * t * ( 3 - 2 * t ); };
		const vector = function ( lat, lng ) {
			const a = lat * Math.PI / 180;
			const o = lng * Math.PI / 180 - Math.PI;
			return [ -Math.cos( a ) * Math.cos( o ), Math.sin( a ), Math.cos( a ) * Math.sin( o ) ];
		};
		const pins = Array.from( box.querySelectorAll( '[data-pin]' ) ).map( function ( el ) {
			const lat = parseFloat( el.dataset.lat );
			const lng = parseFloat( el.dataset.lng );
			return { el: el, index: Number( el.dataset.pin ), lat: lat, lng: lng, v: vector( lat, lng ) };
		} );
		const pinOf = function ( index ) { return pins.find( function ( pin ) { return pin.index === index; } ); };

		/* Photos of clients in the same region would cover each other: move them apart; a dot on the map keeps the real place */
		const separate = function ( gap ) {
			pins.forEach( function ( pin ) { pin.v = vector( pin.lat, pin.lng ); } );
			for ( let round = 0; round < 80; round++ ) {
				let moved = false;
				pins.forEach( function ( a, i ) {
					pins.slice( i + 1 ).forEach( function ( b, j ) {
						const angle = Math.acos( Math.min( 1, a.v[ 0 ] * b.v[ 0 ] + a.v[ 1 ] * b.v[ 1 ] + a.v[ 2 ] * b.v[ 2 ] ) );
						if ( angle >= gap - 0.002 ) { return; }
						moved = true;
						// The same city twice has no direction of its own, so every pair gets a different one.
						const spin = ( i * 7 + j * 3 + 1 ) * 2.4;
						const push = angle > 0.001 ? b.v.map( function ( n, k ) { return n - a.v[ k ]; } ) : [ Math.cos( spin ), Math.sin( spin ), Math.cos( spin * 1.7 ) ];
						const size = Math.hypot( push[ 0 ], push[ 1 ], push[ 2 ] );
						const step = ( gap - angle ) / 2 / size;
						[ [ a, -step ], [ b, step ] ].forEach( function ( side ) {
							const next = side[ 0 ].v.map( function ( n, k ) { return n + push[ k ] * side[ 1 ]; } );
							const length = Math.hypot( next[ 0 ], next[ 1 ], next[ 2 ] );
							side[ 0 ].v = next.map( function ( n ) { return n / length; } );
						} );
					} );
				} );
				if ( ! moved ) { break; }
			}
		};

		/* The rotation that brings a photo to the front, the short way round */
		const facing = function ( pin ) {
			const angle = Math.atan2( -pin.v[ 0 ], pin.v[ 2 ] );
			return angle + TAU * Math.round( ( phi - angle ) / TAU );
		};

		const canvas = document.createElement( 'canvas' );
		const pen = canvas.getContext( '2d' );
		let phi = 0;
		let size = 0;
		let half = 0;
		let anchor = null;
		let active = 0;
		let turn = null;
		let speed = 0;
		let drag = null;
		let dragged = false;
		let rest = { x: -99, y: -99 };
		let hovering = false;
		let focused = false;
		let heldUntil = 0;
		let onScreen = false;
		let frame = 0;
		let last = 0;
		let timer = 0;

		const show = function ( index ) {
			if ( index === active ) { return; }
			active = index;
			cards.forEach( function ( card, i ) { card.classList.toggle( 'is-active', i === index ); } );
			if ( number ) { number.textContent = String( index + 1 ); }
			mark();
		};
		const mark = function () {
			const current = pinOf( active ) || pins[ 0 ];
			pins.forEach( function ( pin ) {
				pin.el.classList.toggle( 'is-active', pin.index === active );
				pin.el.tabIndex = pin === current ? 0 : -1;
				if ( pin.index === active ) { pin.el.setAttribute( 'aria-current', 'true' ); } else { pin.el.removeAttribute( 'aria-current' ); }
			} );
			kick();
		};
		const go = function ( index, arrive ) {
			const pin = pinOf( index );
			speed = 0;
			turn = null;
			if ( ! pin || motion.matches ) {
				if ( pin ) { phi = facing( pin ); }
				show( index );
				kick();
				return;
			}
			turn = { from: phi, to: facing( pin ), start: performance.now(), index: index };
			if ( ! arrive ) { show( index ); }
			kick();
		};
		const hold = function () {
			heldUntil = performance.now() + HOLD;
			plan();
		};

		/* One review after the other, while nobody uses the section */
		const plan = function () {
			window.clearTimeout( timer );
			const auto = '1' === root.dataset.autoplay && ! motion.matches && cards.length > 1 && onScreen && ! document.hidden && ! hovering && ! focused && ! drag;
			stack.setAttribute( 'aria-live', auto ? 'off' : 'polite' );
			if ( ! auto ) { return; }
			timer = window.setTimeout( function () {
				go( ( active + 1 ) % cards.length, true );
				plan();
			}, Math.max( INTERVAL, heldUntil - performance.now() ) );
		};

		const place = function () {
			const cp = Math.cos( phi );
			const sp = Math.sin( phi );
			const ct = Math.cos( THETA );
			const st = Math.sin( THETA );
			const r = RADIUS * 1.05;
			let tip = null;
			pins.forEach( function ( pin ) {
				const v = pin.v;
				const x = ( ( cp * v[ 0 ] + sp * v[ 2 ] ) * r + 1 ) / 2 * size;
				const y = ( 1 - ( sp * st * v[ 0 ] + ct * v[ 1 ] - cp * st * v[ 2 ] ) * r ) / 2 * size;
				const depth = -sp * ct * v[ 0 ] + st * v[ 1 ] + cp * ct * v[ 2 ];
				const alpha = depth >= 0 ? 0.45 + 0.55 * smooth( clamp( depth / 0.3 ) ) : 0.45 * clamp( 1 + depth * 8 );
				const scale = 0.62 + 0.38 * smooth( clamp( ( depth + 0.2 ) / 0.7 ) );
				const on = pin.index === active;
				pin.depth = depth;
				pin.el.style.opacity = alpha.toFixed( 2 );
				pin.el.style.zIndex = String( ( on ? 100 : 0 ) + Math.round( ( depth + 1 ) * 40 ) );
				pin.el.style.pointerEvents = alpha > 0.4 ? 'auto' : 'none';
				pin.el.style.transform = 'translate(' + x.toFixed( 2 ) + 'px,' + y.toFixed( 2 ) + 'px) translate(-50%,-50%) scale(' + scale.toFixed( 3 ) + ')';
				if ( on ) { tip = { x: x, y: y, depth: depth, gap: half * 1.3 * scale + 7 }; }
			} );
			const visible = !! ( anchor && tip && tip.depth > 0.15 && ! turn );
			leader.classList.toggle( 'is-visible', visible );
			if ( visible ) {
				const x = anchor.globeX + tip.x;
				const y = anchor.globeY + tip.y;
				const far = Math.hypot( anchor.x - x, anchor.y - y ) || 1;
				line.setAttribute( 'x1', x + ( anchor.x - x ) / far * tip.gap );
				line.setAttribute( 'y1', y + ( anchor.y - y ) / far * tip.gap );
				line.setAttribute( 'x2', anchor.x );
				line.setAttribute( 'y2', anchor.y );
				end.setAttribute( 'cx', anchor.x );
				end.setAttribute( 'cy', anchor.y );
			}
		};

		const draw = function ( now ) {
			frame = 0;
			const passed = last ? Math.min( ( now - last ) / 1000, 0.1 ) : 0;
			last = now;
			if ( turn ) {
				const t = clamp( ( now - turn.start ) / TURN );
				phi = turn.from + ( turn.to - turn.from ) * ( t < 0.5 ? 4 * t * t * t : 1 - Math.pow( -2 * t + 2, 3 ) / 2 );
				if ( t > 0.55 ) { show( turn.index ); }
				if ( t >= 1 ) { turn = null; }
			} else if ( ! drag && Math.abs( speed ) > 0.0002 ) {
				phi += speed * passed * 60;
				speed *= Math.pow( 0.92, passed * 60 );
				if ( Math.abs( speed ) <= 0.0002 ) { settle(); }
			}
			paint();
			place();
			if ( onScreen && ! document.hidden && ( turn || drag || Math.abs( speed ) > 0.0002 ) ) { kick(); } else { last = 0; }
		};
		const kick = function () { if ( ! frame && ! signal.aborted ) { frame = window.requestAnimationFrame( draw ); } };

		/* After a drag the photo nearest to the front is shown */
		const settle = function () {
			speed = 0;
			const front = pins.reduce( function ( best, pin ) { return ! best || pin.depth > best.depth ? pin : best; }, null );
			if ( front && front.depth > 0.2 ) { show( front.index ); }
		};

		const measure = function () {
			const width = box.clientWidth;
			if ( ! width ) { return; }
			const g = grid.getBoundingClientRect();
			const b = box.getBoundingClientRect();
			const c = stack.getBoundingClientRect();
			half = pins.length ? pins[ 0 ].el.offsetWidth / 2 : 0;
			const sharp = Math.round( width * Math.min( window.devicePixelRatio || 1, 2 ) );
			if ( canvas.width !== sharp ) { canvas.width = canvas.height = sharp; }
			if ( width !== size ) {
				size = width;
				separate( Math.min( 0.6, half * 2.5 / ( size / 2 * RADIUS ) ) );
				const pin = pinOf( active );
				if ( pin && ! turn && ! drag ) { phi = facing( pin ); }
			}
			anchor = c.left > b.right ? { globeX: b.left - g.left, globeY: b.top - g.top, x: c.left - g.left, y: c.top - g.top + Math.min( 60, c.height / 2 ) } : null;
			kick();
		};

		/* The map: dots in eight strengths, fainter towards the edge, and a green dot for the place of every client */
		const paint = function () {
			if ( ! pen ) { return; }
			const half = canvas.width / 2;
			const r = half * RADIUS;
			const dot = Math.max( 0.6, r * 0.0052 );
			const cp = Math.cos( phi );
			const sp = Math.sin( phi );
			const ct = Math.cos( THETA );
			const st = Math.sin( THETA );
			const groups = [ [], [], [], [], [], [], [], [] ];
			for ( let i = 0; i < land.length; i += 3 ) {
				const depth = -sp * ct * land[ i ] + st * land[ i + 1 ] + cp * ct * land[ i + 2 ];
				if ( depth <= 0.02 ) { continue; }
				const edge = 1 - Math.sqrt( Math.max( 0, 1 - depth * depth ) );
				const level = Math.round( Math.min( 1, 1.4 * Math.sqrt( depth ) * smooth( clamp( edge / 0.45 ) ) ) * 8 );
				if ( level ) { groups[ level - 1 ].push( half + ( cp * land[ i ] + sp * land[ i + 2 ] ) * r, half - ( sp * st * land[ i ] + ct * land[ i + 1 ] - cp * st * land[ i + 2 ] ) * r ); }
			}
			pen.clearRect( 0, 0, canvas.width, canvas.height );
			pen.fillStyle = 'rgb(31,117,173)';
			groups.forEach( function ( dots, level ) {
				pen.globalAlpha = ( level + 1 ) / 8;
				pen.beginPath();
				for ( let i = 0; i < dots.length; i += 2 ) {
					pen.moveTo( dots[ i ] + dot, dots[ i + 1 ] );
					pen.arc( dots[ i ], dots[ i + 1 ], dot, 0, TAU );
				}
				pen.fill();
			} );
			pen.globalAlpha = 1;
			pen.fillStyle = 'rgb(79,209,112)';
			pins.forEach( function ( pin ) {
				const v = vector( pin.lat, pin.lng );
				if ( -sp * ct * v[ 0 ] + st * v[ 1 ] + cp * ct * v[ 2 ] <= 0 ) { return; }
				pen.beginPath();
				pen.arc( half + ( cp * v[ 0 ] + sp * v[ 2 ] ) * r, half - ( sp * st * v[ 0 ] + ct * v[ 1 ] - cp * st * v[ 2 ] ) * r, r * 0.0126, 0, TAU );
				pen.fill();
			} );
		};

		pins.forEach( function ( pin, at ) {
			pin.el.addEventListener( 'pointerenter', function ( e ) {
				// While the globe turns, photos pass under a resting pointer; only a pointer that moves chooses a review.
				if ( 'touch' === e.pointerType || drag || turn || Math.hypot( e.clientX - rest.x, e.clientY - rest.y ) < 12 ) { return; }
				show( pin.index );
			} );
			pin.el.addEventListener( 'click', function () { if ( dragged ) { return; } go( pin.index ); hold(); } );
			pin.el.addEventListener( 'focus', function () { if ( pin.el.matches( ':focus-visible' ) ) { go( pin.index ); } } );
			pin.el.addEventListener( 'keydown', function ( e ) {
				const next = { ArrowRight: at + 1, ArrowLeft: at - 1, Home: 0, End: pins.length - 1 }[ e.key ];
				if ( undefined === next || e.altKey || e.ctrlKey || e.metaKey ) { return; }
				e.preventDefault();
				pins[ ( next + pins.length ) % pins.length ].el.focus( { preventScroll: true } );
			} );
		} );
		root.querySelectorAll( '[data-review-step]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () { go( ( active + Number( button.dataset.reviewStep ) + cards.length ) % cards.length ); hold(); } );
		} );

		box.addEventListener( 'pointerdown', function ( e ) {
			if ( ! e.isPrimary || e.button ) { return; }
			dragged = false;
			speed = 0;
			rest = { x: e.clientX, y: e.clientY };
			drag = { id: e.pointerId, from: e.clientX, x: e.clientX, at: e.timeStamp };
			plan();
		} );
		box.addEventListener( 'pointermove', function ( e ) {
			if ( ! drag || e.pointerId !== drag.id ) { return; }
			if ( ! dragged && Math.abs( e.clientX - drag.from ) < 6 ) { return; }
			if ( ! dragged ) {
				dragged = true;
				turn = null;
				box.setPointerCapture( e.pointerId );
			}
			const delta = ( e.clientX - drag.x ) / size * Math.PI;
			speed = delta / Math.max( 1, e.timeStamp - drag.at ) * 16.7;
			phi += delta;
			drag.x = e.clientX;
			drag.at = e.timeStamp;
			kick();
		} );
		const release = function ( e ) {
			if ( ! drag || e.pointerId !== drag.id ) { return; }
			rest = { x: e.clientX, y: e.clientY };
			const flick = 'pointerup' === e.type && dragged && ! motion.matches && e.timeStamp - drag.at < 90;
			drag = null;
			if ( ! flick ) { speed = 0; }
			if ( dragged ) {
				if ( Math.abs( speed ) <= 0.0002 ) { settle(); }
				hold();
			}
			kick();
			plan();
		};
		box.addEventListener( 'pointerup', release );
		box.addEventListener( 'pointercancel', release );

		/* Swipe the review on a phone */
		let swipe = null;
		stack.addEventListener( 'pointerdown', function ( e ) { swipe = 'mouse' === e.pointerType ? null : { x: e.clientX, y: e.clientY }; } );
		stack.addEventListener( 'pointerup', function ( e ) {
			if ( ! swipe || cards.length < 2 ) { return; }
			const dx = e.clientX - swipe.x;
			if ( Math.abs( dx ) > 40 && Math.abs( dx ) > 1.5 * Math.abs( e.clientY - swipe.y ) ) { go( ( active + ( dx < 0 ? 1 : -1 ) + cards.length ) % cards.length ); hold(); }
			swipe = null;
		} );

		[ box, root.querySelector( '[data-review-cards]' ) ].forEach( function ( el ) {
			el.addEventListener( 'pointerenter', function ( e ) { if ( 'touch' !== e.pointerType ) { hovering = true; plan(); } } );
			el.addEventListener( 'pointerleave', function () { hovering = false; plan(); } );
		} );
		root.addEventListener( 'focusin', function ( e ) { focused = e.target.matches( ':focus-visible' ); plan(); } );
		root.addEventListener( 'focusout', function () { focused = false; plan(); } );
		document.addEventListener( 'visibilitychange', function () { kick(); plan(); }, { signal: signal } );
		window.addEventListener( 'pageshow', kick, { signal: signal } );
		motion.addEventListener( 'change', plan, { signal: signal } );
		// The browser may empty a canvas to save memory.
		canvas.addEventListener( 'contextrestored', kick );

		const seen = new IntersectionObserver( function ( entries ) {
			onScreen = entries[ entries.length - 1 ].isIntersecting;
			kick();
			plan();
		}, { threshold: 0.15 } );
		const sized = new ResizeObserver( measure );
		signal.addEventListener( 'abort', function () {
			seen.disconnect();
			sized.disconnect();
			window.clearTimeout( timer );
			window.cancelAnimationFrame( frame );
		} );

		host.replaceChildren( canvas );
		measure();
		mark();
		// The first picture is there at once, not one frame later.
		paint();
		place();
		sized.observe( grid );
		seen.observe( box );
	};

	let page = new AbortController();
	init( page.signal );
	document.addEventListener( 'devsign:page', function () {
		page.abort();
		page = new AbortController();
		init( page.signal );
	} );
} )();
