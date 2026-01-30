<?php
/**
 * Template Part: FAQ Section
 *
 * @package SD_Automation
 * @since 1.0.0
 */

$faqs = array(
    array(
        'question' => 'Phần mềm có dễ sử dụng không?',
        'answer'   => 'Có, tất cả phần mềm của SD Automation đều được thiết kế với giao diện thân thiện, dễ sử dụng. Bất kỳ ai cũng có thể sử dụng ngay sau vài phút làm quen.',
    ),
    array(
        'question' => 'Tôi có được hỗ trợ sau khi mua không?',
        'answer'   => 'Có, chúng tôi cung cấp hỗ trợ kỹ thuật 24/7 qua chat, email, và điện thoại. Đội ngũ kỹ thuật sẵn sàng giải đáp mọi thắc mắc của bạn.',
    ),
    array(
        'question' => 'Phần mềm có được cập nhật thường xuyên không?',
        'answer'   => 'Có, chúng tôi liên tục cập nhật phần mềm để đáp ứng các thay đổi từ các nền tảng và bổ sung tính năng mới. Tất cả cập nhật đều miễn phí.',
    ),
    array(
        'question' => 'Có chính sách hoàn tiền không?',
        'answer'   => 'Có, chúng tôi cam kết hoàn tiền 100% trong vòng 7 ngày đầu tiên nếu bạn không hài lòng với sản phẩm.',
    ),
    array(
        'question' => 'Tôi có thể dùng thử trước khi mua không?',
        'answer'   => 'Có, chúng tôi cung cấp phiên bản dùng thử cho một số sản phẩm. Liên hệ với chúng tôi để được tư vấn và nhận tài khoản dùng thử.',
    ),
);
?>

<section class="faq-section section-padding">
    <div class="content-container">
        <div class="faq-grid grid grid-cols-2 gap-16 items-start">
            
            <!-- Header -->
            <div class="faq-header">
                <span class="section-badge badge badge-primary mb-4"><?php esc_html_e('FAQ', 'sd-automation'); ?></span>
                <h2 class="section-title text-4xl font-extrabold mb-6">
                    <?php esc_html_e('Câu hỏi thường gặp', 'sd-automation'); ?>
                </h2>
                <p class="section-description text-lg text-muted mb-8">
                    <?php esc_html_e('Tìm câu trả lời cho các thắc mắc phổ biến về sản phẩm và dịch vụ của chúng tôi.', 'sd-automation'); ?>
                </p>
                
                <div class="faq-cta">
                    <p class="text-muted mb-4"><?php esc_html_e('Không tìm thấy câu trả lời?', 'sd-automation'); ?></p>
                    <a href="#contact" class="modern-button btn-primary">
                        <span class="material-symbols-outlined">support_agent</span>
                        <?php esc_html_e('Liên hệ hỗ trợ', 'sd-automation'); ?>
                    </a>
                </div>
            </div>

            <!-- FAQ Accordion -->
            <div class="faq-list">
                <?php foreach ($faqs as $index => $faq) : ?>
                <div class="faq-item modern-card mb-4 overflow-hidden">
                    <button class="faq-question w-full text-left p-6 flex items-center justify-between font-bold text-lg" 
                            data-faq="faq-<?php echo $index; ?>">
                        <span><?php echo esc_html($faq['question']); ?></span>
                        <span class="material-symbols-outlined faq-icon transition">expand_more</span>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-muted"><?php echo esc_html($faq['answer']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqButtons = document.querySelectorAll('.faq-question');
    
    faqButtons.forEach(button => {
        button.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const icon = this.querySelector('.faq-icon');
            
            // Toggle current
            answer.classList.toggle('hidden');
            icon.style.transform = answer.classList.contains('hidden') ? '' : 'rotate(180deg)';
            
            // Close others
            faqButtons.forEach(otherButton => {
                if (otherButton !== button) {
                    otherButton.nextElementSibling.classList.add('hidden');
                    otherButton.querySelector('.faq-icon').style.transform = '';
                }
            });
        });
    });
});
</script>
