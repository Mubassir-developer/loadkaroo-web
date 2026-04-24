<?php

namespace Layerdrops\Nionx\Widgets;


class Subscribe extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'subscribe';
    }

    public function get_title()
    {
        return __('Subscribe', 'nionx-addon');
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
                ]
            ]
        );

        $this->end_controls_section();

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .cta-one__content__title,{{WRAPPER}} .cta-three__content__title,{{WRAPPER}} .cta-five__content__title', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .cta-three__content__text', ['layout_two']);

        $this->end_controls_section();

        //button style
        $this->start_controls_section(
            'button_style',
            [
                'label' => esc_html__('Button Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .nionx-btn', '{{WRAPPER}} .nionx-btn::before', ['layout_one', 'layout_two', 'layout_three']);

        $this->end_controls_section();

        include nionx_get_elementor_option('subscribe-one-option.php');
        include nionx_get_elementor_option('subscribe-two-option.php');
        include nionx_get_elementor_option('subscribe-three-option.php');
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('subscribe-one.php');
        include nionx_get_template('subscribe-two.php');
        include nionx_get_template('subscribe-three.php');
    }
}
