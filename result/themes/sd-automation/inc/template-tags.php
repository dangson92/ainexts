<?php
/**
 * Custom Template Tags
 *
 * @package SD_Automation
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display post date with icon.
 */
function sd_posted_on() {
    $time_string = sprintf(
        '<time class="entry-date" datetime="%1$s">%2$s</time>',
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );
    echo '<span class="posted-on flex items-center gap-2">';
    echo '<span class="material-symbols-outlined text-sm">calendar_today</span>';
    echo $time_string;
    echo '</span>';
}

/**
 * Display post author.
 */
function sd_posted_by() {
    echo '<span class="posted-by flex items-center gap-2">';
    echo '<span class="material-symbols-outlined text-sm">person</span>';
    echo '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a>';
    echo '</span>';
}

/**
 * Display category badge.
 */
function sd_category_badge($link = true) {
    $categories = get_the_category();
    if (!empty($categories)) {
        $cat = $categories[0];
        if ($link) {
            printf('<a href="%s" class="badge badge-primary">%s</a>', esc_url(get_category_link($cat->term_id)), esc_html($cat->name));
        } else {
            printf('<span class="badge badge-primary">%s</span>', esc_html($cat->name));
        }
    }
}

/**
 * Display post thumbnail.
 */
function sd_post_thumbnail($size = 'sd-card', $attr = array()) {
    if (!has_post_thumbnail()) return;
    $attr = wp_parse_args($attr, array('loading' => 'lazy', 'class' => 'post-thumbnail-image'));
    echo '<div class="post-thumbnail hover-zoom">';
    the_post_thumbnail($size, $attr);
    echo '</div>';
}

/**
 * Display breadcrumb.
 */
function sd_breadcrumb() {
    if (is_front_page()) return;
    
    echo '<nav class="breadcrumb flex items-center gap-2 text-sm text-muted">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Trang chủ', 'sd-automation') . '</a>';
    echo '<span class="material-symbols-outlined text-sm">chevron_right</span>';
    
    if (is_category()) {
        echo '<span>' . single_cat_title('', false) . '</span>';
    } elseif (is_single()) {
        $cats = get_the_category();
        if (!empty($cats)) {
            echo '<a href="' . esc_url(get_category_link($cats[0]->term_id)) . '">' . esc_html($cats[0]->name) . '</a>';
            echo '<span class="material-symbols-outlined text-sm">chevron_right</span>';
        }
        echo '<span>' . esc_html(wp_trim_words(get_the_title(), 8)) . '</span>';
    } elseif (is_page()) {
        echo '<span>' . get_the_title() . '</span>';
    }
    echo '</nav>';
}

/**
 * Display star rating.
 */
function sd_star_rating($rating = 5) {
    echo '<div class="star-rating flex gap-1 text-accent">';
    for ($i = 1; $i <= 5; $i++) {
        $class = $i <= $rating ? 'icon-filled' : 'text-light';
        echo '<span class="material-symbols-outlined text-sm ' . $class . '">star</span>';
    }
    echo '</div>';
}

/**
 * Display excerpt.
 */
function sd_excerpt($length = 25) {
    echo '<p class="entry-excerpt text-muted">' . esc_html(wp_trim_words(get_the_excerpt(), $length)) . '</p>';
}

/**
 * Display pagination.
 */
function sd_pagination() {
    echo '<nav class="pagination flex justify-center mt-16">';
    echo paginate_links(array(
        'prev_text' => '<span class="material-symbols-outlined">chevron_left</span>',
        'next_text' => '<span class="material-symbols-outlined">chevron_right</span>',
    ));
    echo '</nav>';
}
