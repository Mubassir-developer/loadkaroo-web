<?php if ('layout_two' == $settings['layout_type']) : ?>

    <section class="gallery-one">
        <div class="container">
            <div class="gallery-one__carousel nionx-owl__carousel  nionx-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                <?php foreach ($settings['layout_two_gallery_images'] as $image) :  ?>
                    <div class="item">
                        <div class="gallery-one__card">
                            <?php nionx_elementor_rendered_image($image, 'image'); ?>
                            <div class="gallery-one__card__hover">
                                <a href="<?php echo esc_url($image['image']['url']); ?>" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                </a>
                            </div><!-- /.gallery-one__card__hover -->
                        </div><!-- /.gallery-one__card -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                <?php endforeach; ?>
            </div><!-- /.gallery-one__carousel -->
        </div><!-- /.container-fluid -->
    </section><!-- /.gallery-one -->

<?php endif; ?>