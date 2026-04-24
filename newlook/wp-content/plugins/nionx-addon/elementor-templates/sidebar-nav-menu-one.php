<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="service-sidebar__single  wow fadeInUp" data-wow-delay='500ms'>
        <?php
        if (!empty($settings['title'])) :
            $this->add_inline_editing_attributes('title', 'none');
            nionx_elementor_rendered_content($this, 'title', 'service-sidebar__title', $settings['widget_title_tag_layout_one']);
        endif;
        ?>
        <?php if (is_array($settings['nav_items'])) : ?>
            <ul class="list-unstyled service-sidebar__nav ml-0">
                <?php foreach ($settings['nav_items'] as $nav_menu) : ?>
                    <li class="<?php echo esc_attr($nav_menu['active_status'] == 'yes' ? 'current' : ''); ?>"><a href="<?php echo esc_url($nav_menu['url']['url']); ?>" <?php esc_attr(!empty($nav_menu['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($nav_menu['title'], 'nionx_allowed_tags'); ?></a></li>
                <?php endforeach; ?>
            </ul><!-- /.list-unstyled service-sidebar__nav -->
        <?php endif; ?>
    </div><!-- /.service-sidebar__single -->
<?php endif; ?>