<?php if ('layout_one' === $settings['layout_type']) : ?>
    <!-- main-slider-start -->
    <section class="hero-wrapper-one">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-wrapper-one__left">
                        <div class="hero-wrapper-one__content">
                            <<?php echo esc_attr($settings['title_tag_layout_one']); ?> class="hero-wrapper-one__title wow fadeInLeft" data-wow-duration='1000ms' data-wow-delay='800ms'>
                                <?php echo wp_kses($settings['title'], 'nionx_allowed_tags'); ?>
                            </<?php echo esc_attr($settings['title_tag_layout_one']); ?>><!-- /.hero-wrapper__title -->
                            <<?php echo esc_attr($settings['sub_title_tag_layout_one']); ?> class="hero-wrapper-one__text wow fadeInLeft" data-wow-duration='1000ms' data-wow-delay='1000ms'>
                                <?php echo wp_kses($settings['sub_title'], 'nionx_allowed_tags'); ?>
                            </<?php echo esc_attr($settings['sub_title_tag_layout_one']); ?>><!-- /.hero-wrapper__text -->
                            <a href="<?php echo esc_url($settings['url']['url']); ?>" <?php esc_attr(!empty($settings['url']['is_external']) ? "target=_blank" : ' '); ?> class="hero-wrapper-one__btn nionx-btn nionx-btn--base wow fadeInLeft" data-wow-duration='1000ms' data-wow-delay='1100ms'>
                                <?php echo wp_kses($settings['button_label'], 'nionx_allowed_tags'); ?>
                            </a><!-- /.hero-wrapper__btn -->
                        </div><!-- /.hero-wrapper__content -->
                        <div class="hero-wrapper-one__left__shape">
                            <?php nionx_elementor_rendered_image($settings, 'button_shape'); ?>
                        </div><!-- /.hero-wrapper-one__shape -->
                    </div><!-- /.hero-wrapper__left -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="hero-wrapper-one__right wow fadeInRight" data-wow-duration='1000ms' data-wow-delay='800ms'>
                        <div class="hero-wrapper-one__right__image">
                            <?php nionx_elementor_rendered_image($settings, 'image_one'); ?>
                        </div><!-- /.hero-wrapper-one__right__image -->
                        <div class="hero-wrapper-one__right__image-two">
                            <?php nionx_elementor_rendered_image($settings, 'image_two'); ?>
                            <div class="seo">
                                <p class="seo__text"><?php echo wp_kses($settings['image_caption'], 'nionx_allowed_tags'); ?></p><!-- /.seo-text -->
                            </div><!-- /.seo__text -->
                        </div><!-- /.hero-wrapper-one__right__image -->
                        <div class="hero-wrapper-one__right__element">
                            <?php nionx_elementor_rendered_image($settings, 'shape_one'); ?>
                        </div><!-- /.hero-wrapper-one__right__element -->
                        <div class="hero-wrapper-one__right__element-two">
                            <?php nionx_elementor_rendered_image($settings, 'shape_two'); ?>
                        </div><!-- /.hero-wrapper-one__right__element -->
                        <div class="hero-wrapper-one__right__element-three">
                            <?php nionx_elementor_rendered_image($settings, 'shape_three'); ?>
                        </div><!-- /.hero-wrapper-one__right__element -->
                    </div><!-- /.hero-wrapper-one__right -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
        <div class="hero-wrapper-one__shape">
            <?php nionx_elementor_rendered_image($settings, 'shape_four'); ?>
        </div><!-- /.hero-wrapper-one__shape -->
        <div class="hero-wrapper-one__shape-two">
            <div class="hero-wrapper-one__shape-two__image">
                <?php nionx_elementor_rendered_image($settings, 'shape_five'); ?>
            </div>
            <div class="hero-wrapper-one__shape-two__image hero-wrapper-one__shape-two__image--two">
                <?php nionx_elementor_rendered_image($settings, 'shape_six'); ?>
            </div>
        </div><!-- /.hero-wrapper-one__shape -->
        <div class="hero-wrapper-one__shape-three">
            <?php nionx_elementor_rendered_image($settings, 'shape_seven'); ?>
        </div><!-- /.hero-wrapper-one__shape -->
    </section><!-- /.hero-wrapper -->

<?php endif; ?>