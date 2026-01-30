<?php
/**
 * Theme Customizer Settings
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function sd_automation_customize_register($wp_customize) {

    // Enable selective refresh for title and tagline
    $wp_customize->get_setting('blogname')->transport = 'postMessage';
    $wp_customize->get_setting('blogdescription')->transport = 'postMessage';
    $wp_customize->get_setting('header_textcolor')->transport = 'postMessage';

    // ========================================
    // Theme Options Panel
    // ========================================
    $wp_customize->add_panel('sd_theme_options', array(
        'title'       => esc_html__('SD Automation Options', 'sd-automation'),
        'description' => esc_html__('Theme customization options', 'sd-automation'),
        'priority'    => 30,
    ));

    // ========================================
    // Contact Information Section
    // ========================================
    $wp_customize->add_section('sd_contact_info', array(
        'title'    => esc_html__('Contact Information', 'sd-automation'),
        'panel'    => 'sd_theme_options',
        'priority' => 10,
    ));

    // Phone Number
    $wp_customize->add_setting('sd_phone', array(
        'default'           => '0967.9999.11',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('sd_phone', array(
        'label'       => esc_html__('Phone Number', 'sd-automation'),
        'section'     => 'sd_contact_info',
        'type'        => 'text',
    ));

    // Email Address
    $wp_customize->add_setting('sd_email', array(
        'default'           => 'support@sdautomation.vn',
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('sd_email', array(
        'label'       => esc_html__('Email Address', 'sd-automation'),
        'section'     => 'sd_contact_info',
        'type'        => 'email',
    ));

    // Address
    $wp_customize->add_setting('sd_address', array(
        'default'           => '18 Đường 12, Khu Dân Cư Jamona, Thủ Đức, TP. Hồ Chí Minh',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('sd_address', array(
        'label'       => esc_html__('Address', 'sd-automation'),
        'section'     => 'sd_contact_info',
        'type'        => 'textarea',
    ));

    // ========================================
    // Social Links Section
    // ========================================
    $wp_customize->add_section('sd_social_links', array(
        'title'    => esc_html__('Social Links', 'sd-automation'),
        'panel'    => 'sd_theme_options',
        'priority' => 20,
    ));

    // Facebook
    $wp_customize->add_setting('sd_facebook', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('sd_facebook', array(
        'label'   => esc_html__('Facebook URL', 'sd-automation'),
        'section' => 'sd_social_links',
        'type'    => 'url',
    ));

    // Youtube
    $wp_customize->add_setting('sd_youtube', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('sd_youtube', array(
        'label'   => esc_html__('Youtube URL', 'sd-automation'),
        'section' => 'sd_social_links',
        'type'    => 'url',
    ));

    // Zalo
    $wp_customize->add_setting('sd_zalo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('sd_zalo', array(
        'label'   => esc_html__('Zalo URL', 'sd-automation'),
        'section' => 'sd_social_links',
        'type'    => 'url',
    ));

    // Telegram
    $wp_customize->add_setting('sd_telegram', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('sd_telegram', array(
        'label'   => esc_html__('Telegram URL', 'sd-automation'),
        'section' => 'sd_social_links',
        'type'    => 'url',
    ));

    // ========================================
    // Header Options Section
    // ========================================
    $wp_customize->add_section('sd_header_options', array(
        'title'    => esc_html__('Header Options', 'sd-automation'),
        'panel'    => 'sd_theme_options',
        'priority' => 30,
    ));

    // Show CTA Button
    $wp_customize->add_setting('sd_header_show_cta', array(
        'default'           => true,
        'sanitize_callback' => 'sd_sanitize_checkbox',
    ));

    $wp_customize->add_control('sd_header_show_cta', array(
        'label'   => esc_html__('Show CTA Button', 'sd-automation'),
        'section' => 'sd_header_options',
        'type'    => 'checkbox',
    ));

    // CTA Button Text
    $wp_customize->add_setting('sd_header_cta_text', array(
        'default'           => 'Liên hệ ngay',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('sd_header_cta_text', array(
        'label'   => esc_html__('CTA Button Text', 'sd-automation'),
        'section' => 'sd_header_options',
        'type'    => 'text',
    ));

    // CTA Button URL
    $wp_customize->add_setting('sd_header_cta_url', array(
        'default'           => '#contact',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('sd_header_cta_url', array(
        'label'   => esc_html__('CTA Button URL', 'sd-automation'),
        'section' => 'sd_header_options',
        'type'    => 'url',
    ));

    // ========================================
    // Footer Options Section
    // ========================================
    $wp_customize->add_section('sd_footer_options', array(
        'title'    => esc_html__('Footer Options', 'sd-automation'),
        'panel'    => 'sd_theme_options',
        'priority' => 40,
    ));

    // Footer Description
    $wp_customize->add_setting('sd_footer_description', array(
        'default'           => 'Giải pháp Marketing Automation hàng đầu Việt Nam, giúp doanh nghiệp tự động hóa và tối ưu hóa hoạt động kinh doanh.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('sd_footer_description', array(
        'label'   => esc_html__('Footer Description', 'sd-automation'),
        'section' => 'sd_footer_options',
        'type'    => 'textarea',
    ));

    // Copyright Text
    $wp_customize->add_setting('sd_copyright', array(
        'default'           => '© 2024 SD Automation. All rights reserved.',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('sd_copyright', array(
        'label'   => esc_html__('Copyright Text', 'sd-automation'),
        'section' => 'sd_footer_options',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'sd_automation_customize_register');

/**
 * Sanitize checkbox
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool
 */
function sd_sanitize_checkbox($checked) {
    return ((isset($checked) && true == $checked) ? true : false);
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function sd_automation_customize_preview_js() {
    wp_enqueue_script(
        'sd-customizer',
        SD_THEME_ASSETS . '/js/customizer.js',
        array('customize-preview'),
        SD_THEME_VERSION,
        true
    );
}
add_action('customize_preview_init', 'sd_automation_customize_preview_js');

