<?php if ('layout_three' == $settings['layout_type']) : ?>
    <!--Brand three Start-->
    <div class="client-carousel client-carousel-one">
        <div class="container">
            <div class="client-carousel__one nionx-owl__carousel owl-theme owl-carousel" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                <?php foreach ($settings['sponsor_images'] as $image) : ?>
                    <div class="client-carousel__one__item">
                        <?php nionx_elementor_rendered_image($image, 'image') ?>
                    </div><!-- /.owl-slide-item-->
                <?php endforeach; ?>
            </div><!-- /.thm-owl__slider -->
        </div><!-- /.container -->
    </div><!-- /.client-carousel -->

    <!--Brand three End-->
<?php endif; ?>