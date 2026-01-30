<?php
/**
 * Disable Gutenberg Editor
 * 
 * Disable block editor for specific post types and widgets
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Disable Gutenberg for specific post types
 */
function sd_disable_gutenberg_for_post_types($use_block_editor, $post_type) {
    // List of post types to disable Gutenberg
    $disabled_post_types = array(
        'product',
        'testimonial',
        'page',
        'post',
    );

    if (in_array($post_type, $disabled_post_types)) {
        return false;
    }

    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'sd_disable_gutenberg_for_post_types', 10, 2);

/**
 * Disable Gutenberg for widgets
 */
function sd_disable_gutenberg_widgets() {
    // Disable block-based widgets
    remove_theme_support('widgets-block-editor');
}
add_action('after_setup_theme', 'sd_disable_gutenberg_widgets');

/**
 * Remove Gutenberg default styles on frontend (optional - uncomment if needed)
 */
// function sd_remove_gutenberg_styles() {
//     wp_dequeue_style('wp-block-library');
//     wp_dequeue_style('wp-block-library-theme');
//     wp_dequeue_style('wc-blocks-style'); // WooCommerce blocks
//     wp_dequeue_style('global-styles'); // Global styles
// }
// add_action('wp_enqueue_scripts', 'sd_remove_gutenberg_styles', 100);

/**
 * Disable Gutenberg for specific pages by template
 */
function sd_disable_gutenberg_for_page_templates($use_block_editor, $post) {
    if (!$post) {
        return $use_block_editor;
    }

    // Disable for pages using specific templates
    $template = get_page_template_slug($post->ID);
    $disabled_templates = array(
        'page-templates/template-about.php',
        'page-templates/template-contact.php',
        'page-templates/template-products.php',
        'page-templates/template-full-width.php',
    );

    if (in_array($template, $disabled_templates)) {
        return false;
    }

    return $use_block_editor;
}
add_filter('use_block_editor_for_post', 'sd_disable_gutenberg_for_page_templates', 10, 2);

/**
 * Add admin notice about disabled Gutenberg
 */
function sd_gutenberg_disabled_notice() {
    global $pagenow, $post_type;
    
    if ($pagenow === 'edit.php' || $pagenow === 'post-new.php' || $pagenow === 'post.php') {
        $disabled_types = array('product', 'testimonial', 'post', 'page');
        
        if (isset($_GET['post_type']) && in_array($_GET['post_type'], $disabled_types)) {
            // Show notice only once per session
            if (!get_transient('sd_gutenberg_notice_shown_' . get_current_user_id())) {
                echo '<div class="notice notice-info is-dismissible"><p>';
                echo esc_html__('Gutenberg editor đã được tắt cho post type này. Đang sử dụng Classic Editor.', 'sd-automation');
                echo '</p></div>';
                set_transient('sd_gutenberg_notice_shown_' . get_current_user_id(), true, HOUR_IN_SECONDS);
            }
        }
    }
}
add_action('admin_notices', 'sd_gutenberg_disabled_notice');
