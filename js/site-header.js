/**
 * Sticky header + mobile navigation.
 */
( function () {
	'use strict';

	var BP = 991;
	var header = document.querySelector( '[data-site-header]' );
	if ( ! header ) {
		return;
	}

	var inner = header.querySelector( '.site-header__inner' );
	var nav   = header.querySelector( '.site-header__nav' );
	var brand = header.querySelector( '.site-header__brand-name' );
	if ( ! inner || ! nav ) {
		return;
	}

	var ticking = false;
	function updateScroll() {
		header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		ticking = false;
	}
	window.addEventListener(
		'scroll',
		function () {
			if ( ! ticking ) {
				window.requestAnimationFrame( updateScroll );
				ticking = true;
			}
		},
		{ passive: true }
	);
	updateScroll();

	var toggle = document.createElement( 'button' );
	toggle.type = 'button';
	toggle.className = 'site-header__menu-toggle';
	toggle.setAttribute( 'aria-label', 'Menu' );
	toggle.setAttribute( 'aria-expanded', 'false' );
	toggle.innerHTML =
		'<span class="site-header__menu-toggle-bars" aria-hidden="true">' +
		'<span></span><span></span><span></span></span>';
	inner.appendChild( toggle );

	var overlay = document.createElement( 'div' );
	overlay.className = 'site-mobile-menu';
	overlay.setAttribute( 'hidden', '' );

	var brandName = brand ? brand.textContent : 'Menu';
	var links     = '';
	var navList   = nav.querySelector( '.site-nav' );
	if ( navList ) {
		Array.prototype.forEach.call( navList.querySelectorAll( 'li' ), function ( li ) {
			var a = li.querySelector( 'a' );
			if ( ! a ) {
				return;
			}
			var cur = li.classList.contains( 'current-menu-item' ) ? ' class="current-menu-item"' : '';
			links += '<li' + cur + '><a href="' + a.getAttribute( 'href' ) + '">' + a.textContent + '</a></li>';
		} );
	}

	var pill     = nav.querySelector( '.site-header__contact-pill' );
	var pillHref = pill ? pill.getAttribute( 'href' ) : '#';
	var phoneEl  = document.querySelector( '.site-footer__phone' );
	var phone    = phoneEl ? phoneEl.getAttribute( 'href' ) : 'tel:+16472735450';
	var phoneTxt = phoneEl ? phoneEl.textContent : '647.273.5450';

	overlay.innerHTML =
		'<div class="site-mobile-menu__head">' +
		'<span class="site-mobile-menu__brand">' + brandName + '</span>' +
		'<button type="button" class="site-mobile-menu__close" aria-label="Close menu">&times;</button>' +
		'</div>' +
		'<ul class="site-mobile-menu__nav">' + links + '</ul>' +
		'<div class="site-mobile-menu__contact">' +
		'<a href="' + phone + '" class="site-mobile-menu__phone">' + phoneTxt + '</a>' +
		'<a href="' + pillHref + '" class="site-mobile-menu__cta">Book a consultation</a>' +
		'</div>';
	document.body.appendChild( overlay );

	var closeBtn = overlay.querySelector( '.site-mobile-menu__close' );

	function open() {
		overlay.removeAttribute( 'hidden' );
		requestAnimationFrame( function () {
			requestAnimationFrame( function () {
				document.body.classList.add( 'kk-menu-open' );
			} );
		} );
		setTimeout( function () {
			document.body.classList.add( 'kk-menu-open' );
		}, 20 );
		toggle.setAttribute( 'aria-expanded', 'true' );
		document.body.style.overflow = 'hidden';
	}

	function close() {
		document.body.classList.remove( 'kk-menu-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		document.body.style.overflow = '';
		setTimeout( function () {
			if ( ! document.body.classList.contains( 'kk-menu-open' ) ) {
				overlay.setAttribute( 'hidden', '' );
			}
		}, 260 );
	}

	toggle.addEventListener( 'click', function () {
		document.body.classList.contains( 'kk-menu-open' ) ? close() : open();
	} );
	closeBtn.addEventListener( 'click', close );
	overlay.querySelectorAll( '.site-mobile-menu__nav a' ).forEach( function ( a ) {
		a.addEventListener( 'click', close );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && document.body.classList.contains( 'kk-menu-open' ) ) {
			close();
		}
	} );

	var lastW = window.innerWidth;
	window.addEventListener(
		'resize',
		function () {
			var w = window.innerWidth;
			if ( w > BP && lastW <= BP && document.body.classList.contains( 'kk-menu-open' ) ) {
				close();
			}
			lastW = w;
		},
		{ passive: true }
	);
} )();
