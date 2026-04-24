<?php

$this->start_controls_section(
    'content_section',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_one'
        ]
    ]
);

$this->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Title', 'h3', 'layout_one');


$layout_one_icon_box = new \Elementor\Repeater();

$layout_one_icon_box->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Book Appointment ', 'nionx-addon'),
        'label_block' => true,
    ]
);

nionx_elementor_heading_option($layout_one_icon_box, 'Title', 'h4', 'layout_one');


$layout_one_icon_box->add_control(
    'icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-social-media',
            'library' => 'custom-icon',
        ],
    ]
);

$this->add_control(
    'layout_one_icon_box',
    [
        'label' => __('Items', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_one_icon_box->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);

$this->end_controls_section();
