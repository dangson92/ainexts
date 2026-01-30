<?php
/**
 * Archive/Category Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="archive-page bg-grey">
    
    <!-- Page Header -->
    <section class="page-header bg-white border-b">
        <div class="content-container section-padding-sm">
            <?php sd_breadcrumb(); ?>
            
            <div class="page-header-content mt-6 flex items-end justify-between">
                <div class="page-header-text">
                    <?php the_archive_title('<h1 class="page-title text-4xl font-extrabold">', '</h1>'); ?>
                    <?php the_archive_description('<p class="archive-description text-muted mt-4">', '</p>'); ?>
                </div>
                
                <!-- Search Box -->
                <div class="archive-search">
                    <form role="search" method="get" class="search-form flex" action="<?php echo esc_url(home_url('/')); ?>">
                        <input type="search" class="form-input" placeholder="<?php esc_attr_e('Tìm kiếm bài viết...', 'sd-automation'); ?>" value="<?php echo get_search_query(); ?>" name="s">
                        <button type="submit" class="modern-button btn-primary ml-2">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php if (have_posts()) : ?>

    <!-- Main Content -->
    <div class="content-container section-padding">
        <div class="archive-layout grid grid-cols-12 gap-8">
            
            <!-- Sidebar -->
            <aside class="archive-sidebar" style="grid-column: span 3;">
                <?php get_sidebar('archive'); ?>
            </aside>

            <!-- Posts Grid -->
            <div class="archive-content" style="grid-column: span 9;">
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

        </div>
    </div>

    <?php else : ?>

    <div class="content-container section-padding">
        <?php get_template_part('template-parts/content/content', 'none'); ?>
    </div>

    <?php endif; ?>

</div>

<?php
get_footer();
