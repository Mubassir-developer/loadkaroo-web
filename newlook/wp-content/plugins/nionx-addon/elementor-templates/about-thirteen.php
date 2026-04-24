<?php if ('layout_thirteen' == $settings['layout_type']) : ?>
	<section class="about-three">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="about-three__left  wow fadeInUp" data-wow-duration="1000ms">
						<div class="about-three__left__image">
							<?php nionx_elementor_rendered_image($settings, 'layout_thirteen_image_one'); ?>
						</div><!-- /.about-three__left__image -->
						<div class="about-three__left__sub__image">
							<?php nionx_elementor_rendered_image($settings, 'layout_thirteen_image_two'); ?>
						</div><!-- /.about-three__left__image -->
						<div class="about-three__left__aword">
							<div class="about-three__left__aword__inner">
								<?php nionx_elementor_rendered_image($settings, 'layout_thirteen_shape_one'); ?>
								<p class="about-three__left__aword__text"><?php echo wp_kses($settings['layout_thirteen_image_caption'], 'nionx_allowed_tags'); ?></p>
							</div><!-- /.about-three__left__aword__inner -->
						</div><!-- /.about-three__left__card -->
						<div class="about-three__left__element">
							<?php nionx_elementor_rendered_image($settings, 'layout_thirteen_shape_two'); ?>
						</div><!-- /.about-three__left__shape -->
					</div><!-- /.about-three__left -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="about-three__right wow fadeInUp" data-wow-duration="1500ms">
						<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php
							if (!empty($settings['layout_thirteen_sec_sub_title'])) :
								$this->add_inline_editing_attributes('layout_thirteen_sec_sub_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_thirteen_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_thirteen']);
							endif;

							if (!empty($settings['layout_thirteen_sec_title'])) :
								$this->add_inline_editing_attributes('layout_thirteen_sec_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_thirteen_sec_title', 'sec-title__title', $settings['section_title_tag_layout_thirteen']);
							endif;
							?>
						</div><!-- /.sec-title -->
						<p class="about-three__right__text"><?php echo wp_kses($settings['layout_thirteen_summary'], 'nionx_allowed_tags'); ?></p><!-- /.about-three__right__text -->
						<div class="tabs-box">
							<div class="about-three__right__tab">
								<?php if (is_array($settings['layout_thirteen_tab_list'])) : ?>
									<div class="about-three__right__tab__link tab-link">
										<?php
										$i = 1;
										foreach ($settings['layout_thirteen_tab_list'] as $index => $item) : ?>
											<button data-tab="#research-three<?php echo esc_attr($i); ?>" class="about-three__right__tab__link__item tab-btn <?php echo esc_attr(($i == 1 ? 'active-btn' : '')); ?>"><?php echo esc_attr($item['name']); ?></button>
										<?php
											$i++;
										endforeach; ?>
									</div><!-- /.about-three__right__tab__link -->
								<?php endif; ?>
							</div><!-- /.about-three__right__tab -->

							<div class="tabs-content">
								<?php
								$i = 1;
								foreach ($settings['layout_thirteen_tab_list'] as $index => $item) : ?>
									<div class="item fadeInUp animated tab <?php echo esc_attr(($i == 1 ? 'active-tab' : '')); ?>" id="research-three<?php echo esc_attr($i); ?>">
										<p class="about-three__right__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p><!-- /.about-three__right__text -->
										<div class="about-three__features">
											<div class="about-three__features__item">
												<div class="about-three__features__item__icon">
													<?php \Elementor\Icons_Manager::render_icon($item['icon_one'], ['aria-hidden' => 'true'], 'i'); ?>
												</div><!-- /.about-three__features__item__icon -->
												<div class="about-three__features__item__content">
													<h3 class="about-three__features__item__title"><?php echo wp_kses($item['image_caption'], 'nionx_allowed_tags'); ?></h3><!-- /.about-three__features__item__title -->
												</div><!-- /.about-three__features__item__content -->
											</div><!-- /.about-three__features__item -->

											<div class="about-three__features__item">
												<div class="about-three__features__item__icon">
													<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
												</div><!-- /.about-three__features__item__icon -->
												<div class="about-three__features__item__content">
													<h3 class="about-three__features__item__title"><?php echo wp_kses($item['icon_caption'], 'nionx_allowed_tags'); ?></h3><!-- /.about-three__features__item__title -->
												</div><!-- /.about-three__features__item__content -->
											</div><!-- /.about-three__features__item -->
										</div><!-- /.about-three__features__item -->
									</div><!-- /.item -->
								<?php
									$i++;
								endforeach; ?>
							</div><!-- /.tabs-content -->
						</div><!-- /.tabs-box -->
					</div><!-- /.about-three__left -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.section -->
	</section><!-- /.about-three -->
<?php endif; ?>