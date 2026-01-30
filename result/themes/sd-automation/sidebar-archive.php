<?php
/**
 * Sidebar Template - Archive
 *
 * @package SD_Automation
 * @since 1.0.0
 */

if (!is_active_sidebar('sidebar-archive')) {
    // Default sidebar content if no widgets
    ?>
    <div class="sidebar-default">
        
        <!-- Categories Widget -->
        <div class="widget widget-categories mb-8">
            <h3 class="widget-title text-lg font-bold mb-6"><?php esc_html_e('Danh mục', 'sd-automation'); ?></h3>
            <ul class="category-list">
                <?php
                $categories = get_categories(array('hide_empty' => true));
                foreach ($categories as $category) {
                    $is_active = is_category($category->term_id) ? ' active' : '';
                    printf(
                        '<li class="category-item%s">
                            <a href="%s" class="category-link flex items-center justify-between">
                                <span>%s</span>
                                <span class="count badge badge-primary">%d</span>
                            </a>
                        </li>',
                        $is_active,
                        esc_url(get_category_link($category->term_id)),
                        esc_html($category->name),
                        $category->count
                    );
                }
                ?>
            </ul>
        </div>

        <!-- CTA Box -->
        <div class="widget widget-cta bg-gradient-primary rounded-2xl p-8 text-center text-white">
            <div class="cta-icon mb-4">
                <span class="material-symbols-outlined text-4xl">support_agent</span>
            </div>
            <h3 class="cta-title text-xl font-bold mb-4"><?php esc_html_e('Cần hỗ trợ?', 'sd-automation'); ?></h3>
            <p class="cta-text text-sm text-soft-blue mb-6"><?php esc_html_e('Liên hệ ngay để được tư vấn miễn phí về giải pháp phù hợp.', 'sd-automation'); ?></p>
            <a href="#contact" class="modern-button btn-accent w-full"><?php esc_html_e('Liên hệ ngay', 'sd-automation'); ?></a>
        </div>

    </div>
    <?php
    return;
}
?>

<div class="sidebar sidebar-archive">
    <?php dynamic_sidebar('sidebar-archive'); ?>
</div>
