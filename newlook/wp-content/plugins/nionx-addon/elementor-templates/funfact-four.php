<?php if ('layout_four' == $settings['layout_type']) : ?>
    <div class="funfact-fore">
        <div class="container">
            <div class="row">
                <?php
                foreach ($settings['funfact_list_four'] as $index => $item) :
                ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                        <div class="funfact-fore__item count-box wow fadeInUp" data-wow-duration="1000ms">
                            <div class="circle-progress" data-options='{
						"value": 1,
						"size": 270,
						"thickness":30,
						"fill": "<?php echo esc_attr($item['color']); ?>",
						"emptyFill": "<?php echo esc_attr($item['empty_color']); ?>"
					  }'>
                                <div class="funfact-fore__inner">
                                    <div class="funfact-fore__count">
                                        <?php if (!empty($item['symbol_one'])) : ?>
                                            <span><?php echo esc_html($item['symbol_one']); ?></span>
                                        <?php endif; ?>
                                        <span class="count-text" data-stop="<?php echo esc_attr($item['number']); ?>" data-speed="1500"></span>
                                        <?php if (!empty($item['symbol_two'])) : ?>
                                            <span><?php echo esc_html($item['symbol_two']); ?></span>
                                        <?php endif; ?>
                                    </div><!-- /.benefit-one__left__card__count -->
                                    <p class="funfact-fore__text"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></p><!-- /.benefit-one__left__text -->
                                </div><!-- / -->

                            </div><!-- /.cercle -->
                        </div><!-- /.funfact-fore__item -->
                    </div><!-- /.col-lg-3 col-md-3 -->
                <?php endforeach; ?>

            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.funfact-fore -->
<?php endif; ?>