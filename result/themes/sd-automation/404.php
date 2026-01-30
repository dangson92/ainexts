<?php
/**
 * 404 Page Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<div class="error-404 not-found bg-soft-blue">
    <div class="content-container section-padding text-center">
        
        <div class="error-icon mb-8">
            <span class="material-symbols-outlined" style="font-size: 120px; color: var(--color-primary);">sentiment_dissatisfied</span>
        </div>
        
        <h1 class="error-title text-6xl font-extrabold text-primary mb-4">404</h1>
        <h2 class="error-subtitle text-2xl font-bold mb-8"><?php esc_html_e('Trang không tìm thấy', 'sd-automation'); ?></h2>
        
        <p class="error-description text-lg text-muted mb-12 max-w-xl mx-auto">
            <?php esc_html_e('Xin lỗi, trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển. Vui lòng kiểm tra lại đường dẫn hoặc quay về trang chủ.', 'sd-automation'); ?>
        </p>
        
        <div class="error-actions flex justify-center gap-4">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="modern-button btn-primary btn-lg">
                <span class="material-symbols-outlined">home</span>
                <?php esc_html_e('Về trang chủ', 'sd-automation'); ?>
            </a>
            <a href="javascript:history.back()" class="modern-button btn-outline btn-lg">
                <span class="material-symbols-outlined">arrow_back</span>
                <?php esc_html_e('Quay lại', 'sd-automation'); ?>
            </a>
        </div>

        <div class="error-search mt-16 max-w-lg mx-auto">
            <p class="text-sm text-muted mb-4"><?php esc_html_e('Hoặc thử tìm kiếm:', 'sd-automation'); ?></p>
            <?php get_search_form(); ?>
        </div>
        
    </div>
</div>

<?php
get_footer();
