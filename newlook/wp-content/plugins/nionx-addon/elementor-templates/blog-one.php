<?php if ('layout_one' == $settings['layout_type']) : ?>
	<section class="blog-one blog-addon">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='800ms'>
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
			<div class="row gutter-y-30">
				<?php
				$blog_post_one_query_paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
				if (!empty($settings['select_category'])) :
					$blog_post_one_query_args = array(
						'post_type' => 'post',
						'post_status' => 'publish',
						'ignore_sticky_posts' => true,
						'orderby' => 'date',
						'order'   => $settings['query_order'],
						'posts_per_page' => $settings['post_count']['size'],
						'paged'          => $blog_post_one_query_paged,
						'tax_query' => array(
							array(
								'taxonomy' => 'category',
								'field' => 'slug',
								'terms' => $settings['select_category']
							)
						)
					);
				else :
					$blog_post_one_query_args = array(
						'post_type' => 'post',
						'post_status' => 'publish',
						'ignore_sticky_posts' => true,
						'orderby' => 'date',
						'paged'          => $blog_post_one_query_paged,
						'order'   => $settings['query_order'],
						'posts_per_page' => $settings['post_count']['size']
					);

				endif;
				$blog_post_one_query = new \WP_Query($blog_post_one_query_args);
				$i = 1;

				while ($blog_post_one_query->have_posts()) :
					$blog_post_one_query->the_post();

					$comments_number = get_comments_number();
					$user = wp_get_current_user();
					$author_id = get_the_author_meta('ID');
					$author_img = get_avatar_url($author_id, array("size" => 31));
				?>
					<div class="col-md-6 col-lg-4">
						<div class="blog-card wow fadeInUp" data-wow-delay='300ms'>
							<div class="blog-card__image">
								<?php the_post_thumbnail('nionx_blog_370X353'); ?>
								<?php the_post_thumbnail('nionx_blog_370X353'); ?>
								<a href="<?php the_permalink(); ?>" class="blog-card__image__link">
									<span class="sr-only"><?php the_title(); ?></span>
								</a>
							</div><!-- /.blog-card__image -->

							<div class="blog-card__content">

								<div class="blog-card__meta">
									<div class="blog-card__date"><span class="blog-card__date__day"><?php the_time('d'); ?></span><?php the_time('M'); ?></div><!-- /.blog-card__date -->
									<?php nionx_comment_count(); ?>
								</div><!-- /.list-unstyled blog-card__meta -->

								<h3 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><!-- /.blog-card__title -->

								<div class="blog-card__content__btn">
									<a href="<?php the_permalink(); ?>" class="blog-card__content__btn__link"><?php echo esc_html($settings['read_more']); ?><?php \Elementor\Icons_Manager::render_icon($settings['blog_icon'], ['aria-hidden' => 'true'], 'i'); ?></a><!-- /.blog-card__link -->
								</div><!-- /.blog-card__btn -->

							</div><!-- /.blog-card__content -->
						</div><!-- /.blog-card -->
					</div><!-- /.col-md-6 col-lg-4 -->
				<?php $i++;
				endwhile; ?>
				<?php if ('yes' == $settings['pagination_status']) : ?>
					<div class="col-lg-12">
						<div class="blog-pagination portfolio-page__btn-box justify-content-center text-center">
							<?php nionx_custom_query_pagination($blog_post_one_query_paged, $blog_post_one_query->max_num_pages); ?>
						</div><!-- /.blog-post-pagination -->
					</div><!-- /.col-lg-12 -->
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div><!-- /.row -->
		</div><!-- /.container -->
	</section><!-- /.blog-one blog-one__page -->

<?php endif; ?>