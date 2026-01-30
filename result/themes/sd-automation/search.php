<?php
/**
 * Search Results Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="search-results-page bg-grey">
    
    <!-- Search Header -->
    <section class="page-header bg-white border-b">
        <div class="content-container section-padding-sm">
            <?php sd_breadcrumb(); ?>
            
            <div class="page-header-content mt-6">
                <h1 class="page-title text-4xl font-extrabold">
                    <?php
                    printf(
                        esc_html__('Kết quả tìm kiếm: "%s"', 'sd-automation'),
                        '<span class="text-accent">' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
                <p class="search-count text-muted mt-4">
                    <?php
                    global $wp_query;
                    printf(
                        esc_html(_n('Tìm thấy %d kết quả', 'Tìm thấy %d kết quả', $wp_query->found_posts, 'sd-automation')),
                        $wp_query->found_posts
                    );
                    ?>
                </p>
            </div>
        </div>
    </section>

    <?php if (have_posts()) : ?>

    <div class="content-container section-padding">
        <div class="posts-grid grid grid-cols-3 gap-6">
            <?php
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/cards/card', 'post');
            endwhile;
            ?>
        </div>

        <?php sd_pagination(); ?>
    </div>

    <?php else : ?>

    <div class="content-container section-padding text-center">
        <div class="no-results py-16">
            <span class="material-symbols-outlined text-6xl text-light mb-8">search_off</span>
            <h2 class="text-2xl font-bold mb-4"><?php esc_html_e('Không tìm thấy kết quả', 'sd-automation'); ?></h2>
            <p class="text-muted mb-8"><?php esc_html_e('Vui lòng thử từ khóa khác hoặc duyệt các danh mục bên dưới.', 'sd-automation'); ?></p>
            
            <div class="search-again max-w-lg mx-auto">
                <?php get_search_form(); ?>
            </div>
        </div>
    </div>

    <?php endif; ?>

</div>

<?php
get_footer();
