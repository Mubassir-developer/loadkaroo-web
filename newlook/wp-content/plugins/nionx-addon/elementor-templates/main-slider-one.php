<?php if ('layout_one' === $settings['layout_type']) : ?>

    <!-- main-slider-start -->
    <section class="main-slider-three">
        <div class="main-slider-three__carousel nionx-owl__carousel owl-carousel" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>

            <?php
            foreach ($settings['sliders'] as $index => $slider) :
            ?>
                <div class="item">
                    <div class="main-slider-three__item">
                        <div class="main-slider-three__bg" style="background-image: url(<?php echo esc_url($slider['image']['url']); ?>);"></div><!-- slider-bg -->
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="main-slider-three__content">
                                        <h5 class="main-slider-three__sub-title"><?php echo wp_kses($slider['sub_title'], 'nionx_allowed_tags'); ?></h5>
                                        <!-- slider-sub-title -->
                                        <h2 class="main-slider-three__title"><?php echo wp_kses($slider['title'], 'nionx_allowed_tags'); ?></h2>
                                        <!-- slider-title -->
                                        <div class="main-slider-three__btn">
                                            <?php if (!empty($slider['button_one_label'])) : ?>
                                                <a href="<?php echo esc_url($slider['button_one_url']['url']); ?>" <?php esc_attr(!empty($slider['button_one_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn nionx-btn--base"><span><?php echo esc_html($slider['button_one_label']); ?></span></a><!-- slider-btn -->
                                            <?php endif; ?>
                                            <?php if (!empty($slider['button_two_label'])) : ?>
                                                <a href="<?php echo esc_url($slider['button_two_url']['url']); ?>" <?php esc_attr(!empty($slider['button_two_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn"><span><?php echo esc_html($slider['button_two_label']); ?></span></a><!-- slider-btn -->
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <!-- main-slider-end -->
<?php endif; ?>