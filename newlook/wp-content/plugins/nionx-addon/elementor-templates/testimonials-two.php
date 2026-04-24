<?php if ('layout_two' === $settings['layout_type']) : ?>
    <section class="testimonials-one">
        <div class="testimonials-one__bg" style="background-image: url(<?php echo esc_url($settings['layout_two_bg']['url']); ?>);"></div><!-- /.testimonials-one__bg -->
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="testimonials-one__left  wow fadeInUp" data-wow-duration="1000ms">
                        <div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
                            <?php
                            if (!empty($settings['layout_two_sec_sub_title'])) :
                                $this->add_inline_editing_attributes('layout_two_sec_sub_title', 'none');
                                nionx_elementor_rendered_content($this, 'layout_two_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_two']);
                            endif;

                            if (!empty($settings['layout_two_sec_title'])) :
                                $this->add_inline_editing_attributes('layout_two_sec_title', 'none');
                                nionx_elementor_rendered_content($this, 'layout_two_sec_title', 'sec-title__title', $settings['section_title_tag_layout_two']);
                            endif;
                            ?>
                        </div><!-- /.sec-title -->
                        <p class="testimonials-one__text"><?php echo wp_kses($settings['layout_two_summary'], 'nionx_allowed_tags'); ?></p><!-- /.testimonials-one__text -->
                        <?php if (!empty($settings['layout_two_button_url']['url'])) : ?>
                            <a href="<?php echo esc_url($settings['layout_two_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_two_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="testimonials-one__btn nionx-btn nionx-btn--black">
                                <?php echo esc_html($settings['layout_two_button_label']); ?>
                            </a><!-- /.testimonials-one__btn -->
                        <?php endif; ?>
                    </div><!-- /.testimonials-one__left -->
                </div><!-- /.col-5 -->
                <div class="col-lg-7">
                    <div class="testimonials-one__slider  wow fadeInUp" data-wow-duration="1500ms">
                        <!-- tiny slider custom controls (by id) -->
                        <div id="custom_controlsContainer" class="testimonials-one__slider__item">
                            <button id="prev" class="testimonials-one__slider__btn"><i class="icon-up-arrow"></i></button>
                            <button id="next" class="testimonials-one__slider__btn"><i class="icon-down-arrow"></i></button>
                        </div>

                        <div class="nionx-tiny__slider" id="testimonials-one__tiny01" data-tiny-options='{
						"container": "#testimonials-one__tiny01",
						"items": 1,
						"axis": "vertical",
						"speed": 400,
						"nav": false,
						"mouseDrag": true,
						"controlsContainer": "#custom_controlsContainer",
						"nextButton": "#prev", 
						"nextButton": "#next"
					}'>
                            <?php foreach ($settings['layout_two_testimonials'] as $index => $item) :  ?>
                                <div class="item">
                                    <div class="testimonials-one__thumb">
                                        <div class="testimonials-one__thumb__author">
                                            <div class="testimonials-one__thumb__author__image">
                                                <?php nionx_elementor_rendered_image($item, 'image'); ?>
                                            </div><!-- /.testimonials-one__content__author__image -->
                                            <div class="testimonials-one__thumb__author__content">
                                                <<?php echo esc_attr($item['testimonial_name_tag_layout_two']); ?> class="testimonials-one__thumb__author__content__name">
                                                    <?php echo wp_kses($item['name'], 'nionx_allowed_tags'); ?>
                                                </<?php echo esc_attr($item['testimonial_name_tag_layout_two']); ?>><!-- /.testimonials-one__thumb__content__name -->
                                                <span class="testimonials-one__thumb__author__content__deg"><?php echo wp_kses($item['designation'], 'nionx_allowed_tags'); ?></span><!-- /.testimonials-one__thumb__content__deg -->
                                            </div><!-- /.testimonials-one__thumb__content -->
                                        </div><!-- /.testimonials-one__content__author -->
                                        <div class="testimonials-one__thumb__content">
                                            <h3 class="testimonials-one__thumb__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h3><!-- /.testimonials-one__thumb__title -->
                                            <p class="testimonials-one__thumb__text"><?php echo wp_kses($item['testimonial'], 'nionx_allowed_tags'); ?></p><!-- /.testimonials-one__thumb__text -->
                                        </div><!-- /.testimonials-one__thumb__content -->
                                        <div class="testimonials-one__thumb__rating">
                                            <?php for ($i = 0; $i < $item['rating']['size']; $i++) : ?>
                                                <i class="icon-star1"></i>
                                            <?php endfor; ?>
                                        </div><!-- /.testimonials-one__thumb__rating -->
                                        <div class="testimonials-one__thumb__quite">
                                            <?php nionx_elementor_rendered_image($item, 'shape'); ?>
                                        </div><!-- / -->
                                    </div><!-- /.testimonials-one__content -->
                                </div><!-- /.item -->
                            <?php endforeach; ?>
                        </div><!-- /.nionx-tiny__slider -->
                    </div><!-- / -->
                </div><!-- /.col-lg-7 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.testimonials -->
<?php endif; ?>