/**
 * Accessibility menu (template-parts/a11y-menu.php). Each choice is a class on
 * <html> ("a11y-size-lg", "a11y-font", ...), saved in localStorage as one
 * object, and shown on every copy of the menu on the page.
 */
( function () {
	'use strict';

	var KEY = 'ccs-a11y';
	var OPTIONS = [ 'font', 'spacing', 'links', 'still' ];
	var root = document.documentElement;

	function read() {
		try {
			return JSON.parse( window.localStorage.getItem( KEY ) || '{}' ) || {};
		} catch ( e ) {
			return {};
		}
	}

	function apply( prefs ) {
		root.classList.remove( 'a11y-size-lg', 'a11y-size-xl' );
		if ( prefs.size === 'lg' || prefs.size === 'xl' ) {
			root.classList.add( 'a11y-size-' + prefs.size );
		}
		OPTIONS.forEach( function ( o ) {
			root.classList.toggle( 'a11y-' + o, !! prefs[ o ] );
		} );
		document.querySelectorAll( '[data-a11y-size]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', String( ( prefs.size || '' ) === b.getAttribute( 'data-a11y-size' ) ) );
		} );
		document.querySelectorAll( '[data-a11y-option]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', String( !! prefs[ b.getAttribute( 'data-a11y-option' ) ] ) );
		} );
		document.querySelectorAll( '[data-a11y-menu]' ).forEach( function ( m ) {
			var on = !! ( prefs.size || OPTIONS.some( function ( o ) { return prefs[ o ]; } ) );
			m.classList.toggle( 'is-active', on );
		} );
	}

	function save( prefs ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( prefs ) );
		} catch ( e ) {}
		apply( prefs );
	}

	function close( menu, focus ) {
		var t = menu.querySelector( '.a11y-menu__toggle' );
		var p = menu.querySelector( '.a11y-menu__panel' );
		t.setAttribute( 'aria-expanded', 'false' );
		p.hidden = true;
		if ( focus ) {
			t.focus();
		}
	}

	document.addEventListener( 'click', function ( e ) {
		var el = e.target.closest ? e.target : null;
		if ( ! el ) {
			return;
		}
		var toggle = el.closest( '.a11y-menu__toggle' );
		if ( toggle ) {
			var menu = toggle.closest( '[data-a11y-menu]' );
			var open = toggle.getAttribute( 'aria-expanded' ) !== 'true';
			toggle.setAttribute( 'aria-expanded', String( open ) );
			menu.querySelector( '.a11y-menu__panel' ).hidden = ! open;
			return;
		}
		var prefs = read();
		var size = el.closest( '[data-a11y-size]' );
		if ( size ) {
			prefs.size = size.getAttribute( 'data-a11y-size' );
			save( prefs );
			return;
		}
		var opt = el.closest( '[data-a11y-option]' );
		if ( opt ) {
			var k = opt.getAttribute( 'data-a11y-option' );
			prefs[ k ] = ! prefs[ k ];
			save( prefs );
			return;
		}
		if ( el.closest( '[data-a11y-reset]' ) ) {
			save( {} );
			return;
		}
		// A click outside an open floating menu closes it.
		document.querySelectorAll( '[data-a11y-menu]:not(.a11y-menu--inline)' ).forEach( function ( m ) {
			if ( ! m.contains( el ) && m.querySelector( '.a11y-menu__toggle' ).getAttribute( 'aria-expanded' ) === 'true' ) {
				close( m, false );
			}
		} );
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) {
			return;
		}
		document.querySelectorAll( '[data-a11y-menu]' ).forEach( function ( m ) {
			if ( m.querySelector( '.a11y-menu__toggle' ).getAttribute( 'aria-expanded' ) === 'true' ) {
				close( m, m.contains( document.activeElement ) );
			}
		} );
	} );

	apply( read() );
}() );
