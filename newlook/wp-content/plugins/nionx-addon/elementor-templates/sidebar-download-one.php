<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="services-details__document">
        <div class="services-details__document__icon">
            <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true', 'class' => ' '], 'span'); ?>
        </div>
        <<?php echo esc_attr($settings['title_tag_layout_one']); ?> class="services-details__document__title">
            <?php
            if (!empty($settings['title'])) :
                nionx_basic_rendered_content($this, $settings,  'title', '', 'a');
            endif;
            ?>
        </<?php echo esc_attr($settings['title_tag_layout_one']); ?>>
        <p class="services-details__document__text"><?php echo esc_html($settings['file_size']); ?></p>
    </div><!-- /.service-widget -->
<?php endif; ?>