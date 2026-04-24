<?php

$this->start_controls_section(
    'layout_three_content_section',
    [
        'label' => __('Pricing Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);


$layout_three_pricing_list = new \Elementor\Repeater();

$layout_three_pricing_list->add_control(
    'plan_title',
    [
        'label' => __('Plan Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'default' => __('Basic', 'nionx-addon'),
    ]
);

$layout_three_pricing_list->add_control(
    'price',
    [
        'label' => __('Price', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => __('$9.99', 'nionx-addon'),
    ]
);

$layout_three_pricing_list->add_control(
    'tag_line',
    [
        'label' => __('Tag line', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => __('Per Month', 'nionx-addon'),
    ]
);

$layout_three_pricing_list->add_control(
    'service_list',
    [
        'label' => __('Service List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::CODE,
        'label_block' => true,
        'default' => wp_kses('<li class="package-card__content__list__item">Add Campaigns</li>', 'nionx_allowed_tags')
    ]
);

$layout_three_pricing_list->add_control(
    'button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Buy Now', 'nionx-addon'),
        'label_block' => true,
    ]
);

$layout_three_pricing_list->add_control(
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
    'layout_three_pricing_list',
    [
        'label' => __('Pricing List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_three_pricing_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ plan_title }}}',
    ]
);

$this->end_controls_section();
