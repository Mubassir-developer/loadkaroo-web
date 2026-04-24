<?php if ('layout_one' === $settings['layout_type']) : ?>
    <section class="error-404">
        <div class="container">
            <div class="error-404__thumb wow fadeInUp" data-wow-duration="1500ms">
                <div class="error-404__thumb__item">
                    <?php nionx_elementor_rendered_image($settings, 'shape_one'); ?>
                </div><!-- /.error-404__thumb__item -->
                <div class="error-404__thumb__item__moon">
                    <?php nionx_elementor_rendered_image($settings, 'shape_two'); ?>
                </div><!-- /.error-404__thumb__item__moon -->
                <div class="error-404__thumb__item__earth">
                    <?php nionx_elementor_rendered_image($settings, 'shape_three'); ?>
                </div><!-- /.error-404__thumb__item__moon -->
                <div class="error-404__thumb__item__roket">
                    <?php nionx_elementor_rendered_image($settings, 'shape_four'); ?>
                </div><!-- /.error-404__thumb__item__moon -->
            </div><!-- /.error-404__title -->
            <<?php echo esc_attr($settings['title_tag_layout_one']); ?> class="error-404__sub-title  wow fadeInUp" data-wow-duration="1500ms">
                <?php echo wp_kses($settings['title'], 'nionx_allowed_tags'); ?>
            </<?php echo esc_attr($settings['title_tag_layout_one']); ?>><!-- /.error-404__title -->
            <p class="error-404__text  wow fadeInUp" data-wow-duration="1500ms"><?php echo wp_kses($settings['sub_title'], 'nionx_allowed_tags'); ?></p><!-- /.error-404__text -->
            <form action="<?php echo esc_url(home_url()); ?>" class="error-404__search">
                <input type="text" id="error-search" placeholder="<?php echo esc_attr($settings['search_place_holder']); ?>">
                <button type="submit" class="error-404__search__btn" aria-label="<?php echo esc_attr($settings['search_place_holder']); ?>">
                    <span><i class="icon-search"></i></span>
                </button>
            </form><!-- /.error-404__search -->
            <div class="error-404__btns">
                <a href="<?php echo esc_url($settings['button_url']['url']); ?>" <?php esc_attr(!empty($settings['button_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn nionx-btn--base"><span>
                        <?php echo esc_html($settings['button_label']); ?>
                    </span>
                </a>
            </div><!-- /.error-404__btns -->
        </div><!-- /.container -->
    </section><!-- /.error-404 -->
<?php endif; ?>