<?php if ('layout_five' == $settings['layout_type']) : ?>
    <!--Contact Page Start-->
    <section class="contact-page">
        <div class="container">
            <div class="section-title text-center">
                <?php
                if (!empty($settings['layout_five_sec_sub_title'])) :
                    $this->add_inline_editing_attributes('layout_five_sec_sub_title', 'none');
                    nionx_elementor_rendered_content($this, 'layout_five_sec_sub_title', 'section-title__tagline', $settings['section_sub_title_tag_layout_five']);
                endif;

                if (!empty($settings['layout_five_sec_title'])) :
                    $this->add_inline_editing_attributes('layout_five_sec_title', 'none');
                    nionx_elementor_rendered_content($this, 'layout_five_sec_title', 'section-title__title', $settings['section_title_tag_layout_five']);
                endif;
                ?>
            </div>
            <div class="contact-page__form-box">
                <?php echo str_replace("<br />", "", trim(do_shortcode('[contact-form-7 id="' . $settings['layout_five_select_wpcf7_form'] . '" ]'))); ?>
            </div>
        </div>
    </section>
    <!--Contact Page End-->
<?php endif; ?>