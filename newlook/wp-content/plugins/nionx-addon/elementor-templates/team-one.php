<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="team-fore">
		<div class="team-fore__bg" style="background-image: url(<?php echo esc_url($settings['layout_one_background_image']['url']); ?>);"></div><!-- /.team-fore__bg -->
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
				<?php
				foreach ($settings['team_items'] as $item) : ?>
					<div class="col-md-6 col-lg-4">
						<div class="team-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
							<div class="team-card__inner">
								<div class="team-card__image">
									<a href="<?php echo esc_url($item['url']['url']); ?>" class="team-card__image__hover"></a><!-- /.team-card__image__hover -->
									<?php nionx_elementor_rendered_image($item, 'image'); ?>
								</div><!-- /.team-card__image -->
								<div class="team-card__content">
									<h3 class="team-card__content__title">
										<a href="<?php echo esc_url($item['url']['url']); ?>"><?php echo wp_kses($item['name'], 'nionx_allowed_tags'); ?></a>
									</h3><!-- /.team-card__title -->
									<h6 class="team-card__content__designation"><?php echo wp_kses($item['designation'], 'nionx_allowed_tags'); ?></h6><!-- /.team-card__designation -->
									<div class="team-card__content__social">
										<?php echo wp_kses($item['social_network'], 'nionx_allowed_tags'); ?>
									</div><!-- /.team-card__social__list -->
								</div><!-- /.team-card__content -->
							</div><!-- /.team-card__content -->
						</div><!-- /.team-card -->
					</div><!-- /.col-md-6 col-lg-4 -->
				<?php
				endforeach; ?>
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.team-one -->
<?php endif; ?>