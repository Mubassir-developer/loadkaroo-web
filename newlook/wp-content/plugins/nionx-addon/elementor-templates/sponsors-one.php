<?php if ('layout_one' == $settings['layout_type']) : ?>
    <div class="client-carousel client-carousel--base ">
        <div class="container">
            <div class="client-carousel__top text-center">
                <h3 class="client-carousel__title"><?php echo wp_kses($settings['sec_title'], 'nionx_allowed_tags'); ?></h3>
            </div>

            <div class="client-carousel__two nionx-owl__carousel owl-theme owl-carousel" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                <?php foreach ($settings['sponsor_images'] as $image) : ?>
                    <div class="client-carousel__one__item">
                        <?php nionx_elementor_rendered_image($image, 'image') ?>
                    </div><!-- /.owl-slide-item-->
                <?php endforeach; ?>
            </div><!-- /.thm-owl__slider -->
        </div><!-- /.container -->
    </div><!-- /.client-carousel -->
<?php endif; ?>