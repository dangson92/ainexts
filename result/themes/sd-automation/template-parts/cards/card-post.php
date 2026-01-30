<?php
/**
 * Template Part: Post Card
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<article <?php post_class('modern-card p-0 overflow-hidden group'); ?>>
    <?php if (has_post_thumbnail()) : ?>
    <div class="aspect-video overflow-hidden">
        <?php the_post_thumbnail('sd-card', array(
            'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-110',
            'loading' => 'lazy',
        )); ?>
    </div>
    <?php endif; ?>
    
    <div class="p-6 space-y-3">
        <div class="flex items-center gap-2 text-[10px] font-bold text-primary uppercase">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) {
                echo '<span>' . esc_html($categories[0]->name) . '</span>';
                echo '<span class="w-1 h-1 bg-slate-300 rounded-full"></span>';
            }
            ?>
            <span class="text-slate-400"><?php echo get_the_date('d/m/Y'); ?></span>
        </div>
        
        <h3 class="text-base font-bold text-slate-900 group-hover:text-primary transition-colors leading-snug">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        
        <p class="text-slate-600 line-clamp-2 text-xs leading-relaxed">
            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
        </p>
        
        <a class="inline-flex items-center gap-1 text-primary font-bold text-xs pt-2" href="<?php the_permalink(); ?>">
            <?php esc_html_e('Đọc thêm', 'sd-automation'); ?> 
            <span class="material-symbols-outlined text-xs">trending_flat</span>
        </a>
    </div>
</article>
