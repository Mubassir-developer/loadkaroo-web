<?php

namespace Layerdrops\Nionx\Widgets;


class Banner extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-main-banner';
    }

    public function get_title()
    {
        return __('Banner', 'nionx-addon');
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

        include nionx_get_elementor_option('banner-one-option.php');
        include nionx_get_elementor_option('banner-two-option.php');
        include nionx_get_elementor_option('banner-three-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .hero-wrapper-one__title, {{WRAPPER}} .hero-two__title, {{WRAPPER}} .hero-three__content__title', ['layout_one', 'layout_two', 'layout_three']);
        nionx_elementor_general_style_options($this, 'Sub Title', '{{WRAPPER}} .hero-wrapper-one__text,{{WRAPPER}} .hero-two__text, {{WRAPPER}} .hero-three__content__text', ['layout_one', 'layout_two', 'layout_three']);

        nionx_elementor_general_style_options($this, 'Image Caption', '{{WRAPPER}} .hero-wrapper-one__right .seo__text', ['layout_one']);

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
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('banner-one.php');
        include nionx_get_template('banner-two.php');
        include nionx_get_template('banner-three.php');
    }
}
