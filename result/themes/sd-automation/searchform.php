<?php
/**
 * The searchform template
 *
 * @package SD_Automation
 * @since 1.0.0
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="sr-only" for="search-field-<?php echo esc_attr(uniqid()); ?>">
        <?php esc_html_e('Tìm kiếm:', 'sd-automation'); ?>
    </label>
    <div class="search-form-inner flex gap-2">
        <input 
            type="search" 
            id="search-field-<?php echo esc_attr(uniqid()); ?>"
            class="form-input search-field" 
            placeholder="<?php esc_attr_e('Tìm kiếm...', 'sd-automation'); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s"
        >
        <button type="submit" class="modern-button btn-primary search-submit">
            <span class="material-symbols-outlined">search</span>
            <span class="sr-only"><?php esc_html_e('Tìm kiếm', 'sd-automation'); ?></span>
        </button>
    </div>
</form>
