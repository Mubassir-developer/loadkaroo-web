<?php

$this->start_controls_section(
    'layout_five_contact_form',
    [
        'label' => __('Contact Form', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_five'
        ]
    ]
);

$this->add_control(
    'layout_five_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h2', 'layout_five');

$this->add_control(
    'layout_five_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'span', 'layout_five');



$this->add_control(
    'layout_five_select_wpcf7_form',
    [
        'label'       => esc_html__('Select your contact form 7', 'nionx-addon'),
        'label_block' => true,
        'type'        => \Elementor\Controls_Manager::SELECT,
        'options'     => nionx_post_query('wpcf7_contact_form'),
    ]
);

$this->end_controls_section();
