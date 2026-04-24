<?php if ('layout_three' == $settings['layout_type']) : ?>
    <section class="package-page">
        <div class="container">
            <div class="package-page__carousel nionx-owl__carousel nionx-owl__carousel--with-shadow nionx-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
                <?php foreach ($settings['layout_three_pricing_list'] as $index => $item) :  ?>
                    <div class="item">
                        <div class="package-card price wow fadeInUp" data-wow-duration='300ms'>
                            <div class="package-card__head">
                                <h3 class="package-card__head__title"><?php echo wp_kses($item['plan_title'], 'nionx_allowed_tags'); ?></h3><!-- /.package-card__head__title -->
                                <div class="package-card__head__price"><?php echo wp_kses($item['price'], 'nionx_allowed_tags'); ?><span class="package-card__head__price__month"><?php echo wp_kses($item['tag_line'], 'nionx_allowed_tags'); ?></span></div><!-- /.package-card__head__price -->
                            </div><!-- /.package-card__head -->
                            <div class="package-card__body">
                                <div class="package-card__content">
                                    <ul class="package-card__content__list list-unstyled">
                                        <?php echo wp_kses($item['service_list'], 'nionx_allowed_tags'); ?>
                                    </ul><!-- /.package-card__content__item -->
                                    <?php if (!empty($item['button_label'])) : ?>
                                        <div class="package-card__content__link">
                                            <a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn nionx-btn--black">
                                                <?php echo esc_html($item['button_label']); ?>
                                            </a>
                                        </div><!-- /.package-card__content__link -->
                                    <?php endif; ?>
                                </div><!-- /.package-card__content -->
                            </div><!-- /.package-card__body -->
                        </div><!-- /.package-card -->
                    </div><!-- /.item -->
                <?php endforeach; ?>
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.package-page -->
<?php endif; ?>