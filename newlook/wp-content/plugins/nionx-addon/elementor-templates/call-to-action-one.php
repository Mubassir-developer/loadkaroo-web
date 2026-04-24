<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="cta-fore">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-7">
					<?php
					if (!empty($settings['title'])) :
						$this->add_inline_editing_attributes('title', 'none');
						nionx_elementor_rendered_content($this, 'title', 'cta-fore__title', $settings['section_title_tag_layout_one']);
					endif;
					?>
				</div><!-- /.col-md-7 -->
				<div class="col-md-5">
					<div class="cta-fore__link">
						<a href="<?php echo esc_url($settings['button_url']['url']); ?>" <?php esc_attr(!empty($settings['button_url']['is_external']) ? "target=_blank" : ' '); ?> class="cta-fore__link__btn nionx-btn">
							<?php echo esc_html($settings['button_label']); ?>
						</a>
					</div><!-- / -->
				</div><!-- /.col-md-5 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.cta-one -->

<?php endif; ?>