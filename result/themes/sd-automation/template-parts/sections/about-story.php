<?php
/**
 * Template Part: About Story Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="about-story section-padding">
    <div class="content-container">
        <div class="story-grid grid grid-cols-2 gap-16 items-center">
            
            <!-- Image -->
            <div class="story-image relative">
                <div class="image-wrapper relative">
                    <div class="image-bg absolute inset-0 bg-primary rounded-3xl transform rotate-3"></div>
                    <img src="<?php echo esc_url(SD_THEME_ASSETS . '/images/about-story.jpg'); ?>" 
                         alt="<?php esc_attr_e('SD Automation Story', 'sd-automation'); ?>" 
                         class="relative rounded-3xl shadow-xl"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="image-placeholder hidden items-center justify-center bg-soft-blue rounded-3xl py-32">
                        <span class="material-symbols-outlined text-8xl text-primary">history_edu</span>
                    </div>
                </div>
                
                <!-- Experience Badge -->
                <div class="experience-badge absolute -bottom-8 -right-8 modern-card p-6 text-center">
                    <span class="badge-number text-4xl font-extrabold text-primary block">10+</span>
                    <span class="badge-text text-sm text-muted"><?php esc_html_e('Năm kinh nghiệm', 'sd-automation'); ?></span>
                </div>
            </div>

            <!-- Content -->
            <div class="story-content">
                <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('Câu chuyện của chúng tôi', 'sd-automation'); ?></span>
                <h2 class="section-title text-4xl font-extrabold mb-6">
                    <?php esc_html_e('Hành trình xây dựng hệ sinh thái Marketing Automation', 'sd-automation'); ?>
                </h2>
                <p class="text-lg text-muted leading-relaxed mb-6">
                    <?php esc_html_e('SD Automation được thành lập từ năm 2014, khởi đầu với mục tiêu đơn giản: giúp các doanh nghiệp Việt Nam tự động hóa quy trình marketing một cách hiệu quả và tiết kiệm chi phí.', 'sd-automation'); ?>
                </p>
                <p class="text-lg text-muted leading-relaxed mb-8">
                    <?php esc_html_e('Sau hơn 10 năm phát triển, chúng tôi đã xây dựng được hệ sinh thái phần mềm toàn diện với hơn 15 sản phẩm, phục vụ hơn 100.000 khách hàng trên khắp Việt Nam.', 'sd-automation'); ?>
                </p>
                
                <!-- Highlights -->
                <div class="story-highlights grid grid-cols-2 gap-6">
                    <div class="highlight-item flex items-center gap-3">
                        <span class="highlight-icon w-10 h-10 rounded-lg bg-soft-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">rocket_launch</span>
                        </span>
                        <span class="font-medium"><?php esc_html_e('Tiên phong trong lĩnh vực', 'sd-automation'); ?></span>
                    </div>
                    <div class="highlight-item flex items-center gap-3">
                        <span class="highlight-icon w-10 h-10 rounded-lg bg-soft-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">groups</span>
                        </span>
                        <span class="font-medium"><?php esc_html_e('Đội ngũ 50+ kỹ sư', 'sd-automation'); ?></span>
                    </div>
                    <div class="highlight-item flex items-center gap-3">
                        <span class="highlight-icon w-10 h-10 rounded-lg bg-soft-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">support</span>
                        </span>
                        <span class="font-medium"><?php esc_html_e('Hỗ trợ tận tâm 24/7', 'sd-automation'); ?></span>
                    </div>
                    <div class="highlight-item flex items-center gap-3">
                        <span class="highlight-icon w-10 h-10 rounded-lg bg-soft-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">update</span>
                        </span>
                        <span class="font-medium"><?php esc_html_e('Cập nhật liên tục', 'sd-automation'); ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
