<?php if ('layout_two' === $settings['layout_type']) : ?>
    <!-- main-slider-start -->
    <section class="hero-two">
        <div class="hero-two__bg" style="background-image: url(<?php echo esc_url($settings['layout_two_bg']['url']); ?>);"></div><!-- /.hero-two__bg -->
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-two__left">
                        <div class="hero-two__content wow fadeInLeft" data-wow-delay="1200ms">
                            <<?php echo esc_attr($settings['title_tag_layout_two']); ?> class="hero-two__title wow fadeInLeft" data-wow-delay="1000ms">
                                <?php echo wp_kses($settings['layout_two_title'], 'nionx_allowed_tags'); ?>
                            </<?php echo esc_attr($settings['title_tag_layout_two']); ?>><!-- slider-title -->
                            <<?php echo esc_attr($settings['sub_title_tag_layout_two']); ?> class="hero-two__text">
                                <?php echo wp_kses($settings['layout_two_sub_title'], 'nionx_allowed_tags'); ?>
                            </<?php echo esc_attr($settings['sub_title_tag_layout_two']); ?>>
                            <div class="hero-two__btn wow fadeInLeft" data-wow-delay="1300ms">
                                <a href="<?php echo esc_url($settings['layout_two_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_two_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn"><?php echo wp_kses($settings['layout_two_button_label'], 'nionx_allowed_tags'); ?></a>
                            </div>
                        </div>
                        <div class="hero-two__left__element wow fadeInLeft" data-wow-delay="1300ms">
                            <?php nionx_elementor_rendered_image($settings, 'layout_two_shape_one'); ?>
                        </div><!-- /.hero-two__left__element -->
                    </div><!-- /.hero-two__left -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="hero-two__right wow fadeInRight" data-wow-delay="1500ms">
                        <div class="hero-two__image">
                            <div class="hero-two__image__item">
                                <?php nionx_elementor_rendered_image($settings, 'layout_two_image_one'); ?>
                            </div><!-- /.hero-two__image__item -->
                            <div class="hero-two__image__item">
                                <?php nionx_elementor_rendered_image($settings, 'layout_two_image_two'); ?>
                            </div><!-- /.hero-two__image__item -->
                            <div class="hero-two__image__item">
                                <?php nionx_elementor_rendered_image($settings, 'layout_two_image_three'); ?>
                            </div><!-- /.hero-two__image__item -->
                            <div class="hero-two__image__item">
                                <?php nionx_elementor_rendered_image($settings, 'layout_two_image_four'); ?>
                            </div><!-- /.hero-two__image__item -->
                        </div><!-- /.hero-two__image -->
                        <div class="hero-two__right__element">
                            <?php nionx_elementor_rendered_image($settings, 'layout_two_shape_two'); ?>
                        </div><!-- /.hero-two__elenent -->
                    </div><!-- /.hero-two__left -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section>
    <!-- main-slider-end -->

<?php endif; ?>