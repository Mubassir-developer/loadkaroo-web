<?php

namespace Layerdrops\Nionx\Widgets;


class SidebarCallToAction extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'nionx-sidebar-call-to-action';
    }

    public function get_title()
    {
        return __('Sidebar Call To Action', 'nionx-addon');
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
                ]
            ]
        );

        $this->end_controls_section();

        include nionx_get_elementor_option('sidebar-call-action-option.php');
        include nionx_get_elementor_option('sidebar-call-action-two-option.php');

        //style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Style Options', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .service-sidebar__contact-title', ['layout_one']);
        nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .nionx-btn', '{{WRAPPER}} .nionx-btn::before', ['layout_one']);

        nionx_elementor_general_style_options($this, 'Email Title', '{{WRAPPER}} .faq-page__contact__title.email', ['layout_two']);
        nionx_elementor_general_style_options($this, 'Email Info Text', '{{WRAPPER}} .faq-page__contact__number.email', ['layout_two']);
        nionx_elementor_general_style_options($this, 'Email Address', '{{WRAPPER}} .faq-page__contact__number.email a', ['layout_two']);

        nionx_elementor_general_style_options($this, 'Call Title', '{{WRAPPER}} .faq-page__contact__title.call', ['layout_two']);
        nionx_elementor_general_style_options($this, 'Call Info Text', '{{WRAPPER}} .faq-page__contact__number.call', ['layout_two']);
        nionx_elementor_general_style_options($this, 'Call Address', '{{WRAPPER}} .faq-page__contact__number.call a', ['layout_two']);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('sidebar-call-action-one.php');
        include nionx_get_template('sidebar-call-action-two.php');
    }
}
