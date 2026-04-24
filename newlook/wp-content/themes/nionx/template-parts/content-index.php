<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nionx
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-one__item col-md-12'); ?>>
	<div class="blog-card blog-card-two  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
		<?php if (has_post_thumbnail()) : ?>
			<div class="blog-card__image">
				<?php the_post_thumbnail('nionx_blog_770X450');  ?>
				<?php the_post_thumbnail('nionx_blog_770X450');  ?>
				<a href="<?php the_permalink(); ?>" class="blog-card__image__link"></a>
				<div class="blog-card__date"><?php echo get_the_date(); ?></div><!-- /.blog-card__date -->
			</div><!-- /.blog-card__image -->
		<?php endif; ?>
		<div class=" blog-card-two__content">
			<ul class="list-unstyled blog-card__meta">
				<li class="blog-card__meta__item"><?php nionx_posted_by(); ?></li>
				<?php if (!empty(get_comments_number())) : ?>
					<li class="blog-card__meta__item"><?php nionx_comment_count(); ?></li>
				<?php endif; ?>
			</ul><!-- /.list-unstyled blog-card__meta -->
			<h3 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><!-- /.blog-card__title -->
			<?php $nionx_excerpt_count = apply_filters('nionx_excerpt_count', 35); ?>
			<p class="blog-card-two__text"><?php nionx_excerpt($nionx_excerpt_count); ?></p><!-- /.blog-card-two__text -->
			<a href="<?php the_permalink(); ?>" class="blog-card__link nionx-btn"><?php esc_html_e('Read More', 'nionx'); ?></a><!-- /.blog-card__link -->
		</div><!-- /.blog-card-two__content -->
	</div><!-- /.blog-card -->
</article><!-- #post-<?php the_ID(); ?> -->