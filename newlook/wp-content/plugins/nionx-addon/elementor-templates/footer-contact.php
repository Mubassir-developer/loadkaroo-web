<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="footer-widget">
        <div class="footer-widget--about">
            <?php
            if (!empty($settings['title'])) :
                $this->add_inline_editing_attributes('title', 'none');
                nionx_elementor_rendered_content($this, 'title', 'footer-widget__title', $settings['title_tag_layout_one']);
            endif;

            ?>
            <ul class="list-unstyled footer-widget__info ml-0">
                <li class="footer-widget__info__item"> <span class="footer-widget__text"><?php echo wp_kses($settings['summary'], 'nionx_allowed_tags'); ?></span></li>
                <?php
                foreach ($settings['footer_contact_list'] as $index => $item) :
                ?>
                    <li class="footer-widget__info__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo wp_kses($item['content'], 'nionx_allowed_tags'); ?></li>
                <?php endforeach; ?>
            </ul><!-- /.list-unstyled -->
        </div>
    </div><!-- /.footer-widget -->
<?php endif; ?>