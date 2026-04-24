<?php

$this->start_controls_section(
    'layout_three_content_section',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);

$this->add_control(
    'layout_three_title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Awesome Title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Title', 'h2', 'layout_three');

$this->add_control(
    'layout_three_sub_title',
    [
        'label' => __('Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add paragraph text', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'SUb Title', 'p', 'layout_three');


$this->add_control(
    'layout_three_button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Get In Touch', 'nionx-addon'),
        'label_block' => true,
    ]
);

$this->add_control(
    'layout_three_url',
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


$this->end_controls_section();

$this->start_controls_section(
    'layout_three_content_section_image',
    [
        'label' => __('Images', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);


$this->add_control(
    'layout_three_image',
    [
        'label' => __('Image ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);


$this->add_control(
    'layout_three_shape_one',
    [
        'label' => __('Shape One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_shape_two',
    [
        'label' => __('Shape Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_one',
    [
        'label' => __('Star Image One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_two',
    [
        'label' => __('Star Image Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_three',
    [
        'label' => __('Star Image Three', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_four',
    [
        'label' => __('Star Image Four', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_five',
    [
        'label' => __('Star Image Five', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_six',
    [
        'label' => __('Star Image Six', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_seven',
    [
        'label' => __('Star Image Seven', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_eight',
    [
        'label' => __('Star Image Eight', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_star_nine',
    [
        'label' => __('Star Image Nine', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);


$this->end_controls_section();
