<?php
/**
 * Template Part: Reviews Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="section-padding bg-slate-50" id="reviews">
    <div class="content-container">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="space-y-4">
                <div class="text-accent font-bold uppercase tracking-widest text-sm flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-accent"></span> <?php esc_html_e('Đánh giá từ người dùng', 'sd-automation'); ?>
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 leading-tight">
                    <?php esc_html_e('Khách hàng nói gì', 'sd-automation'); ?> <br/><?php esc_html_e('về chúng tôi?', 'sd-automation'); ?>
                </h2>
            </div>
            <div class="hidden md:flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="flex -space-x-3 mb-2">
                        <img alt="User" class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgEFf8T6ys49CcIJzcqlGlCFey3yqDh1IaR-G2pTZSqWtUI09KNYBG5D72mftJU1VbJpZ02CstnJFP6bTf1PgNHJtGMxxSBYRLK91ZDL5np7VHC1X6XbWZJdIFVcitY0atAxJ-cZkCYCFr_4L1AHI39u3k_zzMV7wL0wXn-9Z2O3TLUg_oYjHvrIMvctx5BHFIp0WRoHocVb2GP5YvwwphORpjIHMOPh7ACvFWm7PF7fOPTI5mzNxyXEI_FxmjXAetrTug90jTJyE"/>
                        <img alt="User" class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuALzWhP8S8ue3r9XKbz7njUlSvyjp-x3QB4VXe612PyQ3Po7Otzro_yocDsU8pQQ6vBX1bGuGDak0KEK8COKXRsV3h4Vbx7oqOYxbps7-PzBuEToZ4zgG6oFSv8A3nDBvrrFIsgQdDMvLHor-viAhou5UPV7Oi_QfokxOF1D7-VUbhq32Lq_cn_aosDnHMWcKV1h7VtUdrDZKz7FfXfkFifWkvfs3G5Q-ibRs4vWPUC8td2jOxTBRdpfFsml3jLFcTsORrvwbHAXZ8"/>
                        <img alt="User" class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfjaqHYTCNvBaJl96DmmzGE0twiVsRcn6cxzQSzPmmvWUbkKGtsQhB3ull7q5jnpnKX4oTjJeIeq1l4-lqazd1BZDUscGuaMRPCV5pXCVntiTJ_WK0fqXY4NTkpXINHRhNMrDYxe3EFNAS359oEb_QbMDiDm1SjiQG3r363s44_yqSXC2vTh8EVq-nCtJ_G7xZceQK9uLzqZvwQc5hDQBMxZeJzU_vpLj-90T_weEwwDmff1AvIFb-SVuClychBeVybzgJNb9Flb0"/>
                        <div class="w-10 h-10 rounded-full border-2 border-white bg-primary flex items-center justify-center text-white text-[10px] font-bold">+5k</div>
                    </div>
                    <p class="text-xs font-bold text-slate-500"><?php esc_html_e('Người dùng đang hoạt động', 'sd-automation'); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Reviews Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Featured Review -->
            <div class="lg:col-span-7 bg-primary rounded-[32px] p-8 md:p-12 text-white relative overflow-hidden flex flex-col justify-between">
                <div class="absolute -top-10 -right-10 w-48 h-48 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute top-12 left-12 text-white/10">
                    <span class="material-symbols-outlined text-[120px]" style="font-variation-settings: 'FILL' 1;">format_quote</span>
                </div>
                <div class="relative z-10">
                    <div class="flex gap-1 text-accent mb-8">
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <blockquote class="text-2xl md:text-3xl font-medium leading-relaxed italic mb-8">
                        "<?php esc_html_e('Phần mềm Simple Facebook của Ai Nexts thực sự thay đổi cách tôi kinh doanh. Trước đây tốn hàng chục triệu chạy Ads, giờ chỉ cần cắm máy là có khách đều đặn.', 'sd-automation'); ?>"
                    </blockquote>
                </div>
                <div class="relative z-10 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <img alt="Avatar" class="w-16 h-16 rounded-full object-cover border-4 border-white/10" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgEFf8T6ys49CcIJzcqlGlCFey3yqDh1IaR-G2pTZSqWtUI09KNYBG5D72mftJU1VbJpZ02CstnJFP6bTf1PgNHJtGMxxSBYRLK91ZDL5np7VHC1X6XbWZJdIFVcitY0atAxJ-cZkCYCFr_4L1AHI39u3k_zzMV7wL0wXn-9Z2O3TLUg_oYjHvrIMvctx5BHFIp0WRoHocVb2GP5YvwwphORpjIHMOPh7ACvFWm7PF7fOPTI5mzNxyXEI_FxmjXAetrTug90jTJyE"/>
                        <div>
                            <h4 class="font-bold text-xl flex items-center gap-2">Anh Tuấn Anh <span class="material-symbols-outlined text-blue-400 text-base">verified</span></h4>
                            <p class="text-sm text-slate-300"><?php esc_html_e('Chủ Shop Thời Trang (TP.HCM)', 'sd-automation'); ?></p>
                        </div>
                    </div>
                    <div class="hidden sm:block">
                        <span class="bg-white/10 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider backdrop-blur-sm">Verified Purchase</span>
                    </div>
                </div>
            </div>
            
            <!-- Side Reviews -->
            <div class="lg:col-span-5 grid grid-cols-1 gap-6">
                <!-- Review 2 -->
                <div class="modern-card p-8 bg-white flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex gap-1 text-orange-400">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                        </div>
                        <span class="text-xs font-bold text-slate-400 uppercase"><?php esc_html_e('1 tuần trước', 'sd-automation'); ?></span>
                    </div>
                    <p class="text-slate-600 text-lg leading-relaxed mb-6 italic">"<?php esc_html_e('Đội ngũ hỗ trợ cực kỳ nhiệt tình, tôi không rành công nghệ nhưng được hướng dẫn tận tình qua Ultraview.', 'sd-automation'); ?>"</p>
                    <div class="flex items-center gap-3">
                        <img alt="Avatar" class="w-10 h-10 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuALzWhP8S8ue3r9XKbz7njUlSvyjp-x3QB4VXe612PyQ3Po7Otzro_yocDsU8pQQ6vBX1bGuGDak0KEK8COKXRsV3h4Vbx7oqOYxbps7-PzBuEToZ4zgG6oFSv8A3nDBvrrFIsgQdDMvLHor-viAhou5UPV7Oi_QfokxOF1D7-VUbhq32Lq_cn_aosDnHMWcKV1h7VtUdrDZKz7FfXfkFifWkvfs3G5Q-ibRs4vWPUC8td2jOxTBRdpfFsml3jLFcTsORrvwbHAXZ8"/>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Chị Thu Thủy</h4>
                            <p class="text-[10px] text-slate-500 font-medium"><?php esc_html_e('Kinh Doanh Mỹ Phẩm', 'sd-automation'); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Review 3 -->
                <div class="modern-card p-8 bg-white flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex gap-1 text-orange-400">
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                        </div>
                        <span class="text-xs font-bold text-slate-400 uppercase"><?php esc_html_e('1 tháng trước', 'sd-automation'); ?></span>
                    </div>
                    <p class="text-slate-600 text-lg leading-relaxed mb-6 italic">"<?php esc_html_e('Simple Zalo là vũ khí bí mật giúp tôi chăm sóc hàng ngàn khách hàng cũ mà không tốn chi phí nhân sự.', 'sd-automation'); ?>"</p>
                    <div class="flex items-center gap-3">
                        <img alt="Avatar" class="w-10 h-10 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAfjaqHYTCNvBaJl96DmmzGE0twiVsRcn6cxzQSzPmmvWUbkKGtsQhB3ull7q5jnpnKX4oTjJeIeq1l4-lqazd1BZDUscGuaMRPCV5pXCVntiTJ_WK0fqXY4NTkpXINHRhNMrDYxe3EFNAS359oEb_QbMDiDm1SjiQG3r363s44_yqSXC2vTh8EVq-nCtJ_G7xZceQK9uLzqZvwQc5hDQBMxZeJzU_vpLj-90T_weEwwDmff1AvIFb-SVuClychBeVybzgJNb9Flb0"/>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Trần Hoàng Nam</h4>
                            <p class="text-[10px] text-slate-500 font-medium">Digital Marketer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Partners -->
        <div class="mt-20 pt-10 border-t border-slate-200">
            <p class="text-center text-sm font-bold text-slate-400 uppercase tracking-[0.2em] mb-10"><?php esc_html_e('Được tin dùng bởi các thương hiệu hàng đầu', 'sd-automation'); ?></p>
            <div class="flex flex-wrap justify-center items-center gap-12 md:gap-20 opacity-40 grayscale">
                <div class="h-8 md:h-10 flex items-center font-black text-2xl text-slate-700">MARKTALENT</div>
                <div class="h-8 md:h-10 flex items-center font-black text-2xl text-slate-700">TECHPRO</div>
                <div class="h-8 md:h-10 flex items-center font-black text-2xl text-slate-700">SHOPPLUS</div>
                <div class="h-8 md:h-10 flex items-center font-black text-2xl text-slate-700">DIGI-ADV</div>
                <div class="h-8 md:h-10 flex items-center font-black text-2xl text-slate-700">AUTOMAX</div>
            </div>
        </div>
    </div>
</section>
