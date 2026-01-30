/**
 * Customizer Live Preview
 *
 * @package SD_Automation
 */

(function ($) {
    'use strict';

    // Site title
    wp.customize('blogname', function (value) {
        value.bind(function (to) {
            $('.site-title').text(to);
        });
    });

    // Site description
    wp.customize('blogdescription', function (value) {
        value.bind(function (to) {
            $('.site-description').text(to);
        });
    });

    // Phone number
    wp.customize('sd_phone', function (value) {
        value.bind(function (to) {
            $('.contact-phone').text(to);
        });
    });

    // Email
    wp.customize('sd_email', function (value) {
        value.bind(function (to) {
            $('.contact-email').text(to);
        });
    });

    // Address
    wp.customize('sd_address', function (value) {
        value.bind(function (to) {
            $('.contact-address').text(to);
        });
    });

    // Copyright text
    wp.customize('sd_copyright', function (value) {
        value.bind(function (to) {
            $('.copyright').html(to);
        });
    });

    // Footer description
    wp.customize('sd_footer_description', function (value) {
        value.bind(function (to) {
            $('.footer-description').text(to);
        });
    });

})(jQuery);
