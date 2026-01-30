<?php
/**
 * Template Part: Featured Post Card
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('card-featured modern-card overflow-hidden hover-lift'); ?>>
    
    <div class="card-grid grid grid-cols-2">
        
        <!-- Thumbnail -->
        <div class="card-thumbnail relative overflow-hidden">
            <a href="<?php the_permalink(); ?>" class="thumbnail-link hover-zoom block h-full">
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail('sd-hero', array('class' => 'card-image w-full h-full object-cover'));
                } else {
                    echo '<div class="card-image-placeholder bg-soft-blue flex items-center justify-center h-full" style="min-height: 300px;">';
                    echo '<span class="material-symbols-outlined text-6xl text-primary">article</span>';
                    echo '</div>';
                }
                ?>
            </a>
            
            <!-- Category Badge -->
            <div class="card-category absolute top-4 left-4">
                <?php sd_category_badge(); ?>
            </div>
        </div>

        <!-- Content -->
        <div class="card-content flex flex-col justify-center p-10">
            <!-- Meta -->
            <div class="card-meta flex items-center gap-4 text-sm text-muted mb-4">
                <?php sd_posted_on(); ?>
                <?php sd_posted_by(); ?>
            </div>

            <!-- Title -->
            <h2 class="card-title text-2xl font-bold leading-snug mb-4">
                <a href="<?php the_permalink(); ?>" class="card-title-link hover:text-accent">
                    <?php the_title(); ?>
                </a>
            </h2>

            <!-- Excerpt -->
            <div class="card-excerpt text-muted mb-6">
                <?php sd_excerpt(25); ?>
            </div>

            <!-- Read More -->
            <a href="<?php the_permalink(); ?>" class="modern-button btn-primary btn-lg self-start">
                <?php esc_html_e('Đọc bài viết', 'sd-automation'); ?>
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>

    </div>

</article>
