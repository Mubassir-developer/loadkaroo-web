    <ul class="sidebar__categories list-unstyled">
        <?php
        $categories = get_categories(array(
            'hide_empty' => true, // Include empty categories
        ));
        $i = 1;
        if (!empty($categories)) :
            foreach ($categories as $category) :
        ?>
                <li class="sidebar__categories__item"><a href="<?php esc_url(get_category_link($category->term_id)) ?>"><?php echo esc_html($category->name) ?></a></li>
            <?php
                if ($i ==  $category_count) {
                    break;
                }
                $i++;
            endforeach;
            ?>
        <?php endif; ?>
    </ul><!-- /.sidebar__categories list-unstyled -->