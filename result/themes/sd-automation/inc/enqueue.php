<?php
/**
 * Enqueue Scripts and Styles
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue styles and scripts.
 */
function sd_automation_scripts() {
    // Google Fonts - Plus Jakarta Sans
    $google_fonts_url = add_query_arg(
        array(
            'family' => 'Plus+Jakarta+Sans:wght@400;500;600;700;800',
            'display' => 'swap',
        ),
        'https://fonts.googleapis.com/css2'
    );
    wp_enqueue_style(
        'sd-google-fonts',
        $google_fonts_url,
        array(),
        null
    );

    // Material Symbols Icons
    $material_icons_url = add_query_arg(
        array(
            'family' => 'Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
            'display' => 'swap',
        ),
        'https://fonts.googleapis.com/css2'
    );
    wp_enqueue_style(
        'sd-material-icons',
        $material_icons_url,
        array(),
        null
    );

    // Main Stylesheet
    wp_enqueue_style(
        'sd-automation-style',
        get_stylesheet_uri(),
        array('sd-google-fonts', 'sd-material-icons'),
        SD_THEME_VERSION
    );

    // Header Styles
    wp_enqueue_style(
        'sd-header',
        SD_THEME_ASSETS . '/css/layout/header.css',
        array('sd-automation-style'),
        SD_THEME_VERSION
    );

    // Footer Styles
    wp_enqueue_style(
        'sd-footer',
        SD_THEME_ASSETS . '/css/layout/footer.css',
        array('sd-automation-style'),
        SD_THEME_VERSION
    );

    // Navigation/Mega Menu Styles
    wp_enqueue_style(
        'sd-navigation',
        SD_THEME_ASSETS . '/css/layout/navigation.css',
        array('sd-automation-style'),
        SD_THEME_VERSION
    );

    // Homepage specific styles
    if (is_front_page() || is_page_template('page-templates/template-home.php')) {
        wp_enqueue_style(
            'sd-home',
            SD_THEME_ASSETS . '/css/pages/home.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // Archive/Category pages
    if (is_archive() || is_home() || is_search()) {
        wp_enqueue_style(
            'sd-archive',
            SD_THEME_ASSETS . '/css/pages/archive.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // Single post pages
    if (is_singular('post')) {
        wp_enqueue_style(
            'sd-single',
            SD_THEME_ASSETS . '/css/pages/single.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // About page
    if (is_page_template('page-templates/template-about.php')) {
        wp_enqueue_style(
            'sd-about',
            SD_THEME_ASSETS . '/css/pages/about.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // Contact page
    if (is_page_template('page-templates/template-contact.php')) {
        wp_enqueue_style(
            'sd-contact',
            SD_THEME_ASSETS . '/css/pages/contact.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // Single product pages
    if (is_singular('product')) {
        wp_enqueue_style(
            'sd-single-product',
            SD_THEME_ASSETS . '/css/pages/single-product.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // Component CSS files
    wp_enqueue_style(
        'sd-buttons',
        SD_THEME_ASSETS . '/css/components/buttons.css',
        array('sd-automation-style'),
        SD_THEME_VERSION
    );

    wp_enqueue_style(
        'sd-forms',
        SD_THEME_ASSETS . '/css/components/forms.css',
        array('sd-automation-style'),
        SD_THEME_VERSION
    );

    wp_enqueue_style(
        'sd-cards',
        SD_THEME_ASSETS . '/css/components/cards.css',
        array('sd-automation-style'),
        SD_THEME_VERSION
    );

    // Comments CSS (only on singular pages with comments)
    if (is_singular() && comments_open()) {
        wp_enqueue_style(
            'sd-comments',
            SD_THEME_ASSETS . '/css/components/comments.css',
            array('sd-automation-style'),
            SD_THEME_VERSION
        );
    }

    // Navigation JavaScript
    wp_enqueue_script(
        'sd-navigation',
        SD_THEME_ASSETS . '/js/navigation.js',
        array(),
        SD_THEME_VERSION,
        true
    );

    // Main JavaScript
    wp_enqueue_script(
        'sd-main',
        SD_THEME_ASSETS . '/js/main.js',
        array(),
        SD_THEME_VERSION,
        true
    );

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Localize script for AJAX and other dynamic data
    wp_localize_script('sd-main', 'sdAutomation', array(
        'ajaxUrl'    => admin_url('admin-ajax.php'),
        'siteUrl'    => home_url('/'),
        'themeUrl'   => SD_THEME_URI,
        'isLoggedIn' => is_user_logged_in(),
        'i18n'       => array(
            'loading'    => esc_html__('Loading...', 'sd-automation'),
            'error'      => esc_html__('An error occurred.', 'sd-automation'),
            'menuOpen'   => esc_html__('Open menu', 'sd-automation'),
            'menuClose'  => esc_html__('Close menu', 'sd-automation'),
        ),
    ));
}
add_action('wp_enqueue_scripts', 'sd_automation_scripts');

/**
 * Enqueue block editor styles.
 */
function sd_automation_editor_styles() {
    // Add Google Fonts to editor
    add_editor_style('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    
    // Add custom editor styles
    add_editor_style('assets/css/editor-style.css');
}
add_action('after_setup_theme', 'sd_automation_editor_styles');

/**
 * Preload critical fonts.
 */
function sd_automation_preload_fonts() {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php
}
add_action('wp_head', 'sd_automation_preload_fonts', 1);

/**
 * Add defer attribute to certain scripts.
 *
 * @param string $tag    The script tag.
 * @param string $handle The script handle.
 * @return string
 */
function sd_automation_defer_scripts($tag, $handle) {
    $defer_scripts = array(
        'sd-navigation',
        'sd-main',
    );

    if (in_array($handle, $defer_scripts, true)) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'sd_automation_defer_scripts', 10, 2);
