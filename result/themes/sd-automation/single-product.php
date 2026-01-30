<?php
/**
 * Single Product Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();

// Get product meta (customize based on your CPT setup)
$product_price = get_post_meta(get_the_ID(), 'product_price', true) ?: '3.500.000';
$product_sale_price = get_post_meta(get_the_ID(), 'product_sale_price', true);
$product_badge = get_post_meta(get_the_ID(), 'product_badge', true);
?>

<article id="product-<?php the_ID(); ?>" <?php post_class('single-product'); ?>>

    <!-- Breadcrumb -->
    <div class="breadcrumb-wrapper bg-soft-blue py-4">
        <div class="content-container">
            <?php sd_breadcrumb(); ?>
        </div>
    </div>

    <!-- Product Main -->
    <section class="product-main section-padding">
        <div class="content-container">
            <div class="product-grid grid grid-cols-2 gap-16">
                
                <!-- Product Gallery -->
                <div class="product-gallery">
                    <div class="gallery-main relative rounded-3xl overflow-hidden bg-soft-blue mb-4">
                        <?php if ($product_badge) : ?>
                        <span class="product-badge absolute top-4 left-4 badge badge-accent z-10">
                            <?php echo esc_html($product_badge); ?>
                        </span>
                        <?php endif; ?>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('sd-hero', array('class' => 'w-full')); ?>
                        <?php else : ?>
                            <div class="gallery-placeholder flex items-center justify-center py-32">
                                <span class="material-symbols-outlined text-8xl text-primary">apps</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Thumbnail Gallery -->
                    <div class="gallery-thumbs grid grid-cols-4 gap-4">
                        <?php
                        $gallery_ids = get_post_meta(get_the_ID(), 'product_gallery', true);
                        if ($gallery_ids) :
                            $gallery = explode(',', $gallery_ids);
                            foreach ($gallery as $image_id) :
                        ?>
                        <div class="thumb-item rounded-xl overflow-hidden bg-soft-blue cursor-pointer hover:opacity-75 transition">
                            <?php echo wp_get_attachment_image($image_id, 'sd-thumbnail'); ?>
                        </div>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="product-info">
                    <!-- Title -->
                    <h1 class="product-title text-4xl font-extrabold mb-4">
                        <?php the_title(); ?>
                    </h1>

                    <!-- Rating -->
                    <div class="product-rating flex items-center gap-4 mb-6">
                        <?php sd_star_rating(5); ?>
                        <span class="rating-count text-sm text-muted">(128 đánh giá)</span>
                    </div>

                    <!-- Price -->
                    <div class="product-price flex items-center gap-4 mb-8">
                        <?php if ($product_sale_price) : ?>
                        <span class="price-old text-2xl text-muted line-through">
                            <?php echo esc_html(number_format((int)$product_price, 0, ',', '.')); ?>đ
                        </span>
                        <span class="price-current text-4xl font-extrabold text-accent">
                            <?php echo esc_html(number_format((int)$product_sale_price, 0, ',', '.')); ?>đ
                        </span>
                        <?php else : ?>
                        <span class="price-current text-4xl font-extrabold text-accent">
                            <?php echo esc_html(number_format((int)$product_price, 0, ',', '.')); ?>đ
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Short Description (use excerpt) -->
                    <?php if (has_excerpt()) : ?>
                    <div class="product-excerpt text-lg text-muted mb-8">
                        <?php the_excerpt(); ?>
                    </div>
                    <?php endif; ?>

                    <!-- Features Checklist -->
                    <?php 
                    $features = get_post_meta(get_the_ID(), 'product_features', true);
                    // Default features if none set
                    if (empty($features)) {
                        $features = array(
                            array('icon' => 'verified', 'title' => esc_html__('Giao diện thân thiện', 'sd-automation'), 'description' => esc_html__('Dễ sử dụng cho mọi người', 'sd-automation')),
                            array('icon' => 'sync', 'title' => esc_html__('Cập nhật miễn phí', 'sd-automation'), 'description' => esc_html__('Trọn đời khi mua license', 'sd-automation')),
                            array('icon' => 'support_agent', 'title' => esc_html__('Hỗ trợ 24/7', 'sd-automation'), 'description' => esc_html__('Đội ngũ kỹ thuật luôn sẵn sàng', 'sd-automation')),
                            array('icon' => 'security', 'title' => esc_html__('Bảo mật cao', 'sd-automation'), 'description' => esc_html__('An toàn dữ liệu tuyệt đối', 'sd-automation')),
                        );
                    }
                    if (!empty($features)) :
                    ?>
                    <div class="product-features mb-8">
                        <h3 class="text-lg font-bold mb-4"><?php esc_html_e('Tính năng nổi bật:', 'sd-automation'); ?></h3>
                        <ul class="features-list space-y-3">
                            <?php foreach ($features as $feature) : 
                                // Support both old (string) and new (array) format
                                $icon = is_array($feature) ? ($feature['icon'] ?? 'check_circle') : 'check_circle';
                                $title = is_array($feature) ? ($feature['title'] ?? $feature) : $feature;
                            ?>
                            <li class="feature-item flex items-center gap-3">
                                <span class="feature-icon w-6 h-6 rounded-full bg-success flex items-center justify-center">
                                    <span class="material-symbols-outlined text-white text-sm"><?php echo esc_html($icon); ?></span>
                                </span>
                                <span><?php echo esc_html($title); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="product-actions flex gap-4 mb-8">
                        <a href="#contact" class="modern-button btn-accent btn-lg flex-1">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            <?php esc_html_e('Mua ngay', 'sd-automation'); ?>
                        </a>
                        <a href="#consultation" class="modern-button btn-outline btn-lg flex-1">
                            <span class="material-symbols-outlined">headset_mic</span>
                            <?php esc_html_e('Tư vấn miễn phí', 'sd-automation'); ?>
                        </a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="trust-badges grid grid-cols-3 gap-4">
                        <div class="trust-badge flex items-center gap-3 p-4 bg-soft-blue rounded-xl">
                            <span class="material-symbols-outlined text-primary">verified_user</span>
                            <span class="text-sm font-medium"><?php esc_html_e('Bảo hành 12 tháng', 'sd-automation'); ?></span>
                        </div>
                        <div class="trust-badge flex items-center gap-3 p-4 bg-soft-blue rounded-xl">
                            <span class="material-symbols-outlined text-primary">support_agent</span>
                            <span class="text-sm font-medium"><?php esc_html_e('Hỗ trợ 24/7', 'sd-automation'); ?></span>
                        </div>
                        <div class="trust-badge flex items-center gap-3 p-4 bg-soft-blue rounded-xl">
                            <span class="material-symbols-outlined text-primary">update</span>
                            <span class="text-sm font-medium"><?php esc_html_e('Update miễn phí', 'sd-automation'); ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Product Tabs -->
    <section class="product-tabs section-padding bg-grey">
        <div class="content-container">
            <!-- Tab Navigation -->
            <div class="tabs-nav flex gap-4 mb-10">
                <button class="tab-btn active modern-button btn-primary" data-tab="features">
                    <?php esc_html_e('Tính năng', 'sd-automation'); ?>
                </button>
                <button class="tab-btn modern-button btn-outline" data-tab="guide">
                    <?php esc_html_e('Hướng dẫn', 'sd-automation'); ?>
                </button>
                <button class="tab-btn modern-button btn-outline" data-tab="faq">
                    <?php esc_html_e('FAQ', 'sd-automation'); ?>
                </button>
            </div>

            <!-- Tab Content -->
            <div class="tabs-content">
                <!-- Features Tab -->
                <div class="tab-panel active" id="tab-features">
                    <div class="entry-content prose">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- Guide Tab -->
                <div class="tab-panel hidden" id="tab-guide">
                    <div class="guide-content prose">
                        <?php 
                        $guide_content = get_post_meta(get_the_ID(), 'product_guide', true);
                        if ($guide_content) :
                            echo wp_kses_post($guide_content);
                        else :
                        ?>
                        <h2><?php esc_html_e('Hướng dẫn cài đặt và sử dụng', 'sd-automation'); ?></h2>
                        <p><?php esc_html_e('Nội dung hướng dẫn sẽ được cập nhật sớm.', 'sd-automation'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- FAQ Tab -->
                <div class="tab-panel hidden" id="tab-faq">
                    <div class="faq-content">
                        <?php 
                        $faqs = get_post_meta(get_the_ID(), 'product_faqs', true);
                        if (!empty($faqs) && is_array($faqs)) :
                            foreach ($faqs as $faq) :
                                if (!empty($faq['question'])) :
                        ?>
                        <div class="faq-item modern-card p-6 mb-4">
                            <h3 class="faq-question font-bold mb-3"><?php echo esc_html($faq['question']); ?></h3>
                            <?php if (!empty($faq['answer'])) : ?>
                            <p class="faq-answer text-muted"><?php echo wp_kses_post($faq['answer']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php 
                                endif;
                            endforeach;
                        else :
                        ?>
                        <div class="faq-item modern-card p-6 mb-4">
                            <h3 class="faq-question font-bold mb-3"><?php esc_html_e('Phần mềm có hỗ trợ đa tài khoản không?', 'sd-automation'); ?></h3>
                            <p class="faq-answer text-muted"><?php esc_html_e('Có, phần mềm hỗ trợ quản lý và vận hành đồng thời nhiều tài khoản khác nhau.', 'sd-automation'); ?></p>
                        </div>
                        <div class="faq-item modern-card p-6 mb-4">
                            <h3 class="faq-question font-bold mb-3"><?php esc_html_e('Tôi có được hỗ trợ sau khi mua không?', 'sd-automation'); ?></h3>
                            <p class="faq-answer text-muted"><?php esc_html_e('Có, đội ngũ kỹ thuật của chúng tôi hỗ trợ 24/7 qua chat, email và điện thoại.', 'sd-automation'); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <?php get_template_part('template-parts/sections/reviews'); ?>

    <!-- CTA Banner -->
    <?php get_template_part('template-parts/sections/cta-banner'); ?>

</article>

<?php
get_footer();
