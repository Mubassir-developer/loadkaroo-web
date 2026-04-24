<?php if ('layout_two' == $settings['layout_type']) : ?>

	<section class="seo-help-one">
		<div class="seo-help-one__bg" style="background-image: url(<?php echo esc_url($settings['layout_two_shape']['url']); ?>);"></div>
		<div class="container">
			<div class="seo-help-one__head wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="500ms">
				<div class="row align-items-center">
					<div class="col-md-7">
						<?php
						if (!empty($settings['layout_two_sec_title'])) :
							$this->add_inline_editing_attributes('layout_two_sec_title', 'none');
							nionx_elementor_rendered_content($this, 'layout_two_sec_title', 'seo-help-one__head__title', $settings['section_title_tag_layout_two']);
						endif;
						?>
					</div><!-- /.col-md-7 -->
					<?php if (!empty($settings['layout_two_button_label'])) : ?>
						<div class="col-md-5">
							<div class="seo-help-one__head__link">
								<a href="<?php echo esc_url($settings['layout_two_button_url']['url']); ?>" <?php esc_attr(!empty($settings['layout_two_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="nionx-btn">
									<?php echo esc_html($settings['layout_two_button_label']); ?>
								</a>
							</div><!-- /.seo-help-one__head__title -->
						</div><!-- /.col-md-7 -->
					<?php endif; ?>
				</div><!-- /.row -->
			</div><!-- /.seo-help-one__head -->
			<div class="seo-help-one__inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="500ms">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<div class="seo-help-one__inner__left">
							<?php nionx_elementor_rendered_image($settings, 'layout_two_image'); ?>
						</div><!-- /.seo-help-one__inner__left -->
					</div><!-- /.col-md-6 -->
					<div class="col-lg-6">
						<div class="seo-help-one__inner__content">
							<?php
							if (!empty($settings['layout_two_title'])) :
								$this->add_inline_editing_attributes('layout_two_title', 'none');
								nionx_elementor_rendered_content($this, 'layout_two_title', 'seo-help-one__inner__title', $settings['title_tag_layout_two']);
							endif;
							?>
							<p class="seo-help-one__inner__text"><?php echo wp_kses($settings['layout_two_summary'], 'nionx_allowed_tags'); ?></p><!-- /.seo-help-one__inner__text -->
							<ul class="seo-help-one__inner__list list-unstyled ml-0">
								<?php
								$i = 1;
								foreach ($settings['layout_two_check_list'] as $index => $item) : ?>
									<li class="seo-help-one__inner__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></li><!-- /.seo-help-one__inner__list__item -->
								<?php
									$i++;
								endforeach; ?>
							</ul><!-- /.seo-help-one__inner__list -->
						</div><!-- /.seo-help-one__inner__left -->
					</div><!-- /.col-md-6 -->
				</div><!-- /.row -->
			</div><!-- /.seo-help-one__inner -->
		</div><!-- /.container -->
	</section><!-- /.seo-help-one -->
<?php endif; ?>