<?php if ('layout_three' == $settings['layout_type']) : ?>

    <section class="funfact-three">
        <div class="container">
            <div class="row">
                <?php
                foreach ($settings['funfact_list_three'] as $index => $item) :
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="funfact-three__item count-box  wow fadeInUp" data-wow-duration="1000ms">
                            <div class="funfact-three__item__thumb">
                                <?php nionx_elementor_rendered_image($item, 'image'); ?>
                            </div><!-- /.funfact-three__item__thumb -->
                            <h2 class="funfact-three__item__count">
                                <?php if (!empty($item['symbol_one'])) : ?>
                                    <span><?php echo esc_html($item['symbol_one']); ?></span>
                                <?php endif; ?>
                                <span class="funfact-three__item__count__item count-text" data-stop="<?php echo esc_attr($item['number']); ?>" data-speed="1500"></span>
                                <?php if (!empty($item['symbol_two'])) : ?>
                                    <span><?php echo esc_html($item['symbol_two']); ?></span>
                                <?php endif; ?>
                            </h2><!-- /.funfact-three__item__count -->
                            <p class="funfact-three__item__text"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></p><!-- /.funfact-three__item__text -->
                        </div><!-- /.funfact-three__item -->
                    </div><!-- /.col-lg-3 col-md-3 col-sm-6 -->
                <?php endforeach; ?>
            </div><!-- /.row -->
        </div><!-- /.container -->
        <div class="funfact-three__element">
            <?php nionx_elementor_rendered_image($settings, 'layout_three_shape_one'); ?>
        </div><!-- /.funfact-three__element -->
        <div class="funfact-three__cercle">
            <?php nionx_elementor_rendered_image($settings, 'layout_three_shape_two'); ?>
        </div><!-- /.funfact-three__element -->
    </section><!-- /.funfact-three -->

<?php endif; ?>