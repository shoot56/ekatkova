/**
 * Listings filter — auto-submit on change, chip removal.
 */
( function () {
	'use strict';

	var form = document.querySelector( '.filters' );
	if ( ! form ) {
		return;
	}

	form.querySelectorAll( 'select, input[type="number"], input[type="search"]' ).forEach( function ( el ) {
		el.addEventListener( 'change', function () {
			form.submit();
		} );
		if ( el.type === 'search' ) {
			el.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' ) {
					form.submit();
				}
			} );
		}
	} );

	document.querySelectorAll( '[data-remove-filter]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var key = btn.getAttribute( 'data-remove-filter' );
			var url = new URL( window.location.href );
			if ( 'price' === key ) {
				url.searchParams.delete( 'min_price' );
				url.searchParams.delete( 'max_price' );
			} else {
				url.searchParams.delete( key );
			}
			url.searchParams.delete( 'paged' );
			window.location.href = url.toString();
		} );
	} );
} )();
