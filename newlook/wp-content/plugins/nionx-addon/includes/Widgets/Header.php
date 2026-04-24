<?php

namespace Layerdrops\Nionx\Widgets;


class Header extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-header';
    }

    public function get_title()
    {
        return __('Header', 'nionx-addon');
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
                'label' => __('Layout Type', 'nionx-addon'),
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

        include nionx_get_elementor_option('header-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Style Options', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Menu', '{{WRAPPER}} .main-menu .main-menu__list > li > a,{{WRAPPER}} .main-menu .main-menu__list > li > ul > li > a', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Top Contact', '{{WRAPPER}} .topbar-one__info__item , {{WRAPPER}} .topbar-one__info__item a', ['layout_one', 'layout_two']);
        nionx_elementor_general_style_options($this, 'Top Date', '{{WRAPPER}} .topbar-one__text span', ['layout_one', 'layout_two']);
        nionx_elementor_general_style_options($this, 'Top Info Title', '{{WRAPPER}} .topbar-fore__info__content__sub-title', ['layout_four']);
        nionx_elementor_general_style_options($this, 'Top Info content', '{{WRAPPER}} .topbar-fore__info__content__title', ['layout_four']);
        nionx_elementor_general_style_options($this, 'Call Text', '{{WRAPPER}} .main-header .info__item__content__text', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Call Number', '{{WRAPPER}} .main-header .info__item__content__call', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Call Icon', '{{WRAPPER}} .main-header .info__item__icon', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Search & User Icon', '{{WRAPPER}} .main-header .info__item i', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);

        $this->end_controls_section();

        //Button style
        $this->start_controls_section(
            'button_style',
            [
                'label' => esc_html__('Button Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .nionx-btn', '{{WRAPPER}} .nionx-btn::before', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('header.php');
    }
}
