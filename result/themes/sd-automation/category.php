<?php
/**
 * Category Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();

$category = get_queried_object();
?>

<div class="archive-category bg-grey">

    <!-- Category Header -->
    <section class="category-header bg-gradient-primary text-white">
        <div class="content-container section-padding-sm">
            <?php sd_breadcrumb(); ?>
            
            <div class="header-content mt-8 text-center">
                <h1 class="category-title text-4xl font-extrabold text-white mb-4">
                    <?php single_cat_title(); ?>
                </h1>
                <?php if (category_description()) : ?>
                <div class="category-description text-lg text-soft-blue max-w-2xl mx-auto">
                    <?php echo category_description(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Posts Container -->
    <section class="posts-section section-padding">
        <div class="content-container">
            <div class="archive-layout grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Sidebar -->
                <aside class="archive-sidebar lg:col-span-3 order-2 lg:order-1">
                    <?php get_sidebar('archive'); ?>
                </aside>

                <!-- Main Content -->
                <main class="archive-main lg:col-span-9 order-1 lg:order-2">
                    <?php if (have_posts()) : ?>
                    
                    <div class="posts-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                        <?php
                        while (have_posts()) :
                            the_post();
                            get_template_part('template-parts/cards/card', 'post');
                        endwhile;
                        ?>
                    </div>

                    <?php sd_pagination(); ?>

                    <?php else : ?>
                        <?php get_template_part('template-parts/content/content', 'none'); ?>
                    <?php endif; ?>
                </main>

            </div>
        </div>
    </section>

</div>

<?php
get_footer();
