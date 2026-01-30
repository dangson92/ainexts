<?php
/**
 * The front page template file
 *
 * This is the template that displays the homepage.
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<?php
// Hero Section
get_template_part('template-parts/sections/hero');

// Products Grid Section
get_template_part('template-parts/sections/products-grid');

// Benefits Section
get_template_part('template-parts/sections/benefits');

// Reviews Section
get_template_part('template-parts/sections/reviews');

// Blog Grid Section
get_template_part('template-parts/sections/blog-grid');

// Consultation Form Section
get_template_part('template-parts/sections/consultation-form');

// CTA Banner Section
get_template_part('template-parts/sections/cta-banner');
?>

<?php
get_footer();
