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
    'sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_one');

$this->add_control(
    'sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_one');


$testimonial = new \Elementor\Repeater();

$testimonial->add_control(
    'name',
    [
        'label' => __('Name', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Kevin martin', 'nionx-addon'),
        'label_block' => true
    ]
);

nionx_elementor_heading_option($testimonial, 'Testimonial Name', 'h5', 'layout_one');

$testimonial->add_control(
    'designation',
    [
        'label' => __('Designation', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Customer', 'nionx-addon'),
        'label_block' => true
    ]
);

$testimonial->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

$testimonial->add_control(
    'testimonial',
    [
        'label' => __('Testimonial', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'default' => __('Default Testimonial Content', 'nionx-addon'),
    ]
);

$testimonial->add_control(
    'rating',
    [
        'label' => __('Average Rating', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['count'],
        'range' => [
            'count' => [
                'min' => 1,
                'max' => 5,
                'step' => 1,
            ],
        ],
        'default' => [
            'unit' => 'count',
            'size' => 5,
        ],
    ]
);

$testimonial->add_control(
    'image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$testimonial->add_control(
    'nav_image',
    [
        'label' => __('Navigation Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'testimonials',
    [
        'label' => __('Testimonial Items', 'nionx-addon'),
        'prevent_empty' => false,
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $testimonial->get_controls(),
        'title_field' => '{{{ name }}}',
    ]
);

$this->add_control(
    'layout_one_bg_image',
    [
        'label' => __('Background Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_one_shape',
    [
        'label' => __('Shape', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);


$this->end_controls_section();
