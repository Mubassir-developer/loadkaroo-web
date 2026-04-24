<?php if ('layout_one' == $settings['layout_type']) : ?>
	<div class="service-details__single wow fadeInUp" data-wow-delay='300ms'>
		<div class="row gutter-y-30 align-items-center">
			<div class="col-md-5">
				<div class="service-details__image__item">
					<?php nionx_elementor_rendered_image($settings, 'image'); ?>
				</div><!-- /.service-details__image__circle -->
			</div><!-- /.col-md-6 -->
			<div class="col-md-7">
				<div class="service-details__benefit">
					<?php
					if (!empty($settings['sec_title'])) :
						$this->add_inline_editing_attributes('sec_title', 'none');
						nionx_elementor_rendered_content($this, 'sec_title', 'service-details__benefit__title', $settings['section_title_tag_layout_one']);
					endif;
					?>
					<p class="service-details__benefit__text"><?php echo wp_kses($settings['summary'], 'nionx_allowed_tags'); ?></p>
					<h4 class="service-details__benefit__sub_title"><?php echo wp_kses($settings['highlighted_text'], 'nionx_allowed_tags'); ?></h4>
					<ul class="list-unstyled service-details__list ml-0">
						<?php $i = 1;
						foreach ($settings['benefit_check_list'] as $index => $item) : ?>
							<li> <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></li>
						<?php $i++;
						endforeach; ?>
					</ul><!-- /.list-unstyled team-details__list -->
				</div>
			</div><!-- /.col-md-6 -->
		</div><!-- /.row -->
	</div><!-- /.service-details__single-->
<?php endif; ?>