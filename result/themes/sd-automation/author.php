<?php
/**
 * Author Archive Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();

$author = get_queried_object();
$author_id = $author->ID;
?>

<div class="archive-author bg-grey">

    <!-- Author Header -->
    <section class="author-header bg-gradient-primary text-white">
        <div class="content-container section-padding">
            <?php sd_breadcrumb(); ?>
            
            <div class="author-profile flex items-center gap-8 mt-8">
                <!-- Avatar -->
                <div class="author-avatar">
                    <?php echo get_avatar($author_id, 120, '', '', array('class' => 'rounded-full border-4 border-white shadow-lg')); ?>
                </div>

                <!-- Info -->
                <div class="author-info">
                    <h1 class="author-name text-4xl font-extrabold text-white mb-2">
                        <?php echo esc_html($author->display_name); ?>
                    </h1>
                    <?php if (get_the_author_meta('description', $author_id)) : ?>
                    <p class="author-bio text-lg text-soft-blue max-w-2xl">
                        <?php echo esc_html(get_the_author_meta('description', $author_id)); ?>
                    </p>
                    <?php endif; ?>
                    
                    <div class="author-stats flex gap-6 mt-6">
                        <div class="stat-item">
                            <span class="stat-value text-2xl font-bold text-white"><?php echo count_user_posts($author_id); ?></span>
                            <span class="stat-label text-sm text-soft-blue ml-2"><?php esc_html_e('Bài viết', 'sd-automation'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Posts Container -->
    <section class="posts-section section-padding">
        <div class="content-container">
            <?php if (have_posts()) : ?>
            
            <div class="posts-grid grid grid-cols-3 gap-8 mb-12">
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
        </div>
    </section>

</div>

<?php
get_footer();
