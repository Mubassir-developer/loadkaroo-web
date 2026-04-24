<?php

namespace Layerdrops\Nionx\Widgets;


class MainSlider extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-main-slider';
    }

    public function get_title()
    {
        return __('Main Slider', 'nionx-addon');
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

        include nionx_get_elementor_option('main-slider-one-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .main-slider-one__title, {{WRAPPER}} .main-slider-two__title, {{WRAPPER}} .main-slider-three__title', ['layout_one', 'layout_two', 'layout_three']);
        nionx_elementor_general_style_options($this, 'Sub Title', '{{WRAPPER}} .main-slider-one__sub-title, {{WRAPPER}} .main-slider-two__sub-title, {{WRAPPER}} .main-slider-three__sub-title', ['layout_one', 'layout_two', 'layout_three']);
        nionx_elementor_general_style_options($this, 'Video Text', '{{WRAPPER}} .curved-circle--item span', ['layout_three']);

        $this->end_controls_section();

        nionx_get_elementor_carousel_options($this, ['layout_one', 'layout_two', 'layout_three']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('main-slider-one.php');
    }
}
