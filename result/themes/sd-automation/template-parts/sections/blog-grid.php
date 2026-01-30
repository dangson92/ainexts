<?php
/**
 * Template Part: Blog Grid Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="section-padding bg-white" id="blog">
    <div class="content-container">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="space-y-4">
                <h2 class="text-4xl font-extrabold text-slate-900"><?php esc_html_e('Blog kiến thức Marketing', 'sd-automation'); ?></h2>
                <p class="text-slate-500 max-w-xl"><?php esc_html_e('Cập nhật những xu hướng, mẹo và thủ thuật automation marketing mới nhất để bứt phá doanh thu.', 'sd-automation'); ?></p>
            </div>
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="modern-button bg-slate-50 text-slate-700 flex items-center gap-2 border border-slate-200">
                <?php esc_html_e('Xem tất cả bài viết', 'sd-automation'); ?> <span class="material-symbols-outlined">chevron_right</span>
            </a>
        </div>
        
        <!-- Blog Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Blog Post 1 -->
            <div class="modern-card p-0 overflow-hidden">
                <div class="aspect-video overflow-hidden">
                    <img alt="Blog 1" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDqB29tVhcnHgfuSG588GaFu1XsASxyFyp3WPBIFMa1QmszptxBSnPar0FJYFbOpKc2HRR1HNYDWeKwzQsoE-Viw_jQbZeG4GRC4tduTKg3ci9fB8K2_CMVUNlB-KJcytjxJ9ZHt4hMkMogpH13VKubiVKcx0dfg5IMHmO4tceyz5Ahl4F8knBnv3ivNNmZ3E7JPASC37HSa0V3-nJVKkaF7cElA_mY6-kf1raRtR5jcvvDqVgLto1SXSiTzQfv1kEywQqpNMcZI7s"/>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-primary uppercase">
                        <span><?php esc_html_e('Chiến lược', 'sd-automation'); ?></span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-400">20/10/2024</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 leading-snug"><?php esc_html_e('Hướng dẫn xây dàn nick Facebook Trust', 'sd-automation'); ?></h3>
                    <p class="text-slate-600 line-clamp-2 text-xs leading-relaxed"><?php esc_html_e('Xây dựng hệ thống nick chất lượng để triển khai automation hiệu quả...', 'sd-automation'); ?></p>
                    <a class="inline-flex items-center gap-1 text-primary font-bold text-xs pt-2" href="#">
                        <?php esc_html_e('Đọc thêm', 'sd-automation'); ?> <span class="material-symbols-outlined text-xs">trending_flat</span>
                    </a>
                </div>
            </div>

            <!-- Blog Post 2 -->
            <div class="modern-card p-0 overflow-hidden">
                <div class="aspect-video overflow-hidden">
                    <img alt="Blog 2" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuALzWhP8S8ue3r9XKbz7njUlSvyjp-x3QB4VXe612PyQ3Po7Otzro_yocDsU8pQQ6vBX1bGuGDak0KEK8COKXRsV3h4Vbx7oqOYxbps7-PzBuEToZ4zgG6oFSv8A3nDBvrrFIsgQdDMvLHor-viAhou5UPV7Oi_QfokxOF1D7-VUbhq32Lq_cn_aosDnHMWcKV1h7VtUdrDZKz7FfXfkFifWkvfs3G5Q-ibRs4vWPUC8td2jOxTBRdpfFsml3jLFcTsORrvwbHAXZ8"/>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-primary uppercase">
                        <span><?php esc_html_e('Tự động hóa', 'sd-automation'); ?></span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-400">18/10/2024</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 leading-snug"><?php esc_html_e('Gửi tin nhắn Zalo hàng loạt không bị khóa', 'sd-automation'); ?></h3>
                    <p class="text-slate-600 line-clamp-2 text-xs leading-relaxed"><?php esc_html_e('Cách khai thác Zalo hiệu quả mà vẫn đảm bảo an toàn tài khoản...', 'sd-automation'); ?></p>
                    <a class="inline-flex items-center gap-1 text-primary font-bold text-xs pt-2" href="#">
                        <?php esc_html_e('Đọc thêm', 'sd-automation'); ?> <span class="material-symbols-outlined text-xs">trending_flat</span>
                    </a>
                </div>
            </div>

            <!-- Blog Post 3 -->
            <div class="modern-card p-0 overflow-hidden">
                <div class="aspect-video overflow-hidden">
                    <img alt="Blog 3" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfjaqHYTCNvBaJl96DmmzGE0twiVsRcn6cxzQSzPmmvWUbkKGtsQhB3ull7q5jnpnKX4oTjJeIeq1l4-lqazd1BZDUscGuaMRPCV5pXCVntiTJ_WK0fqXY4NTkpXINHRhNMrDYxe3EFNAS359oEb_QbMDiDm1SjiQG3r363s44_yqSXC2vTh8EVq-nCtJ_G7xZceQK9uLzqZvwQc5hDQBMxZeJzU_vpLj-90T_weEwwDmff1AvIFb-SVuClychBeVybzgJNb9Flb0"/>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-primary uppercase">
                        <span>Case Study</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-400">15/10/2024</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 leading-snug"><?php esc_html_e('X3 doanh số shop mỹ phẩm với TikTok', 'sd-automation'); ?></h3>
                    <p class="text-slate-600 line-clamp-2 text-xs leading-relaxed"><?php esc_html_e('Bứt phá doanh số nhờ tận dụng nguồn traffic miễn phí từ TikTok...', 'sd-automation'); ?></p>
                    <a class="inline-flex items-center gap-1 text-primary font-bold text-xs pt-2" href="#">
                        <?php esc_html_e('Đọc thêm', 'sd-automation'); ?> <span class="material-symbols-outlined text-xs">trending_flat</span>
                    </a>
                </div>
            </div>

            <!-- Blog Post 4 -->
            <div class="modern-card p-0 overflow-hidden">
                <div class="aspect-video overflow-hidden">
                    <img alt="Blog 4" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDqB29tVhcnHgfuSG588GaFu1XsASxyFyp3WPBIFMa1QmszptxBSnPar0FJYFbOpKc2HRR1HNYDWeKwzQsoE-Viw_jQbZeG4GRC4tduTKg3ci9fB8K2_CMVUNlB-KJcytjxJ9ZHt4hMkMogpH13VKubiVKcx0dfg5IMHmO4tceyz5Ahl4F8knBnv3ivNNmZ3E7JPASC37HSa0V3-nJVKkaF7cElA_mY6-kf1raRtR5jcvvDqVgLto1SXSiTzQfv1kEywQqpNMcZI7s"/>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-primary uppercase">
                        <span><?php esc_html_e('Xu hướng', 'sd-automation'); ?></span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-400">12/10/2024</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 leading-snug"><?php esc_html_e('Marketing Automation 2025 có gì mới?', 'sd-automation'); ?></h3>
                    <p class="text-slate-600 line-clamp-2 text-xs leading-relaxed"><?php esc_html_e('Dự đoán những thay đổi quan trọng trong ngành tiếp thị tự động...', 'sd-automation'); ?></p>
                    <a class="inline-flex items-center gap-1 text-primary font-bold text-xs pt-2" href="#">
                        <?php esc_html_e('Đọc thêm', 'sd-automation'); ?> <span class="material-symbols-outlined text-xs">trending_flat</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
