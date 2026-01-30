<?php
/**
 * Template Part: About Core Values Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$values = array(
    array(
        'icon'        => 'verified',
        'title'       => 'Chất lượng',
        'description' => 'Cam kết mang đến sản phẩm và dịch vụ chất lượng cao nhất cho khách hàng.',
    ),
    array(
        'icon'        => 'lightbulb',
        'title'       => 'Sáng tạo',
        'description' => 'Không ngừng đổi mới và cải tiến để đáp ứng nhu cầu thị trường.',
    ),
    array(
        'icon'        => 'handshake',
        'title'       => 'Tận tâm',
        'description' => 'Đặt lợi ích khách hàng lên hàng đầu, hỗ trợ nhiệt tình 24/7.',
    ),
    array(
        'icon'        => 'shield',
        'title'       => 'Tin cậy',
        'description' => 'Xây dựng niềm tin qua chất lượng sản phẩm và dịch vụ hậu mãi.',
    ),
);
?>

<section class="about-values section-padding">
    <div class="content-container">
        
        <!-- Section Header -->
        <div class="section-header text-center mb-16">
            <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('Giá trị cốt lõi', 'sd-automation'); ?></span>
            <h2 class="section-title text-4xl font-extrabold mb-6">
                <?php esc_html_e('Những giá trị chúng tôi theo đuổi', 'sd-automation'); ?>
            </h2>
            <p class="section-description text-lg text-muted max-w-2xl mx-auto">
                <?php esc_html_e('Bốn giá trị cốt lõi định hình văn hóa và cách chúng tôi phục vụ khách hàng.', 'sd-automation'); ?>
            </p>
        </div>

        <!-- Values Grid -->
        <div class="values-grid grid grid-cols-4 gap-8">
            <?php foreach ($values as $index => $value) : ?>
            <div class="value-card text-center modern-card p-8 hover-lift">
                <!-- Icon with Number -->
                <div class="value-icon-wrapper relative mx-auto w-20 h-20 mb-6">
                    <div class="value-icon w-20 h-20 rounded-2xl bg-soft-blue flex items-center justify-center mx-auto">
                        <span class="material-symbols-outlined text-4xl text-primary"><?php echo esc_attr($value['icon']); ?></span>
                    </div>
                    <span class="value-number absolute -top-2 -right-2 w-8 h-8 rounded-full bg-accent text-white text-sm font-bold flex items-center justify-center">
                        <?php echo $index + 1; ?>
                    </span>
                </div>
                
                <!-- Content -->
                <h3 class="value-title text-xl font-bold mb-3"><?php echo esc_html($value['title']); ?></h3>
                <p class="value-description text-muted"><?php echo esc_html($value['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
