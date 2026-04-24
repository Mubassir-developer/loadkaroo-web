<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="team-form-one">
		<!-- /.team-form-one__bg -->
		<div class="team-form-one__bg" style="background-image: url(<?php echo esc_url($settings['layout_shape']['url']); ?>);"></div>
		<div class="container">
			<div class="sec-title wow fadeInUp" data-wow-duration='300ms'>
				<?php
				if (!empty($settings['layout_one_sec_sub_title'])) :
					$this->add_inline_editing_attributes('layout_one_sec_sub_title', 'none');
					nionx_elementor_rendered_content($this, 'layout_one_sec_sub_title', 'sec-title__tagline', $settings['section_sub_title_tag_layout_one']);
				endif;

				if (!empty($settings['layout_one_sec_title'])) :
					$this->add_inline_editing_attributes('layout_one_sec_title', 'none');
					nionx_elementor_rendered_content($this, 'layout_one_sec_title', 'sec-title__title', $settings['section_title_tag_layout_one']);
				endif;
				?>
			</div><!-- /.sec-title -->
			<?php echo str_replace("<br />", "", trim(do_shortcode('[contact-form-7 id="' . $settings['layout_one_select_wpcf7_form'] . '" ]'))); ?>
		</div><!-- /.container -->
	</section><!-- /.team-form-one -->
<?php endif; ?>