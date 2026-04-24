<?php if ('layout_one' == $settings['layout_type']) : ?>
  <div class="footer-widget footer-widget__right">
    <?php
    if (!empty($settings['title'])) :
      $this->add_inline_editing_attributes('title', 'none');
      nionx_elementor_rendered_content($this, 'title', 'footer-widget__title', $settings['title_tag_layout_one']);
    endif;

    ?>
    <form data-url="<?php echo esc_html($settings['mailchimp_url']); ?>" class="footer-widget__newsletter mc-form">
      <input type="email" name="EMAIL" placeholder="<?php echo esc_attr($settings['mc_input_placeholder']); ?>">
      <button type="submit" class="nionx-btn nionx-btn--base"><?php echo esc_html($settings['btn_label']); ?><span class="sr-only"><?php echo esc_html($settings['btn_label']); ?></span></button>
    </form><!-- /.footer-widget__newsletter mc-form -->
    <div class="mc-form__response"></div><!-- /.mc-form__response -->
  </div><!-- /.footer-widget -->
<?php endif; ?>