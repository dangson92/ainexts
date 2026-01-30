<?php
/**
 * Template Part: Share Buttons
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$post_url = urlencode(get_permalink());
$post_title = urlencode(get_the_title());

$share_links = array(
    'facebook' => array(
        'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $post_url,
        'icon'  => 'thumb_up',
        'label' => 'Facebook',
        'color' => '#1877f2',
    ),
    'twitter' => array(
        'url'   => 'https://twitter.com/intent/tweet?url=' . $post_url . '&text=' . $post_title,
        'icon'  => 'share',
        'label' => 'Twitter',
        'color' => '#1da1f2',
    ),
    'linkedin' => array(
        'url'   => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $post_url . '&title=' . $post_title,
        'icon'  => 'work',
        'label' => 'LinkedIn',
        'color' => '#0077b5',
    ),
    'telegram' => array(
        'url'   => 'https://t.me/share/url?url=' . $post_url . '&text=' . $post_title,
        'icon'  => 'send',
        'label' => 'Telegram',
        'color' => '#0088cc',
    ),
);
?>

<div class="share-buttons">
    <span class="share-label text-sm font-bold mr-4"><?php esc_html_e('Chia sẻ:', 'sd-automation'); ?></span>
    <div class="share-links flex gap-2">
        <?php foreach ($share_links as $network => $data) : ?>
        <a href="<?php echo esc_url($data['url']); ?>" 
           class="share-link w-10 h-10 rounded-lg bg-soft-blue flex items-center justify-center hover:text-white transition"
           style="--hover-bg: <?php echo esc_attr($data['color']); ?>;"
           target="_blank" 
           rel="noopener noreferrer"
           aria-label="<?php echo esc_attr(sprintf(__('Share on %s', 'sd-automation'), $data['label'])); ?>">
            <span class="material-symbols-outlined text-lg"><?php echo esc_attr($data['icon']); ?></span>
        </a>
        <?php endforeach; ?>
        
        <!-- Copy Link -->
        <button type="button" 
                class="share-link copy-link w-10 h-10 rounded-lg bg-soft-blue flex items-center justify-center hover:bg-primary hover:text-white transition"
                data-url="<?php echo esc_url(get_permalink()); ?>"
                aria-label="<?php esc_attr_e('Copy link', 'sd-automation'); ?>">
            <span class="material-symbols-outlined text-lg">link</span>
        </button>
    </div>
</div>

<style>
.share-link:hover {
    background-color: var(--hover-bg, var(--color-primary));
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const copyBtn = document.querySelector('.copy-link');
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            const url = this.dataset.url;
            navigator.clipboard.writeText(url).then(() => {
                const icon = this.querySelector('.material-symbols-outlined');
                icon.textContent = 'check';
                setTimeout(() => {
                    icon.textContent = 'link';
                }, 2000);
            });
        });
    }
});
</script>
