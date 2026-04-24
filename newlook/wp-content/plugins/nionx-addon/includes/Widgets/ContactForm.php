<?php

namespace Layerdrops\Nionx\Widgets;


class ContactForm extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-contact-form';
    }

    public function get_title()
    {
        return __('Contact Form', 'nionx-addon');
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
                    // 'layout_five' => __('Layout Five', 'nionx-addon'),
                ]
            ]
        );

        $this->end_controls_section();

        include nionx_get_elementor_option('contact-form-one-option.php');
        include nionx_get_elementor_option('contact-form-two-option.php');
        include nionx_get_elementor_option('contact-form-three-option.php');
        include nionx_get_elementor_option('contact-form-four-option.php');
        // include nionx_get_elementor_option('contact-form-five-option.php');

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
        nionx_elementor_general_style_options($this, 'Section Summary', '{{WRAPPER}} .contact-one__text,{{WRAPPER}} .contact-one__text', ['layout_two']);

        nionx_elementor_general_style_options($this, 'Info  Title', '{{WRAPPER}} .contact-one__info__text', ['layout_two']);
        nionx_elementor_general_style_options($this, 'Info  Content', '{{WRAPPER}} .contact-one__info__title a', ['layout_two']);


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

        //form Option style
        $this->start_controls_section(
            'form_style',
            [
                'label' => esc_html__('Form Field Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_form_style_options($this, 'Input Text', '{{WRAPPER}} input[type="text"]', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_form_style_options($this, 'Input Email', '{{WRAPPER}} input[type="email"]', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_form_style_options($this, 'Textarea', '{{WRAPPER}}  textarea', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_form_style_options($this, 'Input Url', '{{WRAPPER}} input[type="url"]', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_form_style_options($this, 'Input Number', '{{WRAPPER}} input[type="number"]', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);
        nionx_elementor_form_style_options($this, 'Input Tel', '{{WRAPPER}} input[type="tel"]', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five']);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('contact-form-one.php');
        include nionx_get_template('contact-form-two.php');
        include nionx_get_template('contact-form-three.php');
        // include nionx_get_template('contact-form-four.php');
        // include nionx_get_template('contact-form-five.php');
    }
}
