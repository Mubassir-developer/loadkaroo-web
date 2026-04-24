<?php

namespace Layerdrops\Nionx\Widgets;


class SidebarDownload extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'sidebar-download';
    }

    public function get_title()
    {
        return __('Sidebar Download', 'nionx-addon');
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
                ]
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('Title', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Project agreement form', 'nionx-addon'),
                'label_block' => true,
            ]
        );

        nionx_elementor_heading_option($this, 'Title', 'h3', 'layout_one');

        $this->add_control(
            'url',
            [
                'label' => __('File Url', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('#', 'nionx-addon'),
                'show_external' => false,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'show_label' => false,
            ]
        );

        $this->add_control(
            'file_size',
            [
                'label' => __('File Size', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('3.9KB', 'nionx-addon'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => __('Icon', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'icon-pdf-file',
                    'library' => 'custom-icon',
                ],
            ]
        );

        $this->end_controls_section();

        //General style
        $this->start_controls_section(
            'general_style',
            [
                'label' => esc_html__('Style Options', 'nionx-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .services-details__document__title a', ['layout_one']);
        nionx_elementor_general_style_options($this, 'File Size', '{{WRAPPER}} .services-details__document__text', ['layout_one']);
        nionx_elementor_general_style_options($this, 'icon', '{{WRAPPER}} .services-details__document__icon span', ['layout_one']);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('sidebar-download-one.php');
    }
}
