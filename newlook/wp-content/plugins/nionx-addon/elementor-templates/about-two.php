<?php if ('layout_two' == $settings['layout_type']) : ?>
	<section class="why-choose-one">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-5">
					<div class="why-choose-one__left">
						<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php
							if (!empty($settings['layout_two_sec_sub_title'])) :
								$this->add_inline_editing_attributes('layout_two_sec_sub_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_two_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_two']);
							endif;

							if (!empty($settings['layout_two_sec_title'])) :
								$this->add_inline_editing_attributes('layout_two_sec_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_two_sec_title', 'sec-title__title', $settings['section_title_tag_layout_two']);
							endif;
							?>
						</div><!-- /.sec-title -->
						<p class="why-choose-one__text  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php echo wp_kses($settings['layout_two_summary'], 'nionx_allowed_tags'); ?>
						</p><!-- /.why-choose-one__text -->
						<?php if (!empty($settings['layout_two_button_label'])) : ?>
							<a href="<?php echo esc_url($settings['layout_two_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_two_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="why-choose-one__btn nionx-btn nionx-btn--black  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
								<?php echo esc_html($settings['layout_two_button_label']); ?>
							</a><!-- /.why-choose-one__btn -->
						<?php endif; ?>
					</div><!-- /.why-choose-one__left -->
				</div><!-- /.col-lg-5 -->
				<div class="col-lg-7">
					<div class="why-choose-one__right tabs-box">
						<div class="why-choose-one__inner">
							<div class="why-choose-one__inner__filter text-center">
								<?php
								$i = 1;
								foreach ($settings['layout_two_tab_list'] as $index => $item) : ?>
									<button data-tab="#transparency<?php echo esc_attr($i); ?>" class="why-choose-one__inner__btn tab-btn  <?php echo esc_attr(('yes' == $item['active_status'] ? 'active-btn' : '')); ?>"><?php echo esc_attr($item['name']); ?></button><!-- /.why-choose-one__inner__btn -->
								<?php
									$i++;
								endforeach; ?>
							</div>

						</div><!-- /.why-choose-one__inner -->
						<div class="tabs-content">
							<?php
							$i = 1;
							foreach ($settings['layout_two_tab_list'] as $index => $item) : ?>
								<div class="why-choose-one__item fadeInUp animated tab  <?php echo esc_attr(('yes' == $item['active_status'] ? 'active-tab' : '')); ?>" id="transparency<?php echo esc_attr($i); ?>">
									<div class="why-choose-one__item__top">
										<h3 class="why-choose-one__item__top__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h3>
										<p class="why-choose-one__item__top__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p>
									</div><!-- /.why-choose-one__item__top -->
									<div class="why-choose-one__item__thumb">
										<?php nionx_elementor_rendered_image($item, 'image'); ?>
									</div><!-- /.why-choose-one__item__bottom -->
								</div><!-- /.why-choose-one__item -->
							<?php
								$i++;
							endforeach; ?>
						</div><!-- /.tabs-content -->
						<div class="why-choose-one__right__element nionx-stretch-element-inside-column">
							<?php nionx_elementor_rendered_image($settings, 'layout_two_shape_one'); ?>
						</div><!-- /.why-choose-one__right__element -->
					</div><!-- /.why-choose-one__right -->

				</div><!-- /.col-lg-7 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
		<div class="why-choose-one__shape">
			<?php nionx_elementor_rendered_image($settings, 'layout_two_shape_two'); ?>
		</div><!-- /.why-choose-one__shape -->
		<div class="why-choose-one__shape--two">
			<?php nionx_elementor_rendered_image($settings, 'layout_two_shape_three'); ?>
		</div><!-- /.why-choose-one__shape -->
	</section><!-- /.why-choose-one -->
<?php endif; ?>