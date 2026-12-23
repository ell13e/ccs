/* Appearance → Care finder map: opens or closes every question at once. */
( function () {
	var button = document.querySelector( '[data-cfm-toggle]' );
	var all = document.querySelectorAll( '.cfm-q' );
	if ( ! button || ! all.length ) {
		return;
	}
	button.hidden = false;
	function allOpen() {
		return document.querySelectorAll( '.cfm-q[open]' ).length === all.length;
	}
	function sync() {
		button.textContent = allOpen() ? button.dataset.hide : button.dataset.show;
	}
	button.addEventListener( 'click', function () {
		var open = ! allOpen();
		all.forEach( function ( box ) {
			box.open = open;
		} );
		sync();
	} );
	all.forEach( function ( box ) {
		box.addEventListener( 'toggle', sync );
	} );
}() );
