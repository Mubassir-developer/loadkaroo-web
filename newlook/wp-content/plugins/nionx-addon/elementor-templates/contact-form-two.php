<?php
if ('layout_two' == $settings['layout_type']) :

?>
	<section class="contact-one">
		<div class="container">
			<div class="contact-one__inner">
				<div class="row">
					<div class="col-lg-4">
						<div class="contact-one__content  wow fadeInUp" data-wow-duration="1000ms">
							<div class="contact-one__content__head">
								<div class="sec-title wow fadeInUp" data-wow-duration='300ms'>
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
								<p class="contact-one__text"><?php echo wp_kses($settings['layout_two_summary'], 'nionx_allowed_tags'); ?></p><!-- /.contact-one__text -->
							</div><!-- /.contact-one__content__head -->
							<ul class="list-unstyled contact-one__info ml-0">
								<?php
								$i = 1;
								foreach ($settings['layout_two_contact_info'] as $index => $item) : ?>
									<li class="contact-one__info__item">
										<div class="contact-one__info__icon">
											<?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true'], 'i'); ?>
										</div><!-- /.contact-one__info__icon -->
										<div class="contact-one__info__content">
											<p class="contact-one__info__text"><?php echo wp_kses($item['title'], 'nionx_allowed_tags'); ?></p>
											<!-- /.contact-one__info__text -->
											<h4 class="contact-one__info__title"><?php echo wp_kses($item['content'], 'nionx_allowed_tags'); ?></h4><!-- /.contact-one__info__title -->
										</div><!-- /.contact-one__info__content -->
									</li>
								<?php
									$i++;
								endforeach; ?>
							</ul><!-- /.list-unstyled -->
						</div><!-- /.contact-one__content -->
					</div><!-- /.col-xl-7 -->
					<div class="col-lg-8">
						<?php echo str_replace("<br />", "", trim(do_shortcode('[contact-form-7 id="' . $settings['layout_two_select_wpcf7_form'] . '" ]'))); ?>
					</div><!-- /.col-xl-5 -->
				</div><!-- /.row -->
			</div><!-- /.contact-one__inner -->
		</div><!-- /.container -->
	</section><!-- /.contact-one -->
<?php endif; ?>