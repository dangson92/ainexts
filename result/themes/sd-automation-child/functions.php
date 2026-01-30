<?php
/**
 * SD Automation Child Theme Functions
 *
 * @package SD_Automation_Child
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue parent and child theme styles.
 */
function sd_automation_child_enqueue_styles() {
    // Parent theme main stylesheet
    wp_enqueue_style(
        'sd-automation-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme('sd-automation')->get('Version')
    );

    // Child theme stylesheet
    wp_enqueue_style(
        'sd-automation-child-style',
        get_stylesheet_uri(),
        array('sd-automation-parent-style'),
        wp_get_theme()->get('Version')
    );

    // Optional: Add custom child theme scripts
    // wp_enqueue_script(
    //     'sd-automation-child-script',
    //     get_stylesheet_directory_uri() . '/assets/js/custom.js',
    //     array(),
    //     wp_get_theme()->get('Version'),
    //     true
    // );
}
add_action('wp_enqueue_scripts', 'sd_automation_child_enqueue_styles');

/**
 * =====================================================
 * ADD YOUR CUSTOM FUNCTIONS BELOW
 * =====================================================
 */

/**
 * Example: Add custom body class
 */
// function sd_child_body_class($classes) {
//     $classes[] = 'sd-child-theme';
//     return $classes;
// }
// add_filter('body_class', 'sd_child_body_class');

/**
 * Example: Override parent theme function
 * Use the same function name to override parent functions (if they are pluggable)
 */

/**
 * Example: Add custom shortcode
 */
// function sd_child_custom_shortcode($atts) {
//     return '<div class="custom-element">Custom Content</div>';
// }
// add_shortcode('sd_custom', 'sd_child_custom_shortcode');

/**
 * Example: Customize excerpt length
 */
// function sd_child_excerpt_length($length) {
//     return 25;
// }
// add_filter('excerpt_length', 'sd_child_excerpt_length');

/**
 * Example: Add custom widget area
 */
// function sd_child_register_sidebars() {
//     register_sidebar(array(
//         'name'          => __('Custom Sidebar', 'sd-automation-child'),
//         'id'            => 'sidebar-custom',
//         'description'   => __('Custom sidebar for child theme.', 'sd-automation-child'),
//         'before_widget' => '<section class="widget %2$s">',
//         'after_widget'  => '</section>',
//         'before_title'  => '<h3 class="widget-title">',
//         'after_title'   => '</h3>',
//     ));
// }
// add_action('widgets_init', 'sd_child_register_sidebars');
