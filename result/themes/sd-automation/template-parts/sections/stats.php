<?php
/**
 * Template Part: Stats Counter Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$stats = array(
    array(
        'number' => '100000',
        'suffix' => '+',
        'label'  => 'Khách hàng tin dùng',
        'icon'   => 'groups',
    ),
    array(
        'number' => '15',
        'suffix' => '+',
        'label'  => 'Sản phẩm chuyên nghiệp',
        'icon'   => 'apps',
    ),
    array(
        'number' => '10',
        'suffix' => '+',
        'label'  => 'Năm kinh nghiệm',
        'icon'   => 'timeline',
    ),
    array(
        'number' => '99',
        'suffix' => '%',
        'label'  => 'Khách hàng hài lòng',
        'icon'   => 'thumb_up',
    ),
);
?>

<section class="stats-section section-padding bg-gradient-primary text-white relative overflow-hidden">
    <div class="content-container relative z-10">
        
        <!-- Stats Grid -->
        <div class="stats-grid grid grid-cols-4 gap-8">
            <?php foreach ($stats as $stat) : ?>
            <div class="stat-card text-center">
                <div class="stat-icon mb-4">
                    <span class="material-symbols-outlined text-5xl text-accent"><?php echo esc_attr($stat['icon']); ?></span>
                </div>
                <div class="stat-number text-5xl font-extrabold mb-2" 
                     data-count="<?php echo esc_attr($stat['number']); ?>" 
                     data-suffix="<?php echo esc_attr($stat['suffix']); ?>">
                    0<?php echo esc_html($stat['suffix']); ?>
                </div>
                <div class="stat-label text-soft-blue text-lg">
                    <?php echo esc_html($stat['label']); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- Background Decoration -->
    <div class="stats-bg-decoration">
        <div class="decoration-circle decoration-circle-1"></div>
        <div class="decoration-circle decoration-circle-2"></div>
    </div>
</section>
