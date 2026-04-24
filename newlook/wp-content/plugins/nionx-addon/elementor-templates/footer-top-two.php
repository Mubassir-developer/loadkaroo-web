<?php if ('layout_two' == $settings['layout_type']) : ?>
    <div class="main-footer__two__top">
        <div class="container">
            <div class="main-footer__two__inner">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="main-footer__two__inner-logo">
                    <img width="<?php echo esc_attr($settings['layout_two_logo_dimension']['width']); ?>" height="<?php echo esc_attr($settings['layout_two_logo_dimension']['height']); ?>" src="<?php echo esc_url($settings['layout_two_light_logo']['url']); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </a>
                <div class="main-footer__inner-social">
                    <?php foreach ($settings['layout_two_social_icons'] as $social_icon) : ?>
                        <a href="<?php echo esc_url($social_icon['social_url']['url']); ?>" <?php echo esc_attr(!empty($social_icon['social_url']['is_external']) ? 'target=_blank' : ' '); ?>> <?php \Elementor\Icons_Manager::render_icon($social_icon['social_icon'], ['aria-hidden' => 'true', 'class' => ' '], 'i'); ?> </a>
                    <?php endforeach; ?>
                </div><!-- /.footer-widget__social -->
            </div>

        </div><!-- /.container -->
    </div><!-- /.main-footer__two__top -->
<?php endif; ?>