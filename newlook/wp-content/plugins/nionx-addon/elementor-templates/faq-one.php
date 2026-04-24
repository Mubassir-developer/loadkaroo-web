<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="faq-two">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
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
				</div><!-- /.col-12 -->
			</div><!-- /.row -->
			<div class="row">
				<div class="col-lg-6">
					<div class="faq-two__item  wow fadeInUp" data-wow-duration="1500ms">
						<div class="faq-two__item__img">
							<?php nionx_elementor_rendered_image($settings, 'layout_one_image'); ?>
						</div><!-- /.faq-two__item__img -->
					</div><!-- /.faq-two__item -->
				</div><!-- /.col-lg-6 -->
				<div class="col-lg-6">
					<div class="faq-two__item  wow fadeInUp" data-wow-duration="1500ms">
						<div class="faq-page__accordion nionx-accrodion" data-grp-name="nionx-accrodion">
							<?php
							foreach ($settings['faq_lists'] as $key => $item) :
							?>
								<div class="accrodion <?php echo esc_attr(('yes' == $item['active_status'] ? 'active' : '')); ?>">
									<div class="accrodion-title">
										<<?php echo esc_attr($item['question_title_tag_layout_one']); ?> class="accrodion-title__text"><?php echo wp_kses($item['question'], 'nionx_allowed_tags'); ?><span class="accrodion-title__icon"></span> </<?php echo esc_attr($item['question_title_tag_layout_one']); ?>>
									</div><!-- /.accordian-title -->
									<div class="accrodion-content">
										<div class="inner">
											<p class="inner__text"><?php echo wp_kses($item['answer'], 'nionx_allowed_tags'); ?></p>
										</div><!-- /.accordian-content -->
									</div>
								</div><!-- /.accordian-item -->
							<?php endforeach; ?>
						</div>
					</div><!-- /.faq-two__item -->
				</div><!-- /.col-lg-6 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.faq-two -->
<?php endif; ?>