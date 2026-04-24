<?php

namespace Layerdrops\Nionx\Widgets;


class Team extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-team';
    }

    public function get_title()
    {
        return __('Team', 'nionx-addon');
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

        include nionx_get_elementor_option('team-one-option.php');
        include nionx_get_elementor_option('team-two-option.php');
        include nionx_get_elementor_option('team-three-option.php');
        include nionx_get_elementor_option('team-four-option.php');
        include nionx_get_elementor_option('team-five-option.php');

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Content Style', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title,{{WRAPPER}} .team-details__content__title', ['layout_one', 'layout_two', 'layout_five']);
        nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .sec-title__tagline,{{WRAPPER}} .team-details__content__subtitle', ['layout_one', 'layout_two', 'layout_five']);

        nionx_elementor_general_style_options($this, 'Summary', '{{WRAPPER}} .team-details__content__text', ['layout_five']);
        nionx_elementor_general_style_options($this, 'Highlighted Text', '{{WRAPPER}} .team-details__content__highlight__text', ['layout_five']);
        nionx_elementor_general_style_options($this, 'Feature', '{{WRAPPER}} .team-details__list > li,{{WRAPPER}} .team-details__list > li a', ['layout_five']);
        nionx_elementor_general_style_options($this, 'Progressbar', '{{WRAPPER}} .team-details .team-skills__progress__title', ['layout_five']);

        nionx_elementor_general_style_options($this, 'Name', '{{WRAPPER}} .team-card__content__title a', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);
        nionx_elementor_general_style_options($this, 'Designation', '{{WRAPPER}} .team-card__content__designation', ['layout_one', 'layout_two', 'layout_three', 'layout_four']);


        $this->end_controls_section();

        nionx_elementor_column_count_options($this, ['layout_one']);

        nionx_get_elementor_carousel_options($this, ['layout_two', 'layout_four']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('team-one.php');
        include nionx_get_template('team-two.php');
        include nionx_get_template('team-three.php');
        include nionx_get_template('team-four.php');
        include nionx_get_template('team-five.php');
    }
}
