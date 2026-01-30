<?php
/**
 * Theme Setup
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function sd_automation_setup() {
    /*
     * Make theme available for translation.
     */
    load_theme_textdomain('sd-automation', SD_THEME_DIR . '/languages');

    /*
     * Let WordPress manage the document title.
     */
    add_theme_support('title-tag');

    /*
     * Enable support for Post Thumbnails on posts and pages.
     */
    add_theme_support('post-thumbnails');

    /*
     * Register custom image sizes.
     */
    add_image_size('sd-hero', 1200, 800, true);
    add_image_size('sd-card', 600, 400, true);
    add_image_size('sd-thumbnail', 300, 200, true);
    add_image_size('sd-avatar', 150, 150, true);
    add_image_size('sd-product', 400, 533, true); // 3:4 ratio

    /*
     * Register navigation menus.
     */
    register_nav_menus(array(
        'primary'   => esc_html__('Primary Navigation', 'sd-automation'),
        'footer'    => esc_html__('Footer Navigation', 'sd-automation'),
        'mobile'    => esc_html__('Mobile Navigation', 'sd-automation'),
    ));

    /*
     * Switch default core markup to output valid HTML5.
     */
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    /*
     * Add support for core custom logo.
     */
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    /*
     * Add support for custom background.
     */
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));

    /*
     * Add theme support for selective refresh for widgets.
     */
    add_theme_support('customize-selective-refresh-widgets');

    /*
     * Add support for Block Styles.
     */
    add_theme_support('wp-block-styles');

    /*
     * Add support for full and wide align images.
     */
    add_theme_support('align-wide');

    /*
     * Add support for responsive embedded content.
     */
    add_theme_support('responsive-embeds');

    /*
     * Add support for custom line height controls.
     */
    add_theme_support('custom-line-height');

    /*
     * Add support for editor styles.
     */
    add_theme_support('editor-styles');

    /*
     * Add support for custom spacing controls.
     */
    add_theme_support('custom-spacing');

    /*
     * Disable custom colors in block color palettes.
     */
    add_theme_support('disable-custom-colors');

    /*
     * Add support for custom editor color palette.
     */
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => esc_html__('Primary', 'sd-automation'),
            'slug'  => 'primary',
            'color' => '#003366',
        ),
        array(
            'name'  => esc_html__('Accent', 'sd-automation'),
            'slug'  => 'accent',
            'color' => '#ff6600',
        ),
        array(
            'name'  => esc_html__('Navy Dark', 'sd-automation'),
            'slug'  => 'navy-dark',
            'color' => '#0a192f',
        ),
        array(
            'name'  => esc_html__('Soft Blue', 'sd-automation'),
            'slug'  => 'soft-blue',
            'color' => '#f0f7ff',
        ),
        array(
            'name'  => esc_html__('Soft Grey', 'sd-automation'),
            'slug'  => 'soft-grey',
            'color' => '#f8fafc',
        ),
        array(
            'name'  => esc_html__('White', 'sd-automation'),
            'slug'  => 'white',
            'color' => '#ffffff',
        ),
    ));
}
add_action('after_setup_theme', 'sd_automation_setup');

/**
 * Set the content width in pixels.
 */
function sd_automation_content_width() {
    $GLOBALS['content_width'] = apply_filters('sd_automation_content_width', 1280);
}
add_action('after_setup_theme', 'sd_automation_content_width', 0);

/**
 * Add custom classes to the body tag.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function sd_automation_body_classes($classes) {
    // Add a class for the page template
    if (is_page_template()) {
        $template = get_page_template_slug();
        $template = str_replace(array('page-templates/', '.php'), '', $template);
        $classes[] = 'template-' . sanitize_html_class($template);
    }

    // Add class if sidebar is active
    if (is_active_sidebar('sidebar-main')) {
        $classes[] = 'has-sidebar';
    }

    // Add class for single posts
    if (is_singular('post')) {
        $classes[] = 'single-post-layout';
    }

    // Add class for archive pages (only marker class, layout handled by inner container)
    if (is_archive() || is_home()) {
        $classes[] = 'archive-page';
    }

    // Add smooth scroll class
    $classes[] = 'smooth-scroll';

    return $classes;
}
add_filter('body_class', 'sd_automation_body_classes');

/**
 * Add pingback URL for single posts if pingbacks are open.
 */
function sd_automation_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'sd_automation_pingback_header');
