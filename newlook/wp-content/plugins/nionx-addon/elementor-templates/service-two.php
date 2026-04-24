<?php if ('layout_two' === $settings['layout_type']) : ?>

	<section class="service-two">
		<div class="service-two__bg"></div><!-- /.service-two__bg -->
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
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
				</div><!-- /.col-12 -->
			</div><!-- /.row -->
			<div class="service-two__inner">
				<div class="row">
					<div class="col-lg-5">
						<div class="service-two__left">
							<ul class="list-unstyled service-two__single ml-0">
								<?php
								$i = 1;
								foreach ($settings['layout_two_service_items'] as $index => $item) :
								?>
									<li class="service-two__single__item">
										<div class="service-two__single__item__icon">
											<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
										</div><!-- /.service-two__single__item__icon -->
										<h4 class="service-two__single__item__title">
											<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
										</h4>
									</li>
								<?php
								endforeach; ?>
							</ul>
						</div><!-- /.service-two__left -->
					</div><!-- /.col-lg-6 -->
					<div class="col-lg-7">
						<div class="service-two__content">
							<div class="service-two__content__thumb">
								<?php nionx_elementor_rendered_image($settings, 'layout_two_image'); ?>
							</div><!-- /.service-two__content__thumb -->
							<?php if (is_array($settings['layout_two_check_list'])) : ?>
								<ul class="service-two__content__list list-unstyled ml-0">
									<?php foreach ($settings['layout_two_check_list'] as $item) : ?>
										<li class="service-two__content__list__item"><?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo esc_html($item['title']); ?></li><!-- /.service-two__content__list__item -->
									<?php endforeach; ?>
								</ul><!-- /.service-two__content__list -->
							<?php endif; ?>
						</div><!-- /.service-two__right -->
					</div><!-- /.col-lg-6 -->
				</div><!-- /.row -->
			</div><!-- /.service-two__inner -->
		</div><!-- /.container -->
		<div class="service-two__dots">
			<?php nionx_elementor_rendered_image($settings, 'layout_two_shape_one'); ?>
		</div><!-- /.service-two__dots -->
		<div class="service-two__shape">
			<?php nionx_elementor_rendered_image($settings, 'layout_two_shape_two'); ?>
		</div><!-- /.service-two__shape -->
	</section><!-- /.service-two -->

<?php endif; ?>