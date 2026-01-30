<?php
/**
 * Template Part: Breadcrumb
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Get breadcrumb items
$items = array();

// Home
$items[] = array(
    'label' => esc_html__('Trang chủ', 'sd-automation'),
    'url'   => home_url('/'),
);

// Build breadcrumb based on page type
if (is_singular('post')) {
    // Category
    $categories = get_the_category();
    if (!empty($categories)) {
        $items[] = array(
            'label' => $categories[0]->name,
            'url'   => get_category_link($categories[0]->term_id),
        );
    }
    // Current post
    $items[] = array(
        'label' => get_the_title(),
        'url'   => '',
    );
} elseif (is_singular('product')) {
    // Product category
    $terms = get_the_terms(get_the_ID(), 'product_category');
    if (!empty($terms)) {
        $items[] = array(
            'label' => $terms[0]->name,
            'url'   => get_term_link($terms[0]),
        );
    }
    // Current product
    $items[] = array(
        'label' => get_the_title(),
        'url'   => '',
    );
} elseif (is_category()) {
    $items[] = array(
        'label' => single_cat_title('', false),
        'url'   => '',
    );
} elseif (is_tax('product_category')) {
    $items[] = array(
        'label' => esc_html__('Sản phẩm', 'sd-automation'),
        'url'   => get_post_type_archive_link('product'),
    );
    $items[] = array(
        'label' => single_term_title('', false),
        'url'   => '',
    );
} elseif (is_post_type_archive('product')) {
    $items[] = array(
        'label' => esc_html__('Sản phẩm', 'sd-automation'),
        'url'   => '',
    );
} elseif (is_search()) {
    $items[] = array(
        'label' => sprintf(esc_html__('Tìm kiếm: "%s"', 'sd-automation'), get_search_query()),
        'url'   => '',
    );
} elseif (is_404()) {
    $items[] = array(
        'label' => esc_html__('Không tìm thấy', 'sd-automation'),
        'url'   => '',
    );
} elseif (is_page()) {
    // Check for parent pages
    $ancestors = get_post_ancestors(get_the_ID());
    if ($ancestors) {
        $ancestors = array_reverse($ancestors);
        foreach ($ancestors as $ancestor) {
            $items[] = array(
                'label' => get_the_title($ancestor),
                'url'   => get_permalink($ancestor),
            );
        }
    }
    $items[] = array(
        'label' => get_the_title(),
        'url'   => '',
    );
}
?>

<nav class="breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'sd-automation'); ?>">
    <ol class="breadcrumb-list flex items-center gap-2 text-sm">
        <?php foreach ($items as $index => $item) : ?>
        <li class="breadcrumb-item">
            <?php if ($item['url']) : ?>
                <a href="<?php echo esc_url($item['url']); ?>" class="breadcrumb-link hover:text-accent">
                    <?php echo esc_html($item['label']); ?>
                </a>
            <?php else : ?>
                <span class="breadcrumb-current" aria-current="page">
                    <?php echo esc_html($item['label']); ?>
                </span>
            <?php endif; ?>
        </li>
        <?php if ($index < count($items) - 1) : ?>
        <li class="breadcrumb-separator text-muted" aria-hidden="true">
            <span class="material-symbols-outlined text-sm">chevron_right</span>
        </li>
        <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>
