<?php
/**
 * Single Post Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>

    <!-- Post Header -->
    <header class="entry-header bg-gradient-primary text-white">
        <div class="content-container section-padding-sm">
            <?php sd_breadcrumb(); ?>
            
            <div class="entry-header-content mt-8">
                <?php sd_category_badge(false); ?>
                
                <?php the_title('<h1 class="entry-title text-5xl font-extrabold text-white mt-4 mb-8">', '</h1>'); ?>
                
                <div class="entry-meta flex items-center gap-6 text-soft-blue">
                    <?php sd_posted_on(); ?>
                    <?php sd_posted_by(); ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Post Content -->
    <div class="entry-content-wrapper bg-grey">
        <div class="content-container section-padding">
            <div class="post-layout grid grid-cols-12 gap-8">
                
                <!-- Main Content -->
                <div class="post-content-main" style="grid-column: span 8;">
                    <div class="post-content-inner bg-white rounded-3xl p-10">
                        <?php sd_post_thumbnail('sd-hero'); ?>
                        
                        <div class="entry-content prose mt-10">
                            <?php the_content(); ?>
                        </div>

                        <footer class="entry-footer mt-12 pt-8 border-t">
                            <div class="tags-wrapper">
                                <?php the_tags('<div class="post-tags flex flex-wrap gap-2">', '', '</div>'); ?>
                            </div>
                        </footer>
                    </div>

                    <?php
                    // Post navigation
                    the_post_navigation(array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__('Bài trước', 'sd-automation') . '</span><span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__('Bài tiếp', 'sd-automation') . '</span><span class="nav-title">%title</span>',
                    ));

                    // Comments
                    if (comments_open() || get_comments_number()) {
                        comments_template();
                    }
                    ?>
                </div>

                <!-- Sidebar -->
                <aside class="post-sidebar" style="grid-column: span 4;">
                    <?php get_sidebar('single'); ?>
                </aside>

            </div>
        </div>
    </div>

</article>

<?php
get_footer();
