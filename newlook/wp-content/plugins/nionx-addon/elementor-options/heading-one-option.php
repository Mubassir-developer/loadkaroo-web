<?php

$this->start_controls_section(
    'content_section_one',
    [
        'label' => __('Section Heading', 'nionx-addon'),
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
        'rows' => '2',
        'default' => __('Awesome Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h2', 'layout_one');


$this->add_control(
    'sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'default' => __('Awesome Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'span', 'layout_one');

$this->end_controls_section();
