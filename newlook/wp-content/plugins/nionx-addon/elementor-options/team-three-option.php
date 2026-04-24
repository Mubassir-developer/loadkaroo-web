<?php

$this->start_controls_section(
    'layout_three_content',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);

$layout_three_team = new \Elementor\Repeater();

$layout_three_team->add_control(
    'name',
    [
        'label' => __('Name', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Michale smith', 'nionx-addon'),
        'label_block' => true,
    ]
);

nionx_elementor_heading_option($layout_three_team, 'Team Name', 'h3', 'layout_three');

$layout_three_team->add_control(
    'designation',
    [
        'label' => __('Designation', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'label_block' => true,
        'default' => __('Designation', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($layout_three_team, 'Team Designation', 'h6', 'layout_three');

$layout_three_team->add_control(
    'url',
    [
        'label' => __('Url', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::URL,
        'placeholder' => __('#', 'nionx-addon'),
        'show_external' => false,
        'default' => [
            'url' => '#',
            'is_external' => false,
            'nofollow' => true,
        ],
        'show_label' => false,
    ]
);

$layout_three_team->add_control(
    'social_network',
    [
        'label' => __('Social NetWork', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::CODE,
        'label_block' => true,
        'default' => wp_kses('<a href="https://facebook.com"> <i class="icon-facebook" aria-hidden="true"></i></a>', 'nionx_allowed_tags')
    ]
);


$layout_three_team->add_control(
    'image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);


$this->add_control(
    'layout_three_team_items',
    [
        'label' => __('Team', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_three_team->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ name }}}',
    ]
);


$this->end_controls_section();
