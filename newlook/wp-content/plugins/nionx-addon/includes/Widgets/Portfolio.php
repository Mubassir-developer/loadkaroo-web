<?php

namespace Layerdrops\Nionx\Widgets;


class Portfolio extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-portfolio';
    }

    public function get_title()
    {
        return __('Portfolio', 'nionx-addon');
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
                    'layout_five' => __('Layout Five', 'nionx-addon'),
                    'layout_six' => __('Layout Six', 'nionx-addon'),
                    'layout_seven' => __('Layout Seven', 'nionx-addon'),
                    'layout_eight' => __('Layout Eight', 'nionx-addon'),
                ]
            ]
        );

        $this->end_controls_section();

        include nionx_get_elementor_option('portfolio-one-option.php');
        include nionx_get_elementor_option('portfolio-two-option.php');
        include nionx_get_elementor_option('portfolio-three-option.php');
        include nionx_get_elementor_option('portfolio-four-option.php');
        include nionx_get_elementor_option('portfolio-five-option.php');
        include nionx_get_elementor_option('portfolio-six-option.php');
        include nionx_get_elementor_option('portfolio-seven-option.php');
        include nionx_get_elementor_option('portfolio-eight-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .section-title__title', ['layout_one', 'layout_three', 'layout_two', 'layout_eight']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .section-title__tagline', ['layout_one', 'layout_three', 'layout_two', 'layout_eight']);

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .portfolio-one__title a,{{WRAPPER}} .portfolio-two__title a', ['layout_one', 'layout_three', 'layout_four', 'layout_two', 'layout_five', 'layout_six', 'layout_seven', 'layout_eight']);
        nionx_elementor_general_style_options($this, 'Tag Line', '{{WRAPPER}} .portfolio-two__cats a,{{WRAPPER}} .portfolio-one__cats a', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven', 'layout_eight']);
        nionx_elementor_general_style_options($this, 'Filter', '{{WRAPPER}} .portfolio-two__filter li .filter-text', ['layout_two']);


        $this->end_controls_section();

        nionx_get_elementor_carousel_options($this, ['layout_one', 'layout_seven', 'layout_eight']);
        nionx_elementor_column_count_options($this, ['layout_three', 'layout_four', 'layout_six']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('portfolio-one.php');
        include nionx_get_template('portfolio-two.php');
        include nionx_get_template('portfolio-three.php');
        include nionx_get_template('portfolio-four.php');
        include nionx_get_template('portfolio-five.php');
        include nionx_get_template('portfolio-six.php');
        include nionx_get_template('portfolio-seven.php');
        include nionx_get_template('portfolio-eight.php');
    }
}
