<?php if ('layout_seven' == $settings['layout_type']) : ?>
	<section class="about-us-three">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<div class="about-us-three__content">
						<div class="about-us-three__top">
							<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
								<?php
								if (!empty($settings['layout_seven_sec_sub_title'])) :
									$this->add_inline_editing_attributes('layout_seven_sec_sub_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_seven_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_seven']);
								endif;

								if (!empty($settings['layout_seven_sec_title'])) :
									$this->add_inline_editing_attributes('layout_seven_sec_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_seven_sec_title', 'sec-title__title', $settings['section_title_tag_layout_seven']);
								endif;
								?>
							</div><!-- /.sec-title -->
						</div><!-- /.about-us-three__top -->
						<p class="about-us-three__top__text  wow fadeInUp" data-wow-duration="1500ms"><?php echo wp_kses($settings['layout_seven_summary'], 'nionx_allowed_tags'); ?></p><!-- /.about-us-three__top__text -->
						<blockquote class=" wow fadeInUp ml-0" data-wow-duration="1500ms">
							<p class="about-us-three__text"><?php echo wp_kses($settings['layout_seven_highlighted_text'], 'nionx_allowed_tags'); ?></p>
						</blockquote>
						<?php if (is_array($settings['layout_seven_check_list'])) : ?>
							<ul class="about-us-three__list list-unstyled  wow fadeInUp ml-0" data-wow-duration="1500ms">
								<?php foreach ($settings['layout_seven_check_list'] as $item) : ?>
									<li class="about-us-three__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo esc_html($item['title']); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if (!empty($settings['layout_seven_button_label'])) : ?>
							<a href="<?php echo esc_url($settings['layout_seven_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_seven_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="about-us-three__btn nionx-btn nionx-btn--black  wow fadeInUp" data-wow-duration="1500ms">
								<?php echo esc_html($settings['layout_seven_button_label']); ?>
							</a>
						<?php endif; ?>
					</div><!-- /.about-three__content -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="about-us-three__thumb  wow fadeInUp" data-wow-duration="2000ms">
						<?php nionx_elementor_rendered_image($settings, 'layout_seven_image_one'); ?>
						<div class="about-us-three__thumb__award">
							<div class="about-us-three__thumb__award__inner">
								<?php nionx_elementor_rendered_image($settings, 'layout_seven_image_two'); ?>
								<p class="about-us-three__thumb__award__text"><?php echo wp_kses($settings['layout_seven_caption'], 'nionx_allowed_tags'); ?></p>
							</div><!-- /.about-three__left__aword__inner -->
						</div><!-- /.about-us-three__thumb__award -->
					</div><!-- /.about-us-three__thumb -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.about-three -->
<?php endif; ?>