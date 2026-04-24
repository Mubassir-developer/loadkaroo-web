<?php if ('layout_nine' == $settings['layout_type']) : ?>
	<section class="benefit-one">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<div class="benefit-one__left  wow fadeInUp" data-wow-duration="1500ms">
						<div class="benefit-one__left__image">
							<?php nionx_elementor_rendered_image($settings, 'layout_nine_image'); ?>
						</div><!-- /.benefit-one__left__image -->
						<div class="benefit-one__left__card count-box">
							<div class="circle-progress" data-options='{
							"value": 0.85,
							"size": 82,
							"thickness":10,
							"fill": "#5F2DDE",
							"emptyFill": "#ffffff"
						  }'> </div><!-- /.cercle -->
							<div class="benefit-one__left__card__count">
								<span class="count-text" data-stop="<?php echo esc_attr($settings['layout_nine_progressbar_count']['size']); ?>" data-speed="1000"></span>
								<span>%</span>
							</div><!-- /.benefit-one__left__card__count -->
							<p class="benefit-one__left__text"><?php echo wp_kses($settings['layout_nine_image_caption'], 'nionx_allowed_tags'); ?></p><!-- /.benefit-one__left__text -->
						</div><!-- /.benefit-one__left__card -->
					</div><!-- /.benefit-one__left -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="benefit-one__right">
						<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php
							if (!empty($settings['layout_nine_sec_sub_title'])) :
								$this->add_inline_editing_attributes('layout_nine_sec_sub_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_nine_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_nine']);
							endif;

							if (!empty($settings['layout_nine_sec_title'])) :
								$this->add_inline_editing_attributes('layout_nine_sec_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_nine_sec_title', 'sec-title__title', $settings['section_title_tag_layout_nine']);
							endif;
							?>
						</div><!-- /.sec-title -->

						<div class="tabs-box">
							<?php if (is_array($settings['layout_nine_features_list'])) : ?>
								<div class="benefit-one__right__tab  wow fadeInUp" data-wow-duration="1500ms">
									<div class="benefit-one__right__tab__link tab-link">
										<?php
										$i = 1;
										foreach ($settings['layout_nine_features_list'] as $item) : ?>
											<button data-tab="#research<?php echo esc_attr($i); ?>" class="benefit-one__right__tab__link__item tab-btn <?php echo esc_attr($i == 1 ? 'active-btn' : ''); ?>"><?php echo esc_html($item['title']); ?></button>
										<?php $i++;
										endforeach; ?>
									</div><!-- /.benefit-one__right__tab__link -->
								</div><!-- /.benefit-one__right__tab -->
							<?php endif; ?>
							<?php if (is_array($settings['layout_nine_features_list'])) : ?>
								<div class="tabs-content">
									<?php
									$i = 1;
									foreach ($settings['layout_nine_features_list'] as $item) : ?>
										<div class="item fadeInUp animated tab <?php echo esc_attr($i == 1 ? 'active-tab' : ''); ?>" id="research<?php echo esc_attr($i); ?>">
											<div class="benefit-one__features">
												<div class="benefit-one__features__item">
													<div class="benefit-one__features__item__icon">
														<?php \Elementor\Icons_Manager::render_icon($item['icon_one'], ['aria-hidden' => 'true'], 'i'); ?>
													</div><!-- /.benefit-one__features__item__icon -->
													<div class="benefit-one__features__item__content">
														<h3 class="benefit-one__features__item__title"><?php echo esc_html($item['icon_one_title']); ?></h3><!-- /.benefit-one__features__item__title -->
													</div><!-- /.benefit-one__features__item__content -->
												</div><!-- /.benefit-one__features__item -->

												<div class="benefit-one__features__item">
													<div class="benefit-one__features__item__icon">
														<?php \Elementor\Icons_Manager::render_icon($item['icon_two'], ['aria-hidden' => 'true'], 'i'); ?>
													</div><!-- /.benefit-one__features__item__icon -->
													<div class="benefit-one__features__item__content">
														<h3 class="benefit-one__features__item__title"><?php echo esc_html($item['icon_two_title']); ?></h3><!-- /.benefit-one__features__item__title -->
													</div><!-- /.benefit-one__features__item__content -->
												</div><!-- /.benefit-one__features__item -->
											</div><!-- /.benefit-one__features__item -->
											<ul class="benefit-one__list list-unstyled ml-0">
												<?php echo wp_kses($item['checklist'], 'nionx_allowed_tags'); ?>
											</ul><!-- /.benefit-one__list -->
										</div><!-- /.item -->
									<?php
										$i++;
									endforeach; ?>
								</div><!-- /.tabs-content -->
							<?php endif; ?>
						</div><!-- /.tabs-box -->
					</div><!-- /.benefit-one__left -->
				</div><!-- /.col-mg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
		<div class="benefit-one__element">
			<?php nionx_elementor_rendered_image($settings, 'layout_nine_shape_one'); ?>
		</div><!-- /.benefit-one__element -->
		<div class="benefit-one__element-two">
			<?php nionx_elementor_rendered_image($settings, 'layout_nine_shape_two'); ?>
		</div><!-- /.benefit-one__element -->
	</section><!-- /.benefit-one -->
<?php endif; ?>