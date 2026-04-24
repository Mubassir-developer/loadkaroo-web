<?php if ('layout_one' === $settings['layout_type']) : ?>

    <section class="testimonial-three">
        <div class="testimonial-three__bg testimonial-three__bg--home" style="background-image: url(<?php echo esc_url($settings['layout_one_bg_image']['url']); ?>);"></div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
                        <?php
                        if (!empty($settings['sec_sub_title'])) :
                            $this->add_inline_editing_attributes('sec_sub_title', 'none');
                            nionx_elementor_rendered_content($this, 'sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_one']);
                        endif;

                        if (!empty($settings['sec_title'])) :
                            $this->add_inline_editing_attributes('sec_title', 'none');
                            nionx_elementor_rendered_content($this, 'sec_title', 'sec-title__title', $settings['section_title_tag_layout_one']);
                        endif;
                        ?>
                    </div><!-- /.sec-title -->
                </div><!-- /.col-12 -->
            </div><!-- /.row -->

            <div class="testimonial-three__carousel nionx-owl__carousel owl-carousel owl-theme" data-owl-options='{
			"items": 1,
			"margin": 0,
			"smartSpeed": 700,
			"loop":true,
			"autoplay": false,
			"nav":true,
			"URLhashListener":true,
			"dots":false,
			"navText": ["<span class=\"icon-left-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
			"responsive": {
				"0": {
					"items": 1
				},
				"500": {
					"items": 1
				}
			}
		}'>
                <?php
                $i = 1;
                foreach ($settings['testimonials'] as $index => $item) :  ?>
                    <div class="testimonials-three__carousel__item" data-hash="item<?php echo esc_attr($i); ?>">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="testimonial-three__thumb">
                                    <?php nionx_elementor_rendered_image($item, 'image'); ?>
                                </div><!-- /.testimonial-three__thumb -->
                            </div><!-- /.col-md-5 -->
                            <div class="col-md-7">
                                <div class="testimonial-three__content">
                                    <div class="testimonial-three__ratings">
                                        <?php for ($k = 0; $k < $item['rating']['size']; $k++) : ?>
                                            <i class="icon-star1"></i><!-- / -->
                                        <?php endfor; ?>
                                    </div><!-- /.testimonial-three__star -->
                                    <h3 class="testimonial-three__content__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h3><!-- /.testimonial-three__content__title -->
                                    <p class="testimonial-three__content__text"><?php echo wp_kses($item['testimonial'], 'nionx_allowed_tags'); ?></p><!-- /.testimonial-three__content__text -->
                                    <div class="testimonial-three__author">
                                        <<?php echo esc_attr($item['testimonial_name_tag_layout_one']); ?> class="testimonial-three__author__name">
                                            <?php echo wp_kses($item['name'], 'nionx_allowed_tags'); ?>
                                        </<?php echo esc_attr($item['testimonial_name_tag_layout_one']); ?>><!-- /.testimonial-three__author__name -->
                                        <span class="testimonial-three__author__deg"><?php echo wp_kses($item['designation'], 'nionx_allowed_tags'); ?></span><!-- /.testimonial-three__author__deg -->
                                    </div><!-- /.testimonial-three__author -->
                                    <div class="testimonial-three__quote">
                                        <i class="icon-quite"></i>
                                    </div><!-- /.testimonial-three__quote -->
                                </div><!-- /.testimonial-three__thumb -->
                            </div><!-- /.col-md-7 -->
                        </div><!-- /.row -->
                    </div><!-- /.item -->
                <?php $i++;
                endforeach; ?>
            </div><!-- /.service-three__carousel -->

            <div class="carousel-thumb__three">
                <!-- Testimonial Thumb -->
                <div class="testimonial-three__carousel-thumb nionx-owl__carousel owl-carousel owl-theme" data-owl-options='{
				"items": 5,
				"margin": 1,
				"smartSpeed": 700,
				"loop":true,
				"autoplay": false,
				"URLhashListener":true,
				"center": true,
				"dots":false,
				"responsive": {
					"0": {
						"items": 3
					},
					"500": {
						"items": 3
					}
				}
				}'>
                    <?php
                    $j = 1;
                    foreach ($settings['testimonials'] as $index => $item) :  ?>
                        <a href="#item<?php echo esc_attr($j); ?>" class="item" data-hash="item<?php echo esc_attr($j); ?>">
                            <span class="testimonials-two__meta-thumb">
                                <?php nionx_elementor_rendered_image($item, 'nav_image'); ?>
                            </span>
                        </a>
                        <!-- testimonial-author -->
                    <?php $j++;
                    endforeach; ?>
                </div>
                <!-- Testimonial Thumb -->
            </div><!-- / -->
        </div><!-- /.container -->
        <div class="testimonial-three__element">
            <?php nionx_elementor_rendered_image($settings, 'layout_one_shape'); ?>
        </div><!-- /.testimonials-three__element -->
    </section><!-- /.testimonial-three -->

<?php endif; ?>