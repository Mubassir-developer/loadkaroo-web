<?php if ('layout_one' === $settings['layout_type']) : ?>
	<section class="service-page service-page--home">
		<div class="service-page__bg" style="background-image: url(<?php echo esc_url($settings['bg_shape']['url']); ?>);"></div><!-- /.service-page__bg -->
		<div class="container">
			<div class="service-page__top">
				<div class="row align-items-end">
					<div class="col-md-6 col-lg-5">
						<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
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
					</div><!-- /.col-md-6 -->
					<div class="col-md-6 col-lg-6 offset-lg-1">
						<p class="service-page__top__text wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
							<?php echo wp_kses($settings['summary'], 'nionx_allowed_tags'); ?>
						</p><!-- /.service-page__top__text -->
					</div><!-- /.col-md-6 -->
				</div><!-- /.row -->
			</div><!-- /.service-page__top -->
			<div class="row gutter-y-30">
				<?php
				$i = 1;
				foreach ($settings['service_list_one'] as $index => $item) :
				?>
					<div class="col-md-6 col-lg-4">
						<div class="service-card-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
							<div class="service-card-two__content">
								<div class="service-card-two__icon">
									<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
								</div><!-- /.service-card-two__price -->
								<<?php echo esc_attr($item['service_title_tag_layout_one']); ?> class="service-card-two__title">
									<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
								</<?php echo esc_attr($item['service_title_tag_layout_one']); ?>><!-- /.service-card-two__title -->
								<p class="service-card-two__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p><!-- /.service-card-two__text -->
								<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?> class="service-card-two__link nionx-btn nionx-btn--black"><span class="service-card-two__link__icon"></span></a><!-- /.blog-card__link -->
							</div><!-- /.service-card-two__content -->
							<div class="service-card-two__element">
								<?php nionx_elementor_rendered_image($item, 'shape'); ?>
							</div><!-- /.service-card-two__element -->
						</div><!-- /.service-card-two -->
					</div><!-- /.col-md-6 col-lg-4 -->
				<?php $i++;
				endforeach; ?>
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.service-page -->
<?php endif; ?>