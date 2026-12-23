/**
 * Small enhancements for the inner pages (Nov 2026). Each block does nothing
 * when its markup is absent, and every page is complete without this file:
 * the FAQ list shows every question, and the rate card shows the first kind
 * of care at weekday rates.
 *
 * 1. Filter ([data-ccs-filter]): narrows a list of <details> as you type,
 *    and a second list of topics with their own questions.
 * 2. Rate finder ([data-ccs-rate-finder]): the figures for the kind of care
 *    and the days chosen.
 * 3. Resources hub ([data-ccs-hub]): search, and one category at a time.
 * 4. A link to one question (#faq-3) or one part of a guide opens it.
 * 5. Print ([data-ccs-print]): shows the link, which opens the print window.
 * 6. Steps ([data-ccs-steps]): the care finder's questions one at a time.
 * 7. Conditions ([data-ccs-conditions]): search, and add several as tags.
 * 8. Area check ([data-ccs-area-check]): is a postcode or town in Kent?
 */
( function () {
	'use strict';

	// 5. Print or save: hidden in the markup, shown only where printing works.
	//    The printed sheet is copied to the end of <body> for the length of
	//    the print, so the print styles can hide everything else by a simple
	//    rule wherever the result happens to sit (it is now a screen inside
	//    the questionnaire card, added after the page has loaded).
	var bindPrint = function ( root ) {
		Array.prototype.forEach.call( root.querySelectorAll( '[data-ccs-print]' ), function ( wrap ) {
			var button = wrap.querySelector( 'button' );
			if ( ! button || typeof window.print !== 'function' ) {
				return;
			}
			wrap.hidden = false;
			button.addEventListener( 'click', function () {
				var sheet = root.querySelector( '.care-finder-print' ) || document.querySelector( '.care-finder-print' );
				if ( ! sheet ) {
					return;
				}
				var copy = sheet.cloneNode( true );
				var done = function () {
					copy.remove();
					document.body.classList.remove( 'is-printing-finder' );
					window.removeEventListener( 'afterprint', done );
				};
				document.body.appendChild( copy );
				document.body.classList.add( 'is-printing-finder' );
				window.addEventListener( 'afterprint', done );
				window.print();
			} );
		} );
	};
	bindPrint( document );

	// 6. One question at a time (the care finder). The form is complete
	//    without this: every question in one card, posting to the page. Here
	//    the same fieldsets are shown in turn, and the same button sends it.
	//    The questions form a tree: a fieldset's data-when names the earlier
	//    answers it follows from, so which question comes next depends on
	//    what has been said (inc/care-finder.php).
	//    Choosing an answer does not move on by itself: this audience should
	//    be able to change their mind before pressing Next.
	document.querySelectorAll( 'form[data-ccs-steps]' ).forEach( function ( form ) {
		var steps = Array.prototype.slice.call( form.children ).filter( function ( el ) {
			return 'FIELDSET' === el.tagName || el.classList.contains( 'care-finder__cond' ) || el.hasAttribute( 'data-pause' );
		} );
		var foot = form.querySelector( '.care-finder__foot' );
		var submit = foot ? foot.querySelector( '[type="submit"]' ) : null;
		if ( steps.length < 2 || ! submit ) {
			return;
		}
		var current = steps[ 0 ];
		var sendLabel = submit.textContent;
		var make = function ( tag, cls, text ) {
			var el = document.createElement( tag );
			el.className = cls;
			if ( text ) {
				el.textContent = text;
			}
			if ( 'BUTTON' === el.tagName ) {
				el.type = 'button';
			}
			return el;
		};

		// What has been answered so far, by question.
		var answers = function () {
			var out = {};
			Array.prototype.forEach.call( form.querySelectorAll( 'fieldset[data-q] input:checked' ), function ( input ) {
				var name = input.closest( 'fieldset' ).getAttribute( 'data-q' );
				( out[ name ] = out[ name ] || [] ).push( input.value );
			} );
			return out;
		};
		// Whether a question follows from those answers.
		var applies = function ( step, given ) {
			// The pause before the cost questions comes only where one of
			// them follows.
			if ( step.hasAttribute( 'data-pause' ) ) {
				return [ 'visits', 'nightsweek', 'brk' ].some( function ( name ) {
					var q = form.querySelector( 'fieldset[data-q="' + name + '"]' );
					return q && applies( q, given );
				} );
			}
			var when = step.getAttribute( 'data-when' );
			if ( ! when ) {
				return true;
			}
			var rule = JSON.parse( when );
			return Object.keys( rule ).every( function ( name ) {
				return ( given[ name ] || [] ).some( function ( value ) {
					return rule[ name ].indexOf( value ) > -1;
				} );
			} );
		};
		// The questions on this route. One that is answered and no longer
		// applies only counts once its own conditions hold again.
		var route = function () {
			var given = {};
			var all = answers();
			return steps.filter( function ( step ) {
				if ( ! applies( step, given ) ) {
					return false;
				}
				var name = step.getAttribute( 'data-q' );
				if ( name && all[ name ] ) {
					given[ name ] = all[ name ];
				}
				return true;
			} );
		};

		// Progress: one line of text, "Question 5 · A normal week", over a
		// rounded bar inside the card (the client's pick of three
		// sketches, 7 Dec 2026, after a segmented bar, numbered discs and a
		// row of answer tags). The steps are the four named stages, not the
		// questions: a follow-up question sits inside its stage, so the
		// total does not move as answers open or close a branch.
		var progress = make( 'div', 'care-finder__progress' );
		var line = make( 'span', 'care-finder__line' );
		line.setAttribute( 'aria-hidden', 'true' );
		var fill = make( 'span', '' );
		line.appendChild( fill );
		var count = make( 'p', 'care-finder__count' );
		count.setAttribute( 'aria-live', 'polite' );
		progress.appendChild( line );
		progress.appendChild( count );
		form.insertBefore( progress, steps[ 0 ] );
		var stageOf = function ( step ) {
			return step.getAttribute( 'data-stage' ) || '';
		};
		// The stages in the order they come, from a list of questions.
		var stagesIn = function ( list ) {
			var out = [];
			list.forEach( function ( step ) {
				if ( out.indexOf( stageOf( step ) ) < 0 ) {
					out.push( stageOf( step ) );
				}
			} );
			return out;
		};

		// Two buttons only (client, 7 Dec 2026, called Back, Skip and Next
		// in a row "ugly"). Each choice question offers a "not sure".
		var back = make( 'button', 'btn btn-quiet care-finder__back', form.getAttribute( 'data-back' ) );
		var next = make( 'button', 'btn btn-primary care-finder__next', form.getAttribute( 'data-next' ) );
		foot.insertBefore( back, foot.firstChild );
		foot.insertBefore( next, submit );

		// Name what fits so far on the pause: the answers are sent as they
		// stand and the care is read from the result that comes back. The
		// same answers are not asked about twice.
		var pauseFor = '';
		var namePause = function ( pause ) {
			var q = new URLSearchParams( new FormData( form ) ).toString();
			var head = pause.querySelector( '[data-pause-head]' );
			if ( q === pauseFor || ! head || ! window.fetch || ! window.DOMParser ) {
				return;
			}
			pauseFor = q;
			// A beat before the answer (client, 10 Dec 2026: "have it not
			// autofill for like one second"): "Working out what fits…" holds
			// for at least a second, then the care fades in, so it reads as
			// worked out rather than already known.
			var started = Date.now();
			var reveal = function ( text ) {
				window.setTimeout( function () {
					if ( q !== pauseFor ) {
						return;
					}
					head.classList.add( 'is-swapping' );
					window.setTimeout( function () {
						head.textContent = text;
						head.classList.remove( 'is-swapping' );
					}, 200 );
				}, Math.max( 0, 1000 - ( Date.now() - started ) ) );
			};
			head.textContent = head.getAttribute( 'data-working' ) || head.textContent;
			window.fetch( form.action.split( '#' )[ 0 ], {
				method: 'POST',
				body: new URLSearchParams( q ),
				credentials: 'same-origin'
			} ).then( function ( reply ) {
				return reply.ok ? reply.text() : '';
			} ).then( function ( html ) {
				var doc = html ? new DOMParser().parseFromString( html, 'text/html' ) : null;
				var names = doc ? Array.prototype.map.call( doc.querySelectorAll( '#care-finder-result .care-finder__services--tiles strong' ), function ( el ) {
					return el.textContent.trim();
				} ).slice( 0, 2 ) : [];
				if ( q !== pauseFor ) {
					return;
				}
				reveal( names.length
					? pause.getAttribute( 'data-one' ).replace( '%s', names.join( ' ' + pause.getAttribute( 'data-and' ) + ' ' ) )
					: pause.getAttribute( 'data-none' ) );
			} ).catch( function () {
				reveal( pause.getAttribute( 'data-none' ) );
			} );
		};

		var show = function ( step, focus ) {
			var path = route();
			var at = path.indexOf( step );
			if ( at < 0 ) {
				at = 0;
			}
			current = path[ at ];
			// The end of the route is only known once this question has an
			// answer: until then the button is Next, which asks for one.
			var done = 'FIELDSET' !== current.tagName || !! current.querySelector( 'input:checked' );
			var last = done && at === path.length - 1;
			steps.forEach( function ( one ) {
				one.hidden = one !== current;
			} );
			// Always counted against all four stages. A route that ends early
			// (a professional, an emergency) used to recount itself the moment
			// its answer was picked, so "Step 2 of 4" became "Step 2 of 2" and
			// the bar leapt forward under the visitor's finger. Finishing
			// sooner than the count said is no hardship; a bar that jumps is.
			var early = last && current !== steps[ steps.length - 1 ];
			var stages = stagesIn( steps );
			submit.textContent = early ? ( form.getAttribute( 'data-continue' ) || sendLabel ) : sendLabel;
			var stage = stages.indexOf( stageOf( current ) );
			// Measured against every question the stage can hold, not only
			// those on the route, so ticking an answer that adds a follow-up
			// never makes the line step backwards.
			var mine = steps.filter( function ( one ) {
				return stageOf( one ) === stageOf( current );
			} );
			var part = ( mine.indexOf( current ) + 0.5 ) / mine.length;
			fill.style.width = Math.round( ( stage + part ) / stages.length * 100 ) + '%';
			// The number is the question's, not the stage's (client, 9 Dec
			// 2026: "this still says step 3/4 even after asking more
			// questions"; a stage can hold two or three). No total is given
			// in words, because it changes as answers open or close a
			// branch; the bar shows how far there is to go.
			// Only questions are counted: the "Working out what fits" pause
			// is not one, and counting it made the question after it skip a
			// number (client, 11 Dec 2026).
			var asked = path.slice( 0, at + 1 ).filter( function ( one ) {
				return ! one.hasAttribute( 'data-pause' );
			} ).length;
			count.textContent = ( form.getAttribute( 'data-count' ) || '' )
				.replace( '%1$s', asked )
				.replace( '%2$s', stages.length )
				.replace( '%3$s', stageOf( current ) );
			if ( current.hasAttribute( 'data-pause' ) ) {
				count.textContent = stageOf( current );
				namePause( current );
			}
			back.hidden = 0 === at;
			next.hidden = last;
			submit.hidden = ! last;
			if ( focus ) {
				current.focus( { preventScroll: true } );
				// Questions differ in length. If the card's top has gone
				// under the header, or off the screen, bring it back.
				var top = form.getBoundingClientRect().top;
				if ( top < 96 || top > window.innerHeight * 0.6 ) {
					form.scrollIntoView( { block: 'start' } );
				}
			}
		};

		steps.forEach( function ( step ) {
			step.setAttribute( 'tabindex', '-1' );
		} );
		// "For me": questions that speak of "they" have a second wording.
		var reword = function () {
			var me = ( answers().who || [] ).indexOf( 'me' ) > -1;
			Array.prototype.forEach.call( form.querySelectorAll( 'legend[data-me]' ), function ( legend ) {
				legend.textContent = legend.getAttribute( me ? 'data-me' : 'data-other' );
			} );
		};
		// A message tied to one answer (the emergency numbers) shows the
		// moment that answer is chosen, and only then. Without this script
		// it is always on the page.
		var alerts = function () {
			Array.prototype.forEach.call( form.querySelectorAll( '.care-finder__alert' ), function ( note ) {
				var input = note.closest( 'fieldset' ).querySelector( 'input[value="' + note.getAttribute( 'data-for' ) + '"]' );
				note.hidden = ! ( input && input.checked );
			} );
		};
		form.classList.add( 'is-stepped' );
		alerts();
		show( steps[ 0 ], false );

		// A choice question needs an answer before moving on; each offers
		// a way to say "not sure". The typed question is optional. The
		// message sits under the answers and goes when one is chosen.
		var answered = function () {
			if ( 'FIELDSET' !== current.tagName || current.querySelector( 'input:checked' ) ) {
				return true;
			}
			if ( ! current.querySelector( '.ccs-field__error' ) ) {
				var many = !! current.querySelector( 'input[type="checkbox"]' );
				var error = make( 'p', 'ccs-field__error', form.getAttribute( many ? 'data-need-any' : 'data-need-one' ) );
				error.setAttribute( 'role', 'alert' );
				current.appendChild( error );
			}
			return false;
		};
		// The browser's Back button (and the swipe on a phone) steps back
		// through the questions. Without this it left the page and every
		// answer was lost, which is what a one-at-a-time form invites: each
		// question looks like a page. Each step forward adds a history
		// entry on the same address; Back, ours or the browser's, returns
		// through them. depth counts the entries added from this page.
		var canStep = !! ( window.history && window.history.pushState );
		var depth = 0;
		var remember = function ( result ) {
			if ( canStep ) {
				depth++;
				window.history.pushState( { ccsStep: steps.indexOf( current ), ccsDepth: depth, ccsResult: !! result }, '' );
			}
		};
		var advance = function () {
			if ( ! answered() ) {
				return;
			}
			var path = route();
			var to = path[ path.indexOf( current ) + 1 ];
			if ( to ) {
				show( to, true );
				remember( false );
				save( false );
			}
		};
		form.addEventListener( 'change', function ( event ) {
			var step = event.target.closest( 'fieldset' );
			if ( ! step ) {
				return;
			}
			var error = step.querySelector( '.ccs-field__error' );
			if ( error ) {
				error.remove();
			}
			// "Not sure yet" or "None of these" and the other ticks cancel
			// each other out.
			if ( 'checkbox' === event.target.type && event.target.checked ) {
				var unsure = 'unsure' === event.target.value;
				Array.prototype.forEach.call( step.querySelectorAll( 'input[type="checkbox"]' ), function ( box ) {
					if ( box !== event.target && ( unsure || 'unsure' === box.value ) ) {
						box.checked = false;
					}
				} );
			}
			if ( 'who' === step.getAttribute( 'data-q' ) ) {
				reword();
			}
			alerts();
			// An answer can open or close a branch: redraw the discs, and
			// Next or the send button, for the route as it now stands.
			show( current, false );
			save( false );
		} );

		next.addEventListener( 'click', advance );
		// Enter in the typed question moves on; it sends only from the last.
		form.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key && 'INPUT' === event.target.tagName && ! next.hidden ) {
				event.preventDefault();
				advance();
			}
		} );
		// The result is the last screen of this card (client, 7 Dec 2026:
		// "I don't like the results jump whatsoever, it should be a screen
		// in the questionnaire"). The answers are posted in the background,
		// the result block is taken from the page that comes back, and it
		// is shown here in place of the questions. If that fails for any
		// reason the form posts in the ordinary way, as it does without
		// this script.
		var screen = null;
		var book = null;
		// The last result and the answers it came from, for the browser's
		// Forward button.
		var kept = null;
		var keptFor = '';
		var sent = function () {
			return new URLSearchParams( new FormData( form ) ).toString();
		};
		// A refresh by accident kept nothing (client, 10 Dec 2026: "they
		// disappear on refresh, what about accidents!"). The answers, the
		// question reached and whether the result was showing are kept in
		// this tab's sessionStorage: on their own device only, never sent
		// anywhere, and gone when the tab is closed, which matters on a
		// shared or library computer. "Start again" clears them.
		var SAVE = 'ccsFindingWhatFits';
		var save = function ( result ) {
			try {
				window.sessionStorage.setItem( SAVE, JSON.stringify( {
					q: sent(),
					step: steps.indexOf( current ),
					result: !! result,
					// The result itself, so a refresh shows it at once. Fetching
					// it again first flashed the last question (client, 10 Dec
					// 2026: "the refresh glitches to condition search").
					html: result && kept ? kept.outerHTML : ''
				} ) );
			} catch ( e ) {}
		};
		var showResult = function ( block ) {
			if ( screen ) {
				screen.remove();
			}
			if ( book ) {
				book.remove();
			}
			screen = make( 'div', 'care-finder__screen' );
			screen.setAttribute( 'tabindex', '-1' );
			// Named by its heading, so a screen reader announces "Care that
			// may fit" when focus lands here, not the whole screen at once.
			screen.setAttribute( 'role', 'region' );
			if ( block.getAttribute( 'aria-labelledby' ) ) {
				screen.setAttribute( 'aria-labelledby', block.getAttribute( 'aria-labelledby' ) );
			}
			while ( block.firstChild ) {
				screen.appendChild( block.firstChild );
			}
			form.insertBefore( screen, foot );
			// The result's one filled button takes the place Next had, so the
			// card's main action is where the eye and thumb already are.
			// Under one clear answer the button stays below the figure, and
			// the quiet links (Start again) sit across from Back instead.
			var answer = screen.querySelector( '.care-finder-answer' );
			book = screen.querySelector( answer ? '.care-finder-result__foot' : '.care-finder-result__book' );
			if ( book ) {
				var holder = book.parentNode;
				foot.appendChild( book );
				if ( ! answer ) {
					holder.remove();
				}
			}
			form.classList.toggle( 'has-answer', !! answer );
			steps.forEach( function ( one ) {
				one.hidden = true;
			} );
			count.hidden = true;
			fill.style.width = '100%';
			next.hidden = true;
			submit.hidden = true;
			back.hidden = false;
			form.classList.add( 'has-result' );
			bindPrint( screen );
			screen.focus( { preventScroll: true } );
			form.scrollIntoView( { block: 'start' } );
		};
		var hideResult = function () {
			if ( screen ) {
				screen.remove();
				screen = null;
			}
			if ( book ) {
				book.remove();
				book = null;
			}
			count.hidden = false;
			form.classList.remove( 'has-result', 'has-answer' );
		};
		back.addEventListener( 'click', function () {
			if ( depth > 0 ) {
				// The popstate handler below does the moving.
				window.history.back();
				return;
			}
			if ( screen ) {
				// From the result, Back returns to the last question.
				hideResult();
				show( current, true );
				return;
			}
			var path = route();
			show( path[ path.indexOf( current ) - 1 ] || current, true );
		} );
		window.addEventListener( 'popstate', function ( event ) {
			var state = event.state;
			var ours = state && 'number' === typeof state.ccsStep;
			// Not one of ours (a link to a place on the page): leave it be,
			// unless it is the entry the questions started from.
			if ( ! ours && 0 === depth ) {
				return;
			}
			depth = ours ? state.ccsDepth : 0;
			hideResult();
			// Forward, back on to the result: show it again if the answers
			// are the ones it was worked out from.
			if ( ours && state.ccsResult && kept && keptFor === sent() ) {
				showResult( kept.cloneNode( true ) );
				return;
			}
			var to = ours ? steps[ state.ccsStep ] : steps[ 0 ];
			show( route().indexOf( to ) > -1 ? to : steps[ 0 ], true );
		} );

		form.addEventListener( 'submit', function ( event ) {
			// Answers left on a branch that was backed out of are not sent.
			var path = route();
			steps.forEach( function ( step ) {
				if ( path.indexOf( step ) < 0 ) {
					Array.prototype.forEach.call( step.querySelectorAll( 'input:checked' ), function ( input ) {
						input.checked = false;
					} );
				}
			} );
			if ( ! window.fetch || ! window.DOMParser || ! window.URLSearchParams || form.hasAttribute( 'data-plain' ) ) {
				return;
			}
			event.preventDefault();
			var plain = function () {
				form.setAttribute( 'data-plain', '' );
				form.submit();
			};
			// Feedback while the answers are sent (rule 20): the button says
			// so and cannot be pressed twice.
			var label = submit.textContent;
			submit.disabled = true;
			submit.textContent = form.getAttribute( 'data-busy' ) || label;
			form.setAttribute( 'aria-busy', 'true' );
			window.fetch( form.action.split( '#' )[ 0 ], {
				method: 'POST',
				body: new URLSearchParams( new FormData( form ) ),
				credentials: 'same-origin'
			} ).then( function ( reply ) {
				if ( ! reply.ok ) {
					throw new Error( 'no reply' );
				}
				return reply.text();
			} ).then( function ( html ) {
				var block = new DOMParser().parseFromString( html, 'text/html' ).getElementById( 'care-finder-result' );
				if ( ! block ) {
					throw new Error( 'no result' );
				}
				submit.disabled = false;
				submit.textContent = label;
				form.removeAttribute( 'aria-busy' );
				kept = document.importNode( block, true );
				keptFor = sent();
				showResult( kept.cloneNode( true ) );
				remember( true );
				save( true );
			} ).catch( plain );
		} );

		// A result the server put on the page (after a plain post) becomes
		// the card's last screen too, so there is only ever one card.
		var given = form.parentNode.querySelector( '.care-finder__result' );
		if ( given ) {
			kept = given.cloneNode( true );
			keptFor = sent();
			showResult( given );
			given.remove();
			save( true );
		}

		// "Start again" forgets the kept answers.
		form.parentNode.addEventListener( 'click', function ( event ) {
			var link = event.target.closest ? event.target.closest( 'a' ) : null;
			if ( link && link.href.split( '#' )[ 0 ].split( '?' )[ 0 ] === form.action.split( '#' )[ 0 ].split( '?' )[ 0 ] ) {
				try {
					window.sessionStorage.removeItem( SAVE );
				} catch ( e ) {}
			}
		} );

		// Arriving from the homepage's "Who is the care for?" (#who=me): that
		// answer is given and the next question is up. A fresh start, so any
		// kept answers go. The "#" part never leaves the browser, and is
		// taken off the address so a refresh keeps their place instead.
		var came = /^#who=([a-z]+)$/.exec( window.location.hash );
		var first = came && ! given ? form.querySelector( 'input[name="who"][value="' + came[ 1 ] + '"]' ) : null;
		if ( first ) {
			first.checked = true;
			form.classList.remove( 'is-restoring' );
			reword();
			alerts();
			show( route()[ 1 ] || steps[ 0 ], true );
			// The entry says which question it holds, so Back from the third
			// question comes to this one, not the first.
			window.history.replaceState( { ccsStep: steps.indexOf( current ), ccsDepth: 0, ccsResult: false }, '', window.location.pathname + window.location.search );
			save( false );
			return;
		}

		// After a refresh: tick the kept answers, go back to the question
		// they were on, and fetch the result again if it was showing.
		var stored = null;
		try {
			stored = JSON.parse( window.sessionStorage.getItem( SAVE ) || 'null' );
		} catch ( e ) {
			stored = null;
		}
		if ( given || ! stored || ! stored.q ) {
			form.classList.remove( 'is-restoring' );
			return;
		}
		new URLSearchParams( stored.q ).forEach( function ( value, name ) {
			Array.prototype.forEach.call( form.querySelectorAll( 'input[name="' + name.replace( /"/g, '' ) + '"]' ), function ( input ) {
				if ( ( 'radio' === input.type || 'checkbox' === input.type ) && input.value === value ) {
					input.checked = true;
				} else if ( 'text' === input.type && '' === input.value ) {
					input.value = value;
				}
			} );
		} );
		reword();
		alerts();
		var back_to = steps[ stored.step ];
		current = back_to && route().indexOf( back_to ) > -1 ? back_to : steps[ 0 ];
		var saved_block = stored.result && stored.html && window.DOMParser ? new DOMParser().parseFromString( stored.html, 'text/html' ).getElementById( 'care-finder-result' ) : null;
		if ( saved_block ) {
			form.classList.remove( 'is-restoring' );
			kept = document.importNode( saved_block, true );
			keptFor = stored.q;
			showResult( kept.cloneNode( true ) );
			return;
		}
		if ( ! stored.result || ! window.fetch || ! window.DOMParser ) {
			form.classList.remove( 'is-restoring' );
			show( current, false );
			return;
		}
		// No copy of the result kept (one saved before 10 Dec 2026): fetch
		// it again with the questions hidden, so the last question doesn't
		// flash up while it comes (client: "the refresh glitches to
		// condition search").
		form.classList.add( 'is-restoring' );
		var restored = function ( block ) {
			form.classList.remove( 'is-restoring' );
			if ( block ) {
				kept = document.importNode( block, true );
				keptFor = stored.q;
				showResult( kept.cloneNode( true ) );
				save( true );
			} else {
				show( current, false );
			}
		};
		window.fetch( form.action.split( '#' )[ 0 ], {
			method: 'POST',
			body: new URLSearchParams( stored.q ),
			credentials: 'same-origin'
		} ).then( function ( reply ) {
			return reply.ok ? reply.text() : '';
		} ).then( function ( html ) {
			restored( html ? new DOMParser().parseFromString( html, 'text/html' ).getElementById( 'care-finder-result' ) : null );
		} ).catch( function () {
			restored( null );
		} );
	} );

	// 7. The care finder's condition picker. Plain, the field is one text
	//    box. Here it searches a list of condition names as you type, shows
	//    the matches in a list under the box (the browser's own datalist
	//    did not appear in every browser), and adds each choice as a tag
	//    with its own hidden field, so several conditions can be given.
	//    Anything typed and not added is still sent, in the box itself.
	document.querySelectorAll( '[data-ccs-conditions]' ).forEach( function ( wrap ) {
		var input = wrap.querySelector( 'input[type="text"]' );
		var store = wrap.querySelector( '.care-finder__names' );
		var icons = wrap.querySelector( '.care-finder__icons' );
		var names = [];
		var chosen = [];
		try {
			names = JSON.parse( store.textContent );
			chosen = JSON.parse( wrap.getAttribute( 'data-chosen' ) || '[]' );
		} catch ( e ) {
			names = [];
		}
		if ( ! input || ! names.length ) {
			return;
		}
		var MAX = 8;
		var text = function ( key, value ) {
			return ( wrap.getAttribute( 'data-' + key ) || '%s' ).replace( '%s', value );
		};
		var norm = function ( value ) {
			return String( value ).toLowerCase().replace( /[’']/g, '' ).replace( /[^a-z0-9]+/g, ' ' ).trim();
		};
		var icon = function ( index ) {
			var svg = icons ? icons.content.querySelectorAll( 'svg' )[ index ] : null;
			return svg ? svg.cloneNode( true ) : document.createTextNode( '' );
		};
		var keys = names.map( norm );

		var tags = document.createElement( 'ul' );
		tags.className = 'care-finder__tags';
		tags.setAttribute( 'aria-label', wrap.getAttribute( 'data-chosen-label' ) || '' );
		tags.hidden = true;
		var list = document.createElement( 'div' );
		list.className = 'care-finder__suggest';
		list.id = input.id + '-suggest';
		list.setAttribute( 'role', 'listbox' );
		list.hidden = true;
		var live = document.createElement( 'p' );
		live.className = 'screen-reader-text';
		live.setAttribute( 'aria-live', 'polite' );
		input.parentNode.insertBefore( tags, input );
		input.parentNode.insertBefore( list, input.nextSibling );
		wrap.appendChild( live );

		input.value = '';
		input.removeAttribute( 'list' );
		input.setAttribute( 'role', 'combobox' );
		input.setAttribute( 'aria-autocomplete', 'list' );
		input.setAttribute( 'aria-expanded', 'false' );
		input.setAttribute( 'aria-controls', list.id );

		var active = -1;
		var has = function ( name ) {
			var key = norm( name );
			return chosen.some( function ( one ) {
				return norm( one ) === key;
			} );
		};

		var drawTags = function () {
			tags.textContent = '';
			chosen.forEach( function ( name ) {
				var item = document.createElement( 'li' );
				item.className = 'care-finder__tag';
				var label = document.createElement( 'span' );
				label.textContent = name;
				var field = document.createElement( 'input' );
				field.type = 'hidden';
				field.name = 'conds[]';
				field.value = name;
				var remove = document.createElement( 'button' );
				remove.type = 'button';
				remove.setAttribute( 'aria-label', text( 'remove', name ) );
				remove.appendChild( icon( 0 ) );
				remove.addEventListener( 'click', function () {
					chosen = chosen.filter( function ( one ) {
						return one !== name;
					} );
					drawTags();
					live.textContent = text( 'removed', name );
					input.focus();
				} );
				item.appendChild( label );
				item.appendChild( field );
				item.appendChild( remove );
				tags.appendChild( item );
			} );
			tags.hidden = ! chosen.length;
		};

		var close = function () {
			list.hidden = true;
			list.textContent = '';
			active = -1;
			input.setAttribute( 'aria-expanded', 'false' );
			input.removeAttribute( 'aria-activedescendant' );
		};

		var add = function ( name ) {
			name = String( name ).trim().slice( 0, 100 );
			if ( name && ! has( name ) && chosen.length < MAX ) {
				chosen.push( name );
				drawTags();
				live.textContent = text( 'added', name );
			}
			input.value = '';
			close();
		};

		var mark = function ( index ) {
			var options = list.children;
			active = options.length ? ( index + options.length ) % options.length : -1;
			Array.prototype.forEach.call( options, function ( option, n ) {
				option.setAttribute( 'aria-selected', n === active ? 'true' : 'false' );
			} );
			if ( active > -1 ) {
				input.setAttribute( 'aria-activedescendant', options[ active ].id );
			}
		};

		// Names that start with what was typed, then names with a word that
		// does; names that only contain it mid-word ("stro" in
		// claustrophobia) are a last resort. Five at most, then your own words.
		var suggest = function () {
			var typed = input.value.trim();
			var query = norm( typed );
			if ( query.length < 2 ) {
				close();
				return;
			}
			var first = [];
			var word = [];
			var rest = [];
			var exact = false;
			keys.forEach( function ( key, n ) {
				var at = key.indexOf( query );
				if ( at < 0 || has( names[ n ] ) ) {
					return;
				}
				exact = exact || key === query;
				( 0 === at ? first : ' ' === key.charAt( at - 1 ) ? word : rest ).push( names[ n ] );
			} );
			var found = first.concat( word );
			if ( found.length < 3 ) {
				found = found.concat( rest );
			}
			found = found.slice( 0, 5 );
			list.textContent = '';
			var row = function ( label, value ) {
				var option = document.createElement( 'div' );
				option.className = 'care-finder__option';
				option.id = list.id + '-' + list.children.length;
				option.setAttribute( 'role', 'option' );
				option.setAttribute( 'aria-selected', 'false' );
				var span = document.createElement( 'span' );
				span.textContent = label;
				option.appendChild( span );
				option.appendChild( icon( 1 ) );
				// mousedown, not click: the box must keep focus, and its
				// blur would close the list before a click arrived.
				option.addEventListener( 'mousedown', function ( event ) {
					event.preventDefault();
					add( value );
				} );
				list.appendChild( option );
			};
			found.forEach( function ( name ) {
				row( name, name );
			} );
			if ( ! exact && ! has( typed ) ) {
				row( text( 'own', typed ), typed );
			}
			list.hidden = ! list.children.length;
			input.setAttribute( 'aria-expanded', list.hidden ? 'false' : 'true' );
			active = -1;
			input.removeAttribute( 'aria-activedescendant' );
		};

		input.addEventListener( 'input', suggest );
		input.addEventListener( 'blur', function () {
			setTimeout( close, 120 );
		} );
		input.addEventListener( 'keydown', function ( event ) {
			if ( 'ArrowDown' === event.key || 'ArrowUp' === event.key ) {
				if ( list.hidden ) {
					suggest();
				}
				if ( ! list.hidden ) {
					event.preventDefault();
					mark( active + ( 'ArrowDown' === event.key ? 1 : -1 ) );
				}
			} else if ( 'Escape' === event.key && ! list.hidden ) {
				close();
			} else if ( 'Enter' === event.key && input.value.trim() ) {
				// Enter adds what is highlighted, or the words as typed. With
				// the box empty it is left alone, and sends the form.
				event.preventDefault();
				event.stopPropagation();
				if ( active > -1 ) {
					list.children[ active ].dispatchEvent( new MouseEvent( 'mousedown', { cancelable: true } ) );
				} else {
					add( input.value );
				}
			}
		} );

		wrap.classList.add( 'is-picker' );
		drawTags();
	} );

	// 8. The care finder's area check. Under "Where is the care needed?",
	//    for someone who is not sure: a postcode or a town is looked up in
	//    the lists the page carries, the answer is said in words, and the
	//    matching answer above is chosen for them. Nothing typed is sent.
	document.querySelectorAll( '[data-ccs-area-check]' ).forEach( function ( box ) {
		var input = box.querySelector( 'input' );
		var note = box.querySelector( '.care-finder__check-msg' );
		var step = box.closest( 'fieldset' );
		var areas;
		try {
			areas = JSON.parse( box.getAttribute( 'data-areas' ) );
		} catch ( e ) {
			return;
		}
		if ( ! input || ! note || ! step || ! areas.postcodes || ! areas.postcodes.length ) {
			return;
		}
		var tidy = function ( value ) {
			return String( value ).toLowerCase().replace( /[’']/g, '' ).replace( /[^a-z0-9]+/g, ' ' ).trim();
		};
		var places = {};
		areas.places.forEach( function ( place ) {
			places[ tidy( place ) ] = place;
		} );
		// The answer this check last picked, so it can take it back when
		// what is typed stops matching (an answer the visitor chose by hand
		// is never touched).
		var picked = null;
		var choose = function ( value, words, name ) {
			var radio = step.querySelector( 'input[value="' + value + '"]' );
			note.textContent = ( box.getAttribute( words ) || '' ).replace( '%s', name );
			if ( radio && ! radio.checked ) {
				radio.checked = true;
				radio.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}
			picked = radio;
		};
		var undo = function () {
			if ( picked && picked.checked ) {
				picked.checked = false;
				picked.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}
			picked = null;
		};
		step.addEventListener( 'click', function ( event ) {
			if ( 'radio' === event.target.type && event.isTrusted ) {
				picked = null;
			}
		} );
		box.hidden = false;
		input.addEventListener( 'input', function () {
			var typed = input.value.trim();
			// A postcode, whole or just its first half: "ME15 6AB", "me15".
			var code = typed.toUpperCase().replace( /\s+/g, '' ).match( /^([A-Z]{1,2}\d{1,2})[A-Z]?(\d[A-Z]{2})?$/ );
			if ( code ) {
				// "ME156AB" reads as ME1 + 56A...: with a second half, the
				// district is everything before the last three characters.
				var all = typed.toUpperCase().replace( /\s+/g, '' );
				var district = code[ 2 ] ? all.slice( 0, -3 ).replace( /[A-Z]$/, '' ) : code[ 1 ];
				choose( areas.postcodes.indexOf( district ) > -1 ? 'in' : 'out', areas.postcodes.indexOf( district ) > -1 ? 'data-in' : 'data-out', district );
				return;
			}
			var key = tidy( typed );
			if ( places[ key ] ) {
				choose( 'in', 'data-in', places[ key ] );
				return;
			}
			// Still typing a name we know: say nothing yet.
			var partial = key.length < 3 || Object.keys( places ).some( function ( place ) {
				return 0 === place.indexOf( key );
			} );
			undo();
			note.textContent = partial ? '' : ( box.getAttribute( 'data-unknown' ) || '' );
		} );
	} );

	// 1. Filter a list of <details> by what is typed. A second list of
	//    topics, each holding its own questions ([data-ccs-filter-groups]),
	//    is searched too: topics with a match open, the rest are hidden, and
	//    clearing the field puts everything back as it was.
	document.querySelectorAll( '[data-ccs-filter]' ).forEach( function ( input ) {
		var list = document.querySelector( input.getAttribute( 'data-ccs-filter' ) );
		if ( ! list ) {
			return;
		}
		var items = Array.prototype.slice.call( list.querySelectorAll( 'details' ) );
		var empty = list.parentNode.querySelector( '[data-ccs-filter-empty]' );
		var moreSel = input.getAttribute( 'data-ccs-filter-groups' );
		var more = moreSel ? document.querySelector( moreSel ) : null;
		var groups = more ? Array.prototype.slice.call( more.children ).filter( function ( el ) {
			return 'DETAILS' === el.tagName;
		} ) : [];
		var moreHead = more && more.parentNode ? more.parentNode.querySelector( '.faq-more__head' ) : null;

		function matches( el, words ) {
			var text = el.textContent.toLowerCase();
			return words.every( function ( word ) {
				return text.indexOf( word ) !== -1;
			} );
		}

		input.addEventListener( 'input', function () {
			var words = input.value.toLowerCase().split( /\s+/ ).filter( Boolean );
			var shown = 0;
			var shownMore = 0;
			items.forEach( function ( item ) {
				var match = matches( item, words );
				item.hidden = ! match;
				if ( match ) {
					shown++;
				}
			} );
			groups.forEach( function ( group ) {
				var found = 0;
				Array.prototype.forEach.call( group.querySelectorAll( 'details' ), function ( q ) {
					var match = matches( q, words );
					q.hidden = ! match;
					if ( match ) {
						found++;
					}
				} );
				group.hidden = 0 === found;
				group.open = words.length > 0 && found > 0;
				shownMore += found;
			} );
			if ( moreHead ) {
				moreHead.hidden = groups.length > 0 && 0 === shownMore;
			}
			if ( list ) {
				list.hidden = 0 === shown && shownMore > 0;
			}
			if ( empty ) {
				empty.hidden = shown + shownMore > 0;
			}
		} );
	} );

	// 1b. FAQ topics ([data-ccs-faq-browse]): a rail of topics beside one
	//     topic's questions. Choosing a topic (rail link, the "Topic" menu on
	//     a phone, or a link to #topic or #question) shows it; typing in the
	//     search shows every matching question in every topic instead.
	document.querySelectorAll( '[data-ccs-faq-browse]' ).forEach( function ( root ) {
		var panels = Array.prototype.slice.call( root.querySelectorAll( '.faq-panel' ) );
		var links = Array.prototype.slice.call( root.querySelectorAll( '.faq-rail__link' ) );
		var pick = root.querySelector( '[data-ccs-faq-pick]' );
		var scope = root.parentNode;
		var search = scope.querySelector( '[data-ccs-faq-search]' );
		var empty = scope.querySelector( '[data-ccs-faq-empty]' );
		if ( ! panels.length ) {
			return;
		}
		root.classList.add( 'is-enhanced' );

		function show( id ) {
			var found = false;
			panels.forEach( function ( panel ) {
				var on = panel.id === id;
				panel.classList.toggle( 'is-current', on );
				found = found || on;
			} );
			if ( ! found ) {
				panels[ 0 ].classList.add( 'is-current' );
				id = panels[ 0 ].id;
			}
			links.forEach( function ( link ) {
				if ( link.getAttribute( 'href' ) === '#' + id ) {
					link.setAttribute( 'aria-current', 'true' );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			} );
			if ( pick ) {
				pick.value = id;
			}
		}

		function clearSearch() {
			if ( search && search.value ) {
				search.value = '';
				filter();
			}
		}

		function filter() {
			var words = search ? search.value.toLowerCase().split( /\s+/ ).filter( Boolean ) : [];
			var total = 0;
			root.classList.toggle( 'is-searching', words.length > 0 );
			panels.forEach( function ( panel ) {
				var found = 0;
				Array.prototype.forEach.call( panel.querySelectorAll( 'details' ), function ( q ) {
					var text = q.textContent.toLowerCase();
					var match = words.every( function ( word ) {
						return text.indexOf( word ) !== -1;
					} );
					q.hidden = ! match;
					if ( match ) {
						found++;
					}
				} );
				panel.hidden = words.length > 0 && 0 === found;
				total += found;
			} );
			if ( empty ) {
				empty.hidden = total > 0;
			}
		}

		// A link to a topic, or to a question inside one.
		function fromHash( scroll ) {
			var id = decodeURIComponent( window.location.hash.slice( 1 ) );
			var target = id ? document.getElementById( id ) : null;
			var panel = target && target.closest ? target.closest( '.faq-panel' ) : null;
			if ( ! panel || ! root.contains( panel ) ) {
				return;
			}
			clearSearch();
			show( panel.id );
			if ( target !== panel && 'DETAILS' === target.tagName ) {
				target.open = true;
			}
			if ( scroll ) {
				target.scrollIntoView();
			}
		}

		links.forEach( function ( link ) {
			link.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				clearSearch();
				show( link.getAttribute( 'href' ).slice( 1 ) );
				if ( window.history && window.history.replaceState ) {
					window.history.replaceState( null, '', link.getAttribute( 'href' ) );
				}
			} );
		} );
		if ( pick ) {
			pick.addEventListener( 'change', function () {
				clearSearch();
				show( pick.value );
			} );
		}
		if ( search ) {
			search.addEventListener( 'input', filter );
		}
		window.addEventListener( 'hashchange', function () {
			fromHash( true );
		} );
		fromHash( true );
	} );

	// 2. Rate finder: the figures for the kind of care and the days chosen.
	document.querySelectorAll( '[data-ccs-rate-finder]' ).forEach( function ( root ) {
		var holder = root.querySelector( '[data-rate-data]' );
		var lines = Array.prototype.slice.call( root.querySelectorAll( '[data-rate-line]' ) );
		var rates;

		try {
			rates = JSON.parse( holder.textContent );
		} catch ( error ) {
			return;
		}
		if ( ! lines.length || ! rates ) {
			return;
		}

		function chosen( name ) {
			return root.querySelector( 'input[name="rate-' + name + '"]:checked' );
		}

		function draw() {
			var care = chosen( 'care' );
			var days = chosen( 'days' );
			if ( ! care || ! days || ! rates[ care.value ] ) {
				return;
			}
			lines.forEach( function ( line ) {
				var rate = rates[ care.value ][ line.getAttribute( 'data-rate-line' ) ];
				if ( rate ) {
					line.textContent = rate[ days.value ] || rate.weekday;
				}
			} );
		}

		root.addEventListener( 'change', draw );
		root.classList.add( 'is-enhanced' );
		draw();
	} );

	// 3. Resources hub: search and one category at a time.
	document.querySelectorAll( '[data-ccs-hub]' ).forEach( function ( root ) {
		var search = root.querySelector( '[data-hub-search]' );
		var items = Array.prototype.slice.call( root.querySelectorAll( '[data-hub-item]' ) );
		var count = root.querySelector( '[data-hub-count]' );
		var empty = root.querySelector( '[data-hub-empty]' );

		function draw() {
			var cat = root.querySelector( 'input[name="hub-cat"]:checked' );
			var want = cat ? cat.value : '';
			var words = search ? search.value.toLowerCase().split( /\s+/ ).filter( Boolean ) : [];
			var shown = 0;
			items.forEach( function ( item ) {
				var text = item.textContent.toLowerCase();
				var match = ( ! want || item.getAttribute( 'data-cat' ) === want ) && words.every( function ( word ) {
					return text.indexOf( word ) !== -1;
				} );
				item.hidden = ! match;
				if ( match ) {
					shown++;
				}
			} );
			if ( count ) {
				count.textContent = shown;
			}
			if ( empty ) {
				empty.hidden = shown > 0;
			}
		}

		root.addEventListener( 'change', draw );
		if ( search ) {
			search.addEventListener( 'input', draw );
		}
		root.classList.add( 'is-enhanced' );

		// ?show=care-guides arrives with that category already chosen.
		var asked = /[?&]show=([^&#]+)/.exec( window.location.search );
		if ( asked ) {
			var radio = root.querySelector( 'input[name="hub-cat"][value="' + decodeURIComponent( asked[ 1 ] ).replace( /[^a-z0-9-]/gi, '' ) + '"]' );
			if ( radio ) {
				radio.checked = true;
				draw();
			}
		}
	} );

	// 4. A link to one question or one part of a guide opens it.
	function openTarget() {
		var id = window.location.hash ? window.location.hash.slice( 1 ) : '';
		var target = id ? document.getElementById( id ) : null;
		if ( ! target ) {
			return;
		}
		if ( 'DETAILS' === target.tagName ) {
			target.open = true;
			target.scrollIntoView( { block: 'center' } );
		} else if ( 'tabpanel' === target.getAttribute( 'role' ) ) {
			var tab = document.getElementById( target.getAttribute( 'aria-labelledby' ) );
			if ( tab ) {
				tab.click();
				tab.closest( '[data-ccs-stepper]' ).scrollIntoView( { block: 'start' } );
			}
		}
	}
	window.addEventListener( 'load', openTarget );
	window.addEventListener( 'hashchange', openTarget );

	// 9. Email me my results ([data-ccs-finder-email]), Finding what fits
	//    (client, 10 Dec 2026). The box arrives with the result, so its
	//    link is shown, and its buttons handled, wherever it turns up.
	function showEmailBoxes() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-ccs-finder-ask][hidden]:not(.is-used)' ), function ( ask ) {
			ask.hidden = false;
		} );
	}
	showEmailBoxes();
	if ( window.MutationObserver ) {
		new MutationObserver( showEmailBoxes ).observe( document.body, { childList: true, subtree: true } );
	}
	document.addEventListener( 'click', function ( event ) {
		var open = event.target.closest ? event.target.closest( '[data-ccs-finder-open]' ) : null;
		var ask = open ? open.closest( '[data-ccs-finder-ask]' ) : null;
		var box = ask ? ask.parentNode.querySelector( '[data-ccs-finder-email]' ) : null;
		if ( box ) {
			ask.classList.add( 'is-used' );
			ask.hidden = true;
			box.hidden = false;
			Array.prototype.forEach.call( ask.parentNode.querySelectorAll( '.care-finder-fold[open]' ), function ( fold ) {
				fold.open = false;
			} );
			box.querySelector( '[data-field="email"]' ).focus();
		}
	} );
	// One thing open at a time on the result (client, 22 Dec 2026): opening a
	// fold closes the other and the email form. What was typed is kept, and a
	// sent form keeps its confirmation. (toggle does not bubble, so capture.)
	document.addEventListener( 'toggle', function ( event ) {
		var fold = event.target;
		if ( ! fold.classList || ! fold.classList.contains( 'care-finder-fold' ) || ! fold.open ) {
			return;
		}
		var top = fold.getBoundingClientRect().top;
		Array.prototype.forEach.call( fold.parentNode.querySelectorAll( '.care-finder-fold[open]' ), function ( other ) {
			if ( other !== fold ) {
				other.open = false;
			}
		} );
		var holder = fold.closest( '.care-finder-folds' );
		var box = holder ? holder.parentNode.querySelector( '[data-ccs-finder-email]' ) : null;
		var ask = holder ? holder.parentNode.querySelector( '[data-ccs-finder-ask]' ) : null;
		if ( box && ask && ! box.hidden && ! box.classList.contains( 'is-sent' ) ) {
			box.hidden = true;
			ask.classList.remove( 'is-used' );
			ask.hidden = false;
		}
		// Whatever closed above it, the link that was pressed stays put.
		window.requestAnimationFrame( function () {
			var moved = fold.getBoundingClientRect().top - top;
			if ( Math.abs( moved ) > 1 ) {
				window.scrollBy( { top: moved, behavior: 'instant' } );
			}
		} );
	}, true );
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '[data-ccs-finder-send]' ) : null;
		var box = button ? button.closest( '[data-ccs-finder-email]' ) : null;
		if ( ! box || button.disabled || ! window.fetch || ! window.FormData ) {
			return;
		}
		event.preventDefault();
		var msg = box.querySelector( '.care-finder-email__msg' );
		var data = new FormData();
		data.append( 'action', 'ccs_finder_email' );
		data.append( 'nonce', box.getAttribute( 'data-nonce' ) );
		data.append( 'answers', box.getAttribute( 'data-answers' ) );
		Array.prototype.forEach.call( box.querySelectorAll( '[data-field]' ), function ( field ) {
			data.append( field.getAttribute( 'data-field' ), 'checkbox' === field.type ? ( field.checked ? '1' : '0' ) : field.value );
		} );
		var label = button.textContent;
		button.disabled = true;
		button.textContent = box.getAttribute( 'data-sending' );
		msg.classList.remove( 'is-error', 'is-done' );
		msg.textContent = '';
		window.fetch( box.getAttribute( 'data-url' ), { method: 'POST', body: data, credentials: 'same-origin' } )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( reply ) {
				var text = reply && reply.data && reply.data.message ? reply.data.message : '';
				msg.textContent = text;
				msg.classList.add( reply && reply.success ? 'is-done' : 'is-error' );
				if ( reply && reply.success ) {
					// Sent: the form closes to its confirmation line (client, 22 Dec 2026).
					box.classList.add( 'is-sent' );
					msg.setAttribute( 'tabindex', '-1' );
					msg.focus( { preventScroll: true } );
					msg.scrollIntoView( { block: 'nearest' } );
				}
			} )
			.catch( function () {
				msg.textContent = ( window.ccsFormHandler && window.ccsFormHandler.failed ) || 'Sorry, that didn’t send. Please try again, or call us.';
				msg.classList.add( 'is-error' );
			} )
			.then( function () {
				button.disabled = false;
				button.textContent = label;
			} );
	} );
}() );
