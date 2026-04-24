<?php if ('layout_two' == $settings['layout_type']) : ?>
	<section class="team-one">
		<div class="container">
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
			<div class="team-one__carousel nionx-owl__carousel nionx-owl__carousel--with-shadow nionx-owl__carousel--basic-nav owl-carousel" data-owl-options='<?php echo esc_attr(nionx_get_owl_options($settings)); ?>'>
				<?php
				foreach ($settings['layout_two_team_items'] as $item) : ?>
					<div class="item">
						<div class="team-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
							<div class="team-card__inner">
								<div class="team-card__image">
									<a href="<?php echo esc_url($item['url']['url']); ?>" <?php esc_attr(!empty($item['url']['is_external']) ? "target=_blank" : ' '); ?> class="team-card__image__hover"></a><!-- /.team-card__image__hover -->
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
					</div><!-- /.item -->
				<?php
				endforeach; ?>
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.team-one -->
<?php endif; ?>