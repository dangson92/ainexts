<?php
/**
 * Template Part: Blog Grid Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Get recent posts
$recent_posts = new WP_Query(array(
    'posts_per_page' => 4,
    'post_status' => 'publish',
    'ignore_sticky_posts' => true,
));

if (!$recent_posts->have_posts()) {
    wp_reset_postdata();
    return;
}
?>

<section class="section-padding bg-white" id="blog">
    <div class="content-container">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="space-y-4">
                <h2 class="text-4xl font-extrabold text-slate-900"><?php esc_html_e('Blog kiến thức Marketing', 'sd-automation'); ?></h2>
                <p class="text-slate-500 max-w-xl"><?php esc_html_e('Cập nhật những xu hướng, mẹo và thủ thuật automation marketing mới nhất để bứt phá doanh thu.', 'sd-automation'); ?></p>
            </div>
            <?php 
            $blog_page_url = get_permalink(get_option('page_for_posts'));
            if (!$blog_page_url) {
                $blog_page_url = home_url('/blog/');
            }
            ?>
            <a href="<?php echo esc_url($blog_page_url); ?>" class="modern-button bg-slate-50 text-slate-700 flex items-center gap-2 border border-slate-200">
                <?php esc_html_e('Xem tất cả bài viết', 'sd-automation'); ?> <span class="material-symbols-outlined">chevron_right</span>
            </a>
        </div>
        
        <!-- Blog Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php 
            while ($recent_posts->have_posts()) : $recent_posts->the_post();
                get_template_part('template-parts/cards/card', 'post');
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
