<?php

//content
$this->start_controls_section(
    'layout_fourteen_content',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_fourteen'
        ]
    ]
);


$this->add_control(
    'layout_fourteen_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_fourteen');

$this->add_control(
    'layout_fourteen_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_fourteen');

$this->add_control(
    'layout_fourteen_summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Text', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
    ]
);

$this->add_control(
    'layout_fourteen_button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Discover More', 'nionx-addon'),
        'label_block' => true,
    ]
);

$this->add_control(
    'layout_fourteen_button_url',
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
    'about_fourteen_summary_hr',
    [
        'type' => \Elementor\Controls_Manager::DIVIDER,
    ]
);

$layout_fourteen_progressbar = new \Elementor\Repeater();

$layout_fourteen_progressbar->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_fourteen_progressbar->add_control(
    'progressbar_height',
    [
        'label' => __('Progressbar Height %', 'nionx-addon'),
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

$layout_fourteen_progressbar->add_control(
    'progressbar_count',
    [
        'label' => __('Progress Count', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Title', 'nionx-addon'),
        'default' => __('80%', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_fourteen_progressbar',
    [
        'label' => __('Progressbar Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_fourteen_progressbar->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ name }}}',
    ]
);



$this->end_controls_section();
