<?php
/**
 * Template Part: Products Grid Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Get products from custom post type
$products_query = new WP_Query(array(
    'post_type' => 'product',
    'posts_per_page' => 4,
    'post_status' => 'publish',
    'orderby' => 'menu_order',
    'order' => 'ASC',
));

if (!$products_query->have_posts()) {
    wp_reset_postdata();
    return;
}
?>

<section class="section-padding bg-soft-grey" id="products">
    <div class="content-container">
        <div class="text-center mb-16 space-y-4">
            <h2 class="text-4xl font-extrabold text-slate-900"><?php esc_html_e('Sản phẩm nổi bật', 'sd-automation'); ?></h2>
            <p class="text-slate-500 max-w-2xl mx-auto"><?php esc_html_e('Hệ sinh thái công cụ hỗ trợ kinh doanh online chuyên nghiệp, dễ dàng sử dụng và hiệu quả ngay lập tức.', 'sd-automation'); ?></p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php 
            $index = 0;
            $total = $products_query->post_count;
            
            while ($products_query->have_posts()) : $products_query->the_post();
                $product_id = get_the_ID();
                
                // Get product meta fields (matching single-product.php)
                $price = get_post_meta($product_id, 'product_price', true);
                $sale_price = get_post_meta($product_id, 'product_sale_price', true);
                $badge_text = get_post_meta($product_id, 'product_badge', true);
                $badge_color = get_post_meta($product_id, 'product_badge_color', true);
                $trial_link = get_post_meta($product_id, 'product_trial_url', true);
                $is_featured = get_post_meta($product_id, 'product_featured', true);
                
                // Default badge color
                if (empty($badge_color)) {
                    $badge_color = 'bg-red-500';
                }
                
                // Format price display
                $price_display = '';
                if ($sale_price) {
                    $price_display = number_format((int)$sale_price, 0, ',', '.') . 'đ';
                } elseif ($price) {
                    $price_display = number_format((int)$price, 0, ',', '.') . 'đ';
                }
                
                // Is this the last (combo) product?
                $is_combo = ($index === $total - 1 && $total > 1);
            ?>
            <div class="modern-card p-6 flex flex-col items-center<?php echo $is_combo ? ' ring-2 ring-accent/20' : ''; ?>">
                <div class="relative w-full aspect-[3/4] mb-6 overflow-hidden rounded-xl bg-slate-50">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('sd-product', array(
                            'class' => 'w-full h-full object-contain',
                            'loading' => 'lazy',
                            'alt' => get_the_title(),
                        )); ?>
                    <?php else : ?>
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <span class="material-symbols-outlined text-6xl">inventory_2</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($badge_text) : ?>
                    <span class="absolute top-4 left-4 <?php echo esc_attr($badge_color); ?> text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider">
                        <?php echo esc_html($badge_text); ?>
                    </span>
                    <?php endif; ?>
                </div>
                
                <h3 class="text-lg font-bold text-slate-800 mb-2 text-center leading-tight">
                    <?php the_title(); ?>
                </h3>
                
                <?php if ($price_display) : ?>
                <p class="<?php echo $is_combo ? 'text-accent' : 'text-primary'; ?> font-extrabold text-base mb-6">
                    <?php echo esc_html($price_display); ?>
                </p>
                <?php endif; ?>
                
                <div class="flex flex-col w-full gap-2">
                    <a href="<?php the_permalink(); ?>" 
                       class="modern-button <?php echo $is_combo ? 'bg-accent' : 'bg-primary'; ?> text-white text-xs py-2.5 text-center">
                        <?php echo $is_combo ? esc_html__('Sở hữu ngay', 'sd-automation') : esc_html__('Xem chi tiết', 'sd-automation'); ?>
                    </a>
                    
                    <?php if ($trial_link) : ?>
                    <a href="<?php echo esc_url($trial_link); ?>" 
                       class="modern-button <?php echo $is_combo ? 'bg-orange-50 text-accent border border-accent/10' : 'bg-soft-blue text-primary border border-primary/10'; ?> text-xs py-2.5 text-center">
                        <?php echo $is_combo ? esc_html__('Tư vấn lộ trình', 'sd-automation') : esc_html__('Tải dùng thử', 'sd-automation'); ?>
                    </a>
                    <?php else : ?>
                    <a href="<?php the_permalink(); ?>#contact" 
                       class="modern-button <?php echo $is_combo ? 'bg-orange-50 text-accent border border-accent/10' : 'bg-soft-blue text-primary border border-primary/10'; ?> text-xs py-2.5 text-center">
                        <?php echo $is_combo ? esc_html__('Tư vấn lộ trình', 'sd-automation') : esc_html__('Liên hệ tư vấn', 'sd-automation'); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php 
            $index++;
            endwhile; 
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>
