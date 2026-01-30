<?php
/**
 * Template Name: Homepage
 * Template Post Type: page
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="homepage">

    <?php
    // Hero Section
    get_template_part('template-parts/sections/hero');

    // Partners/Logos Section
    get_template_part('template-parts/sections/partners');

    // Products Grid Section
    get_template_part('template-parts/sections/products-grid');

    // Benefits Section
    get_template_part('template-parts/sections/benefits');

    // Reviews/Testimonials Section
    get_template_part('template-parts/sections/reviews');

    // Blog Grid Section
    get_template_part('template-parts/sections/blog-grid');

    // Consultation Form Section
    get_template_part('template-parts/sections/consultation-form');

    // CTA Banner Section
    get_template_part('template-parts/sections/cta-banner');
    ?>

</div>

<?php
get_footer();
