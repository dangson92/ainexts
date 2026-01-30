<?php
/**
 * Archive Product Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="archive-products bg-grey">
    
    <!-- Page Header -->
    <section class="page-header bg-gradient-primary text-white">
        <div class="content-container section-padding-sm">
            <?php sd_breadcrumb(); ?>
            
            <div class="page-header-content mt-8 text-center">
                <h1 class="page-title text-4xl font-extrabold text-white mb-4">
                    <?php esc_html_e('Tất cả sản phẩm', 'sd-automation'); ?>
                </h1>
                <p class="page-description text-lg text-soft-blue max-w-2xl mx-auto">
                    <?php esc_html_e('Khám phá bộ sưu tập đầy đủ các giải pháp Marketing Automation của SD Automation.', 'sd-automation'); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Filter Bar -->
    <section class="filter-bar bg-white border-b py-4">
        <div class="content-container">
            <div class="filter-inner flex items-center justify-between">
                <div class="filter-count text-sm text-muted">
                    <?php
                    global $wp_query;
                    printf(
                        esc_html__('Hiển thị %d sản phẩm', 'sd-automation'),
                        $wp_query->found_posts
                    );
                    ?>
                </div>
                <div class="filter-sort flex items-center gap-4">
                    <label class="text-sm font-medium"><?php esc_html_e('Sắp xếp:', 'sd-automation'); ?></label>
                    <select class="form-select form-input-sm" style="width: auto;">
                        <option value="newest"><?php esc_html_e('Mới nhất', 'sd-automation'); ?></option>
                        <option value="popular"><?php esc_html_e('Phổ biến', 'sd-automation'); ?></option>
                        <option value="price-low"><?php esc_html_e('Giá thấp đến cao', 'sd-automation'); ?></option>
                        <option value="price-high"><?php esc_html_e('Giá cao đến thấp', 'sd-automation'); ?></option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <?php if (have_posts()) : ?>

    <!-- Products Grid -->
    <section class="products-listing section-padding">
        <div class="content-container">
            <div class="products-grid grid grid-cols-4 gap-8">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/cards/card', 'product');
                endwhile;
                ?>
            </div>

            <?php sd_pagination(); ?>
        </div>
    </section>

    <?php else : ?>

    <div class="content-container section-padding">
        <?php get_template_part('template-parts/content/content', 'none'); ?>
    </div>

    <?php endif; ?>

    <!-- CTA Banner -->
    <?php get_template_part('template-parts/sections/cta-banner'); ?>

</div>

<?php
get_footer();
