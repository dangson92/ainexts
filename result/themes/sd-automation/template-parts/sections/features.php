<?php
/**
 * Template Part: Features Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$features = array(
    array(
        'icon'        => 'schedule',
        'title'       => 'Tiết kiệm 80% thời gian',
        'description' => 'Tự động hóa các công việc lặp đi lặp lại, giúp bạn tập trung vào việc quan trọng hơn.',
    ),
    array(
        'icon'        => 'trending_up',
        'title'       => 'Tăng 250% hiệu suất',
        'description' => 'Khách hàng của chúng tôi đã tăng đáng kể hiệu suất kinh doanh sau 3 tháng sử dụng.',
    ),
    array(
        'icon'        => 'security',
        'title'       => 'An toàn & bảo mật',
        'description' => 'Dữ liệu của bạn được mã hóa và bảo vệ theo tiêu chuẩn cao nhất.',
    ),
    array(
        'icon'        => 'devices',
        'title'       => 'Đa nền tảng',
        'description' => 'Hoạt động trên nhiều nền tảng: Facebook, Zalo, TikTok, Instagram và nhiều hơn.',
    ),
    array(
        'icon'        => 'update',
        'title'       => 'Cập nhật liên tục',
        'description' => 'Phần mềm được cập nhật thường xuyên để đáp ứng các thay đổi từ các nền tảng.',
    ),
    array(
        'icon'        => 'support_agent',
        'title'       => 'Hỗ trợ 24/7',
        'description' => 'Đội ngũ kỹ thuật sẵn sàng hỗ trợ bạn mọi lúc mọi nơi.',
    ),
);
?>

<section class="features-section section-padding">
    <div class="content-container">
        
        <!-- Section Header -->
        <div class="section-header text-center mb-16">
            <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('Tính năng', 'sd-automation'); ?></span>
            <h2 class="section-title text-4xl font-extrabold mb-6">
                <?php esc_html_e('Tại sao chọn SD Automation?', 'sd-automation'); ?>
            </h2>
            <p class="section-description text-lg text-muted max-w-2xl mx-auto">
                <?php esc_html_e('Khám phá những tính năng và lợi ích khi sử dụng giải pháp của chúng tôi.', 'sd-automation'); ?>
            </p>
        </div>

        <!-- Features Grid -->
        <div class="features-grid grid grid-cols-3 gap-8">
            <?php foreach ($features as $feature) : ?>
            <div class="feature-card modern-card p-8 text-center hover-lift">
                <div class="feature-icon w-16 h-16 rounded-2xl bg-soft-blue flex items-center justify-center mx-auto mb-6">
                    <span class="material-symbols-outlined text-3xl text-primary"><?php echo esc_attr($feature['icon']); ?></span>
                </div>
                <h3 class="feature-title text-xl font-bold mb-4"><?php echo esc_html($feature['title']); ?></h3>
                <p class="feature-description text-muted"><?php echo esc_html($feature['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
