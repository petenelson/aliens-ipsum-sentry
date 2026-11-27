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

	/* ---- Tracker sound ---------------------------------------------------- */

	// Synthesised with Web Audio, no sound files. Browsers only allow audio
	// after a user gesture, so the context is created on the first click.
	var SOUND_KEY = 'aliensIpsumTrackerSound';

	function readSoundPref() {
		try {
			return window.localStorage.getItem( SOUND_KEY ) === 'on';
		} catch ( e ) {
			return false;
		}
	}

	function writeSoundPref( on ) {
		try {
			window.localStorage.setItem( SOUND_KEY, on ? 'on' : 'off' );
		} catch ( e ) {}
	}

	function createTrackerAudio() {
		var AudioCtx = window.AudioContext || window.webkitAudioContext;
		var ctx = null;
		var master = null;
		var echoIn = null;

		function ensure() {
			if ( ctx || ! AudioCtx ) {
				return !! ctx;
			}
			ctx = new AudioCtx();
			master = ctx.createGain();
			master.gain.value = 0.35;
			master.connect( ctx.destination );

			// Short filtered echo for the hollow, ringing tail.
			echoIn = ctx.createGain();
			var delay = ctx.createDelay( 1 );
			var feedback = ctx.createGain();
			var tone = ctx.createBiquadFilter();
			delay.delayTime.value = 0.13;
			feedback.gain.value = 0.32;
			tone.type = 'lowpass';
			tone.frequency.value = 2400;
			echoIn.connect( delay );
			delay.connect( tone );
			tone.connect( feedback );
			feedback.connect( delay );
			tone.connect( master );
			return true;
		}

		function beep( freq, peak, length, echo ) {
			if ( ! ctx || ctx.state !== 'running' ) {
				return;
			}
			var now = ctx.currentTime;
			var env = ctx.createGain();
			env.gain.setValueAtTime( 0.0001, now );
			env.gain.exponentialRampToValueAtTime( peak, now + 0.006 );
			env.gain.exponentialRampToValueAtTime( 0.0001, now + length );
			env.connect( master );
			if ( echo ) {
				env.connect( echoIn );
			}

			[ [ freq, 1 ], [ freq * 2.01, 0.18 ] ].forEach( function ( partial ) {
				var osc = ctx.createOscillator();
				var g = ctx.createGain();
				osc.type = 'sine';
				osc.frequency.setValueAtTime( partial[ 0 ], now );
				g.gain.value = partial[ 1 ];
				osc.connect( g );
				g.connect( env );
				osc.start( now );
				osc.stop( now + length + 0.05 );
			} );
		}

		return {
			enable: function () {
				if ( ensure() && ctx.state === 'suspended' ) {
					ctx.resume();
				}
				return !! ctx;
			},
			disable: function () {
				if ( ctx && ctx.state === 'running' ) {
					ctx.suspend();
				}
			},
			// Outgoing ping: pitch rises as the nearest contact closes in.
			ping: function ( nearest ) {
				var closeness = Math.max( 0, Math.min( 1, 1 - nearest / 30 ) );
				beep( 1050 + closeness * 550, 0.6, 0.42, true );
			},
			// Return from a contact: softer and a little lower.
			blip: function ( nearest ) {
				var closeness = Math.max( 0, Math.min( 1, 1 - nearest / 30 ) );
				beep( 760 + closeness * 380, 0.22, 0.12, false );
			}
		};
	}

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

		var soundBtn = tracker.querySelector( '.ai-tracker__sound' );
		var audio = createTrackerAudio();
		var soundOn = false;

		function setSound( on ) {
			soundOn = on && audio.enable();
			if ( ! soundOn ) {
				audio.disable();
			}
			if ( soundBtn ) {
				soundBtn.setAttribute( 'aria-pressed', soundOn ? 'true' : 'false' );
			}
		}

		if ( soundBtn && ( window.AudioContext || window.webkitAudioContext ) ) {
			soundBtn.hidden = false;
			soundBtn.addEventListener( 'click', function () {
				var next = ! soundOn;
				setSound( next );
				writeSoundPref( next );
			} );

			// Remembered as on: show it on, start audio at the first gesture.
			if ( readSoundPref() ) {
				soundBtn.setAttribute( 'aria-pressed', 'true' );
				var resume = function ( event ) {
					document.removeEventListener( 'pointerdown', resume, true );
					document.removeEventListener( 'keydown', resume, true );
					if ( event.target.closest && event.target.closest( '.ai-tracker__sound' ) ) {
						return; // The toggle's own click handler decides.
					}
					if ( soundBtn.getAttribute( 'aria-pressed' ) === 'true' ) {
						setSound( true );
					}
				};
				document.addEventListener( 'pointerdown', resume, true );
				document.addEventListener( 'keydown', resume, true );
			}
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
			return nearest;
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
			var nearest = updateBand();
			if ( soundOn ) {
				audio.ping( nearest );
			}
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
					if ( soundOn ) {
						audio.blip( b.range );
					}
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
