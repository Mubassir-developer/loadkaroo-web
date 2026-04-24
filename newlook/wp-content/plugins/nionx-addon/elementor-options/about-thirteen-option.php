<?php

//content
$this->start_controls_section(
    'layout_thirteen_content',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_thirteen'
        ]
    ]
);


$this->add_control(
    'layout_thirteen_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_thirteen');

$this->add_control(
    'layout_thirteen_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_thirteen');

$this->add_control(
    'layout_thirteen_summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Text', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
    ]
);

$this->add_control(
    'about_thirteen_summary_hr',
    [
        'type' => \Elementor\Controls_Manager::DIVIDER,
    ]
);

$layout_thirteen_tab_list = new \Elementor\Repeater();

$layout_thirteen_tab_list->add_control(
    'name',
    [
        'label' => __('Name', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Name', 'nionx-addon'),
        'default' => __('Transparency', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_thirteen_tab_list->add_control(
    'summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Summary', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);


$layout_thirteen_tab_list->add_control(
    'icon_one',
    [
        'label' => __('Icon One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-social-media',
            'library' => 'custom-icon',
        ],
    ]
);


$layout_thirteen_tab_list->add_control(
    'image_caption',
    [
        'label' => __('Icon One Caption', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Image Caption', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);



$layout_thirteen_tab_list->add_control(
    'icon',
    [
        'label' => __('Icon Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-campaign-1',
            'library' => 'custom-icon',
        ],
    ]
);

$layout_thirteen_tab_list->add_control(
    'icon_caption',
    [
        'label' => __('Icon Two Caption', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Image Caption', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);


$this->add_control(
    'layout_thirteen_tab_list',
    [
        'label' => __('Tab Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_thirteen_tab_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ name }}}',
    ]
);



$this->end_controls_section();

$this->start_controls_section(
    'layout_thirteen_section_image',
    [
        'label' => __('Images', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_thirteen'
        ]
    ]
);

$this->add_control(
    'layout_thirteen_image_one',
    [
        'label' => __('Image One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_thirteen_image_two',
    [
        'label' => __('Image Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_thirteen_image_caption',
    [
        'label' => __('Image Caption', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'default' => __('Default Text', 'nionx-addon'),
    ]
);

$this->add_control(
    'layout_thirteen_shape_one',
    [
        'label' => __('Shape One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_thirteen_shape_two',
    [
        'label' => __('Shape Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);



$this->end_controls_section();
