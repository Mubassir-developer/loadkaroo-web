<?php

//content
$this->start_controls_section(
    'content_three',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);


$funfact_list_three = new \Elementor\Repeater();

$funfact_list_three->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default  Text', 'nionx-addon'),
    ]
);

$funfact_list_three->add_control(
    'number',
    [
        'label' => __('Number', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Number', 'nionx-addon'),
        'default' => __('140', 'nionx-addon'),
    ]
);

$funfact_list_three->add_control(
    'symbol_one',
    [
        'label' => __('Symbol One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Symbol', 'nionx-addon'),
        'default' => __('+', 'nionx-addon'),
    ]
);

$funfact_list_three->add_control(
    'symbol_two',
    [
        'label' => __('Symbol Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Symbol', 'nionx-addon'),
        'default' => __('%', 'nionx-addon'),
    ]
);


$funfact_list_three->add_control(
    'image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);


$this->add_control(
    'funfact_list_three',
    [
        'label' => __('Funfact Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $funfact_list_three->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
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

$this->end_controls_section();
