<?php
/**
 * Template Part: CTA Banner Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="section-padding">
    <div class="content-container">
        <div class="bg-gradient-to-r from-primary to-navy-dark rounded-[40px] p-12 md:p-20 text-center relative overflow-hidden">
            <!-- Background Decorations -->
            <div class="absolute top-0 right-0 w-80 h-80 bg-white/5 rounded-full blur-3xl -mr-40 -mt-40"></div>
            <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent/10 rounded-full blur-3xl -ml-40 -mb-40"></div>
            
            <!-- Content -->
            <div class="relative z-10 space-y-8">
                <h2 class="text-4xl md:text-6xl font-extrabold text-white leading-tight"><?php esc_html_e('Sẵn sàng bùng nổ doanh số?', 'sd-automation'); ?></h2>
                <p class="text-slate-300 text-xl max-w-2xl mx-auto"><?php esc_html_e('Gia nhập cộng đồng hơn 5.000 doanh nghiệp đang thành công với giải pháp Ai Nexts.', 'sd-automation'); ?></p>
                <div class="flex flex-wrap justify-center gap-6 pt-4">
                    <a href="#consultation" class="modern-button bg-accent text-white px-12 py-5 text-xl shadow-2xl shadow-accent/40">
                        <?php esc_html_e('Dùng thử ngay bây giờ', 'sd-automation'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
