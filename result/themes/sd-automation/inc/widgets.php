<?php
/**
 * Widget Areas Registration
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register widget areas.
 */
function sd_automation_widgets_init() {
    // Main Sidebar
    register_sidebar(array(
        'name'          => esc_html__('Main Sidebar', 'sd-automation'),
        'id'            => 'sidebar-main',
        'description'   => esc_html__('Add widgets here to appear in the main sidebar.', 'sd-automation'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    // Archive Sidebar
    register_sidebar(array(
        'name'          => esc_html__('Archive Sidebar', 'sd-automation'),
        'id'            => 'sidebar-archive',
        'description'   => esc_html__('Add widgets here to appear in archive/category pages.', 'sd-automation'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    // Single Post Sidebar
    register_sidebar(array(
        'name'          => esc_html__('Single Post Sidebar', 'sd-automation'),
        'id'            => 'sidebar-single',
        'description'   => esc_html__('Add widgets here to appear in single post pages.', 'sd-automation'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    // Footer Column 1
    register_sidebar(array(
        'name'          => esc_html__('Footer Column 1', 'sd-automation'),
        'id'            => 'footer-1',
        'description'   => esc_html__('First footer column - typically company info.', 'sd-automation'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));

    // Footer Column 2
    register_sidebar(array(
        'name'          => esc_html__('Footer Column 2', 'sd-automation'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Second footer column - typically products.', 'sd-automation'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));

    // Footer Column 3
    register_sidebar(array(
        'name'          => esc_html__('Footer Column 3', 'sd-automation'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Third footer column - typically support links.', 'sd-automation'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));

    // Footer Column 4
    register_sidebar(array(
        'name'          => esc_html__('Footer Column 4', 'sd-automation'),
        'id'            => 'footer-4',
        'description'   => esc_html__('Fourth footer column - typically contact info.', 'sd-automation'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'sd_automation_widgets_init');
