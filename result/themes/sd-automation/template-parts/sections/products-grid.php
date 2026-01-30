<?php
/**
 * Template Part: Products Grid Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<section class="section-padding bg-soft-grey" id="products">
    <div class="content-container">
        <div class="text-center mb-16 space-y-4">
            <h2 class="text-4xl font-extrabold text-slate-900"><?php esc_html_e('Sản phẩm nổi bật', 'sd-automation'); ?></h2>
            <p class="text-slate-500 max-w-2xl mx-auto"><?php esc_html_e('Hệ sinh thái công cụ hỗ trợ kinh doanh online chuyên nghiệp, dễ dàng sử dụng và hiệu quả ngay lập tức.', 'sd-automation'); ?></p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Product 1: Simple Facebook -->
            <div class="modern-card p-6 flex flex-col items-center">
                <div class="relative w-full aspect-[3/4] mb-6 overflow-hidden rounded-xl bg-slate-50">
                    <img alt="Simple Facebook" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCBSyCmVjQUZ6CfsH8v02FwaHLE-yP5JtPAm6scnBIeitWZctO1L-NwpJpqnLLiEsRB43HyVFGpeM4QHLO03WOIkAD_oXpLxrp3IJBXhic899ZvtHtArgWonRfFmhBjF7qQxs1B4TXGeqF6EGHmJCAC7HC-SNfqF-l047nqzW79CT0qWTOEWAxBVBTxNw8iFjXZJ1zCGSQVf_2VU4j7mGFeVxi5jWYQoXPLiJ75IVuYJZGuuN21HlB3STo-teqK7t7BsvLzxsvqaCU"/>
                    <span class="absolute top-4 left-4 bg-red-500 text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider"><?php esc_html_e('Bán chạy', 'sd-automation'); ?></span>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Simple Facebook</h3>
                <p class="text-primary font-extrabold text-base mb-6">2.500.000đ / Năm</p>
                <div class="flex flex-col w-full gap-2">
                    <button class="modern-button bg-primary text-white text-xs py-2.5"><?php esc_html_e('Xem chi tiết', 'sd-automation'); ?></button>
                    <button class="modern-button bg-soft-blue text-primary border border-primary/10 text-xs py-2.5"><?php esc_html_e('Tải dùng thử', 'sd-automation'); ?></button>
                </div>
            </div>

            <!-- Product 2: Simple Tikdown -->
            <div class="modern-card p-6 flex flex-col items-center">
                <div class="relative w-full aspect-[3/4] mb-6 overflow-hidden rounded-xl bg-slate-50">
                    <img alt="Simple Tikdown" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDiMqp4pra7oirmqZdsp9LiPgeG8zszFW6Ft-ateTvMT1W6jVdPxefh9BtdQ17QjmFzROo0aZZ2mGXv1IU6YIHtjopjjkqfHxvxu0ZwUCsE7t0Sm6ujxtOZ4JkcGrZ_-s-duStN65u0QtALWSpotW_Q6UXNbRCQ_Db5xpBkvFblyVAerk4OWaEMv_EJL_I8Kq3Gc7-Dmwmy1k_Ux46mOSa6HIExXdXrr6G4r6f1GyuYTIF-idUGsawb1Y5YdepOn1Zk_2ZYVker5eo"/>
                    <span class="absolute top-4 left-4 bg-blue-500 text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider"><?php esc_html_e('Hỗ trợ tốt', 'sd-automation'); ?></span>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Simple Tikdown</h3>
                <p class="text-primary font-extrabold text-base mb-6">3.500.000đ / Năm</p>
                <div class="flex flex-col w-full gap-2">
                    <button class="modern-button bg-primary text-white text-xs py-2.5"><?php esc_html_e('Xem chi tiết', 'sd-automation'); ?></button>
                    <button class="modern-button bg-soft-blue text-primary border border-primary/10 text-xs py-2.5"><?php esc_html_e('Tải dùng thử', 'sd-automation'); ?></button>
                </div>
            </div>

            <!-- Product 3: Simple Zalo -->
            <div class="modern-card p-6 flex flex-col items-center">
                <div class="relative w-full aspect-[3/4] mb-6 overflow-hidden rounded-xl bg-slate-50">
                    <img alt="Simple Zalo" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDc61SI8QNQV10tXcpUgwh2kFV9lctZULYp2qn-HZfZyQjPMOrRLrB5jRHa_PjJZJNpigcq1H-3eDwxWWnqHuOvsUF5_Ynqx4WmJyPv0GARtrWc54DsqgkPPaXHc6LVsAIGIm1EcnKUn5NJQB3KrO7sg45KFChPWi3J0Yqsw2Qk3EyIWGVOe2oFQCLvwqdub0R0wE_KH0pl02zKfQx9fUECR2lo-ZU4NV67aEzZAVMuHtlfhtBxkvSMLwaNEke9o5wB55NRueRDx84"/>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Simple Zalo</h3>
                <p class="text-primary font-extrabold text-base mb-6">2.500.000đ / Năm</p>
                <div class="flex flex-col w-full gap-2">
                    <button class="modern-button bg-primary text-white text-xs py-2.5"><?php esc_html_e('Xem chi tiết', 'sd-automation'); ?></button>
                    <button class="modern-button bg-soft-blue text-primary border border-primary/10 text-xs py-2.5"><?php esc_html_e('Tải dùng thử', 'sd-automation'); ?></button>
                </div>
            </div>

            <!-- Product 4: Combo All-in-One -->
            <div class="modern-card p-6 flex flex-col items-center ring-2 ring-accent/20">
                <div class="relative w-full aspect-[3/4] mb-6 overflow-hidden rounded-xl bg-slate-50">
                    <img alt="Combo Ai Nexts" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCZi77EwwyG4ttjgfyrJ6YtMym0whSlCvIaTe9r6q87IZDz-YRdGbqHlaol8s2xFiNziWwix7_r5xpzgx0jRyWjcQVvtosETc5yHijBgTTUujCuRLkt13dhyIAAcQ80CSVzSu2O4cF4MEVV2l_dWSIXpCjR3xdXL5hNs-S4TXPVqaC6n6fi19AHefyNlqfnDZAvVmIpkx6gGyyMs-8WOVPHynx4JOwv9au5Z_wfeNViYm7xQwzkaaUDzlAIGbnPhav_O3GLaMSqtg"/>
                    <span class="absolute top-4 left-4 bg-accent text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg uppercase tracking-wider"><?php esc_html_e('Tiết kiệm 40%', 'sd-automation'); ?></span>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2 text-center leading-tight">Combo All-in-One</h3>
                <p class="text-accent font-extrabold text-base mb-6">12.000.000đ / Năm</p>
                <div class="flex flex-col w-full gap-2">
                    <button class="modern-button bg-accent text-white text-xs py-2.5"><?php esc_html_e('Sở hữu ngay', 'sd-automation'); ?></button>
                    <button class="modern-button bg-orange-50 text-accent border border-accent/10 text-xs py-2.5"><?php esc_html_e('Tư vấn lộ trình', 'sd-automation'); ?></button>
                </div>
            </div>
        </div>
    </div>
</section>
