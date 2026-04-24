<?php if ('layout_ten' == $settings['layout_type']) : ?>
	<section class="about-us-fore">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<div class="about-us-fore__content">
						<div class="about-us-fore__top">
							<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
								<?php
								if (!empty($settings['layout_ten_sec_sub_title'])) :
									$this->add_inline_editing_attributes('layout_ten_sec_sub_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_ten_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_ten']);
								endif;

								if (!empty($settings['layout_ten_sec_title'])) :
									$this->add_inline_editing_attributes('layout_ten_sec_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_ten_sec_title', 'sec-title__title', $settings['section_title_tag_layout_ten']);
								endif;
								?>
							</div><!-- /.sec-title -->
						</div><!-- /.about-us-fore__top -->
						<p class="about-us-fore__top__text  wow fadeInUp" data-wow-duration="1500ms"><?php echo wp_kses($settings['layout_ten_summary'], 'nionx_allowed_tags'); ?></p><!-- /.about-us-three__top__text -->

						<div class="about-us-fore__reature">
							<?php if (is_array($settings['layout_ten_features_list'])) : ?>
								<?php
								$i = 1;
								foreach ($settings['layout_ten_features_list'] as $item) : ?>
									<div class="about-us-fore__item wow fadeInUp" data-wow-duration="1500ms">
										<div class="about-us-fore__item__top">
											<div class="about-us-fore__item__icon">
												<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
											</div><!-- /.about-us-fore__item__item -->
											<h5 class="about-us-fore__item__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h5>
										</div><!-- /.about-us-fore__item__top -->
										<p class="about-us-fore__item__text"><?php echo wp_kses($item['content'], 'nionx_allowed_tags'); ?></p><!-- /.about-us-fore__item__text -->
									</div><!-- /.about-us-fore__item -->
								<?php
									$i++;
								endforeach; ?>
							<?php endif; ?>
						</div><!-- /.why-choose-fore__top__content -->
						<div class="about-us-fore__conversations wow fadeInUp" data-wow-duration="1500ms">
							<div class="about-us-fore__card count-box">
								<div class="circle-progress" data-options='{
								"value": 0.90,
								"size": 105,
								"thickness":12,
								"fill": "#ffffff",
								"emptyFill": "#5F2DDE"
							  }'>
									<div class="about-us-fore__card__count">
										<span class="count-text" data-stop="<?php echo esc_attr($settings['layout_ten_progressbar_count']['size']); ?>" data-speed="1000"></span>
										<span>%</span>
									</div><!-- /.benefit-one__left__card__count -->
								</div><!-- /.cercle -->
								<p class="about-us-fore__card__text"><?php echo wp_kses($settings['layout_ten_progressbar_title'], 'nionx_allowed_tags'); ?></p><!-- /.benefit-one__left__text -->
							</div><!-- /.benefit-one__left__card -->

							<div class="about-us-fore__link">
								<ul class="about-us-fore__list list-unstyled ml-0">
									<?php
									$i = 1;
									foreach ($settings['layout_ten_checklist_list'] as $item) : ?>
										<li class="about-us-fore__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo esc_html($item['title']); ?></li>
									<?php
										$i++;
									endforeach; ?>
								</ul>
								<?php if (!empty($settings['layout_ten_button_label'])) : ?>
									<a href="<?php echo esc_url($settings['layout_ten_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_ten_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="about-us-fore__btn nionx-btn nionx-btn--black">
										<?php echo esc_html($settings['layout_ten_button_label']); ?>
									</a>
								<?php endif; ?>
							</div><!-- /.about-us-fore__link -->
						</div><!-- /.about-us-fore__convarstions -->
					</div><!-- /.about-three__content -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="about-us-fore__thumb wow fadeInUp" data-wow-duration="2000ms">
						<?php nionx_elementor_rendered_image($settings, 'layout_ten_image'); ?>
						<div class="about-us-fore__thumb__box">
							<span class="about-us-fore__thumb__box__text"><?php echo wp_kses($settings['layout_ten_image_caption'], 'nionx_allowed_tags'); ?></span>
						</div><!-- /.about-us-fore__thumb__award -->
					</div><!-- /.about-us-fore__thumb -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.about-three -->
<?php endif; ?>