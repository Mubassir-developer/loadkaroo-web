<?php

$this->start_controls_section(
    'content_section',
    [
        'label' => __('Pricing Content', 'nionx-addon'),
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
        'rows' => '2',
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_one');

$this->add_control(
    'pricing_layout_one_pricing_divider',
    [
        'type' => \Elementor\Controls_Manager::DIVIDER,
    ]
);


$pricing_list = new \Elementor\Repeater();

$pricing_list->add_control(
    'plan_title',
    [
        'label' => __('Plan Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'default' => __('Basic', 'nionx-addon'),
    ]
);

$pricing_list->add_control(
    'price',
    [
        'label' => __('Price', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => __('$9.99', 'nionx-addon'),
    ]
);

$pricing_list->add_control(
    'tag_line',
    [
        'label' => __('Tag line', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => __('Per Month', 'nionx-addon'),
    ]
);

$pricing_list->add_control(
    'service_list',
    [
        'label' => __('Service List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::CODE,
        'label_block' => true,
        'default' => wp_kses('<li class="package-card__content__list__item">Add Campaigns</li>', 'nionx_allowed_tags')
    ]
);

$pricing_list->add_control(
    'button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Buy Now', 'nionx-addon'),
        'label_block' => true,
    ]
);

$pricing_list->add_control(
    'url',
    [
        'label' => __('Url', 'nionx-addon'),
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
    'pricing_list',
    [
        'label' => __('Pricing List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $pricing_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ plan_title }}}',
    ]
);

$this->end_controls_section();
