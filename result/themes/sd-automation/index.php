<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme.
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();

// If this is the front page without static page setting
if (is_front_page() && is_home()) {
    // Show homepage sections
    get_template_part('template-parts/sections/hero');
    get_template_part('template-parts/sections/products-grid');
    get_template_part('template-parts/sections/benefits');
    get_template_part('template-parts/sections/reviews');
    get_template_part('template-parts/sections/blog-grid');
    get_template_part('template-parts/sections/consultation-form');
    get_template_part('template-parts/sections/cta-banner');
} elseif (is_home()) {
    // Blog page
    ?>
    <section class="section-padding bg-soft-grey">
        <div class="content-container">
            <div class="text-center mb-16 space-y-4">
                <h1 class="text-4xl font-extrabold text-slate-900">
                    <?php single_post_title(); ?>
                </h1>
            </div>
            
            <?php if (have_posts()) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/cards/card', 'post');
                endwhile;
                ?>
            </div>
            
            <div class="mt-16 flex justify-center">
                <?php
                the_posts_pagination(array(
                    'prev_text' => '<span class="material-symbols-outlined">chevron_left</span>',
                    'next_text' => '<span class="material-symbols-outlined">chevron_right</span>',
                    'class'     => 'modern-pagination',
                ));
                ?>
            </div>
            <?php else : ?>
            <div class="text-center py-20">
                <h2 class="text-2xl font-bold text-slate-900 mb-4"><?php esc_html_e('Chưa có bài viết nào', 'sd-automation'); ?></h2>
                <p class="text-slate-500"><?php esc_html_e('Hãy quay lại sau nhé!', 'sd-automation'); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
} else {
    // Search or other archive
    ?>
    <section class="section-padding bg-soft-grey">
        <div class="content-container">
            <?php if (have_posts()) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/cards/card', 'post');
                endwhile;
                ?>
            </div>
            <?php else : ?>
            <div class="text-center py-20">
                <h2 class="text-2xl font-bold text-slate-900 mb-4"><?php esc_html_e('Không tìm thấy kết quả', 'sd-automation'); ?></h2>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

get_footer();
