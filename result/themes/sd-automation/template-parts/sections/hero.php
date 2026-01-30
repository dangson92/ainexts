<?php
/**
 * Template Part: Hero Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="relative overflow-hidden bg-white pt-20 pb-32">
    <!-- Background Decorations -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-soft-blue rounded-full blur-3xl opacity-60"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[500px] h-[500px] bg-orange-50 rounded-full blur-3xl opacity-60"></div>
    </div>

    <div class="content-container grid grid-cols-1 lg:grid-cols-2 gap-16 items-center relative z-10">
        <!-- Hero Content -->
        <div class="flex flex-col gap-8">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-soft-blue text-primary px-4 py-2 rounded-full w-fit">
                <span class="relative flex h-3 w-3">
                    <span class="absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-primary"></span>
                </span>
                <span class="text-xs font-bold uppercase tracking-wider">
                    <?php esc_html_e('Nền tảng Automation #1 Việt Nam', 'sd-automation'); ?>
                </span>
            </div>

            <!-- Heading -->
            <h1 class="text-5xl md:text-6xl font-extrabold leading-[1.1] text-slate-900">
                <?php esc_html_e('Giải Pháp Marketing', 'sd-automation'); ?> <br/>
                <span class="text-primary italic"><?php esc_html_e('Đa Kênh', 'sd-automation'); ?></span> 
                <?php esc_html_e('Tự Động', 'sd-automation'); ?>
            </h1>

            <!-- Subheading -->
            <p class="text-xl text-slate-600 leading-relaxed max-w-xl">
                <?php esc_html_e('Tối ưu hóa quy trình bán hàng, tự động tiếp cận hàng triệu khách hàng mục tiêu trên Facebook, Zalo, TikTok với chi phí 0 đồng.', 'sd-automation'); ?>
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="#products" class="modern-button bg-accent text-white shadow-xl shadow-accent/20 flex items-center gap-2 text-lg">
                    <?php esc_html_e('Bắt đầu ngay', 'sd-automation'); ?>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
                <a href="#consultation" class="modern-button bg-white border-2 border-slate-200 text-slate-700 text-lg">
                    <?php esc_html_e('Dùng thử miễn phí', 'sd-automation'); ?>
                </a>
            </div>
        </div>

        <!-- Hero Image -->
        <div class="relative hidden lg:block">
            <div class="bg-white p-4 rounded-[32px] shadow-2xl border border-slate-100">
                <img alt="<?php esc_attr_e('Ai Nexts Platform', 'sd-automation'); ?>" 
                     class="w-full h-auto rounded-modern object-cover" 
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuDqB29tVhcnHgfuSG588GaFu1XsASxyFyp3WPBIFMa1QmszptxBSnPar0FJYFbOpKc2HRR1HNYDWeKwzQsoE-Viw_jQbZeG4GRC4tduTKg3ci9fB8K2_CMVUNlB-KJcytjxJ9ZHt4hMkMogpH13VKubiVKcx0dfg5IMHmO4tceyz5Ahl4F8knBnv3ivNNmZ3E7JPASC37HSa0V3-nJVKkaF7cElA_mY6-kf1raRtR5jcvvDqVgLto1SXSiTzQfv1kEywQqpNMcZI7s"/>
            </div>
            
            <!-- Floating Stats Card -->
            <div class="absolute -bottom-10 -left-10 bg-white p-6 rounded-modern shadow-xl border border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="bg-green-100 p-2 rounded-lg text-green-600">
                        <span class="material-symbols-outlined">trending_up</span>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-medium"><?php esc_html_e('Tăng trưởng doanh thu', 'sd-automation'); ?></p>
                        <p class="text-xl font-bold text-slate-900">+150% / tháng</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
