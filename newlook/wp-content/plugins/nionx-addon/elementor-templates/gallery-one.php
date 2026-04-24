<?php if ('layout_one' == $settings['layout_type']) : ?>

    <section class="gallery-one">
        <div class="container">
            <div class="row masonry-layout">
                <?php foreach ($settings['gallery_images'] as $image) : ?>
                    <div class="col-md-6 <?php echo esc_attr($image['col']); ?>">
                        <div class="gallery-one__card wow fadeInUp" data-wow-duration="1500ms">
                            <?php nionx_elementor_rendered_image($image, 'image'); ?>
                            <div class="gallery-one__card__hover">
                                <a href="<?php echo esc_url($image['image']['url']); ?>" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                </a>
                            </div><!-- /.gallery-one__card__hover -->
                        </div><!-- /.gallery-one__card -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                <?php endforeach ?>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </section><!-- /.gallery-one -->
<?php endif; ?>