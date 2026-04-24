<?php

$this->start_controls_section(
    'content_section_two',
    [
        'label' => __('History Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_two'
        ]
    ]
);

$this->add_control(
    'layout_two_sec_icon',
    [
        'label' => __('Section Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'fa fa-star',
            'library' => 'font-awesome',
        ],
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

nionx_elementor_heading_option($this, 'Section Sub Title', 'span', 'layout_two');


$history_two = new \Elementor\Repeater();

$history_two->add_control(
    'date',
    [
        'label' => __('Date', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '1',
        'placeholder' => __('Date', 'nionx-addon'),
        'default' => __('2023', 'nionx-addon'),
    ]
);

$history_two->add_control(
    'title_one',
    [
        'label' => __('Title One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Title One', 'nionx-addon'),
        'default' => __('Default Title One', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($history_two, 'History Title One', 'h3', 'layout_two');

$history_two->add_control(
    'subtitle_one',
    [
        'label' => __('Subtitle One', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Subtitle One', 'nionx-addon'),
        'default' => __('Default Subtitle One', 'nionx-addon'),
    ]
);

$history_two->add_control(
    'summary_one',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Summary', 'nionx-addon'),
        'default' => __('Default Summary', 'nionx-addon'),
    ]
);

$history_two->add_control(
    'image_one',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);

$history_two->add_control(
    'title_two',
    [
        'label' => __('Title Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Title Two', 'nionx-addon'),
        'default' => __('Default Title Two', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($history_two, 'History Title Two', 'h3', 'layout_two');

$history_two->add_control(
    'subtitle_two',
    [
        'label' => __('Subtitle Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Subtitle Two', 'nionx-addon'),
        'default' => __('Default Subtitle Two', 'nionx-addon'),
    ]
);

$history_two->add_control(
    'summary_two',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'rows' => '2',
        'placeholder' => __('Default Summary Two', 'nionx-addon'),
        'default' => __('Default Summary Two', 'nionx-addon'),
    ]
);

$history_two->add_control(
    'image_Two',
    [
        'label' => __('Image Two', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);


$this->add_control(
    'history_two_list',
    [
        'label' => __('History List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $history_two->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ date }}}',
    ]
);

$this->end_controls_section();
