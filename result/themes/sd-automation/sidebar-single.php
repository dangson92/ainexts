<?php
/**
 * Sidebar Template - Single Post
 *
 * @package SD_Automation
 * @since 1.0.0
 */

if (!is_active_sidebar('sidebar-single')) {
    ?>
    <div class="sidebar-default sticky top-8">
        
        <!-- Search Widget -->
        <div class="widget widget-search mb-8 bg-white rounded-2xl p-6">
            <h3 class="widget-title text-base font-bold mb-4"><?php esc_html_e('Tìm kiếm', 'sd-automation'); ?></h3>
            <?php get_search_form(); ?>
        </div>

        <!-- Top Products Widget -->
        <div class="widget widget-products mb-8 bg-white rounded-2xl p-6">
            <h3 class="widget-title text-base font-bold mb-6"><?php esc_html_e('Sản phẩm nổi bật', 'sd-automation'); ?></h3>
            <ul class="product-list space-y-4">
                <li class="product-item">
                    <a href="#" class="product-link flex items-center gap-4 p-3 rounded-xl hover:bg-soft-blue transition">
                        <div class="product-icon w-12 h-12 rounded-lg bg-soft-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">apps</span>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name text-sm font-bold">Simple Facebook Pro</h4>
                            <span class="product-price text-xs text-accent font-bold">3.500.000đ</span>
                        </div>
                    </a>
                </li>
                <li class="product-item">
                    <a href="#" class="product-link flex items-center gap-4 p-3 rounded-xl hover:bg-soft-blue transition">
                        <div class="product-icon w-12 h-12 rounded-lg bg-soft-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">chat</span>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name text-sm font-bold">Simple Zalo Pro</h4>
                            <span class="product-price text-xs text-accent font-bold">2.500.000đ</span>
                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <!-- CTA Widget -->
        <div class="widget widget-cta bg-gradient-primary rounded-2xl p-6 text-center text-white">
            <span class="material-symbols-outlined text-3xl mb-3">headset_mic</span>
            <h3 class="text-base font-bold mb-3"><?php esc_html_e('Tư vấn miễn phí', 'sd-automation'); ?></h3>
            <p class="text-xs text-soft-blue mb-4"><?php esc_html_e('Hotline: 0967.9999.11', 'sd-automation'); ?></p>
            <a href="#contact" class="modern-button btn-accent btn-sm w-full"><?php esc_html_e('Liên hệ ngay', 'sd-automation'); ?></a>
        </div>

    </div>
    <?php
    return;
}
?>

<div class="sidebar sidebar-single sticky top-8">
    <?php dynamic_sidebar('sidebar-single'); ?>
</div>
