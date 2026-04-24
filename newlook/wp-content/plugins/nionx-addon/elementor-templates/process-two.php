<?php if ('layout_two' == $settings['layout_type']) : ?>
    <section class="work-process-two">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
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
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
            <div class="row">
                <div class="col-12">
                    <div class="work-process-two__inner">
                        <?php foreach ($settings['layout_two_process_list'] as $index => $item) :  ?>
                            <div class="work-process-two__item wow fadeInUp" data-wow-duration="1500ms">
                                <div class="work-process-two__item__top">
                                    <div class="work-process-two__item__number"></div><!-- /.work-process-two__item__icon -->
                                    <<?php echo esc_attr($item['process_title_tag_layout_two']); ?> class="work-process-two__item__title">
                                        <?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?>
                                    </<?php echo esc_attr($item['process_title_tag_layout_two']); ?>><!-- /.work-process-two__item__title -->
                                    <div class="work-process-two__item__top__shape">
                                        <?php nionx_elementor_rendered_image($item, 'image'); ?>
                                    </div><!-- /.work-process-two__item__top__shape -->
                                </div><!-- /.work-process-two__item__top -->
                                <div class="work-process-two__item__content">
                                    <p class="work-process-two__item__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p><!-- /.work-process-two__text -->
                                </div><!-- /.work-process-two__content -->
                            </div><!-- /.work-process-two__item -->
                        <?php endforeach; ?>
                    </div><!-- /.work-process-two__inner -->
                </div><!-- /.col-lg-4 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- / -->
<?php endif; ?>