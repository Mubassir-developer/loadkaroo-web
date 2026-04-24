<?php

/**
 * Template part for displaying footer
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nionx
 */
?>


<?php
$nionx_page_id     = get_queried_object_id();
$nionx_custom_footer_status = !empty(get_post_meta($nionx_page_id, 'nionx_custom_footer_status', true)) ? get_post_meta($nionx_page_id, 'nionx_custom_footer_status', true) : 'off';

$nionx_custom_footer_id = '';
if ((is_page() && 'on' === $nionx_custom_footer_status) || (is_singular('portfolio') && 'on' === $nionx_custom_footer_status) || (is_singular('service') && 'on' === $nionx_custom_footer_status) || (is_singular('team') && 'on' === $nionx_custom_footer_status)) {
    $nionx_custom_footer_id = get_post_meta($nionx_page_id, 'nionx_select_custom_footer', true);
} elseif ('yes' == get_theme_mod('footer_custom')) {
    $nionx_custom_footer_id = get_theme_mod('footer_custom_post');
} else {
    $nionx_custom_footer_id = 'default_footer';
}

$nionx_dynamic_footer = isset($_GET['custom_footer_id']) ? $_GET['custom_footer_id'] : $nionx_custom_footer_id;
?>
<?php if ('default_footer' == $nionx_dynamic_footer) : ?>
    <div class="main-footer__bottom default-footer">
        <div class="container">
            <div class="main-footer__bottom__inner">
                <p class="main-footer__copyright">
                    <?php echo wp_kses(get_theme_mod('footer_copytext', esc_html__('&copy; All Copyright 2024 by Nionx', 'nionx')), 'nionx_allowed_tags'); ?>
                </p>
            </div><!-- /.main-footer__inner -->
        </div><!-- /.container -->
    </div>
<?php else : ?>
    <?php echo do_shortcode('[nionx-footer id="' . $nionx_dynamic_footer . '"]');
    ?>
<?php endif; ?>