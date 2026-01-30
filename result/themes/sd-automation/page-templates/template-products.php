<?php
/**
 * Template Name: Products
 * Template Post Type: page
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="products-page">

    <!-- Hero Section -->
    <section class="products-hero bg-gradient-primary text-white relative overflow-hidden">
        <div class="content-container section-padding text-center">
            <?php sd_breadcrumb(); ?>
            
            <h1 class="page-title text-5xl font-extrabold text-white mt-8 mb-6">
                <?php the_title(); ?>
            </h1>
            <p class="page-description text-xl text-soft-blue max-w-2xl mx-auto">
                <?php esc_html_e('Khám phá bộ công cụ Marketing Automation mạnh mẽ giúp tự động hóa và tối ưu hóa quy trình kinh doanh của bạn.', 'sd-automation'); ?>
            </p>
        </div>
        
        <!-- Wave Divider -->
        <div class="wave-divider">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path fill="#f8fafc" d="M0,50 C360,100 1080,0 1440,50 L1440,100 L0,100 Z"></path>
            </svg>
        </div>
    </section>

    <!-- Products Grid Section -->
    <?php get_template_part('template-parts/sections/products-grid'); ?>

    <!-- Features Section -->
    <?php get_template_part('template-parts/sections/features'); ?>

    <!-- Reviews Section -->
    <?php get_template_part('template-parts/sections/reviews'); ?>

    <!-- FAQ Section -->
    <?php get_template_part('template-parts/sections/faq'); ?>

    <!-- CTA Banner -->
    <?php get_template_part('template-parts/sections/cta-banner'); ?>

</div>

<?php
get_footer();
