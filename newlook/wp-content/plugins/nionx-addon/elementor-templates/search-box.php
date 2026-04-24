<?php if ('layout_one' === $settings['layout_type']) : ?>

    <section class="faq-page-search">
        <div class="container">
            <div class="faq-page-search__inner wow fadeInUp" data-wow-duration="1500ms">
                <div class="faq-page-search__inner__logo">
                    <?php nionx_elementor_rendered_image($settings, 'logo'); ?>
                </div><!-- /.faq-page-search__inner__logo -->
                <div class="row">
                    <div class="col-lg-12">
                        <?php
                        if (!empty($settings['sec_title'])) :
                            $this->add_inline_editing_attributes('sec_title', 'none');
                            nionx_elementor_rendered_content($this, 'sec_title', 'faq-page-search__title', $settings['section_title_tag_layout_one']);
                        endif;
                        ?>
                        <form action="<?php echo esc_url(home_url()); ?>" method="get" class="faq-page-search__form">
                            <input type="text" id="error-search" name="s" placeholder="Search here anything">
                            <button type="submit" class="faq-page-search__form__btn" aria-label="search submit"> <span><i class="icon-search"></i></span> </button>
                        </form><!-- /.faq-page-search__form -->
                    </div><!-- /.col-lg-12 -->
                </div><!-- /.row -->
            </div><!-- /.faq-page-search__inner -->
        </div><!-- /.container -->
    </section><!-- /.faq-page-search -->
<?php endif; ?>