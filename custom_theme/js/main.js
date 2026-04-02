//
// header fixed
jQuery(window).scroll(function () {
    if (jQuery(this).scrollTop() > 200) {
        jQuery('header').addClass('fixedhead');
    } else {
        jQuery('header').removeClass('fixedhead');
    }
});


//
// slider_colections
if (jQuery('.slider_colections').is("*")) {
    jQuery('.slider_colections').slick({
        centerMode: true,
        centerPadding: '150px',
        slidesToShow: 4,
        dots: false,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 2000,
        pauseOnHover: false,
        pauseOnFocus: false,
        responsive: [
            {
                breakpoint: 820,
                settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '80px',
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 640,
                settings: {
                    arrows: true,
                    centerMode: true,
                    centerPadding: '40px',
                    slidesToShow: 1
                }
            }
        ]
    });
};


//
//burgermenu
jQuery('.burgermenu').click(function () {
    jQuery('.burgermenu').toggleClass('open');
    jQuery('.mainmenu').toggleClass('open');
    // jQuery('main').toggleClass('openmenu');
    //.slick-prev, .slick-next
    jQuery('.slick-prev').toggleClass('arrownone');
    jQuery('.slick-next').toggleClass('arrownone');
    return false;
});


//
//open_search
jQuery('#open_search').click(function () {
    jQuery('.layer_search').addClass('active');
    return false;
});


//
//close_search
jQuery('.close_search').click(function () {
    jQuery('.layer_search').removeClass('active');
    return false;
});

jQuery( document ).ready(function() {
    console.log( "ready!" );

    //
    // woocommerce_page
    if (jQuery('.woocommerce-page').is("*")) {
        jQuery('.content-area').addClass('container');
        jQuery('main').addClass('woocommerce_page');
    };

    if (jQuery('.category_description').is("*")) {
        jQuery('.category_description').prependTo('#main');
    };


    if (jQuery('.woocommerce-breadcrumb').is("*")) {
        jQuery('.woocommerce-breadcrumb').remove();
    };

    if (jQuery('.woocommerce-result-count').is("*")) {
        jQuery('.woocommerce-result-count').remove();
    };

    if (jQuery('.woocommerce-ordering').is("*")) {
        jQuery('.woocommerce-ordering').remove();
    };

    setTimeout(function() { 
        if (jQuery('.woocommerce-product-gallery').is("*")) {
            console.log('here woocommerce-product-gallery');
            jQuery('.wpgs_image.slick-slide:first-child').remove();
            jQuery('.wpgs-nav').remove();
            console.log('here remove');
            jQuery('.wpgs_image.slick-slide:first-child').addClass('slick-current');
            console.log('here current');
            jQuery('.wpgs_image.slick-slide:first-child').addClass('slick-active');
            console.log('here active');
            jQuery('.wpgs_image.slick-slide:first-child').css('left','0');
            jQuery('.wpgs_image.slick-slide:first-child').css('opacity','1');
            console.log('here left opacity');
        };
    }, 600);

});

jQuery(document).ready(function($) {
    $('#menu-menu-principal a').each(function() {
        if ($(this).attr('href') === '' || $(this).attr('href') === '#') {
            $(this).addClass('nolink');
        }
    });
});



// // menu user
// jQuery('#menu-menu-mi-cuenta li a img').wrap('<span class="avataruser"></span>');
// jQuery('#menu-menu-mi-cuenta li a img').remove();


// // single-product
// if (jQuery('.single-product').is("*")) {
//     jQuery('.product.type-product').addClass('row g-0');
//     jQuery('.product.type-product .woocommerce-product-gallery').addClass('col-md-7');
//     jQuery('.product.type-product .images.gallery_container').addClass('col-md-7');
//     jQuery('.product.type-product .summary.entry-summary').addClass('col-md-5');
//     jQuery('.product.type-product .woocommerce-tabs').addClass('col-md-12');
//     //.flex-control-nav.flex-control-thumbs
//     jQuery('.flex-control-nav.flex-control-thumbs').slick({
//         infinite: false,
//         autoplay: false,
//         slidesToShow: 4,
//         slidesToScroll: 1
//     });
// };


// // checkout woocommerce-checkout
// if (jQuery('.checkout.woocommerce-checkout').is("*")) {
//     jQuery('.checkout.woocommerce-checkout').addClass('row');
//     jQuery('.checkout.woocommerce-checkout .col2-set').addClass('col-md-7');
//     jQuery('.checkout.woocommerce-checkout .col-md-7').removeClass('col2-set');
//     jQuery('.checkout.woocommerce-checkout .col-md-7 .col-1').removeClass('col-1');
//     jQuery('.checkout.woocommerce-checkout .col-md-7 .col-2').removeClass('col-2');

//     document.body.innerHTML += "<div class='coltupedido col-md-5'></div>";
//     jQuery(".coltupedido").appendTo(".checkout.woocommerce-checkout");
//     jQuery("h3#order_review_heading").appendTo(".coltupedido");
//     jQuery("#order_review").appendTo(".coltupedido");
// };


// // setTimeout(function() { 
// if (jQuery('.woocommerce-MyAccount-navigation').is("*")) {
//     //console.log('buu');
//     jQuery(".woocommerce-MyAccount-navigation-link.woocommerce-MyAccount-navigation-link--customer-logout").appendTo(".woocommerce-MyAccount-navigation ul");
// };
// // }, 500);


// //
// // Acordeon add info product
// jQuery(function () {
//     (function ($) {

//         $.fn.accordion = function (custom) {
//             var defaults = {
//                 keepOpen: false,
//                 startingOpen: false
//             }
//             var settings = $.extend({}, defaults, custom);
//             if (settings.startingOpen) {
//                 jQuery(settings.startingOpen).show();
//             }

//             return this.each(function () {
//                 var obj = $(this);
//                 jQuery('li a', obj).click(function (event) {
//                     jQuery(".is_open").removeClass("is_open");
//                     var elem = $(this).next();
//                     if (elem.is('ul')) {
//                         event.preventDefault();
//                         if (!settings.keepOpen) {
//                             obj.find('ul:visible').not(elem).not(elem.parents('ul:visible')).slideUp();
//                         }
//                         elem.slideToggle("", function () {
//                             console.log(jQuery(this).parent().addClass("is_open"));
//                         });
//                     }
//                 });
//             });
//         };
//     })(jQuery);

//     jQuery('.addinfo-product ul').accordion({ keepOpen: false, startingOpen: '#open' });
// });
