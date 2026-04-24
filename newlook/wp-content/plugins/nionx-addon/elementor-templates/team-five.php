<?php if ('layout_five' == $settings['layout_type']) : ?>
	<section class="team-details">
		<div class="container">
			<div class="team-details__inner">
				<div class="row">
					<div class="col-md-5">
						<div class="team-details__image  wow fadeInLeft" data-wow-delay='500ms'>
							<?php nionx_elementor_rendered_image($settings, 'image'); ?>
						</div><!-- /.team-details__image -->
					</div><!-- /.col-lg-6 -->

					<div class="col-md-7">
						<div class="team-details__content">
							<<?php echo esc_attr($settings['section_sub_title_tag_layout_five']); ?> class="team-details__content__subtitle  wow fadeInUp" data-wow-delay='500ms'>
								<?php echo wp_kses($settings['layout_five_sec_sub_title'], 'nionx_allowed_tags'); ?>
							</<?php echo esc_attr($settings['section_sub_title_tag_layout_five']); ?>>
							<<?php echo esc_attr($settings['section_title_tag_layout_five']); ?> class="team-details__content__title  wow fadeInUp" data-wow-delay='500ms'>
								<?php echo wp_kses($settings['layout_five_sec_title'], 'nionx_allowed_tags'); ?>
							</<?php echo esc_attr($settings['section_title_tag_layout_five']); ?>><!-- /.team-details__title -->
							<p class="team-details__content__text  wow fadeInUp" data-wow-delay='500ms'><?php echo wp_kses($settings['layout_five_summary'], 'nionx_allowed_tags'); ?></p><!-- /.team-details__content__text -->
							<!-- /.team-details__designation -->
							<div class="team-details__content__highlight  wow fadeInUp" data-wow-delay='500ms'>
								<span class="team-details__content__highlight__text"><?php echo wp_kses($settings['layout_five_highlighted'], 'nionx_allowed_tags'); ?></span>
							</div><!-- /.team-details__content__highlight -->
							<ul class="list-unstyled team-details__list  wow fadeInUp ml-0" data-wow-delay='500ms'>
								<?php foreach ($settings['layout_five_features'] as $index => $item) :  ?>
									<li class="team-details__list__item"><?php echo wp_kses($item['features'], 'nionx_allowed_tags'); ?></li>
								<?php endforeach; ?>
							</ul><!-- /.list-unstyled team-details__list -->

							<div class="team-skills  wow fadeInUp" data-wow-delay='500ms'>
								<?php foreach ($settings['layout_five_progressbar_items'] as $index => $item) :  ?>
									<div class="team-skills__progress">
										<h4 class="team-skills__progress__title"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></h4>
										<div class="team-skills__progress__bar">
											<div class="team-skills__progress__inner count-bar" data-percent="<?php echo esc_html($item['count']['size']); ?>%">
												<div class="team-skills__progress__number count-text"><?php echo esc_attr($item['count']['size']); ?>%</div>
											</div>
										</div>
									</div><!-- /.skills-item -->
								<?php endforeach; ?>
							</div><!-- /team-skills-one -->

							<div class="team-details__social  wow fadeInUp" data-wow-delay='500ms'>
								<?php foreach ($settings['social_icons'] as $social_icon) : ?>
									<a href="<?php echo esc_url($social_icon['social_url']['url']); ?>" <?php echo esc_attr(!empty($social_icon['social_url']['is_external']) ? 'target=_blank' : ' '); ?>>
										<?php \Elementor\Icons_Manager::render_icon($social_icon['social_icon'], ['aria-hidden' => 'true', 'class' => ' '], 'i'); ?>
									</a>
								<?php endforeach; ?>
							</div><!-- /.team-details__social -->

						</div><!-- /.team-details__content -->
					</div><!-- /.col-lg-6 -->
				</div><!-- /.row -->
			</div><!-- /.team-details__inner -->
		</div><!-- /.container -->
	</section><!-- /.team-details -->
<?php endif; ?>