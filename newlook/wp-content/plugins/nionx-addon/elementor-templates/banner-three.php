<?php if ('layout_three' === $settings['layout_type']) : ?>

    <!-- main-slider-start -->
    <section class="hero-three">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="hero-three__content">
                        <<?php echo esc_attr($settings['title_tag_layout_three']); ?> class="hero-three__content__title wow fadeInUp" data-wow-delay="1000ms">
                            <?php echo wp_kses($settings['layout_three_title'], 'nionx_allowed_tags'); ?>
                        </<?php echo esc_attr($settings['title_tag_layout_three']); ?>><!-- /.hero-three__content__title -->
                        <<?php echo esc_attr($settings['sub_title_tag_layout_three']); ?> class="hero-three__content__text wow fadeInUp" data-wow-delay="1200ms">
                            <?php echo wp_kses($settings['layout_three_sub_title'], 'nionx_allowed_tags'); ?>
                        </<?php echo esc_attr($settings['sub_title_tag_layout_three']); ?>><!-- /.hero-three__content__text -->
                        <div class="hero-three__content__btn wow fadeInLeft" data-wow-delay="1300ms">
                            <a href="<?php echo esc_url($settings['layout_three_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_three_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn">
                                <?php echo wp_kses($settings['layout_three_button_label'], 'nionx_allowed_tags'); ?>
                            </a>
                        </div>
                        <div class="hero-three__content__shape">
                            <?php nionx_elementor_rendered_image($settings, 'layout_three_image'); ?>
                        </div><!-- /.hero-three__content__shape -->
                    </div><!-- /.hero-three__content -->
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
        <div class="hero-three__element">
            <div class="hero-three__element__image hero-three__element__image--one">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_one'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--two">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_two'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--three">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_three'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--fore">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_four'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--five">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_five'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--six">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_six'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--seven">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_seven'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--eight">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_eight'); ?>
            </div>
            <div class="hero-three__element__image hero-three__element__image--nine">
                <?php nionx_elementor_rendered_image($settings, 'layout_three_star_nine'); ?>
            </div>
        </div><!-- / -->
        <div class="hero-three__shape">
            <?php nionx_elementor_rendered_image($settings, 'layout_three_shape_one'); ?>
        </div><!-- /.hero-three__shape -->
        <div class="hero-three__bg-shape" style="background-image: url(<?php echo esc_url($settings['layout_three_shape_two']['url']); ?>);"></div><!-- /.hero-three__shape -->
    </section>
    <!-- main-slider-end -->
<?php endif; ?>