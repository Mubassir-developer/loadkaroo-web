<?php if ('layout_two' == $settings['layout_type']) : ?>
    <div class="row cus-row">
        <?php
        foreach ($settings['layout_two_icon_box'] as $key => $item) :
        ?>
            <div class="col-xl-3 col-lg-6 col-md-3">
                <div class="services-details__box text-center">
                    <div class="services-details__box__icon icon-svg-large">
                        <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true', 'class' => ' '], 'span'); ?>
                    </div>
                    <?php
                    if (!empty($item['title'])) :
                        nionx_basic_rendered_content($this, $item,  'title', 'services-details__box__title', $item['title_tag_layout_two']);
                    endif;
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>