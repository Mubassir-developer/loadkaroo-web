<?php

namespace Layerdrops\Nionx\Widgets;


class Testimonials extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-testimonials';
    }

    public function get_title()
    {
        return __('Testimonials', 'nionx-addon');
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
                ]
            ]
        );

        $this->end_controls_section();

        include nionx_get_elementor_option('testimonial-one-option.php');
        include nionx_get_elementor_option('testimonial-two-option.php');
        include nionx_get_elementor_option('testimonial-three-option.php');
        include nionx_get_elementor_option('testimonial-four-option.php');
        // include nionx_get_elementor_option('testimonial-five-option.php');
        // include nionx_get_elementor_option('testimonial-six-option.php');


        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .sec-title__tagline', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Section Summary', '{{WRAPPER}} .testimonials-one__text', ['layout_two']);

        nionx_elementor_general_style_options($this, 'Name', '{{WRAPPER}} .testimonial-three__author__name,{{WRAPPER}} .testimonials-one__thumb__author__content__name,{{WRAPPER}} .testimonials-card__author__name,{{WRAPPER}} .testimonials-five__thumb__author__content__name', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_general_style_options($this, 'Designation', '{{WRAPPER}} .testimonial-three__author__deg,{{WRAPPER}} .testimonials-one__thumb__author__content__deg,{{WRAPPER}} .testimonials-card__author__degeneration, {{WRAPPER}} .testimonials-five__thumb__author__content__deg', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .testimonial-three__content__title,{{WRAPPER}} .testimonials-one__thumb__title,{{WRAPPER}} .testimonials-five__inner__title', ['layout_one', 'layout_two', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Testimonial', '{{WRAPPER}} .testimonial-three__content__text,{{WRAPPER}} .testimonials-one__thumb__text,{{WRAPPER}} .testimonials-card__top__designation, {{WRAPPER}} .testimonials-five__inner__text', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);

        $this->end_controls_section();

        nionx_get_elementor_carousel_options($this, ['layout_three', 'layout_five', 'layout_six']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('testimonials-one.php');
        include nionx_get_template('testimonials-two.php');
        include nionx_get_template('testimonials-three.php');
        include nionx_get_template('testimonials-four.php');
        // include nionx_get_template('testimonials-five.php');
        // include nionx_get_template('testimonials-six.php');
    }
}
