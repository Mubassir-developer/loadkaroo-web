<?php

//content
$this->start_controls_section(
    'layout_twelve_content',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_twelve'
        ]
    ]
);


$this->add_control(
    'layout_twelve_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_twelve');

$this->add_control(
    'layout_twelve_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_twelve');

$this->add_control(
    'layout_twelve_summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Summary', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
    ]
);

$this->add_control(
    'about_twelve_summary_hr',
    [
        'type' => \Elementor\Controls_Manager::DIVIDER,
    ]
);

$layout_twelve_features_list = new \Elementor\Repeater();

$layout_twelve_features_list->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);


$layout_twelve_features_list->add_control(
    'content',
    [
        'label' => __('Content', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Content', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_twelve_features_list->add_control(
    'icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-laptop',
            'library' => 'custom-icon',
        ],
    ]
);

$this->add_control(
    'layout_twelve_features_list',
    [
        'label' => __('Feature Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_twelve_features_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ name }}}',
    ]
);


$this->add_control(
    'layout_twelve_video_url',
    [
        'label' => __('Video Url', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Video Url', 'nionx-addon'),
        'default' => __('#', 'nionx-addon'),
        'label_block' => true
    ]
);


$this->add_control(
    'layout_twelve_video_bg_image',
    [
        'label' => __('Video Bg Image ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);


$this->end_controls_section();

$this->start_controls_section(
    'layout_twelve_section_image',
    [
        'label' => __('Images', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_twelve'
        ]
    ]
);

$this->add_control(
    'layout_twelve_image',
    [
        'label' => __('Image ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_twelve_logo',
    [
        'label' => __('Logo', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_twelve_shape',
    [
        'label' => __('Shape', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->end_controls_section();
