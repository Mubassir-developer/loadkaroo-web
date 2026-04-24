<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="team-skills-one">
		<div class="container">
			<div class="team-skills-one__top">
				<div class="row">
					<div class="col-md-6 col-lg-6">
						<div class="team-skills-one__content  wow fadeInUp" data-wow-delay='500ms'>
							<?php
							if (!empty($settings['sec_title'])) :
								$this->add_inline_editing_attributes('sec_title', 'none');
								nionx_elementor_rendered_content($this, 'sec_title', 'team-skills-one__title', $settings['section_title_tag_layout_one']);
							endif;
							?>
							<p class="team-skills-one__text"><?php echo wp_kses($settings['content'], 'nionx_allowed_tags'); ?></p><!-- /.team-skills-one__text -->
						</div><!-- /.team-skills-one__content -->
					</div><!-- /.col-md-6 -->
					<div class="col-md-6 col-lg-6">
						<div class="team-skills-one__certificates  wow fadeInUp" data-wow-delay='700ms'>
							<?php
							foreach ($settings['images'] as $item) :  ?>
								<div class="team-skills-one__certificates__item">
									<img src="<?php echo esc_url($item['url']); ?>" alt="<?php echo esc_attr(nionx_get_thumbnail_alt($item['id'])); ?>">
								</div><!-- /.team-skills-one__certificates__item -->
							<?php endforeach; ?>
						</div><!-- /.team-skills-one__certificates -->
					</div><!-- /.col-md-6 -->
				</div><!-- /.row -->
			</div><!-- /.team-skills-one__top -->
		</div><!-- /.container -->
	</section><!-- /.team-skills-one -->
<?php endif; ?>