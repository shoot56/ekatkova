/**
 * site-mobile-nav.js — prototype mobile navigation
 *
 * Zero-markup mobile menu: reads the existing .site-header__nav,
 * injects a hamburger button into the header and a full-screen
 * overlay cloned from the nav links. Wires open/close, Escape,
 * link-click and resize-past-breakpoint. Mirrors the behaviour of
 * the theme's header.php + site-header.js so the prototype matches
 * production without per-page markup.
 *
 * Include once per page: <script src="site-mobile-nav.js" defer></script>
 */
( function () {
    'use strict';

    var BP = 991;
    var header = document.querySelector( '.site-header' );
    if ( ! header ) { return; }

    var inner = header.querySelector( '.site-header__inner' );
    var nav   = header.querySelector( '.site-header__nav' );
    var brand = header.querySelector( '.site-header__brand-name' );
    if ( ! inner || ! nav ) { return; }

    // ─── Build hamburger button ────────────────────────────
    var toggle = document.createElement( 'button' );
    toggle.type = 'button';
    toggle.className = 'site-header__menu-toggle';
    toggle.setAttribute( 'aria-label', 'Menu' );
    toggle.setAttribute( 'aria-expanded', 'false' );
    toggle.innerHTML = '<span class="site-header__menu-toggle-bars" aria-hidden="true">'
        + '<span></span><span></span><span></span></span>';
    inner.appendChild( toggle );

    // ─── Build overlay from existing nav links ─────────────
    var overlay = document.createElement( 'div' );
    overlay.className = 'site-mobile-menu';
    overlay.setAttribute( 'hidden', '' );

    var brandName = brand ? brand.textContent : 'Menu';

    // Collect primary links (the <ul class="site-nav"> items)
    var links = '';
    var navList = nav.querySelector( '.site-nav' );
    if ( navList ) {
        Array.prototype.forEach.call( navList.querySelectorAll( 'li' ), function ( li ) {
            var a = li.querySelector( 'a' );
            if ( ! a ) { return; }
            var cur = li.classList.contains( 'current-menu-item' ) ? ' class="current-menu-item"' : '';
            links += '<li' + cur + '><a href="' + a.getAttribute( 'href' ) + '">' + a.textContent + '</a></li>';
        } );
    }
    // Contact pill → CTA
    var pill = nav.querySelector( '.site-header__contact-pill' );
    var pillHref = pill ? pill.getAttribute( 'href' ) : '#';

    overlay.innerHTML =
        '<div class="site-mobile-menu__head">'
        + '<span class="site-mobile-menu__brand">' + brandName + '</span>'
        + '<button type="button" class="site-mobile-menu__close" aria-label="Close menu">&times;</button>'
        + '</div>'
        + '<ul class="site-mobile-menu__nav">' + links + '</ul>'
        + '<div class="site-mobile-menu__contact">'
        + '<a href="tel:+14165550149" class="site-mobile-menu__phone">(416) 555 — 0149</a>'
        + '<a href="' + pillHref + '" class="site-mobile-menu__cta">Book a consultation</a>'
        + '</div>';
    document.body.appendChild( overlay );

    var closeBtn = overlay.querySelector( '.site-mobile-menu__close' );

    // ─── Open / close ──────────────────────────────────────
    function open() {
        overlay.removeAttribute( 'hidden' );
        // Double-rAF with a setTimeout fallback so the opacity
        // transition fires reliably even if rAF is throttled.
        requestAnimationFrame( function () {
            requestAnimationFrame( function () { document.body.classList.add( 'kk-menu-open' ); } );
        } );
        setTimeout( function () { document.body.classList.add( 'kk-menu-open' ); }, 20 );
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
    function toggleMenu() {
        document.body.classList.contains( 'kk-menu-open' ) ? close() : open();
    }

    toggle.addEventListener( 'click', toggleMenu );
    closeBtn.addEventListener( 'click', close );
    overlay.querySelectorAll( '.site-mobile-menu__nav a' ).forEach( function ( a ) {
        a.addEventListener( 'click', close );
    } );
    document.addEventListener( 'keydown', function ( e ) {
        if ( e.key === 'Escape' && document.body.classList.contains( 'kk-menu-open' ) ) { close(); }
    } );

    var lastW = window.innerWidth;
    window.addEventListener( 'resize', function () {
        var w = window.innerWidth;
        if ( w > BP && lastW <= BP && document.body.classList.contains( 'kk-menu-open' ) ) { close(); }
        lastW = w;
    }, { passive: true } );
} )();
