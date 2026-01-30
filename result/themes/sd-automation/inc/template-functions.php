<?php
/**
 * Template Functions
 *
 * @package SD_Automation
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get theme option with default fallback.
 */
function sd_get_option($key, $default = '') {
    $options = get_option('sd_automation_options', array());
    return isset($options[$key]) ? $options[$key] : $default;
}

/**
 * Check if current page is blog.
 */
function sd_is_blog() {
    return (is_home() || is_archive() || is_single()) && 'post' === get_post_type();
}

/**
 * Get related posts.
 */
function sd_get_related_posts($count = 3) {
    $categories = get_the_category();
    if (empty($categories)) return array();
    
    $args = array(
        'category__in'   => array($categories[0]->term_id),
        'post__not_in'   => array(get_the_ID()),
        'posts_per_page' => $count,
        'orderby'        => 'rand',
    );
    
    return get_posts($args);
}

/**
 * Get social links.
 */
function sd_get_social_links() {
    return array(
        'facebook'  => sd_get_option('social_facebook', '#'),
        'youtube'   => sd_get_option('social_youtube', '#'),
        'website'   => sd_get_option('social_website', '#'),
    );
}

/**
 * Display social icons.
 */
function sd_social_icons($class = '') {
    $links = sd_get_social_links();
    echo '<div class="social-icons flex gap-4 ' . esc_attr($class) . '">';
    
    foreach ($links as $network => $url) {
        if (!empty($url) && $url !== '#') {
            $icon = 'language';
            if ($network === 'facebook') $icon = 'social_leaderboard';
            if ($network === 'youtube') $icon = 'smart_display';
            
            printf(
                '<a href="%s" class="social-icon" target="_blank" rel="noopener">
                    <span class="material-symbols-outlined">%s</span>
                </a>',
                esc_url($url),
                $icon
            );
        }
    }
    echo '</div>';
}

/**
 * Display site logo.
 */
function sd_site_logo() {
    echo '<div class="site-branding flex items-center gap-3">';
    echo '<div class="site-logo-icon">';
    echo '<span class="material-symbols-outlined text-2xl">precision_manufacturing</span>';
    echo '</div>';
    echo '<h2 class="site-title">SD <span class="text-accent">Automation</span></h2>';
    echo '</div>';
}

/**
 * Display contact info.
 */
function sd_contact_info() {
    $address = sd_get_option('contact_address', '18 Đường 12, Khu Dân Cư Jamona, Thủ Đức, TP. Hồ Chí Minh');
    $phone = sd_get_option('contact_phone', '0967.9999.11');
    $email = sd_get_option('contact_email', 'support@sdautomation.vn');
    
    echo '<ul class="contact-list">';
    printf('<li><span class="material-symbols-outlined text-accent">location_on</span><span>%s</span></li>', esc_html($address));
    printf('<li><span class="material-symbols-outlined text-accent">call</span><span>Hotline: %s</span></li>', esc_html($phone));
    printf('<li><span class="material-symbols-outlined text-accent">mail</span><span>%s</span></li>', esc_html($email));
    echo '</ul>';
}
