<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="contact-page">

    <!-- Hero Section -->
    <section class="contact-hero bg-gradient-primary text-white">
        <div class="content-container section-padding-sm text-center">
            <?php sd_breadcrumb(); ?>
            
            <h1 class="page-title text-4xl font-extrabold text-white mt-8 mb-4">
                <?php the_title(); ?>
            </h1>
            <p class="page-description text-lg text-soft-blue">
                <?php esc_html_e('Liên hệ với chúng tôi để được tư vấn giải pháp phù hợp nhất.', 'sd-automation'); ?>
            </p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="contact-content section-padding bg-grey">
        <div class="content-container">
            <div class="contact-grid grid grid-cols-2 gap-16">
                
                <!-- Contact Info -->
                <div class="contact-info">
                    <h2 class="text-3xl font-extrabold mb-8"><?php esc_html_e('Thông tin liên hệ', 'sd-automation'); ?></h2>
                    
                    <div class="info-cards space-y-6">
                        <!-- Address -->
                        <div class="info-card modern-card p-6 flex items-start gap-4">
                            <div class="info-icon w-12 h-12 rounded-xl bg-primary flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-white">location_on</span>
                            </div>
                            <div class="info-content">
                                <h3 class="font-bold mb-2"><?php esc_html_e('Địa chỉ văn phòng', 'sd-automation'); ?></h3>
                                <p class="text-muted">18 Đường 12, Khu Dân Cư Jamona, Thủ Đức, TP. Hồ Chí Minh</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="info-card modern-card p-6 flex items-start gap-4">
                            <div class="info-icon w-12 h-12 rounded-xl bg-accent flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-white">call</span>
                            </div>
                            <div class="info-content">
                                <h3 class="font-bold mb-2"><?php esc_html_e('Hotline hỗ trợ', 'sd-automation'); ?></h3>
                                <p class="text-accent font-bold text-xl">0967.9999.11</p>
                                <p class="text-sm text-muted"><?php esc_html_e('Hỗ trợ 24/7', 'sd-automation'); ?></p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="info-card modern-card p-6 flex items-start gap-4">
                            <div class="info-icon w-12 h-12 rounded-xl bg-primary flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-white">mail</span>
                            </div>
                            <div class="info-content">
                                <h3 class="font-bold mb-2"><?php esc_html_e('Email', 'sd-automation'); ?></h3>
                                <p class="text-muted">support@sdautomation.vn</p>
                            </div>
                        </div>

                        <!-- Working Hours -->
                        <div class="info-card modern-card p-6 flex items-start gap-4">
                            <div class="info-icon w-12 h-12 rounded-xl bg-success flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-white">schedule</span>
                            </div>
                            <div class="info-content">
                                <h3 class="font-bold mb-2"><?php esc_html_e('Giờ làm việc', 'sd-automation'); ?></h3>
                                <p class="text-muted"><?php esc_html_e('Thứ 2 - Thứ 7: 8:00 - 18:00', 'sd-automation'); ?></p>
                                <p class="text-muted"><?php esc_html_e('Chủ nhật: Nghỉ', 'sd-automation'); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="contact-social mt-10">
                        <h3 class="font-bold mb-4"><?php esc_html_e('Kết nối với chúng tôi', 'sd-automation'); ?></h3>
                        <?php sd_social_icons(); ?>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <div class="modern-card p-10">
                        <h2 class="text-2xl font-bold mb-8"><?php esc_html_e('Gửi tin nhắn cho chúng tôi', 'sd-automation'); ?></h2>
                        
                        <?php
                        // Support for Contact Form 7 shortcode
                        if (has_shortcode(get_the_content(), 'contact-form-7')) {
                            the_content();
                        } else {
                        ?>
                        <form class="contact-form" method="post" action="#">
                            <div class="form-row grid grid-cols-2 gap-6 mb-6">
                                <div class="form-group">
                                    <label class="form-label"><?php esc_html_e('Họ và tên', 'sd-automation'); ?> *</label>
                                    <input type="text" name="name" class="form-input" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label"><?php esc_html_e('Số điện thoại', 'sd-automation'); ?> *</label>
                                    <input type="tel" name="phone" class="form-input" required>
                                </div>
                            </div>

                            <div class="form-group mb-6">
                                <label class="form-label"><?php esc_html_e('Email', 'sd-automation'); ?> *</label>
                                <input type="email" name="email" class="form-input" required>
                            </div>

                            <div class="form-group mb-6">
                                <label class="form-label"><?php esc_html_e('Chủ đề', 'sd-automation'); ?></label>
                                <select name="subject" class="form-select">
                                    <option value=""><?php esc_html_e('Chọn chủ đề', 'sd-automation'); ?></option>
                                    <option value="sales"><?php esc_html_e('Tư vấn mua hàng', 'sd-automation'); ?></option>
                                    <option value="support"><?php esc_html_e('Hỗ trợ kỹ thuật', 'sd-automation'); ?></option>
                                    <option value="partnership"><?php esc_html_e('Hợp tác kinh doanh', 'sd-automation'); ?></option>
                                    <option value="other"><?php esc_html_e('Khác', 'sd-automation'); ?></option>
                                </select>
                            </div>

                            <div class="form-group mb-8">
                                <label class="form-label"><?php esc_html_e('Nội dung tin nhắn', 'sd-automation'); ?> *</label>
                                <textarea name="message" class="form-input" rows="5" required></textarea>
                            </div>

                            <button type="submit" class="modern-button btn-accent btn-lg w-full">
                                <span class="material-symbols-outlined">send</span>
                                <?php esc_html_e('Gửi tin nhắn', 'sd-automation'); ?>
                            </button>
                        </form>
                        <?php } ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="contact-map">
        <div class="map-wrapper" style="height: 400px; background: var(--color-soft-grey);">
            <!-- Add Google Maps embed or other map service here -->
            <div class="map-placeholder flex items-center justify-center h-full">
                <div class="text-center text-muted">
                    <span class="material-symbols-outlined text-6xl mb-4">map</span>
                    <p><?php esc_html_e('Bản đồ sẽ được hiển thị tại đây', 'sd-automation'); ?></p>
                </div>
            </div>
        </div>
    </section>

</div>

<?php
get_footer();
