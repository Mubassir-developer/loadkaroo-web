<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package nionx
 */

get_header();


?>

<?php if ('yes' == get_theme_mod('error_custom')) : ?>
    <?php echo do_shortcode(\Elementor\Plugin::$instance->frontend->get_builder_content(get_theme_mod('error_custom_post'))); ?>
<?php else : ?>
    <main id="primary" class="site-main">
        <section class="error-404 default">
            <div class="container">
                <h2 class="error-404__title wow fadeInUp" data-wow-duration="1500ms">
                    <?php esc_html_e('4', 'nionx'); ?><span><?php esc_html_e('0', 'nionx'); ?></span><?php esc_html_e('4', 'nionx'); ?>
                </h2><!-- /.error-404__title -->
                <h3 class="error-404__sub-title  wow fadeInUp" data-wow-duration="1500ms"><?php esc_html_e('Oops! Page Not Found', 'nionx'); ?></h3><!-- /.error-404__title -->
                <p class="error-404__text  wow fadeInUp" data-wow-duration="1500ms"><?php esc_html_e('The page you are looking for is not exist.', 'nionx'); ?></p><!-- /.error-404__text -->
                <form class="error-404__search" action="<?php echo esc_url(home_url()); ?>">
                    <input type="text" id="error-search" placeholder="Type Here">
                    <button type="submit" class="error-404__search__btn" aria-label="search submit">
                        <span><i class="icon-search"></i></span>
                    </button>
                </form><!-- /.error-404__search -->
                <div class="error-404__btns">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="nionx-btn nionx-btn--base"><span><?php esc_html_e('Back to Home ', 'nionx'); ?></span></a>
                </div><!-- /.error-404__btns -->
            </div><!-- /.container -->
        </section><!-- /.error-404 -->
    </main><!-- #main -->
<?php endif; ?>

<?php
get_footer();
