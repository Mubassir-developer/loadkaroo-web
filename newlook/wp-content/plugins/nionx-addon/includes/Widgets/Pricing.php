<?php

namespace Layerdrops\Nionx\Widgets;


class Pricing extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-pricing';
    }

    public function get_title()
    {
        return __('Pricing', 'nionx-addon');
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

        include nionx_get_elementor_option('pricing-one-option.php');
        include nionx_get_elementor_option('pricing-two-option.php');
        include nionx_get_elementor_option('pricing-three-option.php');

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

        nionx_elementor_general_style_options($this, 'Heading', '{{WRAPPER}} .package-page .price-page__inner__btn', ['layout_two']);

        nionx_elementor_general_style_options($this, 'Plan Title', '{{WRAPPER}} .package-card__head__title', ['layout_one', 'layout_two', 'layout_three']);
        nionx_elementor_general_style_options($this, 'Price', '{{WRAPPER}} .package-card__head__price', ['layout_one', 'layout_two', 'layout_three']);
        nionx_elementor_general_style_options($this, 'Price Tagline', '{{WRAPPER}} .package-card__head__price__month', ['layout_one', 'layout_two', 'layout_three']);
        nionx_elementor_general_style_options($this, 'Service List', '{{WRAPPER}} .package-card__content__list__item', ['layout_one', 'layout_two', 'layout_three']);

        $this->end_controls_section();

        //button style
        $this->start_controls_section(
            'button_style',
            [
                'label' => esc_html__('Button Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => ['layout_one', 'layout_two', 'layout_three']
                ]
            ]
        );

        nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .package-card__content__link .nionx-btn', '{{WRAPPER}} .package-card__content__link .nionx-btn::before', ['layout_one', 'layout_two', 'layout_three']);

        $this->end_controls_section();

        nionx_get_elementor_carousel_options($this, ['layout_three']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('pricing-one.php');
        include nionx_get_template('pricing-two.php');
        include nionx_get_template('pricing-three.php');
    }
}
