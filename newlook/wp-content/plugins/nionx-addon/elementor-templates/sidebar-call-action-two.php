<?php if ('layout_two' === $settings['layout_type']) : ?>

    <div class="faq-page__contact">
        <div class="faq-page__contact__item">
            <?php
            if (!empty($settings['email_part_title'])) :
                nionx_basic_rendered_content($this, $settings,  'email_part_title', 'faq-page__contact__title email', $settings['section_title_tag_layout_two']);
            endif;
            ?>
            <div class="faq-page__contact__icon">
                <?php \Elementor\Icons_Manager::render_icon($settings['email_icon'], ['aria-hidden' => 'true', 'class' => ' '], 'i'); ?>
            </div><!-- /.faq-page__contact__icon -->
            <p class="faq-page__contact__number email"><?php echo wp_kses($settings['email_part_info_text'], 'nionx_allowed_tags'); ?> <a href="mailto:<?php echo esc_url($settings['email_address']); ?>"> <?php echo esc_html($settings['email_address']); ?></a> </p><!-- /.faq-page__contact__number -->
            <div class="shape__element">
                <?php nionx_elementor_rendered_image($settings, 'email_shape'); ?>
            </div><!-- /.shape__element -->

        </div><!-- /.faq-page__contact__item -->

        <div class="faq-page__contact__item">
            <?php
            if (!empty($settings['call_part_title'])) :
                nionx_basic_rendered_content($this, $settings,  'call_part_title', 'faq-page__contact__title call', $settings['call_title_tag_layout_two']);
            endif;
            ?>
            <div class="faq-page__contact__icon">
                <?php \Elementor\Icons_Manager::render_icon($settings['call_icon'], ['aria-hidden' => 'true', 'class' => ' '], 'i'); ?>
            </div><!-- /.faq-page__contact__icon -->
            <p class="faq-page__contact__number call"><?php echo wp_kses($settings['call_part_info_text'], 'nionx_allowed_tags'); ?><br><a href="<?php echo esc_url($settings['call_url']); ?>"><?php echo esc_html($settings['call_number']); ?></a> </p><!-- /.faq-page__contact__number -->
            <div class="shape__element">
                <?php nionx_elementor_rendered_image($settings, 'call_shape'); ?>
            </div><!-- /.shape__element -->
        </div><!-- /.faq-page__contact__item -->
    </div><!-- /.faq-page__contact -->
<?php endif; ?>