<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="service-details__single">
        <?php
        if (!empty($settings['title'])) :
            $this->add_inline_editing_attributes('title', 'none');
            nionx_elementor_rendered_content($this, 'title', 'service-details__title', $settings['title_tag_layout_one']);
        endif;
        ?>
        <ul class="list-unstyled service-details__process ml-0">
            <?php
            foreach ($settings['layout_one_icon_box'] as $key => $item) :
            ?>
                <li class="service-details__process__item">
                    <div class="service-details__process__icon">
                        <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
                    </div><!-- /.service-details__process__top -->
                    <<?php echo esc_attr($item['title_tag_layout_one']); ?> class="service-details__process__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></<?php echo esc_attr($item['title_tag_layout_one']); ?>><!-- /.service-details__process__title -->
                    <!-- /.service-details__process__text -->
                </li>
            <?php endforeach; ?>
        </ul><!-- /.list-unstyled service-details__process -->
    </div><!-- /.service-details__single-->
<?php endif; ?>