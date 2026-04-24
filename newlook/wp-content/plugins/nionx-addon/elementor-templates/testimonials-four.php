<?php if ('layout_four' === $settings['layout_type']) : ?>
    <section class="testimonials-five">
        <div class="testimonials-five__bg" style="background-image: url(<?php echo esc_url($settings['layout_four_bg_image']['url']); ?>);"></div><!-- /.team-fore__bg -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <?php
                        if (!empty($settings['layout_four_sec_sub_title'])) :
                            $this->add_inline_editing_attributes('layout_four_sec_sub_title', 'none');
                            nionx_elementor_rendered_content($this, 'layout_four_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_four']);
                        endif;

                        if (!empty($settings['layout_four_sec_title'])) :
                            $this->add_inline_editing_attributes('layout_four_sec_title', 'none');
                            nionx_elementor_rendered_content($this, 'layout_four_sec_title', 'sec-title__title', $settings['section_title_tag_layout_four']);
                        endif;
                        ?>
                    </div><!-- /.sec-title -->
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
            <div class="testimonials-five__slider">
                <div class="testimonials-five__carousel nionx-owl__carousel nionx-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
					"items": 1,
					"margin": 30,
					"loop": true,
					"smartSpeed": 700,
					"nav": true,
					"navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
					"dots": false,
					"autoplay": true
				}'>
                    <?php foreach ($settings['layout_four_testimonials'] as $index => $item) :  ?>
                        <div class="item">
                            <div class="testimonials-five__inner">
                                <div class="testimonials-five__thumb">
                                    <div class="testimonials-five__thumb__author">
                                        <div class="testimonials-five__thumb__author__image">
                                            <?php nionx_elementor_rendered_image($item, 'image'); ?>
                                        </div><!-- /.testimonials-five__content__author__image -->
                                        <div class="testimonials-five__thumb__author__content">
                                            <h5 class="testimonials-five__thumb__author__content__name"><?php echo wp_kses($item['name'], 'nionx_allowed_tags'); ?></h5><!-- /.testimonials-five__thumb__content__name -->
                                            <span class="testimonials-five__thumb__author__content__deg"><?php echo wp_kses($item['designation'], 'nionx_allowed_tags'); ?></span><!-- /.testimonials-five__thumb__content__deg -->
                                        </div><!-- /.testimonials-five__thumb__content -->
                                    </div><!-- /.testimonials-five__content__author -->
                                    <div class="testimonials-five__thumb__rating">
                                        <?php for ($i = 0; $i < $item['rating']['size']; $i++) : ?>
                                            <i class="icon-star1"></i>
                                        <?php endfor; ?>
                                    </div><!-- /..testimonials-five__thumb__rating -->
                                </div><!-- /.testimonials-one__content -->
                                <div class="testimonials-five__content">
                                    <h3 class="testimonials-five__inner__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h3><!-- /.testimonials-five__thumb__title -->
                                    <p class="testimonials-five__inner__text"><?php echo wp_kses($item['testimonial'], 'nionx_allowed_tags'); ?></p><!-- /.testimonials-five__thumb__text -->
                                </div><!-- /.testimonials-five__thumb__content -->
                                <div class="testimonials-five__inner__quite">
                                    <?php nionx_elementor_rendered_image($item, 'quite_image'); ?>
                                </div><!-- / -->
                            </div><!-- /.testimonials-five__inner -->
                        </div><!-- /.item -->
                    <?php endforeach; ?>
                </div><!-- /.nionx-tiny__slider -->
            </div><!-- / -->
        </div><!-- /.container -->
    </section><!-- /.testimonials-fore -->

<?php endif; ?>