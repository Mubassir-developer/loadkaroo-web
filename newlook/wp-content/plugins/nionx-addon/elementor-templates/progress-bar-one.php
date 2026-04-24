<?php if ('layout_one' == $settings['layout_type']) : ?>
	<div class="experience-one__right">
		<ul class="experience-one__progress-list list-unstyled ml-0">
			<?php
			$i = 1;
			foreach ($settings['progress_bar'] as $index => $item) : ?>
				<li class="experience-one__progress">
					<?php
					if (!empty($item['title'])) :
						nionx_basic_rendered_content($this, $item,  'title', 'experience-one__progress-title', $item['title_tag_layout_one']);
					endif;
					?>
					<div class="bar">
						<div class="bar-inner count-bar" data-percent="<?php echo esc_attr($item['progress_count']['size']); ?>%">
							<div class="count-text"><?php echo esc_attr($item['progress_count']['size']); ?>%</div>
						</div>
					</div>
				</li>
			<?php $i++;
			endforeach; ?>
		</ul>
	</div>
<?php endif; ?>