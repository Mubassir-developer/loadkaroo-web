<?php if ('layout_eight' == $settings['layout_type']) : ?>
	<section class="why-choose-fore">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="why-choose-fore__content">
						<div class="sec-title text-left wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php
							if (!empty($settings['layout_eight_sec_sub_title'])) :
								$this->add_inline_editing_attributes('layout_eight_sec_sub_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_eight_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_eight']);
							endif;

							if (!empty($settings['layout_eight_sec_title'])) :
								$this->add_inline_editing_attributes('layout_eight_sec_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_eight_sec_title', 'sec-title__title', $settings['section_title_tag_layout_eight']);
							endif;
							?>
						</div><!-- /.sec-title -->
						<p class="why-choose-fore__content__text  wow fadeInUp" data-wow-duration="1500ms"><?php echo wp_kses($settings['layout_eight_summary'], 'nionx_allowed_tags'); ?></p><!-- /.why-choose-fore__content__text -->

						<div class="why-choose-fore__item">
							<?php if (is_array($settings['layout_eight_features_list'])) : ?>
								<?php foreach ($settings['layout_eight_features_list'] as $item) : ?>
									<div class="why-choose-fore__reature  wow fadeInUp" data-wow-duration="1500ms">
										<div class="why-choose-fore__reature__icon">
											<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
										</div><!-- /.why-choose-fore__reature__item -->
										<div class="why-choose-fore__reature__content">
											<h5 class="why-choose-fore__reature__title"><?php echo esc_html($item['title']); ?></h5>
											<p class="why-choose-fore__reature__text"><?php echo esc_html($item['summary']); ?></p><!-- /.why-choose-fore__reature__text -->
										</div><!-- /.why-choose-fore__reature__content -->
									</div><!-- /.why-choose-fore__reature -->
								<?php endforeach; ?>
							<?php endif; ?>
						</div><!-- /.why-choose-fore__top__content -->
						<?php if (!empty($settings['layout_eight_button_label'])) : ?>
							<a href="<?php echo esc_url($settings['layout_eight_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_eight_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="why-choose-fore__content__btn nionx-btn nionx-btn--base  wow fadeInUp" data-wow-duration="1500ms">
								<?php echo esc_html($settings['layout_eight_button_label']); ?>
							</a>
						<?php endif; ?>
					</div><!-- /.why-choose-fore__content -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="why-choose-fore__right  wow fadeInUp" data-wow-duration="1500ms">
						<div class="why-choose-fore__image">
							<div class="why-choose-fore__image__item">
								<?php nionx_elementor_rendered_image($settings, 'layout_eight_image_one'); ?>
							</div><!-- /.why-choose-fore__image__item -->
						</div><!-- /.why-choose-fore__image -->
						<div class="why-choose-fore__image--two">
							<div class="why-choose-fore__image__item">
								<?php nionx_elementor_rendered_image($settings, 'layout_eight_image_two'); ?>
							</div><!-- /.why-choose-fore__image__item -->
							<div class="why-choose-fore__image__item">
								<?php nionx_elementor_rendered_image($settings, 'layout_eight_image_three'); ?>
							</div><!-- /.why-choose-fore__image__item -->
						</div><!-- /.why-choose-fore__image--two -->
					</div><!-- /.why-choose-fore__right -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.roe -->
		</div><!-- /.container -->
	</section><!-- /.why-choose-fore -->
<?php endif; ?>