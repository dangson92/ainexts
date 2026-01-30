<?php
/**
 * Template Part: Product Card
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Get product data (can be customized based on CPT or ACF)
$product_price = get_post_meta(get_the_ID(), 'product_price', true) ?: '3.500.000';
$product_badge = get_post_meta(get_the_ID(), 'product_badge', true) ?: '';
?>

<article id="product-<?php the_ID(); ?>" <?php post_class('card-product modern-card hover-lift overflow-hidden'); ?>>
    
    <!-- Thumbnail -->
    <div class="card-thumbnail relative">
        <a href="<?php the_permalink(); ?>" class="thumbnail-link hover-zoom block">
            <?php
            if (has_post_thumbnail()) {
                the_post_thumbnail('sd-product', array('class' => 'card-image w-full'));
            } else {
                echo '<div class="card-image-placeholder bg-soft-blue flex items-center justify-center" style="height: 280px;">';
                echo '<span class="material-symbols-outlined text-5xl text-primary">apps</span>';
                echo '</div>';
            }
            ?>
        </a>
        
        <?php if ($product_badge) : ?>
        <div class="product-badge absolute top-4 left-4">
            <span class="badge badge-accent"><?php echo esc_html($product_badge); ?></span>
        </div>
        <?php endif; ?>
    </div>

    <!-- Content -->
    <div class="card-content p-6">
        <!-- Title -->
        <h3 class="card-title text-lg font-bold mb-2">
            <a href="<?php the_permalink(); ?>" class="card-title-link hover:text-accent">
                <?php the_title(); ?>
            </a>
        </h3>

        <!-- Price -->
        <div class="product-price text-xl font-extrabold text-accent mb-4">
            <?php echo esc_html(number_format((int)$product_price, 0, ',', '.')); ?>đ
        </div>

        <!-- Actions -->
        <div class="card-actions flex gap-3">
            <a href="<?php the_permalink(); ?>" class="modern-button btn-primary btn-sm flex-1">
                <?php esc_html_e('Xem chi tiết', 'sd-automation'); ?>
            </a>
            <a href="#contact" class="modern-button btn-soft btn-sm flex-1">
                <?php esc_html_e('Mua ngay', 'sd-automation'); ?>
            </a>
        </div>
    </div>

</article>
