<?php if ('layout_three' == $settings['layout_type']) : ?>
    <section class="gallery-one">
        <div class="container">
            <?php if ('yes' == $settings['layout_three_enable_filter']) : ?>
                <div class="text-center">
                    <ul class="list-unstyled post-filter gallery-one__filter__list ml-0">
                        <li class="active" data-filter=".filter-item"><span class="nionx-btn"><?php esc_html_e('All', 'nionx-addon'); ?></span></li>
                        <?php foreach ($settings['layout_three_projects_filter'] as $item) :  ?>
                            <li data-filter=".<?php echo esc_attr($item['slug']); ?>"><span class="nionx-btn"><?php echo esc_html($item['name']); ?></span></li>
                        <?php endforeach; ?>
                    </ul><!-- /.list-unstyledf -->
                </div><!-- /.text-center -->
            <?php endif; ?>
            <div class="row masonry-layout filter-layout">
                <?php foreach ($settings['gallery_list_three'] as $index => $item) :

                ?>
                    <div class="col-md-6 <?php echo esc_attr($item['col']); ?> filter-item <?php echo esc_attr($item['slug']); ?>">
                        <div class="gallery-one__card">
                            <?php nionx_elementor_rendered_image($item, 'image'); ?>

                            <div class="gallery-one__card__hover">
                                <a href="<?php echo esc_url($item['image']['url']); ?>" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                </a>
                            </div><!-- /.gallery-one__card__hover -->
                        </div><!-- /.gallery-one__card -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                <?php endforeach; ?>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </section><!-- /.gallery-one -->
<?php endif; ?>