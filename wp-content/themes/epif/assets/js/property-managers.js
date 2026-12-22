/**
 * Property-manager landing page: the two-sided pill and the sticky nav bar.
 * Without JavaScript the pill shows both sides as plain links and the sticky bar stays hidden;
 * the quick-nav menu at the top still works because it is a <details> element.
 */
( function () {
	'use strict';

	var pill = document.querySelector( '.epif-pill' );
	if ( pill ) {
		var canHover = window.matchMedia( '(hover: hover)' ).matches;
		var sides = pill.querySelectorAll( '.epif-pill-side' );
		var open = function ( side ) {
			pill.classList.remove( 'is-past', 'is-future' );
			sides.forEach( function ( el ) {
				el.setAttribute( 'aria-expanded', String( el.dataset.side === side ) );
			} );
			if ( side ) {
				pill.classList.add( 'is-' + side );
			}
		};
		pill.classList.add( 'is-ready' );
		sides.forEach( function ( el ) {
			var side = el.dataset.side;
			if ( canHover ) {
				el.addEventListener( 'mouseenter', function () { open( side ); } );
				el.addEventListener( 'focus', function () { open( side ); } );
			} else {
				// First tap reveals the side, second tap follows the link.
				el.addEventListener( 'click', function ( e ) {
					if ( ! pill.classList.contains( 'is-' + side ) ) {
						e.preventDefault();
						open( side );
					}
				} );
			}
		} );
		if ( canHover ) {
			pill.addEventListener( 'mouseleave', function () {
				if ( ! pill.contains( document.activeElement ) ) {
					open( null );
				}
			} );
			pill.addEventListener( 'focusout', function ( e ) {
				if ( ! pill.contains( e.relatedTarget ) ) {
					open( null );
				}
			} );
		}
		var hint = document.querySelector( '.epif-pill-hint' );
		if ( hint && hint.dataset[ canHover ? 'hover' : 'tap' ] ) {
			hint.textContent = hint.dataset[ canHover ? 'hover' : 'tap' ];
		}
	}

	// Sticky nav: appears once the hero has scrolled out of view.
	var hero = document.querySelector( '.epif-pm-intro' );
	var bar = document.querySelector( '.epif-pm-sticky' );
	if ( hero && bar && 'IntersectionObserver' in window ) {
		var setShown = function ( shown ) {
			bar.classList.toggle( 'is-shown', shown );
			bar.inert = ! shown;
			bar.setAttribute( 'aria-hidden', String( ! shown ) );
		};
		setShown( false );
		new IntersectionObserver( function ( entries ) {
			setShown( ! entries[ 0 ].isIntersecting );
		}, { rootMargin: '-80px 0px 0px 0px' } ).observe( hero );
	}

	// Close a quick-nav menu after a link is chosen, on Escape, or on a click outside it.
	var quicks = document.querySelectorAll( '.epif-pm-quick' );
	quicks.forEach( function ( quick ) {
		quick.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				quick.open = false;
			}
		} );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		quicks.forEach( function ( quick ) {
			if ( quick.open ) {
				quick.open = false;
				quick.querySelector( 'summary' ).focus();
			}
		} );
	} );
	document.addEventListener( 'click', function ( e ) {
		quicks.forEach( function ( quick ) {
			if ( quick.open && ! quick.contains( e.target ) ) {
				quick.open = false;
			}
		} );
	} );
}() );
