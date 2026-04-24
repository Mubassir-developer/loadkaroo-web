<?php if ('layout_six' === $settings['layout_type']) : ?>

    <section class="service-page">
        <div class="container">
            <div class="service-page__carousel nionx-owl__carousel nionx-owl__carousel--with-shadow nionx-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                <?php
                $i = 1;
                foreach ($settings['service_list_six'] as $index => $item) :
                ?>
                    <div class="item">
                        <div class="service-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                            <div class="service-card-two__content">
                                <div class="service-card-two__icon">
                                    <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
                                </div><!-- /.service-card-two__price -->
                                <<?php echo esc_attr($item['service_title_tag_layout_six']); ?> class="service-card-two__title">
                                    <a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
                                </<?php echo esc_attr($item['service_title_tag_layout_six']); ?>><!-- /.service-card-two__title -->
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
    </section><!-- /.service-page -->

<?php endif; ?>