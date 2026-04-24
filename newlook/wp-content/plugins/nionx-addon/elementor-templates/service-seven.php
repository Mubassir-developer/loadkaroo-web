<?php if ('layout_seven' === $settings['layout_type']) : ?>

    <section class="feature-two">
        <div class="feature-two__bg  jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(<?php echo esc_url($settings['layout_seven_bg_image']['url']); ?>);"></div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center wow fadeInUp" data-wow-duration='300ms'>
                        <?php
                        if (!empty($settings['layout_seven_sec_sub_title'])) :
                            $this->add_inline_editing_attributes('layout_seven_sec_sub_title', 'none');
                            nionx_elementor_rendered_content($this, 'layout_seven_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_seven']);
                        endif;

                        if (!empty($settings['layout_seven_sec_title'])) :
                            $this->add_inline_editing_attributes('layout_seven_sec_title', 'none');
                            nionx_elementor_rendered_content($this, 'layout_seven_sec_title', 'sec-title__title', $settings['section_title_tag_layout_seven']);
                        endif;
                        ?>
                    </div><!-- /.sec-title -->
                </div><!-- /.col-12 -->

                <div class="service-page__carousel nionx-owl__carousel nionx-owl__carousel--with-shadow nionx-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                    <?php
                    $i = 1;
                    foreach ($settings['service_list_seven'] as $index => $item) :
                    ?>
                        <div class="item">
                            <div class="service-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                                <div class="service-card-two__content">
                                    <div class="service-card-two__icon">
                                        <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
                                    </div><!-- /.service-card-two__price -->
                                    <<?php echo esc_attr($item['service_title_tag_layout_seven']); ?> class="service-card-two__title">
                                        <a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>>
                                            <?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?>
                                        </a>
                                    </<?php echo esc_attr($item['service_title_tag_layout_seven']); ?>><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text"><?php echo wp_kses($item['summary_text'], 'nionx_allowed_tags'); ?></p><!-- /.service-card-two__text -->
                                    <a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?> class="service-card-two__link nionx-btn nionx-btn--black"><span class="service-card-two__link__icon"></span></a><!-- /.blog-card__link -->
                                </div><!-- /.service-card-two__content -->
                                <div class="service-card-two__element">
                                    <?php nionx_elementor_rendered_image($item, 'shape'); ?>
                                </div><!-- /.service-card-two__element -->
                            </div><!-- /.service-card-two -->
                        </div><!-- /.item -->
                    <?php $i++;
                    endforeach; ?>
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div>
    </section><!-- /.feature-one -->

<?php endif; ?>