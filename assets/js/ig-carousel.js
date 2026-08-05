/* ============================================================
   INSTAGRAM HIGHLIGHTS CAROUSEL — Swiper init
   ============================================================ */

document.addEventListener( 'DOMContentLoaded', function () {
    if ( typeof Swiper === 'undefined' ) return;

    new Swiper( '.ig-swiper', {
        slidesPerView:  'auto',
        spaceBetween:   20,
        loop:           true,
        grabCursor:     true,
        speed:          600,
        autoplay: {
            delay:                  2800,
            disableOnInteraction:   false,
            pauseOnMouseEnter:      true,
        },
        pagination: {
            el:        '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            0:   { spaceBetween: 12 },
            768: { spaceBetween: 20 },
        },
    } );
} );
