<?php

//content
$this->start_controls_section(
    'layout_ten_content',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_ten'
        ]
    ]
);

$this->add_control(
    'layout_ten_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_ten');

$this->add_control(
    'layout_ten_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_ten');

$this->add_control(
    'layout_ten_summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Summary', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
    ]
);


$layout_ten_features_list = new \Elementor\Repeater();

$layout_ten_features_list->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_ten_features_list->add_control(
    'content',
    [
        'label' => __('Content', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add Content', 'nionx-addon'),
        'default' => __('Default Content', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_ten_features_list->add_control(
    'icon',
    [
        'label' => __('Icon One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-social-media',
            'library' => 'custom-icon',
        ],
    ]
);

$this->add_control(
    'layout_ten_features_list',
    [
        'label' => __('Features Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_ten_features_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);


$layout_ten_checklist_list = new \Elementor\Repeater();

$layout_ten_checklist_list->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_ten_checklist_list->add_control(
    'icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'fas fa-check-circle',
            'library' => 'custom-icon',
        ],
    ]
);

$this->add_control(
    'layout_ten_checklist_list',
    [
        'label' => __('Check Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_ten_checklist_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);

$this->add_control(
    'layout_ten_button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Discover More', 'nionx-addon'),
        'label_block' => true,
    ]
);

$this->add_control(
    'layout_ten_button_url',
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
        'show_label' => true,
    ]
);

$this->add_control(
    'layout_ten_progressbar_count',
    [
        'label' => __('Progressbar Count', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['count'],
        'range' => [
            'count' => [
                'min' => 1,
                'max' => 100,
                'step' => 1,
            ],
        ],
        'default' => [
            'unit' => 'count',
            'size' => 90,
        ],
    ]
);


$this->add_control(
    'layout_ten_progressbar_title',
    [
        'label' => __('Progressbar Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add Progressbar Title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->end_controls_section();

$this->start_controls_section(
    'layout_ten_section_image',
    [
        'label' => __('Images', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_ten'
        ]
    ]
);

$this->add_control(
    'layout_ten_image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);

$this->add_control(
    'layout_ten_image_caption',
    [
        'label' => __('Image Caption', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add Image Caption', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->end_controls_section();
