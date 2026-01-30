    </main><!-- #primary -->

<footer id="colophon" class="bg-navy-dark text-white pt-24 pb-12">
    <div class="content-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 mb-20">
        <!-- Column 1: Company Info -->
        <div>
            <div class="flex items-center gap-3 mb-8">
                <div class="size-10 bg-accent rounded-modern flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-xl">smart_toy</span>
                </div>
                <h2 class="text-xl font-extrabold tracking-tight">Ai <span class="text-accent">Nexts</span></h2>
            </div>
            <p class="text-slate-400 text-sm leading-relaxed mb-8">
                <?php esc_html_e('Cung cấp các giải pháp phần mềm marketing automation chuyên sâu, giúp tối ưu hóa hiệu suất kinh doanh cho cá nhân và doanh nghiệp.', 'sd-automation'); ?>
            </p>
            <div class="flex gap-4">
                <a class="w-10 h-10 rounded-modern bg-white/5 flex items-center justify-center" href="#">
                    <span class="material-symbols-outlined text-xl">social_leaderboard</span>
                </a>
                <a class="w-10 h-10 rounded-modern bg-white/5 flex items-center justify-center" href="#">
                    <span class="material-symbols-outlined text-xl">smart_display</span>
                </a>
                <a class="w-10 h-10 rounded-modern bg-white/5 flex items-center justify-center" href="#">
                    <span class="material-symbols-outlined text-xl">language</span>
                </a>
            </div>
        </div>
        
        <!-- Column 2: Products -->
        <div>
            <h4 class="text-white font-bold uppercase mb-8 text-sm tracking-widest"><?php esc_html_e('Sản Phẩm', 'sd-automation'); ?></h4>
            <ul class="space-y-4 text-sm text-slate-400">
                <li><a class="hover:text-accent transition-colors" href="#">Simple Facebook Pro</a></li>
                <li><a class="hover:text-accent transition-colors" href="#">Simple Zalo Pro</a></li>
                <li><a class="hover:text-accent transition-colors" href="#">Simple TikTok</a></li>
                <li><a class="hover:text-accent transition-colors" href="#">Simple Ads</a></li>
                <li><a class="hover:text-accent transition-colors" href="#"><?php esc_html_e('Hệ sinh thái Combo', 'sd-automation'); ?></a></li>
            </ul>
        </div>
        
        <!-- Column 3: Support -->
        <div>
            <h4 class="text-white font-bold uppercase mb-8 text-sm tracking-widest"><?php esc_html_e('Hỗ Trợ', 'sd-automation'); ?></h4>
            <ul class="space-y-4 text-sm text-slate-400">
                <li><a class="hover:text-accent transition-colors" href="#"><?php esc_html_e('Cài đặt phần mềm', 'sd-automation'); ?></a></li>
                <li><a class="hover:text-accent transition-colors" href="#"><?php esc_html_e('Chính sách bảo hành', 'sd-automation'); ?></a></li>
                <li><a class="hover:text-accent transition-colors" href="#"><?php esc_html_e('Điều khoản sử dụng', 'sd-automation'); ?></a></li>
                <li><a class="hover:text-accent transition-colors" href="#"><?php esc_html_e('Câu hỏi thường gặp', 'sd-automation'); ?></a></li>
                <li><a class="hover:text-accent transition-colors" href="#"><?php esc_html_e('Liên hệ hỗ trợ', 'sd-automation'); ?></a></li>
            </ul>
        </div>
        
        <!-- Column 4: Contact -->
        <div>
            <h4 class="text-white font-bold uppercase mb-8 text-sm tracking-widest"><?php esc_html_e('Văn Phòng', 'sd-automation'); ?></h4>
            <ul class="space-y-5 text-sm text-slate-400">
                <li class="flex gap-4">
                    <span class="material-symbols-outlined text-accent text-xl">location_on</span>
                    <span><?php esc_html_e('18 Đường 12, Khu Dân Cư Jamona, Thủ Đức, TP. Hồ Chí Minh', 'sd-automation'); ?></span>
                </li>
                <li class="flex gap-4">
                    <span class="material-symbols-outlined text-accent text-xl">call</span>
                    <span>Hotline: 0967.9999.11</span>
                </li>
                <li class="flex gap-4">
                    <span class="material-symbols-outlined text-accent text-xl">mail</span>
                    <span>support@sdautomation.vn</span>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="content-container pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-xs text-slate-500 font-medium">
        <p>&copy; <?php echo date('Y'); ?> Ai Nexts. <?php esc_html_e('Phát triển bởi đội ngũ kỹ thuật Ai Nexts.', 'sd-automation'); ?></p>
        <div class="flex gap-4 items-center">
            <span class="px-3 py-1 bg-white/5 rounded-full border border-white/10 uppercase"><?php esc_html_e('Bộ Công Thương', 'sd-automation'); ?></span>
            <span class="px-3 py-1 bg-white/5 rounded-full border border-white/10 uppercase">DMCA Protected</span>
        </div>
    </div>
</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
