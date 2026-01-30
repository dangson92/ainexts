<?php
/**
 * Custom Post Types Registration
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Types
 */
function sd_automation_register_post_types() {

    // ========================================
    // Product Custom Post Type
    // ========================================
    $product_labels = array(
        'name'                  => _x('Products', 'Post Type General Name', 'sd-automation'),
        'singular_name'         => _x('Product', 'Post Type Singular Name', 'sd-automation'),
        'menu_name'             => esc_html__('Products', 'sd-automation'),
        'name_admin_bar'        => esc_html__('Product', 'sd-automation'),
        'archives'              => esc_html__('Product Archives', 'sd-automation'),
        'attributes'            => esc_html__('Product Attributes', 'sd-automation'),
        'parent_item_colon'     => esc_html__('Parent Product:', 'sd-automation'),
        'all_items'             => esc_html__('All Products', 'sd-automation'),
        'add_new_item'          => esc_html__('Add New Product', 'sd-automation'),
        'add_new'               => esc_html__('Add New', 'sd-automation'),
        'new_item'              => esc_html__('New Product', 'sd-automation'),
        'edit_item'             => esc_html__('Edit Product', 'sd-automation'),
        'update_item'           => esc_html__('Update Product', 'sd-automation'),
        'view_item'             => esc_html__('View Product', 'sd-automation'),
        'view_items'            => esc_html__('View Products', 'sd-automation'),
        'search_items'          => esc_html__('Search Product', 'sd-automation'),
        'not_found'             => esc_html__('Not found', 'sd-automation'),
        'not_found_in_trash'    => esc_html__('Not found in Trash', 'sd-automation'),
        'featured_image'        => esc_html__('Featured Image', 'sd-automation'),
        'set_featured_image'    => esc_html__('Set featured image', 'sd-automation'),
        'remove_featured_image' => esc_html__('Remove featured image', 'sd-automation'),
        'use_featured_image'    => esc_html__('Use as featured image', 'sd-automation'),
        'insert_into_item'      => esc_html__('Insert into product', 'sd-automation'),
        'uploaded_to_this_item' => esc_html__('Uploaded to this product', 'sd-automation'),
        'items_list'            => esc_html__('Products list', 'sd-automation'),
        'items_list_navigation' => esc_html__('Products list navigation', 'sd-automation'),
        'filter_items_list'     => esc_html__('Filter products list', 'sd-automation'),
    );

    $product_args = array(
        'label'               => esc_html__('Product', 'sd-automation'),
        'description'         => esc_html__('Software products', 'sd-automation'),
        'labels'              => $product_labels,
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
        'taxonomies'          => array('product_category', 'product_tag'),
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-cart',
        'show_in_admin_bar'   => true,
        'show_in_nav_menus'   => true,
        'can_export'          => true,
        'has_archive'         => 'products',
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => array(
            'slug'       => 'product',
            'with_front' => false,
        ),
    );

    register_post_type('product', $product_args);

    // ========================================
    // Testimonial Custom Post Type
    // ========================================
    $testimonial_labels = array(
        'name'                  => _x('Testimonials', 'Post Type General Name', 'sd-automation'),
        'singular_name'         => _x('Testimonial', 'Post Type Singular Name', 'sd-automation'),
        'menu_name'             => esc_html__('Testimonials', 'sd-automation'),
        'name_admin_bar'        => esc_html__('Testimonial', 'sd-automation'),
        'all_items'             => esc_html__('All Testimonials', 'sd-automation'),
        'add_new_item'          => esc_html__('Add New Testimonial', 'sd-automation'),
        'add_new'               => esc_html__('Add New', 'sd-automation'),
        'new_item'              => esc_html__('New Testimonial', 'sd-automation'),
        'edit_item'             => esc_html__('Edit Testimonial', 'sd-automation'),
        'update_item'           => esc_html__('Update Testimonial', 'sd-automation'),
        'view_item'             => esc_html__('View Testimonial', 'sd-automation'),
        'search_items'          => esc_html__('Search Testimonial', 'sd-automation'),
        'not_found'             => esc_html__('Not found', 'sd-automation'),
        'not_found_in_trash'    => esc_html__('Not found in Trash', 'sd-automation'),
    );

    $testimonial_args = array(
        'label'               => esc_html__('Testimonial', 'sd-automation'),
        'description'         => esc_html__('Customer testimonials', 'sd-automation'),
        'labels'              => $testimonial_labels,
        'supports'            => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 6,
        'menu_icon'           => 'dashicons-format-quote',
        'show_in_admin_bar'   => false,
        'show_in_nav_menus'   => false,
        'can_export'          => true,
        'has_archive'         => false,
        'exclude_from_search' => true,
        'publicly_queryable'  => false,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
    );

    register_post_type('testimonial', $testimonial_args);
}
add_action('init', 'sd_automation_register_post_types', 0);

/**
 * Register Custom Taxonomies
 */
function sd_automation_register_taxonomies() {

    // ========================================
    // Product Category Taxonomy
    // ========================================
    $category_labels = array(
        'name'                       => _x('Product Categories', 'Taxonomy General Name', 'sd-automation'),
        'singular_name'              => _x('Product Category', 'Taxonomy Singular Name', 'sd-automation'),
        'menu_name'                  => esc_html__('Categories', 'sd-automation'),
        'all_items'                  => esc_html__('All Categories', 'sd-automation'),
        'parent_item'                => esc_html__('Parent Category', 'sd-automation'),
        'parent_item_colon'          => esc_html__('Parent Category:', 'sd-automation'),
        'new_item_name'              => esc_html__('New Category Name', 'sd-automation'),
        'add_new_item'               => esc_html__('Add New Category', 'sd-automation'),
        'edit_item'                  => esc_html__('Edit Category', 'sd-automation'),
        'update_item'                => esc_html__('Update Category', 'sd-automation'),
        'view_item'                  => esc_html__('View Category', 'sd-automation'),
        'separate_items_with_commas' => esc_html__('Separate categories with commas', 'sd-automation'),
        'add_or_remove_items'        => esc_html__('Add or remove categories', 'sd-automation'),
        'choose_from_most_used'      => esc_html__('Choose from the most used', 'sd-automation'),
        'popular_items'              => esc_html__('Popular Categories', 'sd-automation'),
        'search_items'               => esc_html__('Search Categories', 'sd-automation'),
        'not_found'                  => esc_html__('Not Found', 'sd-automation'),
    );

    $category_args = array(
        'labels'            => $category_labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => false,
        'show_in_rest'      => true,
        'rewrite'           => array(
            'slug'         => 'product-category',
            'with_front'   => false,
            'hierarchical' => true,
        ),
    );

    register_taxonomy('product_category', array('product'), $category_args);

    // ========================================
    // Product Tag Taxonomy
    // ========================================
    $tag_labels = array(
        'name'                       => _x('Product Tags', 'Taxonomy General Name', 'sd-automation'),
        'singular_name'              => _x('Product Tag', 'Taxonomy Singular Name', 'sd-automation'),
        'menu_name'                  => esc_html__('Tags', 'sd-automation'),
        'all_items'                  => esc_html__('All Tags', 'sd-automation'),
        'new_item_name'              => esc_html__('New Tag Name', 'sd-automation'),
        'add_new_item'               => esc_html__('Add New Tag', 'sd-automation'),
        'edit_item'                  => esc_html__('Edit Tag', 'sd-automation'),
        'update_item'                => esc_html__('Update Tag', 'sd-automation'),
        'view_item'                  => esc_html__('View Tag', 'sd-automation'),
        'search_items'               => esc_html__('Search Tags', 'sd-automation'),
        'not_found'                  => esc_html__('Not Found', 'sd-automation'),
    );

    $tag_args = array(
        'labels'            => $tag_labels,
        'hierarchical'      => false,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => true,
        'show_in_rest'      => true,
        'rewrite'           => array(
            'slug'       => 'product-tag',
            'with_front' => false,
        ),
    );

    register_taxonomy('product_tag', array('product'), $tag_args);
}
add_action('init', 'sd_automation_register_taxonomies', 0);

/**
 * Flush rewrite rules on theme activation
 */
function sd_automation_rewrite_flush() {
    sd_automation_register_post_types();
    sd_automation_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'sd_automation_rewrite_flush');
