<?php if ('layout_three' === $settings['layout_type']) : ?>
	<section class="service-three">
		<div class="service-three__bg" style="background-image: url(<?php echo esc_url($settings['layout_three_bg_image']['url']); ?>);"></div><!-- /.service-three__bg -->
		<div class="container">
			<div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
				<?php
				if (!empty($settings['layout_three_sec_sub_title'])) :
					$this->add_inline_editing_attributes('layout_three_sec_sub_title', 'none');
					nionx_elementor_rendered_content($this, 'layout_three_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_three']);
				endif;

				if (!empty($settings['layout_three_sec_title'])) :
					$this->add_inline_editing_attributes('layout_three_sec_title', 'none');
					nionx_elementor_rendered_content($this, 'layout_three_sec_title', 'sec-title__title', $settings['section_title_tag_layout_three']);
				endif;
				?>
			</div><!-- /.sec-title -->

			<div class="service-three__carousel nionx-owl__carousel nionx-owl__carousel--with-shadow nionx-owl__carousel--basic-nav owl-carousel" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
				<?php
				$i = 1;
				foreach ($settings['service_list_three'] as $index => $item) :
				?>
					<div class="item">
						<div class="service-three__item">
							<div class="service-three__item__bg" style="background-image: url(<?php echo esc_url($item['image']['url']); ?>);"></div><!-- /.service-three__item__bg -->
							<div class="service-three__item__icon">
								<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
							</div><!-- /.service-three__item__icon -->
							<div class="service-three__item__content">
								<<?php echo esc_attr($item['service_title_tag_layout_three']); ?> class="service-three__item__content__title">
									<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
								</<?php echo esc_attr($item['service_title_tag_layout_three']); ?>><!-- /.service-three__item__content__title -->
								<p class="service-three__item__content__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p><!-- /.service-three__item__content__text -->
							</div><!-- /.service-three__item__content -->
						</div><!-- /.service-three__item -->
					</div><!-- /.item -->
				<?php $i++;
				endforeach; ?>
			</div><!-- /.service-three__carousel -->
		</div><!-- /.container -->
	</section><!-- /.service-three -->
<?php endif; ?>