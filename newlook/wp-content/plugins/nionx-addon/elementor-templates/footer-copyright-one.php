<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="main-footer__bottom">
        <div class="container">
            <div class="main-footer__bottom__inner">
                <p class="main-footer__copyright"> <?php echo wp_kses($settings['title'], 'nionx_allowed_tags'); ?></p>
            </div><!-- /.main-footer__inner -->
        </div><!-- /.container -->
    </div><!-- /.main-footer__bottom -->
<?php endif; ?>