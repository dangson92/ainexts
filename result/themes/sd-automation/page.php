<?php
/**
 * Default Page Template
 *
 * @package SD_Automation
 * @since 1.0.0
 */

get_header();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>

    <header class="page-header bg-white border-b">
        <div class="content-container section-padding-sm">
            <?php sd_breadcrumb(); ?>
            <?php the_title('<h1 class="page-title text-4xl font-extrabold mt-6">', '</h1>'); ?>
        </div>
    </header>

    <div class="entry-content-wrapper">
        <div class="content-container section-padding">
            <div class="entry-content prose">
                <?php
                the_content();

                wp_link_pages(array(
                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'sd-automation'),
                    'after'  => '</div>',
                ));
                ?>
            </div>

            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        </div>
    </div>

</article>

<?php
get_footer();
