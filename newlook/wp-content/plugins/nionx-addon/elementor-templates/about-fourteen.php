<?php if ('layout_fourteen' == $settings['layout_type']) : ?>
	<section class="our-tatistic">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<div class="our-tatistic__left">
						<div class="sec-title text-start wow fadeInUp" data-wow-duration='300ms'>
							<?php
							if (!empty($settings['layout_fourteen_sec_sub_title'])) :
								$this->add_inline_editing_attributes('layout_fourteen_sec_sub_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_fourteen_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_fourteen']);
							endif;

							if (!empty($settings['layout_fourteen_sec_title'])) :
								$this->add_inline_editing_attributes('layout_fourteen_sec_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_fourteen_sec_title', 'sec-title__title', $settings['section_title_tag_layout_fourteen']);
							endif;
							?>
						</div><!-- /.sec-title -->
						<p class="our-tatistic__text"><?php echo wp_kses($settings['layout_fourteen_summary'], 'nionx_allowed_tags'); ?></p><!-- /.our-tatistic__text -->
						<?php if (!empty($settings['layout_fourteen_button_label'])) : ?>
							<a href="<?php echo esc_url($settings['layout_fourteen_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_fourteen_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="our-tatistic__btn nionx-btn nionx-btn--base">
								<?php echo esc_html($settings['layout_fourteen_button_label']); ?>
							</a>
						<?php endif; ?>
					</div><!-- /.our-tatistic__left -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="our-tatistic__right">
						<?php
						$i = 1;
						foreach ($settings['layout_fourteen_progressbar'] as $index => $item) : ?>
							<div class="our-tatistic__progress">
								<div class="our-tatistic__progress__bar">
									<div class="our-tatistic__progress__inner count-bar-vertical" data-percent="<?php echo esc_attr($item['progressbar_height']['size']); ?>%">
										<div class="our-tatistic__progress__number count-text"><?php echo wp_kses($item['progressbar_count'], 'nionx_allowed_tags'); ?></div>
										<p class="our-tatistic__progress__dec"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></p>
									</div>
								</div>
							</div><!-- /.about-two__progress -->
						<?php
							$i++;
						endforeach; ?>
					</div><!-- /.our-tatistic__right -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.0ur-tatistic -->
<?php endif; ?>