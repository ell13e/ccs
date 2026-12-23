/**
 * December snow across the site (client, 30 Nov 2026: "gentle, December
 * only", then "a lot more of it", "faster", and "it shouldn't just be the
 * hero, it should be across the site").
 *
 * CCS/CLAUDE.md rule 6 asks that effects respond to the user or say
 * something; this is a seasonal greeting the client chose, held to these
 * limits: December only (the PHP loads it only then, and this checks again,
 * so a cached page goes quiet on 1 January); none at all for anyone whose
 * device asks for reduced motion; a "Pause the snow" button on every page,
 * remembered on this device; clicks pass straight through; it falls in
 * front of the page but under the header, menus, the phone button and any
 * dialog; it sits at the back of the page, behind every word, photo,
 * button and card (see the colour bands below; cutting flakes out around
 * text was tried first and dropped: they vanished abruptly mid-fall); it stops drawing when the
 * tab is hidden.
 *
 * Own code, after looking at how other snowfall scripts work (canvas, as in
 * react-snowfall; dots as in tsParticles and PureSnow). One canvas the size
 * of the window, no libraries.
 */
( function () {
	'use strict';

	var strings = window.ccsSnow || {};
	if ( ! document.body || ! window.HTMLCanvasElement || ( new Date().getMonth() !== 11 && ! strings.preview ) ) {
		return;
	}

	var KEY = 'ccs-snow-off';
	var reduce = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };
	var off = false;
	try {
		off = window.localStorage.getItem( KEY ) === '1';
	} catch ( e ) {}

	var canvas = document.createElement( 'canvas' );
	canvas.className = 'site-snow';
	canvas.setAttribute( 'aria-hidden', 'true' );
	var ctx = canvas.getContext( '2d' );
	if ( ! ctx ) {
		return;
	}
	document.body.appendChild( canvas );

	// Two quiet buttons fixed in the bottom-left corner of every page (the
	// phone button has the bottom-right): "Less snow" / "More snow" and
	// "Pause snow" / "Bring the snow back" (client: "maybe have a less snow,
	// pause snow?"). Both remembered on this device.
	var LESS_KEY = 'ccs-snow-less';
	var less = false;
	try {
		less = window.localStorage.getItem( LESS_KEY ) === '1';
	} catch ( e ) {}
	var controls = document.createElement( 'div' );
	controls.className = 'snow-controls';
	var amount = document.createElement( 'button' );
	amount.type = 'button';
	amount.className = 'snow-toggle';
	var toggle = document.createElement( 'button' );
	toggle.type = 'button';
	toggle.className = 'snow-toggle';
	controls.appendChild( amount );
	controls.appendChild( toggle );
	document.body.appendChild( controls );

	var flakes = [];
	var width = 0;
	var height = 0;
	var ratio = 1;
	var frame = 0;
	var last = 0;

	function rand( min, max ) {
		return min + Math.random() * ( max - min );
	}

	// Three kinds of snow, mixed 70% dots, 20% two-branch, 10% fuller
	// (client's split), each drawn once off screen and reused at every
	// flake's size and angle (client: "maybe we can have different types?",
	// after the mix of dots and flake shapes in react-snowfall, PureSnow and
	// tsParticles). All white with a soft plum shadow (client: "they need to
	// be white"; mint edges tried and dropped), fine lines so shapes stay
	// clear.
	var SPRITE = 96; // drawn large once, so small flakes stay crisp
	function makeSprite( draw ) {
		var c = document.createElement( 'canvas' );
		c.width = c.height = SPRITE;
		var s = c.getContext( '2d' );
		s.translate( SPRITE / 2, SPRITE / 2 );
		s.lineCap = 'round';
		s.lineJoin = 'round';
		s.strokeStyle = '#fff';
		s.fillStyle = '#fff';
		s.lineWidth = SPRITE * 0.04;
		// Shadowed pass, then a clean pass on top for crisp edges.
		s.shadowColor = 'rgba(86,66,152,0.55)';
		s.shadowBlur = SPRITE * 0.05;
		draw( s );
		s.shadowColor = 'transparent';
		s.shadowBlur = 0;
		draw( s );
		return c;
	}
	var arm = SPRITE * 0.4; // a little room around the arms for the shadow
	function arms( s, branches ) {
		s.beginPath();
		for ( var k = 0; k < 6; k++ ) {
			s.moveTo( 0, 0 );
			s.lineTo( 0, -arm );
			branches.forEach( function ( b ) {
				var y = -arm * b[0];
				var len = arm * b[1];
				var dx = len * Math.sin( Math.PI / 3 );
				var dy = len * Math.cos( Math.PI / 3 );
				s.moveTo( 0, y );
				s.lineTo( -dx, y - dy );
				s.moveTo( 0, y );
				s.lineTo( dx, y - dy );
			} );
			s.rotate( Math.PI / 3 );
		}
		s.stroke();
	}
	var kinds = [
		// A soft round snow dot: background specks between the flakes.
		{ weight: 0.7, size: [ 3, 6 ], sprite: makeSprite( function ( s ) {
			s.beginPath();
			s.arc( 0, 0, SPRITE * 0.32, 0, Math.PI * 2 );
			s.fill();
		} ) },
		// The two-branch flake (client's favourite so far). A plain
		// six-pointed star was tried here too and dropped ("I don't like the
		// stars").
		{ weight: 0.2, size: [ 11, 17 ], sprite: makeSprite( function ( s ) {
			arms( s, [ [ 0.45, 0.3 ], [ 0.72, 0.2 ] ] );
		} ) },
		// A fuller flake with a small hexagon at its heart, used sparingly.
		{ weight: 0.1, size: [ 14, 19 ], sprite: makeSprite( function ( s ) {
			arms( s, [ [ 0.35, 0.22 ], [ 0.6, 0.28 ], [ 0.82, 0.14 ] ] );
			s.beginPath();
			for ( var k = 0; k <= 6; k++ ) {
				var a = ( Math.PI / 3 ) * k;
				s[ k ? 'lineTo' : 'moveTo' ]( Math.sin( a ) * arm * 0.2, -Math.cos( a ) * arm * 0.2 );
			}
			s.stroke();
		} ) },
	];
	function pickKind() {
		var roll = Math.random();
		for ( var i = 0; i < kinds.length; i++ ) {
			roll -= kinds[ i ].weight;
			if ( roll <= 0 ) {
				return kinds[ i ];
			}
		}
		return kinds[ kinds.length - 1 ];
	}

	function flake( anywhere ) {
		var kind = pickKind();
		return {
			sprite: kind.sprite,
			x: rand( 0, width ),
			// New flakes start at staggered heights above the top, so they arrive
			// steadily rather than in waves (client: "less of a break between
			// cycles").
			y: anywhere ? rand( -height * 0.15, height ) : rand( -height * 0.35, -12 ),
			r: rand( kind.size[0], kind.size[1] ), // drawn size, shadow included
			fall: rand( 20, 95 ), // pixels a second, varied (client: "more random speeds", then "faster")
			flutter: rand( 0.15, 0.35 ), // how much the speed wavers as it falls
			flutterSpeed: rand( 0.4, 1.1 ),
			sway: rand( 4, 22 ),
			swaySpeed: rand( 0.3, 0.8 ),
			phase: rand( 0, Math.PI * 2 ),
			angle: rand( 0, Math.PI ),
			spin: rand( -0.35, 0.35 ),
			alpha: rand( 0.75, 1 ),
		};
	}

	function size() {
		// The visible page, without the scrollbar: the canvas is shown at
		// this size, so drawing at the window's full width (scrollbar included)
		// squeezed everything and left a bare strip at the right edge.
		width = Math.max( 1, document.documentElement.clientWidth );
		height = Math.max( 1, document.documentElement.clientHeight || window.innerHeight );
		ratio = Math.min( window.devicePixelRatio || 1, 2 );
		canvas.width = width * ratio;
		canvas.height = height * ratio;
		ctx.setTransform( ratio, 0, 0, ratio, 0, 0 );
		// About one flake per 2,400 square pixels, 100 to 300 in all (client:
		// "smaller and more of them", "more", then "a lot more of it").
		var count = Math.max( 100, Math.min( 300, Math.round( ( width * height ) / 2400 ) ) );
		// The standard is the middle amount (client: "make the middle snow
		// the standard"); "Less snow" drops to a light fall.
		count = Math.round( count * ( less ? 0.35 : 0.6 ) );
		while ( flakes.length < count ) {
			flakes.push( flake( true ) );
		}
		flakes.length = count;
	}

	// "Behind stuff" (client): the snow layer sits at the very back of the
	// page (z-index -1, under everything), and the site's full-width colour
	// bands (page headers, lilac sections, the footer) are laid out again
	// behind it as plain boxes, while their own backgrounds turn see-through.
	// The page looks the same, but flakes fall over the background and behind
	// every word, photo, button and card. The boxes are part of the page, so
	// they scroll with it. They used to be painted onto the canvas each frame
	// from scrollY, which the browser does after it has already moved the
	// text: the colours trailed behind and scrolling looked jerky (client,
	// 2 Dec 2026). Bands are found by looking: any
	// element running edge to edge across the window with a plain, solid
	// background colour (no image), outside the header and fixed elements.
	var bands = [];
	var layer = document.createElement( 'div' );
	layer.className = 'site-snow-bands';
	layer.setAttribute( 'aria-hidden', 'true' );
	document.body.insertBefore( layer, canvas );
	function findBands() {
		var found = [];
		// Edge to edge only (client, 18 Dec 2026: "snow is not behind any
		// cards"). At 90% of the window, wide cards on big screens counted as
		// bands, turned see-through, and the snow showed over them.
		var wide = document.documentElement.clientWidth - 2;
		document.querySelectorAll( 'body *' ).forEach( function ( el ) {
			if ( el === canvas || el.closest( '.site-snow-bands, .site-header, .snow-controls, #wpadminbar' ) ) {
				return;
			}
			var cs = window.getComputedStyle( el );
			if ( cs.position === 'fixed' || cs.backgroundImage !== 'none' || cs.display === 'none' ) {
				return;
			}
			var colour = el.dataset.snowBg || cs.backgroundColor;
			var m = colour.match( /rgba?\(([^)]+)\)/ );
			if ( ! m ) {
				return;
			}
			var parts = m[1].split( ',' ).map( Number );
			if ( parts.length === 4 && parts[3] < 1 ) {
				return;
			}
			var r = el.getBoundingClientRect();
			if ( r.width >= wide && r.left <= 1 ) {
				found.push( { el: el, colour: colour } );
			}
		} );
		return found;
	}
	function measureBands() {
		// Read every position first, then write, so the page is laid out once.
		var from = layer.getBoundingClientRect();
		var end = document.body.getBoundingClientRect().bottom;
		var boxes = bands.map( function ( b ) {
			return b.el.getBoundingClientRect();
		} );
		layer.style.height = Math.max( 0, end - from.top ) + 'px';
		bands.forEach( function ( b, i ) {
			var r = boxes[ i ];
			b.box.style.left = ( r.left - from.left ) + 'px';
			b.box.style.top = ( r.top - from.top ) + 'px';
			b.box.style.width = r.width + 'px';
			b.box.style.height = r.height + 'px';
		} );
	}
	function takeBands() {
		releaseBands();
		bands = findBands();
		bands.forEach( function ( b ) {
			b.el.dataset.snowBg = b.colour;
			b.el.style.setProperty( 'background-color', 'transparent', 'important' );
			b.box = document.createElement( 'div' );
			b.box.style.backgroundColor = b.colour;
			layer.appendChild( b.box );
		} );
		measureBands();
	}
	function releaseBands() {
		bands.forEach( function ( b ) {
			b.el.style.removeProperty( 'background-color' );
			delete b.el.dataset.snowBg;
			layer.removeChild( b.box );
		} );
		bands = [];
	}

	function draw( time ) {
		var dt = last ? Math.min( ( time - last ) / 1000, 0.05 ) : 0;
		last = time;
		ctx.clearRect( 0, 0, width, height );
		for ( var i = 0; i < flakes.length; i++ ) {
			var f = flakes[ i ];
			f.y += f.fall * ( 1 + f.flutter * Math.sin( f.phase * f.flutterSpeed * 2 ) ) * dt;
			f.phase += f.swaySpeed * dt;
			if ( f.y - f.r * 2 > height ) {
				flakes[ i ] = f = flake( false );
			}
			var x = f.x + Math.sin( f.phase ) * f.sway;
			f.angle += f.spin * dt;
			var d = f.r * 2;
			ctx.save();
			ctx.globalAlpha = f.alpha;
			ctx.translate( x, f.y );
			ctx.rotate( f.angle );
			ctx.drawImage( f.sprite, -d / 2, -d / 2, d, d );
			ctx.restore();
		}
		frame = window.requestAnimationFrame( draw );
	}

	function running() {
		return ! off && ! reduce.matches;
	}

	// Words on a computer; on phones and tablets a small round icon each, with
	// the words kept as the name (snow.css; client, 22 Dec 2026: "the little
	// buttons aren't in the middle of the screen").
	var FLAKE = '<path d="M12 2.5v19M3.8 7.2l16.4 9.6M20.2 7.2L3.8 16.8M9.5 4.5L12 7l2.5-2.5M9.5 19.5L12 17l2.5 2.5M3.6 10.6l3.5-.9-.9-3.5M20.4 13.4l-3.5.9.9 3.5M20.4 10.6l-3.5-.9.9-3.5M3.6 13.4l3.5.9-.9 3.5"/>';
	var ICONS = {
		less: FLAKE,
		more: FLAKE,
		pause: '<path d="M9 6v12M15 6v12"/>',
		play: '<path d="M8 5.5v13l10.5-6.5z"/>'
	};
	function dress( button, icon, text ) {
		button.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + ICONS[ icon ] + '</svg><span></span>';
		button.lastChild.textContent = text;
		button.title = text;
	}
	function update() {
		controls.hidden = !! reduce.matches;
		dress( toggle, off ? 'play' : 'pause', off ? ( strings.show || 'Bring the snow back' ) : ( strings.stop || 'Pause snow' ) );
		amount.hidden = off;
		dress( amount, less ? 'more' : 'less', less ? ( strings.more || 'More snow' ) : ( strings.less || 'Less snow' ) );
		if ( running() ) {
			if ( ! frame ) {
				// Take the bands and paint the first frame together, so the page
				// never shows a moment without its colours.
				takeBands();
				last = 0;
				draw( performance.now() );
				canvas.classList.add( 'is-on' );
			}
		} else {
			if ( frame ) {
				window.cancelAnimationFrame( frame );
				frame = 0;
			}
			canvas.classList.remove( 'is-on' );
			releaseBands();
		}
	}

	amount.addEventListener( 'click', function () {
		less = ! less;
		try {
			window.localStorage.setItem( LESS_KEY, less ? '1' : '0' );
		} catch ( e ) {}
		size();
		update();
	} );

	toggle.addEventListener( 'click', function () {
		off = ! off;
		try {
			window.localStorage.setItem( KEY, off ? '1' : '0' );
		} catch ( e ) {}
		update();
	} );

	if ( reduce.addEventListener ) {
		reduce.addEventListener( 'change', update );
	}

	window.addEventListener( 'resize', function () {
		size();
		if ( frame ) {
			takeBands();
		}
	} );
	// Layout changes (an accordion opening, a photo loading) move the bands.
	if ( 'ResizeObserver' in window ) {
		new ResizeObserver( function () {
			if ( frame ) {
				measureBands();
			}
		} ).observe( document.body );
	}

	size();
	update();
}() );
