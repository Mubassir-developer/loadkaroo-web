<?php if ('layout_five' == $settings['layout_type']) : ?>

	<section class="why-choose-two">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="why-choose-two__left">
						<div class="why-choose-two__top  wow fadeInUp" data-wow-duration="1500ms">
							<div class="sec-title text-start wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
								<?php
								if (!empty($settings['layout_five_sec_sub_title'])) :
									$this->add_inline_editing_attributes('layout_five_sec_sub_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_five_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_five']);
								endif;

								if (!empty($settings['layout_five_sec_title'])) :
									$this->add_inline_editing_attributes('layout_five_sec_title', 'none');
									nionx_elementor_rendered_content($this, 'layout_five_sec_title', 'sec-title__title', $settings['section_title_tag_layout_five']);
								endif;
								?>
							</div><!-- /.sec-title -->
							<p class="why-choose-two__top__text wow fadeInUp" data-wow-delay="500ms"><?php echo wp_kses($settings['layout_five_summary'], 'nionx_allowed_tags'); ?></p><!-- /.why-choose-two__top__text -->

						</div><!-- /.why-choose-two__top -->
						<div class="why-choose-two__feature">
							<?php foreach ($settings['layout_five_feature_list'] as $item) : ?>
								<div class="why-choose-two__feature__item wow fadeInUp" data-wow-duration="1000ms">
									<div class="why-choose-two__feature__item__icon">
										<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true', 'class' => ' '], 'i'); ?>
									</div><!-- /.why-choose-two__feature__item__icon -->
									<div class="why-choose-two__feature__item__content">
										<h4 class="why-choose-two__feature__item__content__title">
											<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?>><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></a>
										</h4><!-- /.why-choose-two__feature__item__content__title -->
										<p class="why-choose-two__feature__item__content__text"><?php echo wp_kses($item['content'], 'nionx_allowed_tags'); ?></p><!-- /.why-choose-two__feature__item__content__text -->
									</div><!-- /.why-choose-two__feature__item__content -->
								</div><!-- /.why-choose-two__feature__item -->
							<?php endforeach; ?>
						</div><!-- /.why-choose-two__item -->
					</div><!-- /.why-choose-two__left -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="why-choose-two__right wow fadeInRight" data-wow-delay="2000ms">
						<div class="why-choose-two__right__thumb nionx-stretch-element-inside-column">
							<?php nionx_elementor_rendered_image($settings, 'layout_five_image'); ?>
						</div><!-- /.why-choose-two__right__thumb -->
					</div><!-- /.why-choose-two__left -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
		<div class="why-choose-two__element">
			<?php nionx_elementor_rendered_image($settings, 'layout_five_bg_image'); ?>
		</div><!-- /.why-choose-two__element -->
	</section><!-- /.why-choose-two -->
<?php endif; ?>