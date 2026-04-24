<?php if ('layout_six' == $settings['layout_type']) : ?>
	<section class="our-benefit-one">
		<div class="container">
			<div class="row">
				<div class="col-lg-4">
					<div class="our-benefit-one__top wow fadeInLeft" data-wow-delay="500ms">
						<div class="our-benefit-one__top__thumb">
							<?php nionx_elementor_rendered_image($settings, 'layout_six_image_one'); ?>
						</div><!-- /.our-benefit-one__top__thumb -->
					</div><!-- /.our-benefit-one__left -->
				</div><!-- /.col-lg-4 -->
				<div class="col-lg-8">
					<div class="our-benefit-one__top wow fadeInRight" data-wow-delay="500ms">
						<div class="our-benefit-one__top__content">
							<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
								<?php
								if (!empty($settings['layout_six_sec_sub_title'])) :
									$this->add_inline_editing_attributes('layout_six_sec_sub_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_six_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_six']);
								endif;

								if (!empty($settings['layout_six_sec_title'])) :
									$this->add_inline_editing_attributes('layout_six_sec_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_six_sec_title', 'sec-title__title', $settings['section_title_tag_layout_six']);
								endif;
								?>
							</div><!-- /.sec-title -->
							<p class="our-benefit-one__top__content__text"><?php echo wp_kses($settings['layout_six_summary'], 'nionx_allowed_tags'); ?> </p><!-- /.our-benefit-one__top__text -->
						</div><!-- /.our-benefit-one__top__content -->
					</div><!-- /.our-benefit-one__top -->
				</div><!-- /.col-lh-8 -->

				<div class="col-lg-6">
					<div class="our-benefit-one__bottom wow fadeInLeft" data-wow-delay="500ms">
						<div class="our-benefit-one__bottom__thumb">
							<?php nionx_elementor_rendered_image($settings, 'layout_six_image_two'); ?>
						</div><!-- /.our-benefit-one__top__thumb -->
					</div><!-- /.our-benefit-one__bottom -->
				</div><!-- /.col-lg-5 -->

				<div class="col-lg-6">
					<div class="our-benefit-one__bottom wow fadeInRight" data-wow-delay="500ms">
						<div class="our-benefit-one__bottom__content">
							<?php foreach ($settings['layout_six_feature_list'] as $item) : ?>
								<div class="our-benefit-one__reature">
									<div class="our-benefit-one__reature__icon">
										<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
									</div><!-- /.our-benefit-one__reature__item -->
									<h5 class="our-benefit-one__reature__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?> </h5>
								</div><!-- /.our-benefit-one__reature -->
							<?php endforeach; ?>
						</div><!-- /.our-benefit-one__top__content -->

						<ul class="our-benefit-one__bottom__list list-unstyled">
							<?php foreach ($settings['layout_six_checklist_list'] as $item) : ?>
								<li class="our-benefit-one__bottom__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></li><!-- /.about-two__list__item -->
							<?php endforeach; ?>
						</ul>
						<?php if (!empty($settings['layout_six_button_url']['url'])) : ?>
							<a href="<?php echo esc_url($settings['layout_six_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_six_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="our-benefit-one__bottom__btn nionx-btn nionx-btn--black wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
								<?php echo esc_html($settings['layout_six_button_label']); ?>
							</a>
						<?php endif; ?>
					</div><!-- /.our-benefit-one__top -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->

		</div><!-- /.container -->
	</section><!-- /.our-benefit-one -->
<?php endif; ?>