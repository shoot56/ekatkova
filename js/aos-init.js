/**
 * AOS scroll reveals — restrained motion from prototypes.
 */
( function () {
	'use strict';

	if ( typeof AOS === 'undefined' ) {
		document.querySelectorAll( '[data-aos]' ).forEach( function ( el ) {
			el.classList.add( 'aos-animate' );
		} );
		return;
	}

	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var groups  = [
		{ sel: '.hero__left > *', anim: 'fade-up', stagger: 90 },
		{ sel: '.hero__image', anim: 'fade-left' },
		{ sel: '.page-hero__left > *, .page-hero__copy > *', anim: 'fade-up', stagger: 90 },
		{ sel: '.page-hero__image', anim: 'fade-left' },
		{ sel: '.section__head', anim: 'fade-up' },
		{ sel: '.categories > .cat-tile', anim: 'fade-up', stagger: 70 },
		{ sel: '.listings-grid > .listing-card, .results-grid > .listing-card', anim: 'fade-up', stagger: 90 },
		{ sel: '.neighs > .neigh-card', anim: 'fade-up', stagger: 70 },
		{ sel: '.testimonials__grid > .testimonial', anim: 'fade-up', stagger: 90 },
		{ sel: '.blog-grid > .blog-card', anim: 'fade-up', stagger: 90 },
		{ sel: '.about-snippet__image', anim: 'fade-right' },
		{ sel: '.about-snippet__copy', anim: 'fade-left' },
		{ sel: '.split > .split__col', anim: 'fade-up', stagger: 110 },
		{ sel: '.contact__copy', anim: 'fade-right' },
		{ sel: '.contact__form-wrap, .contact__form', anim: 'fade-left' },
		{ sel: '.site-cta-strip__inner > *', anim: 'fade-up', stagger: 90 },
		{ sel: '.value-grid > .value-card', anim: 'fade-up', stagger: 70 },
		{ sel: '.process > .process-step', anim: 'fade-up', stagger: 80 },
		{ sel: '.feature-row__media', anim: 'fade-right' },
		{ sel: '.feature-row__copy', anim: 'fade-left' },
		{ sel: '.blog-featured__card', anim: 'fade-up' },
	];

	groups.forEach( function ( g ) {
		var nodes     = Array.prototype.slice.call( document.querySelectorAll( g.sel ) );
		var perParent = new Map();
		nodes.forEach( function ( el ) {
			if ( el.hasAttribute( 'data-aos' ) ) {
				return;
			}
			el.setAttribute( 'data-aos', g.anim );
			if ( g.stagger ) {
				var p = el.parentNode;
				var i = perParent.get( p ) || 0;
				if ( i > 0 ) {
					el.setAttribute( 'data-aos-delay', String( Math.min( i * g.stagger, 400 ) ) );
				}
				perParent.set( p, i + 1 );
			}
		} );
	} );

	AOS.init( {
		duration: 650,
		easing: 'ease-out-cubic',
		once: true,
		offset: 80,
		disable: reduced,
	} );
} )();
