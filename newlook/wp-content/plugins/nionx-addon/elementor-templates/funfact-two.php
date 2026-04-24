<?php if ('layout_two' == $settings['layout_type']) : ?>

    <section class="funfact-one">
        <div class="funfact-one__bg jarallax" data-jarallax data-speed="0.3" data-imgPosition="50% -100%" style="background-image: url(<?php echo esc_url($settings['layout_two_bg_image']['url']); ?>);"></div>
        <div class="container">
            <ul class="list-unstyled funfact-one__list ml-0">
                <li class="funfact-one__left__content  wow fadeInUp" data-wow-delay='300ms'>
                    <<?php echo esc_attr($settings['section_sub_title_tag_layout_two']); ?> class="funfact-one__left__content__subtitle">
                        <?php nionx_elementor_rendered_image($settings, 'layout_two_sub_title_image'); ?>
                        <?php echo wp_kses($settings['layout_two_sec_sub_title'], 'nionx_allowed_tags'); ?>
                    </<?php echo esc_attr($settings['section_sub_title_tag_layout_two']); ?>><!-- /.funfact-one__item__subtitle -->
                    <?php
                    if (!empty($settings['layout_two_sec_title'])) :
                        $this->add_inline_editing_attributes('layout_two_sec_title', 'none');
                        nionx_elementor_rendered_content($this, 'layout_two_sec_title', 'funfact-one__left__content__title', $settings['section_title_tag_layout_two']);
                    endif;
                    ?>
                    <?php if (!empty($settings['layout_two_button_url']['url'])) : ?>
                        <div class="funfact-one__left__content__link">
                            <a href="<?php echo esc_url($settings['layout_two_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_two_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="funfact-one__left__content__link__btn nionx-btn nionx-btn--base"><span><?php echo esc_html($settings['layout_two_button_label']); ?></span></a>
                        </div><!-- /.funfact-one__item__btn -->
                    <?php endif; ?>
                </li><!-- /.funfact-one__item -->
                <?php
                foreach ($settings['funfact_list_two'] as $index => $item) :
                ?>
                    <li class="funfact-one__item count-box  wow fadeInUp" data-wow-delay='500ms'>
                        <div class="funfact-one__icon">
                            <div class="funfact-one__item__hover" style="background-image: url(<?php echo esc_url($item['bg_image']['url']); ?>);"></div>
                            <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
                        </div><!-- /.funfact-one__icon -->
                        <div class="funfact-one__content">
                            <h3 class="funfact-one__count">
                                <?php if (!empty($item['symbol_one'])) : ?>
                                    <span><?php echo esc_attr($item['symbol_one']); ?></span>
                                <?php endif; ?>
                                <span class="count-text" data-stop="<?php echo esc_attr($item['number']); ?>" data-speed="1500"></span>
                                <?php if (!empty($item['symbol_two'])) : ?>
                                    <span><?php echo esc_attr($item['symbol_two']); ?></span>
                                <?php endif; ?>
                            </h3>
                            <!-- /.funfact-one__count -->
                            <p class="funfact-one__text"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></p><!-- /.funfact-one__text -->
                        </div><!-- /.funfact-one__content -->
                    </li><!-- /.funfact-one__item -->
                <?php endforeach; ?>
            </ul><!-- /.list-unstyled funfact-one__list -->
        </div><!-- /.container -->
    </section><!-- /.funfact-one -->

<?php endif; ?>