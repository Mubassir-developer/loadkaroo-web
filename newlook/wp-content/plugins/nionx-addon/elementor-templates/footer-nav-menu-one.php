<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="footer-widget">
        <div class="footer-widget--links">
            <?php
            if (!empty($settings['title'])) :
                $this->add_inline_editing_attributes('title', 'none');
                nionx_elementor_rendered_content($this, 'title', 'footer-widget__title', $settings['section_title_tag_layout_one']);
            endif;

            ?>
            <?php
            foreach ($settings['nav_menus'] as $nav_menu) : ?>
                <?php wp_nav_menu(array(
                    'menu' => $nav_menu['nav_menu'],
                    'menu_class' => 'list-unstyled footer-widget__links ml-0'
                ));
                ?>
            <?php endforeach; ?>
        </div><!-- /.footer-widget -->
    </div><!-- /.footer-widget -->
<?php endif; ?>