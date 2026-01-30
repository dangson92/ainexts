<?php
/**
 * The template for displaying comments
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access to this file
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area mt-12">

    <?php if (have_comments()) : ?>
        <h2 class="comments-title text-2xl font-bold mb-8">
            <?php
            $comment_count = get_comments_number();
            printf(
                esc_html(_n('%1$s bình luận', '%1$s bình luận', $comment_count, 'sd-automation')),
                number_format_i18n($comment_count)
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 60,
            ));
            ?>
        </ol>

        <?php
        the_comments_navigation(array(
            'prev_text' => '<span class="material-symbols-outlined">chevron_left</span> ' . esc_html__('Cũ hơn', 'sd-automation'),
            'next_text' => esc_html__('Mới hơn', 'sd-automation') . ' <span class="material-symbols-outlined">chevron_right</span>',
        ));

        if (!comments_open()) :
        ?>
            <p class="no-comments text-muted text-center py-8 bg-grey rounded-xl">
                <?php esc_html_e('Bình luận đã đóng.', 'sd-automation'); ?>
            </p>
        <?php endif; ?>

    <?php endif; ?>

    <?php
    comment_form(array(
        'class_form'         => 'comment-form',
        'title_reply'        => esc_html__('Để lại bình luận', 'sd-automation'),
        'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title text-2xl font-bold mb-8">',
        'title_reply_after'  => '</h3>',
        'class_submit'       => 'modern-button btn-primary btn-lg',
        'label_submit'       => esc_html__('Gửi bình luận', 'sd-automation'),
        'comment_field'      => '<p class="comment-form-comment mb-6"><label for="comment" class="form-label">' . esc_html__('Bình luận', 'sd-automation') . '</label><textarea id="comment" name="comment" class="form-input" rows="6" required></textarea></p>',
        'fields'             => array(
            'author' => '<p class="comment-form-author mb-6"><label for="author" class="form-label">' . esc_html__('Họ tên', 'sd-automation') . ' <span class="required">*</span></label><input id="author" name="author" type="text" class="form-input" required></p>',
            'email'  => '<p class="comment-form-email mb-6"><label for="email" class="form-label">' . esc_html__('Email', 'sd-automation') . ' <span class="required">*</span></label><input id="email" name="email" type="email" class="form-input" required></p>',
            'url'    => '<p class="comment-form-url mb-6"><label for="url" class="form-label">' . esc_html__('Website', 'sd-automation') . '</label><input id="url" name="url" type="url" class="form-input"></p>',
        ),
    ));
    ?>

</div>
