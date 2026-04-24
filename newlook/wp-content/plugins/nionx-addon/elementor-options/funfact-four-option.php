<?php

//content
$this->start_controls_section(
    'content_four',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_four'
        ]
    ]
);


$funfact_list_four = new \Elementor\Repeater();

$funfact_list_four->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default  Text', 'nionx-addon'),
    ]
);

$funfact_list_four->add_control(
    'number',
    [
        'label' => __('Number', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Number', 'nionx-addon'),
        'default' => __('140', 'nionx-addon'),
    ]
);

$funfact_list_four->add_control(
    'symbol_one',
    [
        'label' => __('Symbol One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Symbol', 'nionx-addon'),
        'default' => __('+', 'nionx-addon'),
    ]
);

$funfact_list_four->add_control(
    'symbol_two',
    [
        'label' => __('Symbol Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Symbol', 'nionx-addon'),
        'default' => __('%', 'nionx-addon'),
    ]
);

$funfact_list_four->add_control(
    'color',
    [
        'label' => esc_html__('Fill Color', 'textdomain'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'default' => '#5F2DDE'
    ]
);


$funfact_list_four->add_control(
    'empty_color',
    [
        'label' => esc_html__('Empty Color', 'textdomain'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'default' => '#ffffff'
    ]
);

$this->add_control(
    'funfact_list_four',
    [
        'label' => __('Funfact Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $funfact_list_four->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);


$this->end_controls_section();
