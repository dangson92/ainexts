<?php
/**
 * Template Part: Team Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$team_members = array(
    array(
        'name'     => 'Nguyễn Văn A',
        'position' => 'CEO & Founder',
        'bio'      => 'Hơn 15 năm kinh nghiệm trong lĩnh vực công nghệ và Marketing.',
        'avatar'   => '',
        'socials'  => array('facebook' => '#', 'linkedin' => '#'),
    ),
    array(
        'name'     => 'Trần Thị B',
        'position' => 'CTO',
        'bio'      => 'Chuyên gia công nghệ với background từ các tập đoàn lớn.',
        'avatar'   => '',
        'socials'  => array('facebook' => '#', 'linkedin' => '#'),
    ),
    array(
        'name'     => 'Lê Văn C',
        'position' => 'Head of Product',
        'bio'      => 'Phụ trách phát triển sản phẩm và định hướng chiến lược.',
        'avatar'   => '',
        'socials'  => array('facebook' => '#', 'linkedin' => '#'),
    ),
    array(
        'name'     => 'Phạm Thị D',
        'position' => 'Head of Support',
        'bio'      => 'Đảm bảo trải nghiệm khách hàng xuất sắc 24/7.',
        'avatar'   => '',
        'socials'  => array('facebook' => '#', 'linkedin' => '#'),
    ),
);
?>

<section class="team-section section-padding bg-grey">
    <div class="content-container">
        
        <!-- Section Header -->
        <div class="section-header text-center mb-16">
            <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('Đội ngũ', 'sd-automation'); ?></span>
            <h2 class="section-title text-4xl font-extrabold mb-6">
                <?php esc_html_e('Những người đứng sau sản phẩm', 'sd-automation'); ?>
            </h2>
            <p class="section-description text-lg text-muted max-w-2xl mx-auto">
                <?php esc_html_e('Đội ngũ hơn 50 kỹ sư và chuyên gia tận tâm, không ngừng nỗ lực để mang đến sản phẩm tốt nhất.', 'sd-automation'); ?>
            </p>
        </div>

        <!-- Team Grid -->
        <div class="team-grid grid grid-cols-4 gap-8">
            <?php foreach ($team_members as $member) : ?>
            <div class="team-card modern-card overflow-hidden hover-lift text-center">
                <!-- Avatar -->
                <div class="team-avatar relative bg-soft-blue py-10">
                    <?php if ($member['avatar']) : ?>
                    <img src="<?php echo esc_url($member['avatar']); ?>" 
                         alt="<?php echo esc_attr($member['name']); ?>" 
                         class="w-32 h-32 rounded-full mx-auto object-cover">
                    <?php else : ?>
                    <div class="avatar-placeholder w-32 h-32 rounded-full mx-auto bg-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-5xl text-white">person</span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Info -->
                <div class="team-info p-6">
                    <h3 class="team-name text-xl font-bold mb-1"><?php echo esc_html($member['name']); ?></h3>
                    <p class="team-position text-accent font-medium text-sm mb-3"><?php echo esc_html($member['position']); ?></p>
                    <p class="team-bio text-sm text-muted mb-4"><?php echo esc_html($member['bio']); ?></p>
                    
                    <!-- Social Links -->
                    <div class="team-socials flex justify-center gap-3">
                        <?php if (!empty($member['socials']['facebook'])) : ?>
                        <a href="<?php echo esc_url($member['socials']['facebook']); ?>" 
                           class="social-link w-8 h-8 rounded-lg bg-soft-blue flex items-center justify-center hover:bg-primary hover:text-white transition"
                           target="_blank" rel="noopener">
                            <span class="material-symbols-outlined text-sm">thumb_up</span>
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($member['socials']['linkedin'])) : ?>
                        <a href="<?php echo esc_url($member['socials']['linkedin']); ?>" 
                           class="social-link w-8 h-8 rounded-lg bg-soft-blue flex items-center justify-center hover:bg-primary hover:text-white transition"
                           target="_blank" rel="noopener">
                            <span class="material-symbols-outlined text-sm">work</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
