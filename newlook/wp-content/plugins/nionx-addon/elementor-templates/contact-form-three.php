<?php if ('layout_three' == $settings['layout_type']) : ?>
    <section class="contact-three">
        <div class="contact-three__bg" style="background-image: url(<?php echo esc_url($settings['layout_three_shape']['url']); ?>);"></div><!-- /.contact-three__bg -->
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="contact-three__image wow fadeInLeft" data-wow-duration="1500ms">
                        <?php nionx_elementor_rendered_image($settings, 'layout_three_image'); ?>
                    </div><!-- /.contact-three__image -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="contact-three__top">
                        <div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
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
                    </div><!-- /.contact-three__form -->
                    <?php echo str_replace("<br />", "", trim(do_shortcode('[contact-form-7 id="' . $settings['layout_three_select_wpcf7_form'] . '" ]'))); ?>
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.contact-three -->
<?php endif; ?>