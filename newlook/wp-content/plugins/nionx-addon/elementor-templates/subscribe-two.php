<?php if ('layout_two' == $settings['layout_type']) : ?>
  <section class="cta-three">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="cta-three__left wow fadeInUp" data-wow-delay="500ms">
            <div class="cta-three__image">
              <?php nionx_elementor_rendered_image($settings, 'layout_two_image'); ?>
            </div><!-- /.cta-three__content__image -->
            <div class="cta-three__content">
              <h2 class="cta-three__content__title"><?php echo wp_kses($settings['layout_two_title'], 'nionx_allowed_tags'); ?></h2><!-- /.cta-three__content__title -->
              <p class="cta-three__content__text"><?php echo wp_kses($settings['layout_two_sub_title'], 'nionx_allowed_tags'); ?></p><!-- /.cta-three__content__text -->
            </div><!-- /.cta-three__content__text -->
          </div><!-- /.cta-two__content -->
        </div><!-- /.col-md-6 -->
        <div class="col-lg-6">
          <form action="#" data-url="<?php echo esc_html($settings['mailchimp_url']); ?>" class="cta-three__form wow fadeInUp mc-form" data-wow-delay="700ms">
            <input type="email" name="EMAIL" id="error-search" placeholder="<?php echo esc_attr($settings['layout_two_mc_input_placeholder']); ?>">
            <button type="submit" class="cta-three__form__btn nionx-btn nionx-btn--black" aria-label="search submit"><?php echo esc_html($settings['layout_two_btn_txt']); ?></button>
          </form>
          <div class="mc-form__response"></div><!-- /.mc-form__response -->
        </div><!-- /.col-md-6 -->
      </div><!-- /.row -->
    </div><!-- /.container -->
  </section><!-- /.cta-one -->
<?php endif; ?>