<?php if ('layout_one' == $settings['layout_type']) : ?>
    <section class="funfact-two">
        <div class="funfact-two__bg" style="background-image: url(<?php echo esc_url($settings['layout_one_shape_one']['url']); ?>);"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="funfact-two__left">
                        <div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
                            <?php
                            if (!empty($settings['layout_one_subtitle'])) :
                                $this->add_inline_editing_attributes('layout_one_subtitle', 'none');
                                nionx_elementor_rendered_content($this, 'layout_one_subtitle', 'sec-title__tagline', $settings['section_sub_title_tag_layout_one']);
                            endif;

                            if (!empty($settings['layout_one_title'])) :
                                $this->add_inline_editing_attributes('layout_one_title', 'none');
                                nionx_elementor_rendered_content($this, 'layout_one_title', 'sec-title__title', $settings['section_title_tag_layout_one']);
                            endif;
                            ?>
                        </div><!-- /.sec-title -->
                        <div class="funfact-two__chart__card">
                            <?php nionx_elementor_rendered_image($settings, 'layout_one_image'); ?>
                        </div><!-- /.funfact-two__chart__card -->
                        <?php if (!empty($settings['layout_one_button_url']['url'])) : ?>
                            <a href="<?php echo esc_url($settings['layout_one_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_one_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn funfact-two__left__btn">
                                <?php echo esc_html($settings['layout_one_button_label']); ?>
                            </a>
                        <?php endif; ?>
                    </div><!-- /.funfact-two__left -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="funfact-two__right">
                        <div class="funfact-two__right__item ">
                            <?php
                            $i = 1;
                            foreach ($settings['funfact_list'] as $item) :
                                if ($i == 1) :
                            ?>
                                    <div class="funfact-two__right__item__inner count-box">
                                        <h2 class="funfact-two__right__item__inner__count">
                                            <?php if (!empty($item['symbol_one'])) : ?>
                                                <span><?php echo esc_html($item['symbol_one']); ?></span>
                                            <?php endif; ?>
                                            <span class="count-text" data-stop="<?php echo esc_attr($item['number']); ?>" data-speed="1500"></span>
                                            <?php if (!empty($item['symbol_two'])) : ?>
                                                <span><?php echo esc_html($item['symbol_two']); ?></span>
                                            <?php endif; ?>
                                        </h2>
                                        <p class="funfact-two__right__item__inner__text"><?php echo esc_html($item['title']); ?></p><!-- /.funfact-two__right__item__inner__text -->
                                    </div><!-- /.funfact-two__right__item__inner -->
                            <?php
                                endif;
                                $i++;
                            endforeach; ?>
                        </div><!-- /.funfact-two__right__item -->
                        <div class="funfact-two__right__item--two">
                            <?php
                            $i = 1;
                            foreach ($settings['funfact_list'] as $item) :
                                if ($i >= 2) :
                            ?>
                                    <div class="funfact-two__right__item__inner count-box">
                                        <h2 class="funfact-two__right__item__inner__count">
                                            <?php if (!empty($item['symbol_one'])) : ?>
                                                <span><?php echo esc_html($item['symbol_one']); ?></span>
                                            <?php endif; ?>
                                            <span class="count-text" data-stop="<?php echo esc_attr($item['number']); ?>" data-speed="1500"></span>
                                            <?php if (!empty($item['symbol_two'])) : ?>
                                                <span><?php echo esc_html($item['symbol_two']); ?></span>
                                            <?php endif; ?>
                                        </h2>
                                        <p class="funfact-two__right__item__inner__text"><?php echo esc_html($item['title']); ?></p><!-- /.funfact-two__right__item__inner__text -->
                                    </div><!-- /.funfact-two__right__item__inner -->
                            <?php
                                endif;
                                $i++;
                            endforeach; ?>
                        </div><!-- /.funfact-two__right__item -->

                        <div class="funfact-two__right__element">
                            <?php nionx_elementor_rendered_image($settings, 'layout_one_shape_two'); ?>
                        </div><!-- /.funfact-two__right__element -->
                    </div><!-- /.funfact-two__right -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->

            <div class="row">
                <div class="col-12">
                    <div class="client-carousel client-carousel--base">
                        <div class="container">
                            <div class="client-carousel__top text-center">
                                <h3 class="client-carousel__title"><?php echo esc_html($settings['sponsor_title']); ?></h3>
                            </div>

                            <div class="client-carousel__two nionx-owl__carousel owl-theme owl-carousel" data-owl-options='{
							"items": 5,
							"margin": 55,
							"smartSpeed": 700,
							"loop":true,
							"autoplay": 6000,
							"nav":false,
							"dots":false,
							"responsive":{
								"0":{
									"items":1,
									"margin": 0
								},
								"360":{
									"items":2,
									"margin": 0
								},
								"575":{
									"items":3,
									"margin": 30
								},
								"768":{
									"items":3,
									"margin": 40
								},
								"992":{
									"items": 4,
									"margin": 40
								},
								"1200":{
									"items": 5,
									"margin": 108
								}
							}
							}'>
                                <?php foreach ($settings['sponsor_images'] as $image) : ?>
                                    <div class="client-carousel__one__item">
                                        <?php nionx_elementor_rendered_image($image, 'image') ?>
                                    </div><!-- /.owl-slide-item-->
                                <?php endforeach; ?>
                            </div><!-- /.thm-owl__slider -->
                        </div><!-- /.container -->
                    </div><!-- /.client-carousel -->
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
        <div class="funfact-two__element">
            <?php nionx_elementor_rendered_image($settings, 'layout_one_shape_three'); ?>
        </div><!-- /.funfact-two__element -->
    </section><!-- /.funfact-two -->
<?php endif; ?>