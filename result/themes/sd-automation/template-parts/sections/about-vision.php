<?php
/**
 * Template Part: About Vision & Mission Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="about-vision section-padding bg-grey">
    <div class="content-container">
        
        <!-- Section Header -->
        <div class="section-header text-center mb-16">
            <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('Tầm nhìn & Sứ mệnh', 'sd-automation'); ?></span>
            <h2 class="section-title text-4xl font-extrabold">
                <?php esc_html_e('Định hướng phát triển', 'sd-automation'); ?>
            </h2>
        </div>

        <!-- Vision & Mission Cards -->
        <div class="vision-grid grid grid-cols-2 gap-8">
            
            <!-- Vision Card -->
            <div class="vision-card modern-card p-10 relative overflow-hidden">
                <div class="card-accent absolute top-0 left-0 w-2 h-full bg-primary"></div>
                <div class="card-content pl-6">
                    <div class="card-icon w-16 h-16 rounded-2xl bg-soft-blue flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-3xl text-primary">visibility</span>
                    </div>
                    <h3 class="card-title text-2xl font-bold mb-4"><?php esc_html_e('Tầm nhìn', 'sd-automation'); ?></h3>
                    <p class="card-description text-lg text-muted leading-relaxed">
                        <?php esc_html_e('Trở thành nền tảng Marketing Automation hàng đầu Việt Nam và khu vực Đông Nam Á, giúp mọi doanh nghiệp từ nhỏ đến lớn có thể tiếp cận công nghệ tự động hóa một cách dễ dàng.', 'sd-automation'); ?>
                    </p>
                </div>
            </div>

            <!-- Mission Card -->
            <div class="mission-card modern-card p-10 relative overflow-hidden">
                <div class="card-accent absolute top-0 left-0 w-2 h-full bg-accent"></div>
                <div class="card-content pl-6">
                    <div class="card-icon w-16 h-16 rounded-2xl bg-soft-blue flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-3xl text-accent">flag</span>
                    </div>
                    <h3 class="card-title text-2xl font-bold mb-4"><?php esc_html_e('Sứ mệnh', 'sd-automation'); ?></h3>
                    <p class="card-description text-lg text-muted leading-relaxed">
                        <?php esc_html_e('Cung cấp các giải pháp phần mềm chất lượng cao, dễ sử dụng với chi phí hợp lý. Đồng hành và hỗ trợ khách hàng trong suốt hành trình chuyển đổi số và tự động hóa kinh doanh.', 'sd-automation'); ?>
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
