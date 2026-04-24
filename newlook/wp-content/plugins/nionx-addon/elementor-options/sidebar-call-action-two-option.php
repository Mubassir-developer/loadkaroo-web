<?php

$this->start_controls_section(
    'content_section_two',
    [
        'label' => __('Email Part', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_two'
        ]
    ]
);

$this->add_control(
    'email_part_title',
    [
        'label' => __('Add Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_two');

$this->add_control(
    'email_part_info_text',
    [
        'label' => __('Info Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'label_block' => true,
        'default' => wp_kses(__('Get Answers<br>Quick', 'nionx-addon'), 'nionx_allowed_tags'),
        'rows' => '2',
    ]
);

$this->add_control(
    'email_address',
    [
        'label' => __('Email Address', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => 'needhelp@company.com'
    ]
);

$this->add_control(
    'email_icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-email-1',
            'library' => 'custom-icon',
        ],
    ]
);

$this->add_control(
    'email_shape',
    [
        'label' => __('Shape ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->end_controls_section();


$this->start_controls_section(
    'call_part_content_section_two',
    [
        'label' => __('Call Part', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_two'
        ]
    ]
);

$this->add_control(
    'call_part_title',
    [
        'label' => __('Add Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Call Title', 'h3', 'layout_two');

$this->add_control(
    'call_part_info_text',
    [
        'label' => __('Info Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'label_block' => true,
        'default' => __('Call Anytime', 'nionx-addon'),
        'rows' => '2',
    ]
);

$this->add_control(
    'call_number',
    [
        'label' => __('Call Number', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => '(303) 555-0105'
    ]
);

$this->add_control(
    'call_url',
    [
        'label' => __('Call Url', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => '#'
    ]
);

$this->add_control(
    'call_icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-telephone-call-1',
            'library' => 'custom-icon',
        ],
    ]
);

$this->add_control(
    'call_shape',
    [
        'label' => __('Shape ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);

$this->end_controls_section();
