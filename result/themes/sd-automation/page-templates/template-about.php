<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="about-page">

    <!-- Hero Section -->
    <section class="about-hero bg-gradient-primary text-white relative overflow-hidden">
        <div class="content-container section-padding text-center">
            <?php sd_breadcrumb(); ?>
            
            <h1 class="page-title text-5xl font-extrabold text-white mt-8 mb-6">
                <?php the_title(); ?>
            </h1>
            <p class="page-description text-xl text-soft-blue max-w-2xl mx-auto">
                <?php esc_html_e('Đồng hành cùng doanh nghiệp Việt trên hành trình chuyển đổi số và tự động hóa marketing.', 'sd-automation'); ?>
            </p>
        </div>
        
        <!-- Wave Divider -->
        <div class="wave-divider">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path fill="#ffffff" d="M0,50 C360,100 1080,0 1440,50 L1440,100 L0,100 Z"></path>
            </svg>
        </div>
    </section>

    <?php
    // About Story Section
    get_template_part('template-parts/sections/about-story');

    // Vision & Mission Section
    get_template_part('template-parts/sections/about-vision');

    // Core Values Section
    get_template_part('template-parts/sections/about-values');

    // Team Section
    get_template_part('template-parts/sections/team');

    // Stats Section
    get_template_part('template-parts/sections/stats');

    // CTA Banner
    get_template_part('template-parts/sections/cta-banner');
    ?>

</div>

<?php
get_footer();
