<?php

namespace Layerdrops\Nionx\Widgets;


class SidebarNavmenu extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'sidebar-nav';
    }

    public function get_title()
    {
        return __('Sidebar Nav Menus', 'nionx-addon');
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
                    // 'layout_two' => __('Layout Two', 'nionx-addon'),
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
                'label' => __('Widget Title', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('ALL SERVICES', 'nionx-addon'),
                'label_block' => true
            ]
        );

        nionx_elementor_heading_option($this, 'Widget Title', 'h3', 'layout_one');

        $nav_menus = new \Elementor\Repeater();

        $nav_menus->add_control(
            'title',
            [
                'label' => __('Title', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Search Engine Optimization', 'nionx-addon'),
                'label_block' => true,
            ]
        );

        $nav_menus->add_control(
            'url',
            [
                'label' => __('Url', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('#', 'nionx-addon'),
                'show_external' => false,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'show_label' => true,
            ]
        );

        $nav_menus->add_control(
            'active_status',
            [
                'label' => __('Is active?', 'nionx-addon'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'nionx-addon'),
                'label_off' => __('No', 'nionx-addon'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'nav_items',
            [
                'label' => __('Nav Items', 'ogency-addon'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => $nav_menus->get_controls(),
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

        nionx_elementor_general_style_options($this, 'Widget Title', '{{WRAPPER}} .service-sidebar__title', ['layout_one']);
        nionx_elementor_general_style_options($this, 'Active Nav Menu', '{{WRAPPER}} .service-sidebar__nav li.current a', ['layout_one']);
        nionx_elementor_general_style_options($this, 'Nav Menu', '{{WRAPPER}} .service-sidebar__nav li a', ['layout_one']);


        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        include nionx_get_template('sidebar-nav-menu-one.php');
        // include nionx_get_template('sidebar-nav-menu-two.php');
    }
}
