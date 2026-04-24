<?php

namespace Layerdrops\Nionx\Widgets;


class Service extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-service';
    }

    public function get_title()
    {
        return __('Service', 'nionx-addon');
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
                ]
            ]
        );


        $this->end_controls_section();

        include nionx_get_elementor_option('service-one-option.php');
        include nionx_get_elementor_option('service-two-option.php');
        include nionx_get_elementor_option('service-three-option.php');
        include nionx_get_elementor_option('service-four-option.php');
        include nionx_get_elementor_option('service-five-option.php');
        include nionx_get_elementor_option('service-six-option.php');
        include nionx_get_elementor_option('service-seven-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );


        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title', ['layout_one', 'layout_two', 'layout_three', 'layout_seven']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .sec-title__tagline', ['layout_one', 'layout_two', 'layout_three', 'layout_seven']);

        nionx_elementor_general_style_options($this, 'Service Title', '{{WRAPPER}} .service-card-two__title a,{{WRAPPER}} .service-two__single__item__title a,{{WRAPPER}} .service-three__item__content__title a,{{WRAPPER}} .feature-three__item__title a', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven']);
        nionx_elementor_general_style_options($this, 'Service Summary', '{{WRAPPER}} .service-card-two__text, .service-three__item__content__text, .feature-three__item__text', ['layout_one', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven']);

        nionx_elementor_general_style_options($this, 'Icon Color', '{{WRAPPER}} .service-two__single__item__icon,{{WRAPPER}} .service-three__item__icon i,{{WRAPPER}} .feature-three__item__icon i,{{WRAPPER}} .service-card-two__icon i', ['layout_two', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven']);

        nionx_elementor_general_style_options($this, 'Check List', '{{WRAPPER}} .service-two__content__list__item', ['layout_two']);
        $this->end_controls_section();

        //button style
        // $this->start_controls_section(
        //     'button_style',
        //     [
        //         'label' => esc_html__('Button Style', 'nionx-addon'),
        //         'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        //     ]
        // );

        // nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .service-card-two__link,{{WRAPPER}} .nionx-btn--base::before', '{{WRAPPER}} .service-card-two__link:hover,{{WRAPPER}} .nionx-btn--base:hover', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);

        // $this->end_controls_section();

        nionx_get_elementor_carousel_options($this, ['layout_three', 'layout_six', 'layout_seven']);
        nionx_elementor_column_count_options($this, ['layout_one', 'layout_two']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('service-one.php');
        include nionx_get_template('service-two.php');
        include nionx_get_template('service-three.php');
        include nionx_get_template('service-four.php');
        include nionx_get_template('service-five.php');
        include nionx_get_template('service-six.php');
        include nionx_get_template('service-seven.php');
    }
}
