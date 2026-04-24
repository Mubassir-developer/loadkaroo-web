<?php if ('layout_four' === $settings['layout_type']) : ?>
	<section class="feature-three">
		<div class="container">
			<div class="row">
				<?php
				$i = 1;
				foreach ($settings['service_list_four'] as $index => $item) :
				?>
					<div class="col-lg-4 col-md-6">
						<div class="feature-three__item wow fadeInUp" data-wow-duration="1000ms">
							<div class="feature-three__item__thumb">
								<?php nionx_elementor_rendered_image($item, 'image'); ?>
							</div><!-- /.feature-three__item__thumb -->
							<div class="feature-three__item__content">
								<div class="feature-three__item__icon">
									<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
								</div><!-- /.feature-three__item__icon -->
								<<?php echo esc_attr($item['service_title_tag_layout_four']); ?> class="feature-three__item__title">
									<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
								</<?php echo esc_attr($item['service_title_tag_layout_four']); ?>><!-- /.feature-three__item__title -->
								<p class="feature-three__item__text"><?php echo wp_kses($item['summary_text'], 'nionx_allowed_tags'); ?></p><!-- /.feature-three__item__text -->
							</div><!-- /.feature-three__item__content -->
						</div><!-- /.feature-three__item -->
					</div><!-- /.col-lg-4 col-md-6 -->
				<?php $i++;
				endforeach; ?>
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.feature-one -->
<?php endif; ?>