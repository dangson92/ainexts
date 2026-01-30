<?php
/**
 * Template Part: Consultation Form Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="section-padding bg-soft-grey" id="consultation">
    <div class="content-container">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Left Content -->
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 bg-white text-accent px-4 py-2 rounded-full w-fit shadow-sm border border-slate-100">
                    <span class="material-symbols-outlined text-sm">support_agent</span>
                    <span class="text-xs font-bold uppercase tracking-wider"><?php esc_html_e('Hỗ trợ độc quyền', 'sd-automation'); ?></span>
                </div>
                <h2 class="text-4xl font-extrabold text-slate-900"><?php esc_html_e('Hỗ trợ tư vấn 1:1', 'sd-automation'); ?></h2>
                <p class="text-slate-500 text-lg"><?php esc_html_e('Bạn chưa biết công cụ nào phù hợp với mô hình kinh doanh của mình? Đội ngũ chuyên gia của chúng tôi sẵn sàng hỗ trợ bạn thiết lập lộ trình tự động hóa tối ưu nhất.', 'sd-automation'); ?></p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 font-semibold text-slate-700">
                        <span class="material-symbols-outlined text-green-500">check_circle</span> <?php esc_html_e('Phân tích mô hình kinh doanh hiện tại', 'sd-automation'); ?>
                    </li>
                    <li class="flex items-center gap-3 font-semibold text-slate-700">
                        <span class="material-symbols-outlined text-green-500">check_circle</span> <?php esc_html_e('Đề xuất bộ công cụ tối ưu chi phí', 'sd-automation'); ?>
                    </li>
                    <li class="flex items-center gap-3 font-semibold text-slate-700">
                        <span class="material-symbols-outlined text-green-500">check_circle</span> <?php esc_html_e('Hướng dẫn vận hành chi tiết', 'sd-automation'); ?>
                    </li>
                </ul>
            </div>
            
            <!-- Right Form -->
            <div class="modern-card p-10 bg-white shadow-2xl">
                <h3 class="text-2xl font-bold text-slate-900 mb-6"><?php esc_html_e('Đăng ký tư vấn miễn phí', 'sd-automation'); ?></h3>
                <form class="space-y-4" action="#" method="POST">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2"><?php esc_html_e('Họ và tên', 'sd-automation'); ?></label>
                        <input class="w-full rounded-modern border-slate-200 focus:border-primary focus:ring-primary py-3 px-4" placeholder="<?php esc_attr_e('Ví dụ: Nguyễn Văn A', 'sd-automation'); ?>" type="text" name="fullname"/>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2"><?php esc_html_e('Số điện thoại', 'sd-automation'); ?></label>
                        <input class="w-full rounded-modern border-slate-200 focus:border-primary focus:ring-primary py-3 px-4" placeholder="09xx xxx xxx" type="tel" name="phone"/>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2"><?php esc_html_e('Sản phẩm quan tâm', 'sd-automation'); ?></label>
                        <select class="w-full rounded-modern border-slate-200 focus:border-primary focus:ring-primary py-3 px-4" name="product">
                            <option>Simple Facebook</option>
                            <option>Simple Zalo</option>
                            <option>Simple TikTok</option>
                            <option>Combo All-in-One</option>
                        </select>
                    </div>
                    <button class="modern-button w-full bg-primary text-white mt-4 text-lg py-4 shadow-lg shadow-primary/20" type="submit">
                        <?php esc_html_e('Nhận tư vấn ngay', 'sd-automation'); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
