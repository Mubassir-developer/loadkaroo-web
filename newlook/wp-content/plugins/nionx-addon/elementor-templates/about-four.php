<?php if ('layout_four' == $settings['layout_type']) : ?>

    <section class="about-two">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="about-two__thumb wow fadeInLeft" data-wow-delay="300ms">
                        <?php nionx_elementor_rendered_image($settings, 'layout_four_image'); ?>
                        <div class="about-two__thumb__shape"></div>
                        <div class="about-two__thumb__card">
                            <p class="about-two__thumb__card__text"><?php echo wp_kses($settings['layout_four_image_caption'], 'nionx_allowed_tags'); ?></p><!-- /.about-two__content__thumb__card__text -->
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1 wow fadeInRight" data-wow-delay="500ms">
                    <div class="about-two__content">
                        <div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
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
                        <div class="about-two__content__inner wow fadeInUp" data-wow-delay="500ms">
                            <?php
                            if (!empty($settings['layout_four_summary'])) :
                                $this->add_inline_editing_attributes('layout_four_summary', 'none');
                                nionx_elementor_rendered_content($this, 'layout_four_summary', 'about-two__content__text', 'p');
                            endif;
                            ?>
                            <div class="about-two__progress">
                                <h4 class="about-two__progress__title"><?php echo esc_html($settings['layout_four_progressbar_title']); ?></h4>
                                <div class="about-two__progress__bar">
                                    <div class="about-two__progress__inner count-bar" data-percent="<?php echo esc_attr($settings['layout_four_progressbar_count']['size']); ?>%">
                                        <div class="about-two__progress__number count-text"><?php echo esc_attr($settings['layout_four_progressbar_count']['size']); ?>%</div>
                                    </div>
                                </div>
                            </div>
                            <?php if (is_array($settings['layout_four_check_list'])) : ?>
                                <ul class="about-two__content__list list-unstyled ml-0">
                                    <?php foreach ($settings['layout_four_check_list'] as $item) : ?>
                                        <li class="about-two__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo esc_html($item['title']); ?></li><!-- /.about-two__list__item -->
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if (!empty($settings['layout_four_button_label'])) : ?>
                                <a href="<?php echo esc_url($settings['layout_four_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_four_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="about-two__btn nionx-btn nionx-btn--black wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                                    <?php echo esc_html($settings['layout_four_button_label']); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div><!-- /.col-lg-7 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.about-two -->
<?php endif; ?>