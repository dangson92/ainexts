<?php
/**
 * Template Part: Review Card
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Expected args
$name = isset($args['name']) ? $args['name'] : 'Khách hàng';
$role = isset($args['role']) ? $args['role'] : 'Doanh nghiệp';
$content = isset($args['content']) ? $args['content'] : '';
$rating = isset($args['rating']) ? $args['rating'] : 5;
$avatar = isset($args['avatar']) ? $args['avatar'] : '';
$verified = isset($args['verified']) ? $args['verified'] : false;
?>

<div class="card-review modern-card p-8">
    
    <!-- Rating -->
    <div class="review-rating mb-4">
        <?php sd_star_rating($rating); ?>
    </div>

    <!-- Content -->
    <blockquote class="review-content text-base leading-relaxed mb-6">
        "<?php echo esc_html($content); ?>"
    </blockquote>

    <!-- Author -->
    <div class="review-author flex items-center gap-4">
        <div class="author-avatar w-12 h-12 rounded-full overflow-hidden bg-soft-blue flex items-center justify-center">
            <?php if ($avatar) : ?>
                <img src="<?php echo esc_url($avatar); ?>" alt="<?php echo esc_attr($name); ?>" class="w-full h-full object-cover">
            <?php else : ?>
                <span class="material-symbols-outlined text-primary">person</span>
            <?php endif; ?>
        </div>
        
        <div class="author-info">
            <h4 class="author-name text-base font-bold"><?php echo esc_html($name); ?></h4>
            <p class="author-role text-sm text-muted"><?php echo esc_html($role); ?></p>
        </div>
        
        <?php if ($verified) : ?>
        <div class="verified-badge ml-auto">
            <span class="badge badge-success flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">verified</span>
                <?php esc_html_e('Đã xác nhận', 'sd-automation'); ?>
            </span>
        </div>
        <?php endif; ?>
    </div>

</div>
