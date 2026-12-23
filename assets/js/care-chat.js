/**
 * "Finding what fits" as a chat (inc/care-chat.php says why and how).
 *
 * The questions, their order ('when') and the result all come from the
 * finder page. Nothing is fetched until someone opens the chat. If anything
 * is missing the button stays what it is without this file: a link to the
 * finder page.
 */
( function () {
	'use strict';

	var chat = document.getElementById( 'care-chat' );
	var opener = document.querySelector( '.care-chat-open' );
	if ( ! chat || ! opener || ! window.fetch || ! window.DOMParser || ! window.URLSearchParams || ! Object.entries ) {
		return;
	}
	var log = chat.querySelector( '.care-chat__log' );
	var reply = chat.querySelector( '.care-chat__reply' );
	var url = chat.getAttribute( 'data-url' );
	var words = JSON.parse( chat.getAttribute( 'data-words' ) );
	var phone = window.matchMedia( '(max-width: 767px)' );
	var SAVE = 'ccsCareChat';
	var steps = null; // Read from the finder page on first opening.
	var state = { a: {}, sofar: '' }; // Answers by question, and what fitted before the cost questions.
	var turn = 0; // Goes up whenever the conversation moves, so a late reply is dropped.

	function make( tag, name, text ) {
		var node = document.createElement( tag );
		if ( name ) {
			node.className = name;
		}
		if ( text ) {
			node.textContent = text;
		}
		if ( 'button' === tag ) {
			node.type = 'button';
		}
		return node;
	}
	function textOf( node ) {
		return node ? node.textContent.replace( /\s+/g, ' ' ).trim() : '';
	}
	function each( list, run ) {
		Array.prototype.forEach.call( list, run );
	}
	// Compare names without capitals, accents of punctuation or spacing.
	function plain( value ) {
		return String( value ).toLowerCase().replace( /[’']/g, '' ).replace( /[^a-z0-9]+/g, ' ' ).trim();
	}
	function save() {
		try {
			if ( Object.keys( state.a ).length ) {
				window.sessionStorage.setItem( SAVE, JSON.stringify( state ) );
			} else {
				window.sessionStorage.removeItem( SAVE );
			}
		} catch ( e ) {}
		label();
	}
	function label() {
		opener.querySelector( 'span' ).textContent = Object.keys( state.a ).length ? words.resume : words.open;
	}

	/* The finder page ----------------------------------------------------- */

	function page( body ) {
		// POST, never in the address: answers can be about someone's health.
		return window.fetch( url, body ? { method: 'POST', body: body } : {} ).then( function ( response ) {
			if ( ! response.ok ) {
				throw new Error( 'finder' );
			}
			return response.text();
		} ).then( function ( html ) {
			return new DOMParser().parseFromString( html, 'text/html' );
		} );
	}

	function read( doc ) {
		var found = [];
		each( doc.querySelectorAll( 'form[data-ccs-steps] [data-q], form[data-ccs-steps] [data-ccs-conditions]' ), function ( el ) {
			var step = { when: JSON.parse( el.getAttribute( 'data-when' ) || '{}' ), alerts: {}, options: [] };
			if ( ! el.hasAttribute( 'data-q' ) ) {
				step.name = 'conds';
				step.ask = textOf( el.querySelector( 'label' ) );
				step.names = JSON.parse( el.querySelector( '.care-finder__names' ).textContent );
				step.own = el.getAttribute( 'data-own' );
				step.remove = el.getAttribute( 'data-remove' );
				found.push( step );
				return;
			}
			var legend = el.querySelector( 'legend' );
			step.name = el.getAttribute( 'data-q' );
			step.ask = legend.getAttribute( 'data-other' ) || textOf( legend );
			step.askMe = legend.getAttribute( 'data-me' ) || '';
			step.multi = !! el.querySelector( '[type="checkbox"]' );
			each( el.querySelectorAll( '.ccs-choice' ), function ( choice ) {
				step.options.push( [ choice.querySelector( 'input' ).value, textOf( choice.querySelector( 'span' ) ) ] );
			} );
			each( el.querySelectorAll( '.care-finder__alert' ), function ( note ) {
				step.alerts[ note.getAttribute( 'data-for' ) ] = textOf( note );
			} );
			var box = el.querySelector( '[data-ccs-area-check]' );
			if ( box ) {
				step.area = {
					list: JSON.parse( box.getAttribute( 'data-areas' ) ),
					ask: textOf( box.querySelector( 'label' ) ),
					inside: box.getAttribute( 'data-in' ),
					outside: box.getAttribute( 'data-out' ),
					unknown: box.getAttribute( 'data-unknown' )
				};
			}
			found.push( step );
		} );
		if ( ! found.length ) {
			throw new Error( 'finder' );
		}
		return found;
	}

	function result() {
		var body = new URLSearchParams();
		body.append( 'found', '1' );
		Object.entries( state.a ).forEach( function ( pair ) {
			[].concat( pair[ 1 ] ).forEach( function ( value ) {
				body.append( Array.isArray( pair[ 1 ] ) ? pair[ 0 ] + '[]' : pair[ 0 ], value );
			} );
		} );
		return page( body ).then( function ( doc ) {
			var block = doc.getElementById( 'care-finder-result' );
			if ( ! block ) {
				throw new Error( 'finder' );
			}
			return block;
		} );
	}

	/* The conversation ---------------------------------------------------- */

	// The same rule as ccs_care_finder_applies().
	function applies( step ) {
		return Object.entries( step.when ).every( function ( pair ) {
			return [].concat( state.a[ pair[ 0 ] ] || [] ).some( function ( value ) {
				return pair[ 1 ].indexOf( value ) > -1;
			} );
		} );
	}
	function upNext() {
		return steps.filter( function ( step ) {
			return ! ( step.name in state.a ) && applies( step );
		} )[ 0 ];
	}
	function say( text, extra ) {
		var line = make( 'p', 'care-chat__msg' + ( extra ? ' ' + extra : '' ), text );
		log.appendChild( line );
		return line;
	}
	// The welcome (template-parts/care-chat.php), at the top of the conversation.
	function welcome() {
		log.textContent = '';
		log.appendChild( document.importNode( chat.querySelector( '.care-chat__intro-source' ).content, true ) );
	}
	// Focus moves here so a screen reader carries on from the right place. It
	// was not the visitor's doing, so it shows no outline; tabbing here does.
	function quietFocus() {
		log.classList.add( 'is-quiet' );
		log.focus( { preventScroll: true } );
	}
	log.addEventListener( 'blur', function () {
		log.classList.remove( 'is-quiet' );
	} );
	function toEnd() {
		log.scrollTop = log.scrollHeight;
	}
	function ask( step ) {
		// The first question belongs to the welcome, so it is centred with it.
		var first = 1 === log.childElementCount;
		say( 'me' === state.a.who && step.askMe ? step.askMe : step.ask, first ? 'care-chat__msg--first' : '' );
	}
	function shown( step ) {
		var value = state.a[ step.name ];
		if ( 'conds' === step.name ) {
			return value.length ? value.join( ', ' ) : words.skip;
		}
		return step.options.filter( function ( option ) {
			return [].concat( value ).indexOf( option[ 0 ] ) > -1;
		} ).map( function ( option ) {
			return option[ 1 ];
		} ).join( '; ' );
	}
	function showAnswer( step ) {
		var text = shown( step );
		log.appendChild( make( 'p', 'care-chat__msg care-chat__msg--you', text ) );
		var change = make( 'button', 'care-chat__change', words.change );
		change.setAttribute( 'aria-label', words.changeOne.replace( '%s', text ) );
		change.addEventListener( 'click', function () {
			// This answer and everything after it, which may follow from it.
			steps.slice( steps.indexOf( step ) ).forEach( function ( later ) {
				delete state.a[ later.name ];
			} );
			replay();
		} );
		log.appendChild( change );
	}
	function costLine() {
		say( ( state.sofar ? words.sofar.replace( '%s', state.sofar ) + ' ' : '' ) + words.cost );
	}
	function alertFor( step ) {
		return step.alerts[ state.a[ step.name ] ] || '';
	}

	// Draw the whole conversation from the answers: on opening it on another
	// page, and after "Change". Not read out line by line.
	function replay() {
		turn++;
		log.setAttribute( 'aria-live', 'off' );
		welcome();
		steps.forEach( function ( step ) {
			if ( step.name in state.a && ! applies( step ) ) {
				delete state.a[ step.name ];
			}
			if ( step.name in state.a ) {
				if ( 'visits' === step.name ) {
					costLine();
				}
				ask( step );
				showAnswer( step );
			}
		} );
		save();
		window.setTimeout( function () {
			log.setAttribute( 'aria-live', 'polite' );
			next();
		}, 50 );
	}

	function answer( step, value, note ) {
		state.a[ step.name ] = value;
		save();
		reply.textContent = '';
		showAnswer( step );
		if ( note ) {
			say( note );
		}
		quietFocus();
		toEnd();
		next();
	}

	function next() {
		var mine = ++turn;
		var stop = steps.filter( function ( step ) {
			return step.name in state.a && alertFor( step );
		} )[ 0 ];
		reply.textContent = '';
		if ( stop ) {
			// An emergency can't wait for a result to load.
			say( alertFor( stop ) + ' ' + words.notUrgent, 'care-chat__msg--alert' );
			toEnd();
			return;
		}
		var step = upNext();
		if ( ! step ) {
			finish( mine );
			return;
		}
		if ( 'visits' !== step.name ) {
			put( step );
			return;
		}
		// Before the cost questions, say what fits so far, as the finder does.
		var wait = say( words.wait );
		toEnd();
		result().then( function ( block ) {
			var names = [];
			each( block.querySelectorAll( '.care-finder__services--tiles strong' ), function ( name ) {
				names.push( textOf( name ) );
			} );
			return names.slice( 0, 2 ).join( ' ' + words.and + ' ' );
		} ).catch( function () {
			return '';
		} ).then( function ( names ) {
			if ( mine !== turn ) {
				return;
			}
			wait.remove();
			state.sofar = names;
			save();
			costLine();
			put( step );
		} );
	}

	function put( step ) {
		ask( step );
		if ( 'conds' === step.name ) {
			putConditions( step );
		} else {
			putOptions( step );
		}
		reply.scrollTop = 0;
		toEnd();
		if ( ! chat.hidden ) {
			// Straight into the text box when the question is one to type, but
			// not on a phone: the keyboard would cover the question.
			var box = 'conds' === step.name && ! phone.matches ? reply.querySelector( 'input' ) : null;
			( box || reply ).focus( { preventScroll: true } );
		}
	}

	function putOptions( step ) {
		// Six or more answers go two across, so they show without scrolling.
		var list = make( 'div', 'care-chat__options' + ( step.options.length > 5 ? ' care-chat__options--two' : '' ) );
		var picked = [];
		var done = null;
		var buttons = [];
		list.setAttribute( 'role', 'group' );
		list.setAttribute( 'aria-label', step.ask );
		step.options.forEach( function ( option ) {
			var button = make( 'button', 'care-chat__option', option[ 1 ] );
			buttons.push( button );
			if ( step.multi ) {
				button.setAttribute( 'aria-pressed', 'false' );
			}
			button.addEventListener( 'click', function () {
				if ( ! step.multi ) {
					answer( step, option[ 0 ] );
					return;
				}
				// "Not sure" and "None of these" are never ticked with others.
				var on = picked.indexOf( option[ 0 ] ) < 0;
				picked = picked.filter( function ( value ) {
					return value !== option[ 0 ] && ( ! on || ( 'unsure' !== value && 'unsure' !== option[ 0 ] ) );
				} );
				if ( on ) {
					picked.push( option[ 0 ] );
				}
				buttons.forEach( function ( one, n ) {
					one.setAttribute( 'aria-pressed', picked.indexOf( step.options[ n ][ 0 ] ) > -1 ? 'true' : 'false' );
				} );
				done.disabled = ! picked.length;
				done.textContent = picked.length ? words.done : words.any;
			} );
			list.appendChild( button );
		} );
		reply.appendChild( list );
		if ( step.multi ) {
			done = make( 'button', 'care-chat__go care-chat__go--stuck', words.any );
			done.disabled = true;
			done.addEventListener( 'click', function () {
				answer( step, picked );
			} );
			reply.appendChild( done );
		}
		if ( step.area ) {
			putArea( step );
		}
	}

	// A text box with its label and a button beside it. Enter presses it.
	function field( id, text, button ) {
		var wrap = make( 'div', 'care-chat__field' );
		var tag = make( 'label', '', text );
		var row = make( 'div', 'care-chat__row' );
		var input = make( 'input', 'ccs-field__input' );
		input.type = 'text';
		input.id = tag.htmlFor = id;
		input.autocomplete = 'off';
		wrap.appendChild( tag );
		row.appendChild( input );
		if ( button ) {
			row.appendChild( button );
		}
		wrap.appendChild( row );
		return { wrap: wrap, input: input };
	}

	// "Not sure? Type the postcode": the finder's own check (inner-pages.js,
	// block 8), looked up here in the list the page carries. Not sent, not kept.
	function putArea( step ) {
		var go = make( 'button', 'care-chat__option care-chat__option--small', words.check );
		var box = field( 'care-chat-area', step.area.ask, go );
		var note = make( 'p', 'care-chat__note' );
		note.setAttribute( 'role', 'status' );
		box.input.maxLength = 40;
		box.wrap.appendChild( note );
		reply.appendChild( box.wrap );
		go.addEventListener( 'click', function () {
			var typed = box.input.value.trim();
			var code = typed.toUpperCase().replace( /\s+/g, '' );
			var parts = code.match( /^([A-Z]{1,2}\d{1,2})[A-Z]?(\d[A-Z]{2})?$/ );
			if ( parts ) {
				// "ME156AB": with a second half, the district is all but the last three.
				var district = parts[ 2 ] ? code.slice( 0, -3 ).replace( /[A-Z]$/, '' ) : parts[ 1 ];
				var inside = step.area.list.postcodes.indexOf( district ) > -1;
				answer( step, inside ? 'in' : 'out', ( inside ? step.area.inside : step.area.outside ).replace( '%s', district ) );
				return;
			}
			var place = step.area.list.places.filter( function ( name ) {
				return plain( name ) === plain( typed );
			} )[ 0 ];
			if ( place ) {
				answer( step, 'in', step.area.inside.replace( '%s', place ) );
				return;
			}
			note.textContent = typed ? step.area.unknown : '';
			box.input.focus();
		} );
		onEnter( box.input, go );
	}

	function onEnter( input, button ) {
		input.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key ) {
				event.preventDefault();
				button.click();
			}
		} );
	}

	// Conditions: suggestions as you type, each added as a tag; several can
	// be given, and your own words count too. Same order as the finder's
	// picker: names that start with it, then a word that does, then the rest.
	function putConditions( step ) {
		var chosen = [];
		var box = field( 'care-chat-cond', words.condHint );
		var tags = make( 'div', 'care-chat__tags' );
		var list = make( 'div', 'care-chat__options' );
		var done = make( 'button', 'care-chat__go' );
		box.input.maxLength = 100;
		list.setAttribute( 'role', 'group' );
		list.setAttribute( 'aria-label', step.ask );
		function draw() {
			tags.textContent = '';
			chosen.forEach( function ( name ) {
				var tag = make( 'button', 'care-chat__tag', name + ' ×' );
				tag.setAttribute( 'aria-label', step.remove.replace( '%s', name ) );
				tag.addEventListener( 'click', function () {
					chosen.splice( chosen.indexOf( name ), 1 );
					draw();
					box.input.focus();
				} );
				tags.appendChild( tag );
			} );
			var some = chosen.length || box.input.value.trim().length > 1;
			done.textContent = some ? words.done : words.skip;
			done.className = some ? 'care-chat__go' : 'care-chat__option care-chat__option--skip';
		}
		function add( name ) {
			name = name.trim();
			var known = step.names.filter( function ( one ) {
				return plain( one ) === plain( name );
			} )[ 0 ];
			name = known || name;
			if ( name.length > 1 && chosen.length < 8 && chosen.map( plain ).indexOf( plain( name ) ) < 0 ) {
				chosen.push( name );
			}
			box.input.value = '';
			list.textContent = '';
			draw();
		}
		function suggest() {
			var typed = box.input.value.trim();
			var query = plain( typed );
			var start = [];
			var word = [];
			var rest = [];
			list.textContent = '';
			draw();
			if ( query.length < 2 ) {
				return;
			}
			step.names.forEach( function ( name ) {
				var at = plain( name ).indexOf( query );
				if ( at > -1 && chosen.indexOf( name ) < 0 ) {
					( 0 === at ? start : ' ' === plain( name ).charAt( at - 1 ) ? word : rest ).push( name );
				}
			} );
			var found = start.concat( word );
			found = ( found.length < 3 ? found.concat( rest ) : found ).slice( 0, 4 );
			found.forEach( function ( name ) {
				row( name, name );
			} );
			if ( found.map( plain ).indexOf( query ) < 0 ) {
				row( step.own.replace( '%s', typed ), typed );
			}
		}
		function row( text, value ) {
			var button = make( 'button', 'care-chat__option', text );
			button.addEventListener( 'click', function () {
				add( value );
				box.input.focus();
			} );
			list.appendChild( button );
		}
		box.input.addEventListener( 'input', suggest );
		box.input.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key && box.input.value.trim() ) {
				event.preventDefault();
				add( box.input.value );
			}
		} );
		done.addEventListener( 'click', function () {
			add( box.input.value );
			answer( step, chosen );
		} );
		draw();
		reply.appendChild( tags );
		reply.appendChild( box.wrap );
		reply.appendChild( list );
		reply.appendChild( done );
	}

	/* The result ---------------------------------------------------------- */

	function finish( mine ) {
		var wait = say( words.wait );
		toEnd();
		result().then( function ( block ) {
			if ( mine !== turn ) {
				return;
			}
			wait.remove();
			showResult( block );
		} ).catch( function () {
			if ( mine === turn ) {
				wait.remove();
				failed( next );
			}
		} );
	}

	function failed( again ) {
		say( words.failed );
		var retry = make( 'button', 'care-chat__go', words.retry );
		retry.addEventListener( 'click', function () {
			log.lastElementChild.remove();
			again();
		} );
		reply.textContent = '';
		reply.appendChild( retry );
		toEnd();
	}

	function showResult( block ) {
		// One message holding the answer and the care, not a stack of cards.
		var head = make( 'div', 'care-chat__result' );
		var answer = block.querySelector( '.care-finder-answer' );
		head.appendChild( make( 'h3', '', answer ? answer.getAttribute( 'data-short' ) : textOf( block.querySelector( 'h2' ) ) ) );
		each( block.querySelectorAll( 'header .ccs-lede' ), function ( para ) {
			var line = make( 'p' );
			// Keep a phone number tappable.
			each( para.childNodes, function ( node ) {
				var link = 'A' === node.nodeName ? make( 'a', '', textOf( node ) ) : document.createTextNode( node.textContent );
				if ( link.href !== undefined ) {
					link.href = node.href;
				}
				line.appendChild( link );
			} );
			head.appendChild( line );
		} );
		each( block.querySelectorAll( '.care-finder__services a' ), function ( link ) {
			var fit = make( 'a', 'care-chat__fit' );
			fit.href = link.href;
			fit.appendChild( make( 'strong', '', textOf( link.querySelector( 'strong' ) ) ) );
			var about = link.getAttribute( 'data-line' ) || textOf( link.querySelector( 'span:not([aria-hidden])' ) );
			if ( about ) {
				fit.appendChild( make( 'span', '', about ) );
			}
			head.appendChild( fit );
		} );
		// The cost closes the message, on its own tinted foot.
		var price = block.querySelector( '.care-finder-answer__price' );
		var about = block.querySelector( '.care-finder-answer__note' );
		if ( about ) {
			var figure = make( 'div', 'care-chat__price' );
			if ( price ) {
				figure.appendChild( make( 'strong', '', textOf( price ) ) );
			}
			figure.appendChild( make( 'span', '', textOf( about ) ) );
			head.appendChild( figure );
		}
		log.appendChild( head );
		each( block.querySelectorAll( '.care-finder-fold' ), function ( fold ) {
			var copy = make( 'details', 'care-chat__fold' );
			copy.open = fold.open;
			copy.addEventListener( 'toggle', function () {
				// One open at a time, as on the results page.
				if ( ! copy.open ) {
					return;
				}
				var top = copy.getBoundingClientRect().top;
				each( log.querySelectorAll( '.care-chat__fold[open]' ), function ( other ) {
					if ( other !== copy ) {
						other.open = false;
					}
				} );
				window.requestAnimationFrame( function () {
					log.scrollTop += copy.getBoundingClientRect().top - top;
				} );
			} );
			copy.appendChild( make( 'summary', '', textOf( fold.querySelector( 'summary' ) ) ) );
			each( fold.querySelectorAll( 'li, dt, dd, p' ), function ( line ) {
				if ( 'LI' === line.nodeName ) {
					// Each kind of care, and why it is there.
					var reason = make( 'p', 'care-chat__reason' );
					reason.appendChild( make( 'strong', '', textOf( line.querySelector( 'strong' ) ) ) );
					reason.appendChild( make( 'span', '', textOf( line.querySelector( 'span' ) ) ) );
					copy.appendChild( reason );
					return;
				}
				if ( line.hasAttribute( 'data-check-note' ) ) {
					// Where to check: the links have to survive.
					copy.appendChild( document.importNode( line, true ) );
					return;
				}
				copy.appendChild( make( 'p', 'DD' === line.nodeName ? 'care-chat__figure' : '', textOf( line ) ) );
			} );
			log.appendChild( copy );
		} );
		var small = block.querySelector( '.care-finder__disclaimer' );
		if ( small ) {
			log.appendChild( make( 'p', 'care-chat__small', textOf( small ) ) );
		}
		actions( block );
		log.scrollTop += head.getBoundingClientRect().top - log.getBoundingClientRect().top - 16;
	}

	function actions( block ) {
		var book = block.querySelector( '.care-finder-result__book' );
		var email = block.querySelector( '[data-ccs-finder-email]' );
		reply.textContent = '';
		if ( book ) {
			var link = make( 'a', 'care-chat__go', textOf( book ) );
			link.href = book.href;
			link.setAttribute( 'data-ccs-track', '' );
			reply.appendChild( link );
		}
		if ( email ) {
			var open = make( 'button', 'care-chat__quiet', textOf( email.querySelector( 'h3' ) ) );
			open.addEventListener( 'click', function () {
				emailForm( block, email );
			} );
			reply.appendChild( open );
		}
	}

	// The finder's own email box (inc/care-finder-email.php): its fields and
	// its wording, sent the same way. The details typed are never kept here.
	function emailForm( block, email ) {
		var form = make( 'div', 'care-chat__email' );
		var send = make( 'button', 'care-chat__go', textOf( email.querySelector( '[data-ccs-finder-send]' ) ) );
		var back = make( 'button', 'care-chat__quiet', words.back );
		var note = make( 'p', 'care-chat__note' );
		note.setAttribute( 'role', 'status' );
		each( email.querySelectorAll( '.ccs-field, .ccs-choice, [data-field="_company"], .care-finder-email__small' ), function ( part ) {
			form.appendChild( document.importNode( part, true ) );
		} );
		reply.textContent = '';
		form.appendChild( note );
		reply.appendChild( form );
		reply.appendChild( send );
		reply.appendChild( back );
		reply.scrollTop = 0;
		reply.querySelector( 'input' ).focus( { preventScroll: true } );
		back.addEventListener( 'click', function () {
			actions( block );
			reply.querySelector( 'button' ).focus();
		} );
		send.addEventListener( 'click', function () {
			var data = new FormData();
			data.append( 'action', 'ccs_finder_email' );
			data.append( 'nonce', email.getAttribute( 'data-nonce' ) );
			data.append( 'answers', email.getAttribute( 'data-answers' ) );
			each( form.querySelectorAll( '[data-field]' ), function ( input ) {
				data.append( input.getAttribute( 'data-field' ), 'checkbox' === input.type ? ( input.checked ? '1' : '0' ) : input.value );
			} );
			send.disabled = true;
			note.textContent = email.getAttribute( 'data-sending' );
			window.fetch( email.getAttribute( 'data-url' ), { method: 'POST', body: data, credentials: 'same-origin' } ).then( function ( response ) {
				return response.json();
			} ).then( function ( sent ) {
				var text = sent && sent.data && sent.data.message ? sent.data.message : words.failed;
				if ( sent && sent.success ) {
					say( text );
					actions( block );
					var again = reply.querySelector( '.care-chat__quiet' );
					if ( again ) {
						again.remove();
					}
					quietFocus();
					toEnd();
					return;
				}
				note.textContent = text;
				note.scrollIntoView( { block: 'nearest' } );
			} ).catch( function () {
				note.textContent = words.failed;
				note.scrollIntoView( { block: 'nearest' } );
			} ).then( function () {
				send.disabled = false;
			} );
		} );
	}

	/* Opening and closing -------------------------------------------------- */

	// On a phone the chat fills the screen, so the page behind is out of reach.
	function cover( on ) {
		each( document.body.children, function ( el ) {
			if ( el !== chat && 'SCRIPT' !== el.nodeName && 'STYLE' !== el.nodeName ) {
				if ( on && ! el.inert ) {
					el.inert = true;
					el.setAttribute( 'data-care-chat-inert', '' );
				} else if ( ! on && el.hasAttribute( 'data-care-chat-inert' ) ) {
					el.inert = false;
					el.removeAttribute( 'data-care-chat-inert' );
				}
			}
		} );
		if ( on ) {
			chat.setAttribute( 'aria-modal', 'true' );
		} else {
			chat.removeAttribute( 'aria-modal' );
		}
	}
	// The part of the screen the keyboard leaves free.
	function fit() {
		var view = window.visualViewport;
		chat.style.height = view && phone.matches && ! chat.hidden ? view.height + 'px' : '';
		chat.style.top = view && phone.matches && ! chat.hidden ? view.offsetTop + 'px' : '';
	}
	function begin() {
		if ( steps ) {
			replay();
			return;
		}
		var mine = ++turn;
		welcome();
		reply.textContent = '';
		say( words.wait, 'care-chat__msg--first' );
		page().then( function ( doc ) {
			steps = read( doc );
			if ( mine === turn ) {
				replay();
			}
		} ).catch( function () {
			if ( mine === turn ) {
				welcome();
				failed( begin );
			}
		} );
	}
	function open() {
		chat.hidden = false;
		document.body.classList.add( 'care-chat-is-open' );
		opener.setAttribute( 'aria-expanded', 'true' );
		cover( phone.matches );
		fit();
		if ( ! log.childElementCount ) {
			begin();
		}
		quietFocus();
	}
	function close() {
		chat.hidden = true;
		document.body.classList.remove( 'care-chat-is-open' );
		opener.setAttribute( 'aria-expanded', 'false' );
		cover( false );
		fit();
		opener.focus();
	}

	try {
		var kept = JSON.parse( window.sessionStorage.getItem( SAVE ) || 'null' );
		if ( kept && kept.a ) {
			state = kept;
		}
	} catch ( e ) {}
	label();
	opener.setAttribute( 'role', 'button' );
	opener.setAttribute( 'aria-haspopup', 'dialog' );
	opener.setAttribute( 'aria-controls', chat.id );
	opener.setAttribute( 'aria-expanded', 'false' );
	opener.addEventListener( 'click', function ( event ) {
		// A new tab or window still gets the finder page.
		if ( event.metaKey || event.ctrlKey || event.shiftKey ) {
			return;
		}
		event.preventDefault();
		open();
	} );
	opener.addEventListener( 'keydown', function ( event ) {
		if ( ' ' === event.key ) {
			event.preventDefault();
			open();
		}
	} );
	chat.querySelector( '[data-close]' ).addEventListener( 'click', close );
	chat.querySelector( '[data-restart]' ).addEventListener( 'click', function () {
		state = { a: {}, sofar: '' };
		save();
		begin();
	} );
	chat.addEventListener( 'keydown', function ( event ) {
		// With the accessibility panel open, Escape closes just that.
		if ( 'Escape' === event.key && ! chat.querySelector( '.a11y-menu__toggle[aria-expanded="true"]' ) ) {
			close();
		}
	} );
	phone.addEventListener( 'change', function () {
		cover( phone.matches && ! chat.hidden );
		fit();
	} );
	if ( window.visualViewport ) {
		window.visualViewport.addEventListener( 'resize', fit );
		window.visualViewport.addEventListener( 'scroll', fit );
	}
	// Coming back with the browser's Back button after changing the answers.
	window.addEventListener( 'pageshow', label );
}() );
