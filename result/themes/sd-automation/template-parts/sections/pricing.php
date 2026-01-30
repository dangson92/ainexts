<?php
/**
 * Template Part: Pricing Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$pricing_plans = array(
    array(
        'name'        => 'Starter',
        'price'       => '1.500.000',
        'period'      => '/năm',
        'description' => 'Phù hợp cho cá nhân và freelancer',
        'features'    => array(
            '1 tài khoản',
            'Tính năng cơ bản',
            'Hỗ trợ qua email',
            'Cập nhật 6 tháng',
        ),
        'popular'     => false,
        'cta_text'    => 'Bắt đầu ngay',
    ),
    array(
        'name'        => 'Professional',
        'price'       => '3.500.000',
        'period'      => '/năm',
        'description' => 'Phù hợp cho doanh nghiệp nhỏ',
        'features'    => array(
            '5 tài khoản',
            'Tất cả tính năng',
            'Hỗ trợ 24/7',
            'Cập nhật trọn đời',
            'Hướng dẫn 1-1',
        ),
        'popular'     => true,
        'cta_text'    => 'Chọn gói này',
    ),
    array(
        'name'        => 'Enterprise',
        'price'       => 'Liên hệ',
        'period'      => '',
        'description' => 'Giải pháp tùy chỉnh cho doanh nghiệp lớn',
        'features'    => array(
            'Không giới hạn tài khoản',
            'Tất cả tính năng Pro',
            'Hỗ trợ ưu tiên',
            'Đào tạo team',
            'Tùy chỉnh theo yêu cầu',
            'Account manager riêng',
        ),
        'popular'     => false,
        'cta_text'    => 'Liên hệ tư vấn',
    ),
);
?>

<section class="pricing-section section-padding bg-grey">
    <div class="content-container">
        
        <!-- Section Header -->
        <div class="section-header text-center mb-16">
            <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('Bảng giá', 'sd-automation'); ?></span>
            <h2 class="section-title text-4xl font-extrabold mb-6">
                <?php esc_html_e('Chọn gói phù hợp với bạn', 'sd-automation'); ?>
            </h2>
            <p class="section-description text-lg text-muted max-w-2xl mx-auto">
                <?php esc_html_e('Giải pháp linh hoạt cho mọi quy mô doanh nghiệp với mức giá cạnh tranh.', 'sd-automation'); ?>
            </p>
        </div>

        <!-- Pricing Grid -->
        <div class="pricing-grid grid grid-cols-3 gap-8">
            <?php foreach ($pricing_plans as $plan) : ?>
            <div class="pricing-card modern-card overflow-hidden <?php echo $plan['popular'] ? 'pricing-popular' : ''; ?>">
                
                <?php if ($plan['popular']) : ?>
                <div class="popular-badge bg-accent text-white text-center py-2 text-xs font-bold uppercase">
                    <?php esc_html_e('Phổ biến nhất', 'sd-automation'); ?>
                </div>
                <?php endif; ?>

                <div class="pricing-content p-10">
                    <h3 class="pricing-name text-xl font-bold mb-2"><?php echo esc_html($plan['name']); ?></h3>
                    <p class="pricing-description text-sm text-muted mb-6"><?php echo esc_html($plan['description']); ?></p>
                    
                    <div class="pricing-price mb-8">
                        <span class="price-value text-4xl font-extrabold"><?php echo esc_html($plan['price']); ?></span>
                        <?php if ($plan['period']) : ?>
                        <span class="price-period text-muted"><?php echo esc_html($plan['period']); ?></span>
                        <?php endif; ?>
                    </div>

                    <ul class="pricing-features space-y-4 mb-10">
                        <?php foreach ($plan['features'] as $feature) : ?>
                        <li class="feature-item flex items-center gap-3">
                            <span class="feature-check w-5 h-5 rounded-full bg-success flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-xs">check</span>
                            </span>
                            <span><?php echo esc_html($feature); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="#contact" class="modern-button <?php echo $plan['popular'] ? 'btn-accent' : 'btn-outline'; ?> btn-lg w-full">
                        <?php echo esc_html($plan['cta_text']); ?>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Guarantee Badge -->
        <div class="pricing-guarantee text-center mt-12">
            <div class="guarantee-badge inline-flex items-center gap-3 bg-white rounded-full px-6 py-3 shadow-sm">
                <span class="material-symbols-outlined text-success">verified_user</span>
                <span class="text-sm font-medium"><?php esc_html_e('Hoàn tiền 100% trong 7 ngày nếu không hài lòng', 'sd-automation'); ?></span>
            </div>
        </div>

    </div>
</section>
