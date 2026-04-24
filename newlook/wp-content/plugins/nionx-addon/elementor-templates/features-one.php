<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="feature-one">
		<div class="container">
			<div class="row">
				<?php $i = 1;
				foreach ($settings['layout_one_features_list'] as $index => $item) : ?>
					<div class="col-lg-4 col-md-6">
						<div class="feature-one__item wow fadeInUp" data-wow-duration="1000ms">
							<div class="feature-one__item__thumb">
								<?php nionx_elementor_rendered_image($item, 'image'); ?>
							</div><!-- /.feature-one__item__thumb -->
							<div class="feature-one__item__content">
								<<?php echo esc_attr($item['title_tag_layout_one']); ?> class="feature-one__item__title">
									<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
								</<?php echo esc_attr($item['title_tag_layout_one']); ?>><!-- /.feature-one__item__title -->
								<p class="feature-one__item__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p><!-- /.feature-one__item__text -->
							</div><!-- /.feature-one__item__content -->
						</div><!-- /.feature-one__item -->
					</div><!-- /.col-lg-4 col-md-6 -->
				<?php $i++;
				endforeach; ?>
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.feature-one -->
<?php endif; ?>