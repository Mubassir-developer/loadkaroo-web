<?php if ('layout_three' === $settings['layout_type']) : ?>

    <section class="testimonials-fore">
        <div class="testimonials-fore__bg" style="background-image: url(<?php echo esc_url($settings['bg_image']['url']); ?>);"></div>
        <div class="container">
            <div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                <?php
                if (!empty($settings['layout_three_sec_sub_title'])) :
                    $this->add_inline_editing_attributes('layout_three_sec_sub_title', 'none');
                    nionx_elementor_rendered_content($this, 'layout_three_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_three']);
                endif;

                if (!empty($settings['layout_three_sec_title'])) :
                    $this->add_inline_editing_attributes('layout_three_sec_title', 'none');
                    nionx_elementor_rendered_content($this, 'layout_three_sec_title', 'sec-title__title', $settings['section_title_tag_layout_three']);
                endif;
                ?>
            </div><!-- /.sec-title -->
            <div class="testimonials-one__carousel nionx-owl__carousel nionx-owl__carousel--with-shadow nionx-owl__carousel--basic-nav owl-carousel" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                <?php foreach ($settings['layout_three_testimonial'] as $index => $item) :  ?>
                    <div class="item">
                        <div class="testimonials-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                            <div class="testimonials-card__inner">
                                <div class="testimonials-card__top">
                                    <div class="testimonials-card__top__icon">
                                        <i class="icon-quite"></i>
                                    </div><!-- /.testimonials-card__image -->
                                    <div class="testimonials-card__top__rating">
                                        <?php for ($i = 0; $i < $item['rating']['size']; $i++) : ?>
                                            <i class="fa fa-star"></i>
                                        <?php endfor; ?>
                                    </div><!-- /.testimonials-card__rating -->
                                    <p class="testimonials-card__top__designation"><?php echo wp_kses($item['testimonial'], 'nionx_allowed_tags'); ?></p><!-- /.testimonials-card__designation -->
                                </div><!-- /.testimonials-card__top -->
                                <div class="testimonials-card__author">
                                    <div class="testimonials-card__author__image">
                                        <?php nionx_elementor_rendered_image($item, 'image'); ?>
                                    </div><!-- /.testimonials-card__author__image -->
                                    <div class="testimonials-card__author__content">
                                        <<?php echo esc_attr($item['testimonial_name_tag_layout_three']); ?> class="testimonials-card__author__name">
                                            <?php echo wp_kses($item['name'], 'nionx_allowed_tags'); ?>
                                        </<?php echo esc_attr($item['testimonial_name_tag_layout_three']); ?>><!-- /.testimonials-card__author__name -->
                                        <span class="testimonials-card__author__degeneration"><?php echo wp_kses($item['designation'], 'nionx_allowed_tags'); ?></span><!-- /.testimonials-card__author__name -->
                                    </div><!-- /.testimonials-card__author__content -->
                                </div><!-- /.testimonials-card__author -->
                            </div><!-- /.testimonials-card__inner -->
                        </div><!-- /.testimonials-card -->
                    </div><!-- /.item -->
                <?php endforeach; ?>
            </div><!-- /.testimonials-one__carousel -->

        </div><!-- /.container -->
    </section><!-- /.testimonials-one -->
<?php endif; ?>