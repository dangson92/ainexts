<?php
/**
 * Template Part: No Content Found
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="no-results not-found text-center py-20">
    <div class="no-results-icon mb-8">
        <span class="material-symbols-outlined text-6xl text-light">search_off</span>
    </div>
    
    <header class="page-header mb-8">
        <h1 class="page-title text-3xl font-extrabold">
            <?php esc_html_e('Không tìm thấy nội dung', 'sd-automation'); ?>
        </h1>
    </header>

    <div class="page-content max-w-xl mx-auto">
        <?php if (is_home() && current_user_can('publish_posts')) : ?>

            <p class="text-lg text-muted mb-8">
                <?php
                printf(
                    wp_kses(
                        __('Chưa có bài viết nào được đăng. <a href="%1$s">Đăng bài viết đầu tiên</a>?', 'sd-automation'),
                        array('a' => array('href' => array()))
                    ),
                    esc_url(admin_url('post-new.php'))
                );
                ?>
            </p>

        <?php elseif (is_search()) : ?>

            <p class="text-lg text-muted mb-8">
                <?php esc_html_e('Xin lỗi, không tìm thấy kết quả phù hợp với từ khóa của bạn. Vui lòng thử lại với từ khóa khác.', 'sd-automation'); ?>
            </p>
            
            <div class="search-again max-w-md mx-auto">
                <?php get_search_form(); ?>
            </div>

        <?php else : ?>

            <p class="text-lg text-muted mb-8">
                <?php esc_html_e('Không tìm thấy nội dung bạn đang tìm kiếm. Vui lòng thử tìm kiếm.', 'sd-automation'); ?>
            </p>
            
            <div class="search-again max-w-md mx-auto mb-8">
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>
        
        <div class="back-home mt-8">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="modern-button btn-primary">
                <span class="material-symbols-outlined">home</span>
                <?php esc_html_e('Về trang chủ', 'sd-automation'); ?>
            </a>
        </div>
    </div>
</section>
