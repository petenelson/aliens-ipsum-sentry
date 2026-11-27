/**
 * Aliens Ipsum theme behaviour.
 * - Prints generated paragraphs in sequence on the CRT monitor.
 * - Copy text / Copy HTML buttons.
 * - Motion tracker range readout.
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* ---- Readout counters ---------------------------------------------- */

	// Count each [data-ai-count] readout from its start value to its final value
	// while the paragraphs print in. Integers keep three digits like the sentry.
	function runCounters( monitor, paragraphCount ) {
		var duration = 200 + paragraphCount * 160 + 550;

		monitor.querySelectorAll( '[data-ai-count]' ).forEach( function ( el ) {
			var target = parseFloat( el.getAttribute( 'data-ai-count' ) ) || 0;
			var from = parseFloat( el.getAttribute( 'data-ai-from' ) || '0' );
			var decimals = parseInt( el.getAttribute( 'data-ai-decimals' ) || '0', 10 );
			var start = null;

			function format( n ) {
				return decimals ? n.toFixed( decimals ) : String( Math.round( n ) ).padStart( 3, '0' );
			}

			function frame( now ) {
				if ( start === null ) {
					start = now;
				}
				var t = Math.min( 1, ( now - start ) / duration );
				el.textContent = format( from + ( target - from ) * t );
				if ( t < 1 ) {
					requestAnimationFrame( frame );
				}
			}

			el.textContent = format( from );
			requestAnimationFrame( frame );
		} );
	}

	/* ---- Monitor -------------------------------------------------------- */

	document.querySelectorAll( '.ai-monitor' ).forEach( function ( monitor ) {
		var output = monitor.querySelector( '.anyipsum-output' );
		var toast = monitor.querySelector( '.ai-monitor__toast' );
		var toastTimer;

		if ( ! output ) {
			return;
		}

		if ( ! reduceMotion ) {
			output.querySelectorAll( 'p' ).forEach( function ( p, i ) {
				p.style.setProperty( '--ai-i', i );
			} );
			monitor.classList.add( 'is-printing' );
			runCounters( monitor, output.querySelectorAll( 'p' ).length );
		}

		// Bring the results into view after a submit, but only when they are below the fold.
		var rect = monitor.getBoundingClientRect();
		if ( rect.top > window.innerHeight * 0.8 ) {
			monitor.scrollIntoView( { behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' } );
		}

		function getPayload( kind ) {
			var paragraphs = Array.prototype.map.call( output.querySelectorAll( 'p' ), function ( p ) {
				return kind === 'html' ? '<p>' + p.innerHTML.trim() + '</p>' : p.textContent.trim();
			} );
			return paragraphs.join( kind === 'html' ? '\n' : '\n\n' );
		}

		function fallbackCopy( text ) {
			var ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.setAttribute( 'readonly', '' );
			ta.style.position = 'fixed';
			ta.style.opacity = '0';
			document.body.appendChild( ta );
			ta.select();
			var ok = false;
			try {
				ok = document.execCommand( 'copy' );
			} catch ( e ) {}
			document.body.removeChild( ta );
			return ok ? Promise.resolve() : Promise.reject();
		}

		function say( message ) {
			if ( ! toast ) {
				return;
			}
			toast.textContent = message;
			toast.classList.add( 'is-visible' );
			clearTimeout( toastTimer );
			toastTimer = setTimeout( function () {
				toast.classList.remove( 'is-visible' );
			}, 1800 );
		}

		monitor.querySelectorAll( '[data-ai-copy]' ).forEach( function ( button ) {
			var original = button.textContent;

			button.addEventListener( 'click', function () {
				var kind = button.getAttribute( 'data-ai-copy' );
				var text = getPayload( kind );
				var copy = navigator.clipboard && window.isSecureContext
					? navigator.clipboard.writeText( text )
					: fallbackCopy( text );

				copy.then( function () {
					button.textContent = 'Copied';
					button.classList.add( 'is-done' );
					say( kind === 'html' ? 'HTML copied. Five by five.' : 'Text copied. Five by five.' );
					setTimeout( function () {
						button.textContent = original;
						button.classList.remove( 'is-done' );
					}, 1800 );
				} ).catch( function () {
					say( 'Copy failed. Select the text manually.' );
				} );
			} );
		} );
	} );

	/* ---- Motion tracker -------------------------------------------------- */

	// A ping pulse sweeps out from the operator. Each contact lights up as the
	// pulse reaches it, then fades. Contacts creep closer every ping and the
	// band shows the range to the nearest one.
	document.querySelectorAll( '.ai-tracker' ).forEach( function ( tracker ) {
		var svg = tracker.querySelector( '.ai-tracker__svg' );
		var pulse = tracker.querySelector( '.ai-tracker__pulse' );
		var wake = tracker.querySelector( '.ai-tracker__wake' );
		var blipEls = tracker.querySelectorAll( '.ai-blip' );
		var mEl = tracker.querySelector( '[data-ai-tracker-m]' );
		var cmEl = tracker.querySelector( '[data-ai-tracker-cm]' );
		var femsEl = tracker.querySelector( '[data-ai-tracker-fems]' );
		var cxEl = tracker.querySelector( '[data-ai-tracker-cx]' );

		if ( reduceMotion || ! svg || ! pulse || ! blipEls.length ) {
			return;
		}

		var CX = 160, CY = 212, R_MIN = 62, R_MAX = 182, PULSE_END = 215;
		var MAX_RANGE = 30; // metres at the outer arc
		var PERIOD = 1700;  // ms between pings
		var visible = true;
		var lastPing = null;
		var lastFrame = null;

		function spawn( blip ) {
			blip.range = 22 + Math.random() * 8;
			blip.angle = 25 + Math.random() * 130;
			blip.speed = 0.9 + Math.random() * 1.4; // metres per ping
			blip.glow = 0;
			blip.lit = false;
		}

		var blips = Array.prototype.map.call( blipEls, function ( el ) {
			var b = { el: el };
			spawn( b );
			return b;
		} );

		function radiusFor( range ) {
			return R_MIN + ( range / MAX_RANGE ) * ( R_MAX - R_MIN );
		}

		function place( b ) {
			var r = radiusFor( b.range );
			var t = b.angle * Math.PI / 180;
			b.el.setAttribute( 'cx', ( CX + r * Math.cos( t ) ).toFixed( 1 ) );
			b.el.setAttribute( 'cy', ( CY - r * Math.sin( t ) ).toFixed( 1 ) );
		}

		function pad( n, len ) {
			return String( n ).padStart( len, '0' );
		}

		function updateBand() {
			var nearest = Math.min.apply( null, blips.map( function ( b ) { return b.range; } ) );
			var whole = Math.floor( nearest );
			mEl.textContent = pad( whole, 2 );
			cmEl.textContent = pad( Math.floor( ( nearest - whole ) * 100 ), 2 );
			if ( femsEl ) {
				femsEl.textContent = 'FE.M.S. 0.0' + pad( Math.floor( Math.random() * 100 ), 2 ) + '.' + pad( Math.floor( Math.random() * 100 ), 2 );
			}
			if ( cxEl && Math.random() < 0.35 ) {
				cxEl.textContent = 'CX. ' + pad( 40 + Math.floor( Math.random() * 30 ), 2 ) + '/' + pad( 20 + Math.floor( Math.random() * 15 ), 2 ) + '.' + pad( Math.floor( Math.random() * 10 ), 2 );
			}
		}

		function ping() {
			blips.forEach( function ( b ) {
				b.range -= b.speed;
				b.lit = false;
				b.angle += ( Math.random() - 0.5 ) * 6;
				if ( b.range < 1.5 ) {
					spawn( b );
				}
				place( b );
			} );
			updateBand();
		}

		function frame( now ) {
			if ( ! visible ) {
				lastFrame = null;
				return;
			}
			if ( lastPing === null ) {
				lastPing = now;
				ping();
			}
			var dt = lastFrame === null ? 16 : now - lastFrame;
			lastFrame = now;

			var t = ( now - lastPing ) / PERIOD;
			if ( t >= 1 ) {
				lastPing = now;
				t = 0;
				ping();
			}

			// Pulse covers the dome in the first 65% of the cycle.
			var p = Math.min( 1, t / 0.65 );
			var r = R_MIN + ( PULSE_END - R_MIN ) * p;
			var fade = p >= 1 ? 0 : 1 - p * 0.55;
			pulse.setAttribute( 'r', r.toFixed( 1 ) );
			pulse.setAttribute( 'opacity', fade.toFixed( 2 ) );
			if ( wake ) {
				wake.setAttribute( 'r', Math.max( R_MIN, r - 8 ).toFixed( 1 ) );
				wake.setAttribute( 'opacity', ( fade * 0.22 ).toFixed( 3 ) );
			}

			blips.forEach( function ( b ) {
				if ( ! b.lit && r >= radiusFor( b.range ) ) {
					b.lit = true;
					b.glow = 1;
				}
				b.glow = Math.max( 0, b.glow - dt / 1500 );
				b.el.setAttribute( 'opacity', ( b.glow * b.glow ).toFixed( 3 ) );
			} );

			requestAnimationFrame( frame );
		}

		blips.forEach( function ( b ) {
			place( b );
			b.el.setAttribute( 'opacity', '0' );
		} );

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				var wasVisible = visible;
				visible = entries[ 0 ].isIntersecting && ! document.hidden;
				if ( visible && ! wasVisible ) {
					requestAnimationFrame( frame );
				}
			} ).observe( tracker );
		}

		document.addEventListener( 'visibilitychange', function () {
			var wasVisible = visible;
			visible = ! document.hidden;
			if ( visible && ! wasVisible ) {
				requestAnimationFrame( frame );
			}
		} );

		requestAnimationFrame( frame );
	} );
}() );
