<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nionx
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="blog-details blog-details__content clearfix">

		<div class="blog-card blog-card-two @@extraClassName clearfix">
			<?php if (has_post_thumbnail()) : ?>
				<div class="blog-card__image wow fadeInUp" data-wow-delay='300ms'>
					<?php the_post_thumbnail('nionx_blog_770X450');  ?>
					<div class="blog-card__date"><?php echo get_the_date(); ?></div><!-- /.blog-card__date -->
				</div><!-- /.blog-card__image -->
			<?php endif; ?>
			<div class=" blog-card-two__content--two">
				<ul class="list-unstyled blog-card__meta">
					<li class="blog-card__meta__item"><?php nionx_posted_by(); ?></li>
					<?php if (!empty(get_comments_number())) : ?>
						<li class="blog-card__meta__item"><?php nionx_comment_count(); ?></li>
					<?php endif; ?>
				</ul><!-- /.list-unstyled blog-card__meta -->
				<!-- /.blog-card__title -->
				<?php
				the_content(
					sprintf(
						wp_kses(
							/* translators: %s: Name of current post. Only visible to screen readers */
							__('Continue reading<span class="screen-reader-text"> "%s"</span>', 'nionx'),
							array(
								'span' => array(
									'class' => array(),
								),
							)
						),
						wp_kses_post(get_the_title())
					)
				);

				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__('Pages:', 'nionx'),
						'after'  => '</div>',
					)
				);
				?>
				<!-- /.blog-card-two__text -->
			</div><!-- /.blog-card-two__content -->
		</div><!-- /.blog-card -->

		<div class="blog-details__meta">
			<?php nionx_entry_footer(); ?>
		</div><!-- /.blog-details__meta -->
	</div><!-- /.blog-details -->
</article><!-- #post-<?php the_ID(); ?> -->