<?php
$this->start_controls_section(
    'content_section',
    [
        'label' => __('Offer Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => ['layout_one', 'layout_two']
        ]
    ]
);


$this->add_control(
    'sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Title', 'nionx-addon'),
        'default' => __('Add Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h4', 'layout_one');

$this->add_control(
    'icon',
    [
        'label' => __('Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-alarm-clock',
            'library' => 'font-awesome',
        ],
    ]
);

$opening = new \Elementor\Repeater();

$opening->add_control(
    'date',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Date', 'nionx-addon'),
        'default' => __('Add Date', 'nionx-addon'),
    ]
);

$opening->add_control(
    'time',
    [
        'label' => __('Time', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Time', 'nionx-addon'),
        'default' => __('Add Time', 'nionx-addon'),
    ]
);

$this->add_control(
    'opening_time_list',
    [
        'label' => __('Opening Time List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $opening->get_controls(),
        'prevent_empty' => false,
        'default' => [
            [
                'title' => __('Awesome Title', 'nionx-addon'),
            ],
        ],
        'title_field' => '{{{ date }}}',
    ]
);

$this->end_controls_section();
