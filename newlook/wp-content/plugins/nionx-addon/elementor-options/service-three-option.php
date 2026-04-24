<?php

$this->start_controls_section(
    'content_section_three',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);

$this->add_control(
    'layout_three_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'default' => __('Awesome Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_three');

$this->add_control(
    'layout_three_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'default' => __('Awesome Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_three');

$service_list_three = new \Elementor\Repeater();

$service_list_three->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($service_list_three, 'Service Title', 'h3', 'layout_three');

$service_list_three->add_control(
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

$service_list_three->add_control(
    'summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add Summary', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
    ]
);

$service_list_three->add_control(
    'icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-search-1-1',
            'library' => 'custom-icon',
        ],
    ]
);

$service_list_three->add_control(
    'image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ]
    ]
);


$this->add_control(
    'service_list_three',
    [
        'label' => __('Service Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $service_list_three->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);

$this->add_control(
    'layout_three_bg_image',
    [
        'label' => __('Background Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => []
    ]
);


$this->end_controls_section();
