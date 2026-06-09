/**
 * Copy link button on single posts.
 */
( function () {
	'use strict';
	document.querySelectorAll( '[data-copy-link]' ).forEach( function ( el ) {
		el.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			var url = el.getAttribute( 'data-copy-link' );
			if ( navigator.clipboard && url ) {
				navigator.clipboard.writeText( url );
			}
		} );
	} );
} )();
