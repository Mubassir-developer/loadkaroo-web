<?php if ('layout_two' == $settings['layout_type']) : ?>

    <section class="package-page">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="sec-title text-center wow fadeInUp" data-wow-duration='300ms'>
                        <?php
                        if (!empty($settings['layout_two_sec_sub_title'])) :
                            $this->add_inline_editing_attributes('layout_two_sec_sub_title', 'none');
                            nionx_elementor_rendered_content($this, 'layout_two_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_two']);
                        endif;

                        if (!empty($settings['layout_two_sec_title'])) :
                            $this->add_inline_editing_attributes('layout_two_sec_title', 'none');
                            nionx_elementor_rendered_content($this, 'layout_two_sec_title', 'sec-title__title', $settings['section_title_tag_layout_two']);
                        endif;
                        ?>
                    </div><!-- /.sec-title -->
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
            <div class="tabs-box">
                <div class="price-page__inner  wow fadeInUp" data-wow-delay='500ms'>
                    <div class="price-page__inner__filter text-center">
                        <button data-tab="#monthly" class="price-page__inner__btn nionx-btn tab-btn--black tab-btn active-btn"><?php echo esc_html($settings['layout_two_monthly_heading']); ?></button><!-- /.price-page__inner__btn -->
                        <button data-tab="#yearly" class="price-page__inner__btn nionx-btn tab-btn--black tab-btn"><?php echo esc_html($settings['layout_two_yearly_heading']); ?></button><!-- /.price-page__inner__btn -->
                    </div><!-- /.contact-location__inner__filter -->
                </div><!-- /.price-page__inner -->
                <div class="tabs-content">
                    <div class="price-page__inner__item fadeInUp animated tab active-tab" id="monthly">
                        <div class="row gutter-y-30">
                            <?php foreach ($settings['layout_two_pricing_monthly_list'] as $index => $item) :  ?>
                                <div class="col-md-6 col-lg-4">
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
                                                <div class="package-card__content__link">
                                                    <a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn nionx-btn--black">
                                                        <?php echo esc_html($item['button_label']); ?>
                                                    </a>
                                                </div><!-- /.package-card__content__link -->
                                            </div><!-- /.package-card__content -->
                                        </div><!-- /.package-card__body -->
                                    </div><!-- /.package-card -->
                                </div><!-- /.col-md-6 col-lg-4 -->
                            <?php endforeach; ?>
                        </div><!-- /.row -->
                    </div><!-- / -->
                    <div class="price-page__inner__item fadeInUp animated tab" id="yearly">
                        <div class="row gutter-y-30">
                            <?php foreach ($settings['layout_two_pricing_yearly_list'] as $index => $item) :  ?>
                                <div class="col-md-6 col-lg-4">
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
                                </div><!-- /.col-md-6 col-lg-4 -->
                            <?php endforeach; ?>
                        </div><!-- /.row -->
                    </div><!-- / -->
                </div><!-- / -->
            </div><!-- /.tabs-box -->
        </div><!-- /.container -->
    </section><!-- /.package-page -->

<?php endif; ?>