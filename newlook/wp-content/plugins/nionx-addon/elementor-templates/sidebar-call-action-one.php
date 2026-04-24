<?php if ('layout_one' === $settings['layout_type']) : ?>
    <div class="service-sidebar__single  wow fadeInUp" data-wow-delay='500ms'>
        <div class="service-sidebar__contact">
            <?php
            if (!empty($settings['title'])) :
                nionx_basic_rendered_content($this, $settings,  'title', 'service-sidebar__contact-title', $settings['title_tag_layout_one']);
            endif;
            ?>
            <?php if (!empty($settings['button_url']['url'])) : ?>
                <div class="service-sidebar__contact-btn">
                    <a href="<?php echo esc_url($settings['button_url']['url']); ?>" <?php esc_attr(!empty($settings['button_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn nionx-btn--black">
                        <?php echo esc_html($settings['button_label']); ?>
                    </a>
                </div><!-- /.service-sidebar__contact__icon -->
            <?php endif; ?>
            <div class="service-sidebar__contact-image">
                <?php nionx_elementor_rendered_image($settings, 'image'); ?>
            </div>
            <div class="service-sidebar__contact-angle">
                <?php nionx_elementor_rendered_image($settings, 'shape'); ?>
            </div>
        </div><!-- /.service-sidebar__contact -->
    </div>
<?php endif; ?>