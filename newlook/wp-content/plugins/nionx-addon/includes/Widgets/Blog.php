<?php

namespace Layerdrops\Nionx\Widgets;


class Blog extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-blog';
    }

    public function get_title()
    {
        return __('Blog', 'nionx-addon');
    }

    public function get_icon()
    {
        return 'eicon-cogs';
    }

    public function get_categories()
    {
        return ['nionx-category'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'layout_section',
            [
                'label' => __('Layout', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout_type',
            [
                'label' => __('Select Layout', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'default' => 'layout_one',
                'options' => [
                    'layout_one' => __('Layout One', 'nionx-addon'),
                    'layout_two' => __('Layout Two', 'nionx-addon'),
                    'layout_three' => __('Layout Three', 'nionx-addon'),
                    'layout_four' => __('Layout Four', 'nionx-addon'),
                ]
            ]
        );

        $this->end_controls_section();

        include  nionx_get_elementor_option('blog-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title', ['layout_one', 'layout_two']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .sec-title__tagline', ['layout_one', 'layout_two']);

        nionx_elementor_general_style_options($this, 'Post Title', '{{WRAPPER}} .blog-card__title a,{{WRAPPER}} .blog-card-three__title', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Post Meta', '{{WRAPPER}} .comments-link a', ['layout_one', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Post Date', '{{WRAPPER}} .blog-card__date__day,{{WRAPPER}} .blog-card-three__date', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);

        nionx_elementor_general_style_options($this, 'Read More', '{{WRAPPER}} .blog-card__content__btn__link,{{WRAPPER}} .blog-card-three__content__btn__link', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);

        $this->end_controls_section();
        nionx_get_elementor_carousel_options($this, ['layout_four']);
        nionx_elementor_column_count_options($this, ['layout_one', 'layout_two', 'layout_three']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('blog-one.php');
        include nionx_get_template('blog-two.php');
        include nionx_get_template('blog-three.php');
        include nionx_get_template('blog-four.php');
    }
}
