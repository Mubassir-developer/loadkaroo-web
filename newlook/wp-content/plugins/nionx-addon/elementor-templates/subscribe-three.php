<?php if ('layout_three' == $settings['layout_type']) : ?>
  <section class="cta-five">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="cta-five__left wow fadeInUp" data-wow-duration="1500ms">
            <div class="cta-five__content">
              <h2 class="cta-five__content__title"><?php echo wp_kses($settings['layout_three_title'], 'nionx_allowed_tags'); ?></h2><!-- /.cta-five__content__title -->
            </div><!-- /.cta-five__content__text -->
          </div><!-- /.cta-two__content -->
        </div><!-- /.col-md-6 -->
        <div class="col-lg-6">
          <form data-url="<?php echo esc_html($settings['mailchimp_url']); ?>" class="cta-five__form wow fadeInUp mc-form" data-wow-duration="1500ms">
            <input type="email" name="EMAIL" id="error-search" placeholder="<?php echo esc_attr($settings['layout_three_mc_input_placeholder']); ?>">
            <button type="submit" class="cta-five__form__btn nionx-btn nionx-btn--base" aria-label="search submit"><?php echo esc_html($settings['layout_three_btn_txt']); ?></button>
          </form>
          <div class="mc-form__response"></div><!-- /.mc-form__response -->
        </div><!-- /.col-md-6 -->
      </div><!-- /.row -->
    </div><!-- /.container -->
    <div class="cta-five__element">
      <?php nionx_elementor_rendered_image($settings, 'layout_three_shape'); ?>
    </div><!-- /.cta-five__element -->
  </section><!-- /.cta-five -->
<?php endif; ?>