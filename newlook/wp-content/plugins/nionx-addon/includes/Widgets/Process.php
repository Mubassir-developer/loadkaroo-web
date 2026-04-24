<?php

namespace Layerdrops\Nionx\Widgets;


class Process extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-process';
    }

    public function get_title()
    {
        return __('Work Process', 'nionx-addon');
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
                ]
            ]
        );

        $this->end_controls_section();

        include nionx_get_elementor_option('process-one-option.php');
        include nionx_get_elementor_option('process-two-option.php');

        //style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Style Options', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title', ['layout_one', 'layout_two']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .sec-title__tagline', ['layout_one', 'layout_two']);

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .work-process-one__item__title,{{WRAPPER}} .work-process-two__item__title', ['layout_one', 'layout_two']);
        nionx_elementor_general_style_options($this, 'Sub Title', '{{WRAPPER}} .work-process-one__item__text', ['layout_one']);
        nionx_elementor_general_style_options($this, 'Summary', '{{WRAPPER}} .work-process-one__item__title,{{WRAPPER}} .work-process-two__item__text', ['layout_two']);


        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('process-one.php');
        include nionx_get_template('process-two.php');
    }
}
