<?php
/**
 * SD Automation Theme Functions
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Constants
 */
define('SD_THEME_VERSION', time()); // Use timestamp for cache busting during development
define('SD_THEME_DIR', get_template_directory());
define('SD_THEME_URI', get_template_directory_uri());
define('SD_THEME_ASSETS', SD_THEME_URI . '/assets');

/**
 * Include Theme Files
 */
require_once SD_THEME_DIR . '/inc/theme-setup.php';
require_once SD_THEME_DIR . '/inc/enqueue.php';
require_once SD_THEME_DIR . '/inc/widgets.php';
require_once SD_THEME_DIR . '/inc/template-tags.php';
require_once SD_THEME_DIR . '/inc/template-functions.php';
require_once SD_THEME_DIR . '/inc/walker-nav-menu.php';

/**
 * Include Customizer
 */
require_once SD_THEME_DIR . '/inc/customizer.php';

/**
 * Include Custom Post Types
 */
require_once SD_THEME_DIR . '/inc/custom-post-types.php';

/**
 * Include Product Meta Boxes
 */
require_once SD_THEME_DIR . '/inc/product-meta.php';

/**
 * Disable Gutenberg Editor
 */
require_once SD_THEME_DIR . '/inc/disable-gutenberg.php';

