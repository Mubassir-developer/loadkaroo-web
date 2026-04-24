<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="about-one">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<div class="about-one__left wow fadeInLeft" data-wow-duration='1500ms' data-wow-delay='200ms'>
						<div class="about-one__left__image">
							<div class="about-one__left__image__item">
								<?php nionx_elementor_rendered_image($settings, 'layout_one_image'); ?>
							</div>
							<div class="about-one__left__image__shape">
								<?php nionx_elementor_rendered_image($settings, 'layout_one_shape_one'); ?>
							</div><!-- /.about-one__left__image__shape -->
						</div><!-- /.about-one__left__image -->
						<div class="about-one__left__shape">
							<?php nionx_elementor_rendered_image($settings, 'layout_one_shape_two'); ?>
						</div><!-- /.about-one__left__shape -->
					</div><!-- /.about-one__left -->
				</div><!-- /.col-md-6 -->
				<div class="col-lg-6">
					<div class="about-one__right">
						<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php
							if (!empty($settings['sec_sub_title'])) :
								$this->add_inline_editing_attributes('sec_sub_title', 'none');
								nionx_elementor_rendered_content($this, 'sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_one']);
							endif;

							if (!empty($settings['sec_title'])) :
								$this->add_inline_editing_attributes('sec_title', 'none');
								nionx_elementor_rendered_content($this, 'sec_title', 'sec-title__title', $settings['section_title_tag_layout_one']);
							endif;
							?>
						</div><!-- /.sec-title -->
						<p class="about-one__right__text  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php echo wp_kses($settings['summary'], 'nionx_allowed_tags'); ?>
						</p><!-- /.about-one__right__text -->
						<div class="about-one__features">
							<?php
							foreach ($settings['layout_one_features_list'] as $index => $item) : ?>
								<div class="about-one__features__item  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
									<div class="about-one__features__item__icon">
										<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
									</div><!-- /.about-one__features__item__icon -->
									<div class="about-one__features__item__content">
										<h3 class="about-one__features__item__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h3><!-- /.about-one__features__item__title -->
									</div><!-- /.about-one__features__item__content -->
								</div><!-- /.about-one__features__item -->
							<?php
							endforeach; ?>
						</div><!-- /.about-one__features__item -->

						<ul class="about-one__list list-unstyled  wow fadeInUp ml-0" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php
							foreach ($settings['layout_one_checklist_list'] as $index => $item) : ?>
								<li class="about-one__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></li><!-- /.about-one__list__item -->
							<?php
							endforeach; ?>
						</ul><!-- /.about-one__list -->
						<?php if (!empty($settings['button_url']['url'])) : ?>
							<a href="<?php echo esc_url($settings['button_url']['url']); ?>" <?php esc_attr(!empty($settings['button_url']['is_external']) ? "target=_blank" : ' '); ?> class="about-one__btn nionx-btn nionx-btn--black wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
								<?php echo esc_html($settings['button_label']); ?>
							</a>
						<?php endif; ?>
					</div><!-- /.about-one__left -->
				</div><!-- /.col-md-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.about-one -->
<?php endif; ?>