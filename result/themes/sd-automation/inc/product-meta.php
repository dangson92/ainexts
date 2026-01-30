<?php
/**
 * Product Meta Boxes
 * 
 * Add custom meta boxes for product post type
 *
 * @package SD_Automation
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Meta Boxes for Product
 */
function sd_product_add_meta_boxes() {
    // Main product details (includes gallery)
    add_meta_box(
        'sd_product_details',
        esc_html__('Thông tin sản phẩm', 'sd-automation'),
        'sd_product_details_callback',
        'product',
        'normal',
        'high'
    );
    
    // Product content tabs (Features, Guide, FAQ)
    add_meta_box(
        'sd_product_content',
        esc_html__('Nội dung chi tiết', 'sd-automation'),
        'sd_product_content_callback',
        'product',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'sd_product_add_meta_boxes');

/**
 * Product Details Meta Box Callback
 */
function sd_product_details_callback($post) {
    // Add nonce for security
    wp_nonce_field('sd_product_meta_nonce', 'sd_product_nonce');

    // Get existing values
    $price = get_post_meta($post->ID, 'product_price', true);
    $sale_price = get_post_meta($post->ID, 'product_sale_price', true);
    $badge = get_post_meta($post->ID, 'product_badge', true);
    $badge_color = get_post_meta($post->ID, 'product_badge_color', true);
    $trial_url = get_post_meta($post->ID, 'product_trial_url', true);
    $buy_url = get_post_meta($post->ID, 'product_buy_url', true);
    $featured = get_post_meta($post->ID, 'product_featured', true);

    // Badge color options
    $badge_colors = array(
        'bg-red-500' => 'Đỏ (Bán chạy)',
        'bg-blue-500' => 'Xanh dương',
        'bg-accent' => 'Cam (Giảm giá)',
        'bg-green-500' => 'Xanh lá (Mới)',
        'bg-purple-500' => 'Tím (Hot)',
    );
    ?>
    <style>
        .sd-meta-table { width: 100%; border-collapse: collapse; }
        .sd-meta-table th { text-align: left; padding: 12px 10px 12px 0; width: 160px; font-weight: 600; vertical-align: top; }
        .sd-meta-table td { padding: 10px 0; }
        .sd-meta-table input[type="text"],
        .sd-meta-table input[type="url"],
        .sd-meta-table input[type="number"],
        .sd-meta-table select { width: 100%; max-width: 400px; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; }
        .sd-meta-table input[type="checkbox"] { width: 20px; height: 20px; }
        .sd-meta-description { color: #666; font-size: 12px; margin-top: 4px; }
        .sd-price-group { display: flex; gap: 20px; align-items: flex-start; }
        .sd-price-group > div { flex: 1; }
        .sd-price-group label { display: block; font-weight: 500; margin-bottom: 4px; }
    </style>
    
    <table class="sd-meta-table">
        <tr>
            <th><?php esc_html_e('Giá sản phẩm', 'sd-automation'); ?></th>
            <td>
                <div class="sd-price-group">
                    <div>
                        <label for="sd_product_price"><?php esc_html_e('Giá gốc (VNĐ)', 'sd-automation'); ?></label>
                        <input type="number" id="sd_product_price" name="sd_product_price" value="<?php echo esc_attr($price); ?>" placeholder="3500000" min="0" step="1000">
                    </div>
                    <div>
                        <label for="sd_product_sale_price"><?php esc_html_e('Giá khuyến mãi (VNĐ)', 'sd-automation'); ?></label>
                        <input type="number" id="sd_product_sale_price" name="sd_product_sale_price" value="<?php echo esc_attr($sale_price); ?>" placeholder="2500000" min="0" step="1000">
                    </div>
                </div>
                <p class="sd-meta-description"><?php esc_html_e('Nhập số tiền (không có dấu chấm, dấu phẩy). VD: 3500000', 'sd-automation'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="sd_product_badge"><?php esc_html_e('Nhãn (Badge)', 'sd-automation'); ?></label></th>
            <td>
                <input type="text" id="sd_product_badge" name="sd_product_badge" value="<?php echo esc_attr($badge); ?>" placeholder="VD: Bán chạy, Giảm giá, Hot">
                <p class="sd-meta-description"><?php esc_html_e('Nhãn hiển thị góc trái ảnh sản phẩm', 'sd-automation'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="sd_product_badge_color"><?php esc_html_e('Màu nhãn', 'sd-automation'); ?></label></th>
            <td>
                <select id="sd_product_badge_color" name="sd_product_badge_color">
                    <option value=""><?php esc_html_e('-- Chọn màu --', 'sd-automation'); ?></option>
                    <?php foreach ($badge_colors as $value => $label) : ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($badge_color, $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="sd_product_trial_url"><?php esc_html_e('Link tải thử', 'sd-automation'); ?></label></th>
            <td>
                <input type="url" id="sd_product_trial_url" name="sd_product_trial_url" value="<?php echo esc_url($trial_url); ?>" placeholder="https://...">
                <p class="sd-meta-description"><?php esc_html_e('Link download bản dùng thử', 'sd-automation'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="sd_product_buy_url"><?php esc_html_e('Link mua hàng', 'sd-automation'); ?></label></th>
            <td>
                <input type="url" id="sd_product_buy_url" name="sd_product_buy_url" value="<?php echo esc_url($buy_url); ?>" placeholder="https://...">
                <p class="sd-meta-description"><?php esc_html_e('Link thanh toán hoặc trang liên hệ mua hàng', 'sd-automation'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="sd_product_featured"><?php esc_html_e('Sản phẩm nổi bật', 'sd-automation'); ?></label></th>
            <td>
                <input type="checkbox" id="sd_product_featured" name="sd_product_featured" value="1" <?php checked($featured, '1'); ?>>
                <span><?php esc_html_e('Hiển thị ở trang chủ', 'sd-automation'); ?></span>
            </td>
        </tr>
    </table>
    
    <!-- Gallery Section -->
    <h3 style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #ddd;"><?php esc_html_e('Thư viện ảnh sản phẩm', 'sd-automation'); ?></h3>
    <?php
    $gallery = get_post_meta($post->ID, 'product_gallery', true);
    $gallery_array = $gallery ? explode(',', $gallery) : array();
    ?>
    <style>
        .sd-gallery-container { padding: 10px 0; }
        .sd-gallery-preview { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; }
        .sd-gallery-item { 
            width: 100px; 
            height: 100px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            overflow: hidden; 
            position: relative;
            background: #f9f9f9;
        }
        .sd-gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        .sd-gallery-item .remove-image {
            position: absolute;
            top: 4px;
            right: 4px;
            background: #dc3545;
            color: white;
            border: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 12px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sd-gallery-item .remove-image:hover { background: #c82333; }
    </style>
    
    <div class="sd-gallery-container">
        <div class="sd-gallery-preview" id="sd-gallery-preview">
            <?php foreach ($gallery_array as $image_id) : 
                $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                if ($image_url) :
            ?>
            <div class="sd-gallery-item" data-id="<?php echo esc_attr($image_id); ?>">
                <img src="<?php echo esc_url($image_url); ?>" alt="">
                <button type="button" class="remove-image" title="Xóa ảnh">&times;</button>
            </div>
            <?php 
                endif;
            endforeach; 
            ?>
        </div>
        
        <input type="hidden" id="sd_product_gallery" name="sd_product_gallery" value="<?php echo esc_attr($gallery); ?>">
        
        <div style="display: flex; gap: 10px;">
            <button type="button" class="button button-primary" id="sd-add-gallery-images">
                <?php esc_html_e('Thêm ảnh', 'sd-automation'); ?>
            </button>
            <button type="button" class="button" id="sd-clear-gallery">
                <?php esc_html_e('Xóa tất cả', 'sd-automation'); ?>
            </button>
        </div>
        <p class="description" style="margin-top: 8px;">
            <?php esc_html_e('Chọn nhiều ảnh cho gallery. Kéo thả để sắp xếp.', 'sd-automation'); ?>
        </p>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;
        
        $('#sd-add-gallery-images').on('click', function(e) {
            e.preventDefault();
            if (mediaUploader) { mediaUploader.open(); return; }
            
            mediaUploader = wp.media({
                title: '<?php esc_html_e('Chọn ảnh cho gallery', 'sd-automation'); ?>',
                button: { text: '<?php esc_html_e('Thêm vào gallery', 'sd-automation'); ?>' },
                multiple: true,
                library: { type: 'image' }
            });
            
            mediaUploader.on('select', function() {
                var selection = mediaUploader.state().get('selection');
                var currentIds = $('#sd_product_gallery').val();
                var idsArray = currentIds ? currentIds.split(',') : [];
                
                selection.each(function(attachment) {
                    attachment = attachment.toJSON();
                    if (idsArray.indexOf(attachment.id.toString()) === -1) {
                        idsArray.push(attachment.id);
                        var thumb = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                        $('#sd-gallery-preview').append(
                            '<div class="sd-gallery-item" data-id="' + attachment.id + '">' +
                            '<img src="' + thumb + '" alt="">' +
                            '<button type="button" class="remove-image" title="Xóa ảnh">&times;</button>' +
                            '</div>'
                        );
                    }
                });
                $('#sd_product_gallery').val(idsArray.join(','));
            });
            mediaUploader.open();
        });
        
        $(document).on('click', '.sd-gallery-item .remove-image', function() {
            var item = $(this).closest('.sd-gallery-item');
            var removeId = item.data('id').toString();
            var currentIds = $('#sd_product_gallery').val().split(',');
            var newIds = currentIds.filter(function(id) { return id !== removeId; });
            $('#sd_product_gallery').val(newIds.join(','));
            item.remove();
        });
        
        $('#sd-clear-gallery').on('click', function() {
            if (confirm('<?php esc_html_e('Xóa tất cả ảnh?', 'sd-automation'); ?>')) {
                $('#sd-gallery-preview').empty();
                $('#sd_product_gallery').val('');
            }
        });
        
        if (typeof $.fn.sortable !== 'undefined') {
            $('#sd-gallery-preview').sortable({
                update: function() {
                    var ids = [];
                    $('#sd-gallery-preview .sd-gallery-item').each(function() { ids.push($(this).data('id')); });
                    $('#sd_product_gallery').val(ids.join(','));
                }
            });
        }
    });
    </script>
    <?php
}

/**
 * Product Content Meta Box Callback (Features, Guide, FAQ with Tabs)
 */
function sd_product_content_callback($post) {
    $features = get_post_meta($post->ID, 'product_features', true);
    $features = $features ? $features : array();
    $guide = get_post_meta($post->ID, 'product_guide', true);
    $faqs = get_post_meta($post->ID, 'product_faqs', true);
    $faqs = $faqs ? $faqs : array();
    
    $suggested_icons = array(
        'check_circle', 'verified', 'speed', 'security', 'support_agent',
        'sync', 'cloud_done', 'rocket_launch', 'auto_awesome', 'star',
        'thumb_up', 'dashboard', 'analytics', 'settings', 'devices',
    );
    ?>
    <style>
        .sd-content-tabs { display: flex; gap: 0; border-bottom: 2px solid #ddd; margin-bottom: 20px; }
        .sd-content-tabs button {
            padding: 12px 20px;
            border: none;
            background: #f9f9f9;
            cursor: pointer;
            font-weight: 600;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }
        .sd-content-tabs button.active { background: #fff; border-bottom-color: #2271b1; color: #2271b1; }
        .sd-content-tabs button:hover { background: #fff; }
        .sd-tab-content { display: none; }
        .sd-tab-content.active { display: block; }
        
        /* Features Card Styles */
        .sd-feature-card { margin-bottom: 12px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; }
        .sd-feature-card-header { display: flex; gap: 10px; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .sd-feature-card-header strong { flex: 1; }
        .sd-feature-row { display: grid; grid-template-columns: 100px 1fr; gap: 10px; margin-bottom: 8px; align-items: start; }
        .sd-feature-row label { font-weight: 600; font-size: 12px; color: #666; padding-top: 8px; }
        .sd-feature-row input, .sd-feature-row textarea, .sd-feature-row select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .sd-feature-row textarea { min-height: 50px; resize: vertical; }
        .sd-remove-btn { background: #dc3545; color: #fff; border: none; width: 24px; height: 24px; border-radius: 4px; cursor: pointer; }
        .sd-remove-btn:hover { background: #c82333; }
        .sd-icon-preview { display: inline-flex; align-items: center; gap: 8px; }
        .sd-icon-preview .material-symbols-outlined { font-size: 20px; color: #2271b1; }
        
        /* FAQ Styles */
        .sd-faq-item { margin-bottom: 12px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 6px; }
        .sd-faq-header { display: flex; gap: 10px; align-items: center; margin-bottom: 10px; }
        .sd-faq-header strong { flex: 1; }
    </style>
    
    <div class="sd-content-tabs">
        <button type="button" class="sd-tab-btn active" data-tab="features"><?php esc_html_e('Tính năng nổi bật', 'sd-automation'); ?></button>
        <button type="button" class="sd-tab-btn" data-tab="guide"><?php esc_html_e('Hướng dẫn', 'sd-automation'); ?></button>
        <button type="button" class="sd-tab-btn" data-tab="faq"><?php esc_html_e('FAQ', 'sd-automation'); ?></button>
    </div>
    
    <!-- Features Tab -->
    <div class="sd-tab-content active" id="sd-tab-features">
        <div id="sd-features-list">
            <?php foreach ($features as $index => $feature) :
                $icon = is_array($feature) ? ($feature['icon'] ?? 'check_circle') : 'check_circle';
                $title = is_array($feature) ? ($feature['title'] ?? $feature) : $feature;
                $desc = is_array($feature) ? ($feature['description'] ?? '') : '';
            ?>
            <div class="sd-feature-card">
                <div class="sd-feature-card-header">
                    <strong><?php printf(esc_html__('Tính năng #%d', 'sd-automation'), $index + 1); ?></strong>
                    <button type="button" class="sd-remove-btn remove-feature">&times;</button>
                </div>
                <div class="sd-feature-row">
                    <label><?php esc_html_e('Icon', 'sd-automation'); ?></label>
                    <div class="sd-icon-preview">
                        <span class="material-symbols-outlined"><?php echo esc_html($icon); ?></span>
                        <select name="sd_product_features[<?php echo $index; ?>][icon]" class="sd-icon-select">
                            <?php foreach ($suggested_icons as $ico) : ?>
                            <option value="<?php echo esc_attr($ico); ?>" <?php selected($icon, $ico); ?>><?php echo esc_html($ico); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="sd-feature-row">
                    <label><?php esc_html_e('Tiêu đề', 'sd-automation'); ?></label>
                    <input type="text" name="sd_product_features[<?php echo $index; ?>][title]" value="<?php echo esc_attr($title); ?>">
                </div>
                <div class="sd-feature-row">
                    <label><?php esc_html_e('Mô tả', 'sd-automation'); ?></label>
                    <textarea name="sd_product_features[<?php echo $index; ?>][description]"><?php echo esc_textarea($desc); ?></textarea>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-primary" id="sd-add-feature"><?php esc_html_e('+ Thêm tính năng', 'sd-automation'); ?></button>
    </div>
    
    <!-- Guide Tab -->
    <div class="sd-tab-content" id="sd-tab-guide">
        <?php
        wp_editor($guide, 'sd_product_guide', array(
            'textarea_name' => 'sd_product_guide',
            'textarea_rows' => 12,
            'media_buttons' => true,
            'teeny' => false,
            'quicktags' => true,
        ));
        ?>
        <p class="description"><?php esc_html_e('Nội dung hướng dẫn cài đặt và sử dụng sản phẩm.', 'sd-automation'); ?></p>
    </div>
    
    <!-- FAQ Tab -->
    <div class="sd-tab-content" id="sd-tab-faq">
        <div id="sd-faq-list">
            <?php foreach ($faqs as $index => $faq) : ?>
            <div class="sd-faq-item">
                <div class="sd-faq-header">
                    <strong><?php printf(esc_html__('Câu hỏi #%d', 'sd-automation'), $index + 1); ?></strong>
                    <button type="button" class="sd-remove-btn remove-faq">&times;</button>
                </div>
                <div style="margin-bottom: 10px;">
                    <label style="display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px;"><?php esc_html_e('Câu hỏi', 'sd-automation'); ?></label>
                    <input type="text" name="sd_product_faqs[<?php echo $index; ?>][question]" value="<?php echo esc_attr($faq['question'] ?? ''); ?>" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px;"><?php esc_html_e('Trả lời', 'sd-automation'); ?></label>
                    <textarea name="sd_product_faqs[<?php echo $index; ?>][answer]" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 60px;"><?php echo esc_textarea($faq['answer'] ?? ''); ?></textarea>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-primary" id="sd-add-faq"><?php esc_html_e('+ Thêm câu hỏi', 'sd-automation'); ?></button>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        // Tab switching
        $('.sd-tab-btn').on('click', function() {
            $('.sd-tab-btn').removeClass('active');
            $(this).addClass('active');
            $('.sd-tab-content').removeClass('active');
            $('#sd-tab-' + $(this).data('tab')).addClass('active');
        });
        
        // Icon preview update
        $(document).on('change', '.sd-icon-select', function() {
            $(this).siblings('.material-symbols-outlined').text($(this).val());
        });
        
        // Features
        var featureIndex = <?php echo count($features); ?>;
        var iconOptions = '<?php foreach ($suggested_icons as $ico) { echo "<option value=\"" . esc_attr($ico) . "\">" . esc_html($ico) . "</option>"; } ?>';
        
        $('#sd-add-feature').on('click', function() {
            featureIndex++;
            $('#sd-features-list').append(
                '<div class="sd-feature-card">' +
                '<div class="sd-feature-card-header"><strong>Tính năng #' + featureIndex + '</strong><button type="button" class="sd-remove-btn remove-feature">&times;</button></div>' +
                '<div class="sd-feature-row"><label>Icon</label><div class="sd-icon-preview"><span class="material-symbols-outlined">check_circle</span><select name="sd_product_features[' + (featureIndex-1) + '][icon]" class="sd-icon-select">' + iconOptions + '</select></div></div>' +
                '<div class="sd-feature-row"><label>Tiêu đề</label><input type="text" name="sd_product_features[' + (featureIndex-1) + '][title]" value=""></div>' +
                '<div class="sd-feature-row"><label>Mô tả</label><textarea name="sd_product_features[' + (featureIndex-1) + '][description]"></textarea></div>' +
                '</div>'
            );
        });
        
        $(document).on('click', '.remove-feature', function() { $(this).closest('.sd-feature-card').remove(); });
        
        // FAQ
        var faqIndex = <?php echo count($faqs); ?>;
        
        $('#sd-add-faq').on('click', function() {
            faqIndex++;
            $('#sd-faq-list').append(
                '<div class="sd-faq-item">' +
                '<div class="sd-faq-header"><strong>Câu hỏi #' + faqIndex + '</strong><button type="button" class="sd-remove-btn remove-faq">&times;</button></div>' +
                '<div style="margin-bottom: 10px;"><label style="display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px;">Câu hỏi</label><input type="text" name="sd_product_faqs[' + (faqIndex-1) + '][question]" value="" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"></div>' +
                '<div><label style="display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px;">Trả lời</label><textarea name="sd_product_faqs[' + (faqIndex-1) + '][answer]" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 60px;"></textarea></div>' +
                '</div>'
            );
        });
        
        $(document).on('click', '.remove-faq', function() { $(this).closest('.sd-faq-item').remove(); });
    });
    </script>
    <?php
}


/**
 * Save Product Meta
 */
function sd_product_save_meta($post_id) {
    // Check nonce
    if (!isset($_POST['sd_product_nonce']) || !wp_verify_nonce($_POST['sd_product_nonce'], 'sd_product_meta_nonce')) {
        return;
    }

    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save text/number fields
    $text_fields = array(
        'sd_product_price' => 'product_price',
        'sd_product_sale_price' => 'product_sale_price',
        'sd_product_badge' => 'product_badge',
        'sd_product_badge_color' => 'product_badge_color',
        'sd_product_gallery' => 'product_gallery',
    );

    foreach ($text_fields as $form_field => $meta_key) {
        if (isset($_POST[$form_field])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$form_field]));
        }
    }

    // Save URL fields
    $url_fields = array(
        'sd_product_trial_url' => 'product_trial_url',
        'sd_product_buy_url' => 'product_buy_url',
    );

    foreach ($url_fields as $form_field => $meta_key) {
        if (isset($_POST[$form_field])) {
            update_post_meta($post_id, $meta_key, esc_url_raw($_POST[$form_field]));
        }
    }

    // Save featured checkbox
    $featured = isset($_POST['sd_product_featured']) ? '1' : '';
    update_post_meta($post_id, 'product_featured', $featured);
    
    // Save features array (card format: icon, title, description)
    if (isset($_POST['sd_product_features']) && is_array($_POST['sd_product_features'])) {
        $features = array();
        foreach ($_POST['sd_product_features'] as $feature) {
            if (is_array($feature) && !empty($feature['title'])) {
                $features[] = array(
                    'icon' => sanitize_text_field($feature['icon'] ?? 'check_circle'),
                    'title' => sanitize_text_field($feature['title'] ?? ''),
                    'description' => sanitize_textarea_field($feature['description'] ?? ''),
                );
            }
        }
        update_post_meta($post_id, 'product_features', $features);
    } else {
        delete_post_meta($post_id, 'product_features');
    }
    
    // Save short description
    if (isset($_POST['sd_product_short_desc'])) {
        update_post_meta($post_id, 'product_short_description', sanitize_textarea_field($_POST['sd_product_short_desc']));
    }
    
    // Save guide content
    if (isset($_POST['sd_product_guide'])) {
        update_post_meta($post_id, 'product_guide', wp_kses_post($_POST['sd_product_guide']));
    }
    
    // Save FAQs
    if (isset($_POST['sd_product_faqs']) && is_array($_POST['sd_product_faqs'])) {
        $faqs = array();
        foreach ($_POST['sd_product_faqs'] as $faq) {
            if (!empty($faq['question']) || !empty($faq['answer'])) {
                $faqs[] = array(
                    'question' => sanitize_text_field($faq['question'] ?? ''),
                    'answer' => sanitize_textarea_field($faq['answer'] ?? ''),
                );
            }
        }
        update_post_meta($post_id, 'product_faqs', $faqs);
    } else {
        delete_post_meta($post_id, 'product_faqs');
    }
}
add_action('save_post_product', 'sd_product_save_meta');

/**
 * Enqueue media scripts for gallery
 */
function sd_product_admin_scripts($hook) {
    global $post_type;
    
    if (($hook === 'post.php' || $hook === 'post-new.php') && $post_type === 'product') {
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
    }
}
add_action('admin_enqueue_scripts', 'sd_product_admin_scripts');

/**
 * Add custom columns to Products list
 */
function sd_product_admin_columns($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['product_price'] = esc_html__('Giá', 'sd-automation');
            $new_columns['product_badge'] = esc_html__('Nhãn', 'sd-automation');
            $new_columns['product_featured'] = esc_html__('Nổi bật', 'sd-automation');
        }
    }
    return $new_columns;
}
add_filter('manage_product_posts_columns', 'sd_product_admin_columns');

/**
 * Display custom column content
 */
function sd_product_admin_column_content($column, $post_id) {
    switch ($column) {
        case 'product_price':
            $price = get_post_meta($post_id, 'product_price', true);
            $sale_price = get_post_meta($post_id, 'product_sale_price', true);
            if ($sale_price) {
                echo '<del style="color: #999;">' . number_format((int)$price, 0, ',', '.') . 'đ</del><br>';
                echo '<strong style="color: #28a745;">' . number_format((int)$sale_price, 0, ',', '.') . 'đ</strong>';
            } elseif ($price) {
                echo number_format((int)$price, 0, ',', '.') . 'đ';
            } else {
                echo '—';
            }
            break;
        case 'product_badge':
            $badge = get_post_meta($post_id, 'product_badge', true);
            if ($badge) {
                echo '<span style="background: var(--wp-admin-theme-color); color: #fff; padding: 2px 8px; border-radius: 3px; font-size: 11px;">' . esc_html($badge) . '</span>';
            } else {
                echo '—';
            }
            break;
        case 'product_featured':
            $featured = get_post_meta($post_id, 'product_featured', true);
            echo $featured ? '⭐' : '—';
            break;
    }
}
add_action('manage_product_posts_custom_column', 'sd_product_admin_column_content', 10, 2);

/**
 * Make columns sortable
 */
function sd_product_sortable_columns($columns) {
    $columns['product_price'] = 'product_price';
    $columns['product_featured'] = 'product_featured';
    return $columns;
}
add_filter('manage_edit-product_sortable_columns', 'sd_product_sortable_columns');
