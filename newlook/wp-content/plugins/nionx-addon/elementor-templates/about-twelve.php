<?php if ('layout_twelve' == $settings['layout_type']) : ?>
	<section class="why-choose-five">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="why-choose-five__left wow fadeInRight" data-wow-delay="500ms">
						<div class="why-choose-five__left__thumb nionx-stretch-element-inside-column">
							<?php nionx_elementor_rendered_image($settings, 'layout_twelve_image'); ?>

							<a href="<?php echo esc_url(home_url()); ?>" class="why-choose-five__left__thumb__logo">
								<?php nionx_elementor_rendered_image($settings, 'layout_twelve_logo'); ?>
							</a><!-- /.why-choose-five__left__logo -->
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="why-choose-five__right">
						<div class="why-choose-five__top">
							<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
								<?php
								if (!empty($settings['layout_twelve_sec_sub_title'])) :
									$this->add_inline_editing_attributes('layout_twelve_sec_sub_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_twelve_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_twelve']);
								endif;

								if (!empty($settings['layout_twelve_sec_title'])) :
									$this->add_inline_editing_attributes('layout_twelve_sec_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_twelve_sec_title', 'sec-title__title', $settings['section_title_tag_layout_twelve']);
								endif;
								?>
							</div><!-- /.sec-title -->
							<p class="why-choose-five__top__text wow fadeInUp" data-wow-delay="500ms"><?php echo wp_kses($settings['layout_twelve_summary'], 'nionx_allowed_tags'); ?></p><!-- /.why-choose-five__top__text -->
						</div><!-- /.why-choose-five__top -->
						<div class="why-choose-five__bottom">
							<div class="why-choose-five__feature">
								<?php
								$i = 1;
								foreach ($settings['layout_twelve_features_list'] as $index => $item) : ?>
									<div class="why-choose-five__feature__item wow fadeInUp" data-wow-duration="1500ms">
										<div class="why-choose-five__feature__item__content">
											<div class="why-choose-five__feature__item__icon">
												<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
											</div><!-- /.why-choose-five__feature__item__icon -->
											<h4 class="why-choose-five__feature__item__content__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h4><!-- /.why-choose-five__feature__item__content__title -->
										</div><!-- /.why-choose-five__feature__item__content -->
										<p class="why-choose-five__feature__item__content__text"><?php echo wp_kses($item['content'], 'nionx_allowed_tags'); ?></p><!-- /.why-choose-five__feature__item__content__text -->
									</div><!-- /.why-choose-five__feature__item -->
								<?php
									$i++;
								endforeach; ?>
							</div><!-- /.why-choose-five__item -->

							<div class="why-choose-five__video wow fadeInUp" data-wow-duration="1500ms">
								<a href="<?php echo esc_url($settings['layout_twelve_video_url']); ?>" class="why-choose-five__video__item video-popup">
									<i class="icon-play"></i>
									<?php nionx_elementor_rendered_image($settings, 'layout_twelve_video_bg_image'); ?>
									<div class="why-choose-five__box"></div>
								</a><!-- /.why-choose-five__video__item -->
							</div><!-- /.why-choose-five__video -->
						</div><!-- /.why-choose-five__bottom -->
					</div><!-- /.why-choose-five__left -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
		<div class="why-choose-five__element">
			<?php nionx_elementor_rendered_image($settings, 'layout_twelve_shape'); ?>
		</div>
	</section><!-- /.why-choose-five -->
<?php endif; ?>