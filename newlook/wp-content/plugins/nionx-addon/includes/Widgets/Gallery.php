<?php

namespace Layerdrops\Nionx\Widgets;


class Gallery extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-gallery';
    }

    public function get_title()
    {
        return __('Gallery', 'nionx-addon');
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
                ]
            ]
        );

        $this->end_controls_section();

        include nionx_get_elementor_option('gallery-one-option.php');
        include nionx_get_elementor_option('gallery-two-option.php');
        include nionx_get_elementor_option('gallery-three-option.php');
        include nionx_get_elementor_option('gallery-four-option.php');
        include nionx_get_elementor_option('gallery-five-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Gallery Title', '{{WRAPPER}} .gallery-two__info__title', ['layout_five']);

        $this->end_controls_section();

        nionx_get_elementor_carousel_options($this, ['layout_two']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('gallery-one.php');
        include nionx_get_template('gallery-two.php');
        include nionx_get_template('gallery-three.php');
        // include nionx_get_template('gallery-four.php');
        // include nionx_get_template('gallery-five.php');
    }
}
