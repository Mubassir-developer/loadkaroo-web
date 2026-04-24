<?php

namespace Layerdrops\Nionx\Widgets;


class Funfact extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-funfact';
    }

    public function get_title()
    {
        return __('Funfact', 'nionx-addon');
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

        include nionx_get_elementor_option('funfact-one-option.php');
        include nionx_get_elementor_option('funfact-two-option.php');
        include nionx_get_elementor_option('funfact-three-option.php');
        include nionx_get_elementor_option('funfact-four-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title,{{WRAPPER}} .funfact-one__left__content__title', ['layout_one', 'layout_two']);
        nionx_elementor_general_style_options($this, 'Section Sub title', '{{WRAPPER}} .sec-title__tagline,{{WRAPPER}} .funfact-one__left__content__subtitle', ['layout_one', 'layout_two']);

        nionx_elementor_general_style_options($this, 'Funfact Title', '{{WRAPPER}} .funfact-two__right__item__inner__text,{{WRAPPER}} .funfact-one__count, {{WRAPPER}} .funfact-three__item__text,{{WRAPPER}} .funfact-fore__count', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Funfact Number', '{{WRAPPER}} .funfact-two__right__item__inner__count,{{WRAPPER}} .funfact-one__text,{{WRAPPER}} .funfact-three__item__count,{{WRAPPER}} .funfact-fore__text', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);

        $this->end_controls_section();

        //Button style
        $this->start_controls_section(
            'button_style',
            [
                'label' => esc_html__('Button Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .nionx-btn', '{{WRAPPER}} .nionx-btn::before', ['layout_one', 'layout_two']);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('funfact-one.php');
        include nionx_get_template('funfact-two.php');
        include nionx_get_template('funfact-three.php');
        include nionx_get_template('funfact-four.php');
    }
}
