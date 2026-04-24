<?php

//content
$this->start_controls_section(
    'layout_three_content',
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
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h2', 'layout_three');

$this->add_control(
    'layout_three_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'span', 'layout_three');


$this->add_control(
    'layout_three_summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Text', 'nionx-addon'),
        'default' => __('Default Summary Text', 'nionx-addon'),
    ]
);


$this->add_control(
    'layout_three_button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Make an Appointment', 'nionx-addon'),
        'label_block' => true,
    ]
);


$this->add_control(
    'layout_three_button_url',
    [
        'label' => __('Button Url', 'nionx-addon'),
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
    'layout_three_video_url',
    [
        'label' => __('Video Url', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('#', 'nionx-addon'),
        'label_block' => true,
    ]
);


$layout_three_check_list = new \Elementor\Repeater();

$layout_three_check_list->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Family Problems', 'nionx-addon'),
    ]
);

$layout_three_check_list->add_control(
    'icon',
    [
        'label' => __('Check Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'fa fa-check',
            'library' => 'font-awesome',
        ],
    ]
);

$this->add_control(
    'layout_three_check_list',
    [
        'label' => __('Check Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_three_check_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);

$this->end_controls_section();

$this->start_controls_section(
    'layout_three_section_image',
    [
        'label' => __('Images', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);

$this->add_control(
    'layout_three_image_one',
    [
        'label' => __('Image One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);

$this->add_control(
    'layout_three_image_two',
    [
        'label' => __('Image Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->end_controls_section();
