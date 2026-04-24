<?php if ('layout_one' == $settings['layout_type']) : ?>
  <section class="cta-one">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-5">
          <div class="cta-one__left">
            <div class="cta-one__content">
              <h2 class="cta-one__content__title"><?php echo wp_kses($settings['title'], 'nionx_allowed_tags'); ?></h2><!-- /.cta-one__content__title -->
            </div><!-- /.cta-one__content__text -->
          </div><!-- /.cta-two__content -->
        </div><!-- /.col-md-6 -->
        <div class="col-lg-7">
          <form action="#" data-url="<?php echo esc_html($settings['mailchimp_url']); ?>" class="cta-one__form mc-form">
            <input type="email" name="EMAIL" id="error-search" placeholder="<?php echo esc_attr($settings['mc_input_placeholder']); ?>">
            <button type="submit" class="cta-one__form__btn nionx-btn nionx-btn--black" aria-label="search submit"><?php echo esc_html($settings['btn_txt']); ?></button>
          </form>
          <div class="mc-form__response"></div><!-- /.mc-form__response -->
        </div><!-- /.col-md-6 -->
      </div><!-- /.row -->
    </div><!-- /.container -->
  </section><!-- /.cta-one -->
<?php endif; ?>