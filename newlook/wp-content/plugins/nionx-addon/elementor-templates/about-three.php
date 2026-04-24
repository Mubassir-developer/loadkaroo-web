<?php if ('layout_three' == $settings['layout_type']) : ?>
    <section class="benefit-two">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="benefit-two__left wow fadeInLeft" data-wow-duration='400ms'>
                        <div class="benefit-two__content">
                            <div class="benefit-two__content__image">
                                <?php nionx_elementor_rendered_image($settings, 'layout_three_image'); ?>
                            </div><!-- /.benefit-two__content__image -->
                            <div class="benefit-two__content__card">
                                <div class="benefit-two__content__item ">
                                    <div class="benefit-two__content__item__icon">
                                        <?php \Elementor\Icons_Manager::render_icon($settings['layout_three_caption_one_icon'], ['aria-hidden' => 'true'], 'i'); ?>
                                    </div><!-- /.benefit-two__content__item__icon -->
                                    <h4 class="benefit-two__content__item__title">
                                        <a href="<?php echo esc_url($settings['layout_three_caption_one_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_three_caption_one_url']['is_external']) ? "target=_blank" : ' '); ?>>
                                            <?php echo wp_kses($settings['layout_three_caption_one_title'], 'nionx_allowed_tags'); ?>
                                        </a>
                                    </h4><!-- /.benefit-two__content__item__title -->
                                    <p class="benefit-two__content__item__text"><?php echo wp_kses($settings['layout_three_caption_one_summary'], 'nionx_allowed_tags'); ?></p><!-- /.benefit-two__content__item__text -->
                                </div><!-- /.benefit-two__content__item -->
                                <div class="benefit-two__content__item">
                                    <div class="benefit-two__content__item__icon">
                                        <?php \Elementor\Icons_Manager::render_icon($settings['layout_three_caption_two_icon'], ['aria-hidden' => 'true'], 'i'); ?>
                                    </div><!-- /.benefit-two__content__item__icon -->
                                    <h4 class="benefit-two__content__item__title">
                                        <a href="<?php echo esc_url($settings['layout_three_caption_two_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_three_caption_two_url']['is_external']) ? "target=_blank" : ' '); ?>>
                                            <?php echo wp_kses($settings['layout_three_caption_two_title'], 'nionx_allowed_tags'); ?>
                                        </a>
                                    </h4><!-- /.benefit-two__content__item__title -->
                                    <p class="benefit-two__content__item__text"><?php echo wp_kses($settings['layout_three_caption_two_summary'], 'nionx_allowed_tags'); ?></p><!-- /.benefit-two__content__item__text -->
                                </div><!-- /.benefit-two__content__item -->
                                <div class="benefit-two__content__count count-box">
                                    <h4 class="benefit-two__content__count__title">
                                        <span class="count-text" data-stop="<?php echo esc_attr($settings['layout_three_discount_number']); ?>" data-speed="1500"></span>
                                        <span><?php echo esc_html($settings['layout_three_discount_symbol']); ?></span>
                                    </h4><!-- /.benefit-two__content__item__title -->
                                    <span class="benefit-two__content__count__text"><?php echo esc_html($settings['layout_three_discount_text']); ?></span>
                                </div><!-- /.benefit-two__content__count -->
                            </div><!-- /.benefit-two__content__card -->
                        </div><!-- /.benefit-two__image -->
                    </div><!-- /.benefit-two__left -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-5">
                    <div class="benefit-two__right">
                        <div class="benefit-two__top">
                            <div class="sec-title text-start wow fadeInUp" data-wow-duration='300ms'>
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
                            <?php
                            if (!empty($settings['layout_three_summary'])) :
                                $this->add_inline_editing_attributes('layout_three_summary', 'none');
                                nionx_elementor_rendered_content($this, 'layout_three_summary', 'benefit-two__text', 'p');
                            endif;
                            ?>
                            <div class="benefit-two__progress wow fadeInUp" data-wow-delay="500ms">
                                <h4 class="benefit-two__progress__title"><?php echo esc_html($settings['layout_three_progressbar_title']); ?></h4>
                                <div class="benefit-two__progress__bar">
                                    <div class="benefit-two__progress__inner count-bar" data-percent="<?php echo esc_attr($settings['layout_three_progressbar_count']['size']); ?>%">
                                        <div class="benefit-two__progress__number count-text"><?php echo esc_attr($settings['layout_three_progressbar_count']['size']); ?>%</div>
                                    </div>
                                </div>
                            </div>
                            <div class="benefit-two__instagram">
                                <div class="benefit-two__man">
                                    <?php foreach ($settings['layout_three_client_images'] as $image) :  ?>
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(nionx_get_thumbnail_alt($image['id'])); ?>">
                                    <?php endforeach; ?>
                                    <span class="benefit-two__man__text"><?php echo wp_kses($settings['layout_three_client_images_text'], 'nionx_allowed_tags'); ?></span>
                                </div><!-- /.benefit-two__man -->
                                <h5 class="benefit-two__instagram__text"><?php echo wp_kses($settings['layout_three_client_image_title'], 'nionx_allowed_tags'); ?></h5><!-- /.benefit-two__instagram__text -->
                            </div><!-- / -->
                        </div><!-- /.benefit-two__top -->
                    </div><!-- /.benefit-two__right -->
                </div><!-- /.col-lg-5 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.benefit-two -->
<?php endif; ?>