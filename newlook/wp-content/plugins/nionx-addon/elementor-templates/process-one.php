<?php if ('layout_one' == $settings['layout_type']) : ?>
    <section class="work-process-one">
        <div class="work-process-one__bg" style="background-image: url(<?php echo esc_url($settings['background_image']['url']); ?>);"></div><!-- /.work-process-one__bg -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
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
                <div class="col-12">
                    <div class="work-process-one__line">
                        <?php nionx_elementor_rendered_image($settings, 'shape'); ?>
                    </div><!-- /.work-process-one__line -->
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
            <div class="work-process-one__slider">
                <div class="row">
                    <?php foreach ($settings['process_list'] as $index => $item) :  ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="work-process-one__single__item  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                                <div class="work-process-one__single__item__top">
                                    <div class="work-process-one__single__item__top__image">
                                        <?php nionx_elementor_rendered_image($item, 'image'); ?>
                                    </div><!-- /.work-process-one__single__item__top__image -->
                                </div><!-- /.work-process-one__single__item__top -->
                                <div class="work-process-one__single__item__content">
                                    <<?php echo esc_attr($item['process_title_tag_layout_one']); ?> class="work-process-one__single__item__title">
                                        <a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
                                    </<?php echo esc_attr($item['process_title_tag_layout_one']); ?>><!-- /.work-process-one__single__item__title -->
                                    <p class="work-process-one__single__item__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p><!-- /.work-process-one__single__item__text -->
                                    <span class="work-process-one__single__item__count"></span><!-- /.work-process-one__single__item__count -->
                                </div><!-- /.work-process-one__single__item__top -->
                            </div><!-- /.work-process-one__single__item -->
                        </div><!-- /.col-lg-12 -->
                    <?php endforeach; ?>
                </div><!-- /.row -->
            </div><!-- /.work-process-one__slider -->
        </div><!-- /.container -->
    </section><!-- /.work-process-one -->
<?php endif; ?>