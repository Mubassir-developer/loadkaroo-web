<?php

//content
$this->start_controls_section(
    'layout_eleven_content',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_eleven'
        ]
    ]
);


$this->add_control(
    'layout_eleven_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_eleven');

$this->add_control(
    'layout_eleven_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_eleven');



$this->add_control(
    'about_eleven_summary_hr',
    [
        'type' => \Elementor\Controls_Manager::DIVIDER,
    ]
);

$layout_eleven_tab_list = new \Elementor\Repeater();

$layout_eleven_tab_list->add_control(
    'name',
    [
        'label' => __('Name', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Name', 'nionx-addon'),
        'default' => __('Transparency', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_eleven_tab_list->add_control(
    'title',
    [
        'label' => __('Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
        'label_block' => true
    ]
);


$layout_eleven_tab_list->add_control(
    'summary',
    [
        'label' => __('Summary Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Summary Text', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);


$layout_eleven_tab_list->add_control(
    'checklist',
    [
        'label' => __('Check List', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::CODE,
        'placeholder' => __('Add Check List', 'nionx-addon'),
        'default' => __('<li class="service-fore__item__list__item">Many variations of passages of Lorem Ipsum </li>', 'nionx-addon'),
        'label_block' => true
    ]
);

$layout_eleven_tab_list->add_control(
    'layout_eleven_button_label',
    [
        'label' => __('Button Label', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Discover More', 'nionx-addon'),
        'label_block' => true,
    ]
);

$layout_eleven_tab_list->add_control(
    'layout_eleven_button_url',
    [
        'label' => __('Button Url', 'nionx-addon'),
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


$layout_eleven_tab_list->add_control(
    'active_status',
    [
        'label' => __('Is active?', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'label_on' => __('Yes', 'nionx-addon'),
        'label_off' => __('No', 'nionx-addon'),
        'return_value' => 'yes',
        'default' => 'no',
    ]
);

$layout_eleven_tab_list->add_control(
    'image',
    [
        'label' => __('Image ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);


$this->add_control(
    'layout_eleven_tab_list',
    [
        'label' => __('Tab Lists', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_eleven_tab_list->get_controls(),
        'prevent_empty' => false,
        'title_field' => '{{{ name }}}',
    ]
);


$this->add_control(
    'layout_eleven_shape',
    [
        'label' => __('Shape ', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [],
    ]
);


$this->end_controls_section();
