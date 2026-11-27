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

	/* ---- Motion tracker readout ---------------------------------------- */

	document.querySelectorAll( '.ai-tracker__range' ).forEach( function ( el ) {
		if ( reduceMotion ) {
			return;
		}
		var range = 24;
		setInterval( function () {
			// They're closing in, then backing off. Repeat.
			range -= Math.ceil( Math.random() * 3 );
			if ( range < 3 ) {
				range = 26 + Math.floor( Math.random() * 6 );
			}
			el.textContent = String( range );
		}, 2400 );
	} );
}() );
