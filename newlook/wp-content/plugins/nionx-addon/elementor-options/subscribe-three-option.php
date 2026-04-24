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
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);


$this->add_control(
    'layout_three_mailchimp_url',
    [
        'label' => __('Add Mailchimp URL', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => '#',
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_mc_input_placeholder',
    [
        'label' => __('Input Placeholder Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Email address', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_btn_txt',
    [
        'label' => __('Button Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Subscribe', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_shape',
    [
        'label' => __('Shape ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->end_controls_section();
