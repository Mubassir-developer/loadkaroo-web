<ul class="sidebar__posts list-unstyled">
    <?php while ($recent_posts->have_posts()) :
        $recent_posts->the_post(); ?>
        <li class="sidebar__posts__item">
            <div class="sidebar__posts__image">
                <?php the_post_thumbnail('nionx_blog_70X70'); ?>
            </div><!-- /.sidebar__posts__image -->
            <div class="sidebar__posts__content">
                <p class="sidebar__posts__meta">
                    <a href="<?php the_permalink(); ?>"><i class="icon-clock"></i><?php the_time('d M, Y'); ?></a>
                </p><!-- /.sidebar__posts__date -->
                <h4 class="sidebar__posts__title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $instance['title_word_limit'], ''); ?></a></h4><!-- /.sidebar__posts__title -->
            </div><!-- /.sidebar__posts__content -->
        </li>
    <?php endwhile;
    wp_reset_postdata(); ?>
</ul><!-- /.sidebar__posts list-unstyled -->