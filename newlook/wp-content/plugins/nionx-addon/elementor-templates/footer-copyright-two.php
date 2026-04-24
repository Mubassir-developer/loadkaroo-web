<?php if ('layout_two' == $settings['layout_type']) : ?>
    <div class="main-footer__two__bottom">
        <div class="container">
            <div class="main-footer__two__bottom__inner">
                <p class="main-footer__two__copyright"><?php echo wp_kses($settings['layout_two_title'], 'nionx_allowed_tags'); ?></p>
            </div><!-- /.main-footer__two__inner -->
        </div><!-- /.container -->
    </div><!-- /.main-footer__two__bottom -->
<?php endif; ?>