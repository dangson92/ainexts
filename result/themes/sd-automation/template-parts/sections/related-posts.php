<?php
/**
 * Template Part: Related Posts
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$current_post_id = get_the_ID();
$categories = get_the_category($current_post_id);

if (!empty($categories)) {
    $category_ids = wp_list_pluck($categories, 'term_id');
    
    $related_posts = new WP_Query(array(
        'category__in'        => $category_ids,
        'post__not_in'        => array($current_post_id),
        'posts_per_page'      => 3,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ));

    if ($related_posts->have_posts()) :
    ?>
    <section class="related-posts section-padding bg-grey">
        <div class="content-container">
            <div class="section-header flex items-end justify-between mb-12">
                <div class="header-text">
                    <h2 class="section-title text-3xl font-extrabold">
                        <?php esc_html_e('Bài viết liên quan', 'sd-automation'); ?>
                    </h2>
                </div>
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" 
                   class="modern-button btn-outline">
                    <?php esc_html_e('Xem tất cả', 'sd-automation'); ?>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>

            <div class="related-posts-grid grid grid-cols-3 gap-8">
                <?php
                while ($related_posts->have_posts()) :
                    $related_posts->the_post();
                    get_template_part('template-parts/cards/card', 'post');
                endwhile;
                ?>
            </div>
        </div>
    </section>
    <?php
    endif;
    wp_reset_postdata();
}
