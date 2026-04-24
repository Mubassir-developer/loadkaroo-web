<?php if ('layout_eleven' == $settings['layout_type']) : ?>
	<section class="service-fore">
		<div class="service-fore__bg" style="background-image: url(<?php echo esc_url($settings['layout_eleven_shape']['url']); ?>);"></div><!-- /.service-fore__bg -->
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
						<?php
						if (!empty($settings['layout_eleven_sec_sub_title'])) :
							$this->add_inline_editing_attributes('layout_eleven_sec_sub_title', 'none');
							nionx_elementor_rendered_content($this, 'layout_eleven_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_eleven']);
						endif;

						if (!empty($settings['layout_eleven_sec_title'])) :
							$this->add_inline_editing_attributes('layout_eleven_sec_title', 'none');
							nionx_elementor_rendered_content($this, 'layout_eleven_sec_title', 'sec-title__title', $settings['section_title_tag_layout_eleven']);
						endif;
						?>
					</div><!-- /.sec-title -->
				</div><!-- /.col-12 -->
			</div><!-- /.row -->
			<div class="service-fore__right tabs-box">
				<?php if (is_array($settings['layout_eleven_tab_list'])) : ?>
					<div class="service-fore__inner wow fadeInUp" data-wow-duration="1500ms">
						<div class="service-fore__inner__filter text-center">
							<?php
							$i = 1;
							foreach ($settings['layout_eleven_tab_list'] as $index => $item) : ?>
								<button data-tab="#transparency-two<?php echo esc_attr($i); ?>" class="service-fore__inner__btn tab-btn <?php echo esc_attr(('yes' == $item['active_status'] ? 'active-btn' : '')); ?>"><?php echo esc_attr($item['name']); ?></button><!-- /.service-fore__inner__btn -->
							<?php
								$i++;
							endforeach; ?>
						</div>
					</div><!-- /.why-choose-one__inner -->
				<?php endif; ?>
				<div class="tabs-content">
					<?php
					$i = 1;
					foreach ($settings['layout_eleven_tab_list'] as $index => $item) : ?>
						<div class="service-fore__item fadeInUp animated tab <?php echo esc_attr(('yes' == $item['active_status'] ? 'active-tab' : '')); ?>" id="transparency-two<?php echo esc_attr($i); ?>">
							<div class="row">
								<div class="col-lg-6">
									<div class="service-fore__item__inner">
										<div class="service-fore__item__top">
											<h3 class="service-fore__item__top__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h3>
											<p class="service-fore__item__top__text"><?php echo wp_kses($item['summary'], 'nionx_allowed_tags'); ?></p>
										</div><!-- /.service-fore__item__top -->
										<ul class="service-fore__item__list list-unstyled ml-0">
											<?php echo wp_kses($item['checklist'], 'nionx_allowed_tags'); ?>
										</ul>
										<?php if (!empty($item['layout_eleven_button_label'])) : ?>
											<a href="<?php echo esc_url($item['layout_eleven_button_url']['url']); ?>" <?php esc_attr(!empty($item['layout_eleven_button_url']['is_external']) ? "target=_blank" : ' '); ?> class="service-fore__item__btn nionx-btn"><?php echo esc_html($item['layout_eleven_button_label']); ?></a>
										<?php endif; ?>
									</div><!-- /.service-fore__item__inner -->

								</div><!-- /.col-md-6 -->
								<div class="col-lg-6">
									<div class="service-fore__item__thumb">
										<?php nionx_elementor_rendered_image($item, 'image'); ?>
									</div><!-- /.service-fore__item__bottom -->
								</div><!-- /.col-md-6 -->
							</div><!-- /.row -->
						</div><!-- /.service-fore__item -->
					<?php
						$i++;
					endforeach; ?>
				</div><!-- /.tabs-content -->
			</div><!-- /.service-fore__right -->
		</div><!-- /.container -->
	</section><!-- /.service-fore -->
<?php endif; ?>