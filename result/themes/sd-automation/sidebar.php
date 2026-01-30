<?php
/**
 * Sidebar Template - Default
 *
 * @package SD_Automation
 * @since 1.0.0
 */

if (!is_active_sidebar('sidebar-main')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar sidebar-main">
    <?php dynamic_sidebar('sidebar-main'); ?>
</aside>
