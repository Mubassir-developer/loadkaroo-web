<?php

$this->start_controls_section(
    'layout_two_content_section',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_two'
        ]
    ]
);

$this->add_control(
    'layout_two_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h2', 'layout_two');

$this->add_control(
    'layout_two_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h5', 'layout_two');

$this->add_control(
    'layout_two_enable_filter',
    [
        'label' => esc_html__('Enable Filter', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'label_on' => esc_html__('Yes', 'nionx-addon'),
        'label_off' => esc_html__('No', 'nionx-addon'),
        'return_value' => 'yes',
        'default' => 'yes',
    ]
);

$filter = new \Elementor\Repeater();

$filter->add_control(
    'name',
    [
        'label' => __('Filter Name', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Filter Name', 'nionx-addon'),
        'default' => __('Default Name', 'nionx-addon')
    ]
);

$filter->add_control(
    'slug',
    [
        'label' => __('Filter Slug', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Filter Slug', 'nionx-addon'),
        'default' => __('default-slug', 'nionx-addon')
    ]
);

$this->add_control(
    'layout_two_filter',
    [
        'label' => __('Filter', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'prevent_empty' => false,
        'fields' => $filter->get_controls(),
        'title_field' => '{{{ name }}}',
        'condition' => [
            'layout_two_enable_filter' => 'yes'
        ]
    ]
);

$portfolio_two = new \Elementor\Repeater();

$portfolio_two->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($portfolio_two, 'Portfolio Title', 'h5', 'layout_two');

$portfolio_two->add_control(
    'slug',
    [
        'label' => __('Filter Slug', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Filter Slug', 'nionx-addon'),
        'default' => __('default-slug', 'nionx-addon'),
        'label_block' => true
    ]
);


$portfolio_two->add_control(
    'tag_line',
    [
        'label' => __('Tag Line', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Tag Line', 'nionx-addon'),
        'default' => __('Creative', 'nionx-addon'),
    ]
);

$portfolio_two->add_control(
    'image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);

$portfolio_two->add_control(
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
    'portfolio_two_list',
    [
        'label' => __('Portfolio List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $portfolio_two->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ title }}}',
    ]
);


$this->end_controls_section();
