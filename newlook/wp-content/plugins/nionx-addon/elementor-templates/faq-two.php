<?php if ('layout_two' == $settings['layout_type']) : ?>

    <div class="faq-page__accordion nionx-accrodion" data-grp-name="nionx-accrodion">
        <?php
        foreach ($settings['layout_two_faq_lists'] as $item) :
        ?>
            <div class="accrodion <?php echo esc_attr(('yes' == $item['active_status'] ? 'active' : '')); ?>">
                <div class="accrodion-title">
                    <<?php echo esc_attr($item['question_title_tag_layout_two']); ?> class="accrodion-title__text"><?php echo wp_kses($item['question'], 'nionx_allowed_tags'); ?><span class="accrodion-title__icon"></span> </<?php echo esc_attr($item['question_title_tag_layout_two']); ?>>
                </div><!-- /.accordian-title -->
                <div class="accrodion-content">
                    <div class="inner">
                        <p class="inner__text"><?php echo wp_kses($item['answer'], 'nionx_allowed_tags'); ?></p>
                    </div><!-- /.accordian-content -->
                </div>
            </div><!-- /.accordian-item -->
        <?php endforeach; ?>

    </div>

<?php endif; ?>