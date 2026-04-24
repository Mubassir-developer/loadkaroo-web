<?php

$this->start_controls_section(
    'content_section_three',
    [
        'label' => __('Gallery Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);

$this->add_control(
    'layout_three_enable_filter',
    [
        'label' => esc_html__('Enable Filter', 'pitoon-addon'),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'label_on' => esc_html__('Yes', 'pitoon-addon'),
        'label_off' => esc_html__('No', 'pitoon-addon'),
        'return_value' => 'yes',
        'default' => 'yes',
    ]
);

$layout_three_projects_filter = new \Elementor\Repeater();

$layout_three_projects_filter->add_control(
    'name',
    [
        'label' => __('Filter Name', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Filter Name', 'nionx-addon'),
        'default' => __('Default Name', 'nionx-addon')
    ]
);

$layout_three_projects_filter->add_control(
    'slug',
    [
        'label' => __('Filter Slug', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Filter Slug', 'nionx-addon'),
        'default' => __('default-slug', 'nionx-addon')
    ]
);

$this->add_control(
    'layout_three_projects_filter',
    [
        'label' => __('Filter', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'prevent_empty' => false,
        'fields' => $layout_three_projects_filter->get_controls(),
        'title_field' => '{{{ name }}}',
        'condition' => [
            'layout_three_enable_filter' => 'yes',
            'layout_type' => 'layout_three'
        ]
    ]
);



$layout_three_projects = new \Elementor\Repeater();

$layout_three_projects->add_control(
    'image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);


$layout_three_projects->add_control(
    'slug',
    [
        'label' => __('Slug List', 'slando-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('default-slug', 'slando-addon'),
        'label_block' => true,
    ]
);

$layout_three_projects->add_control(
    'col',
    [
        'label' => __('Column', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::SELECT2,
        'default' => 'col-lg-4',
        'options' => [
            'col-lg-2' => __('col-lg-2', 'nionx-addon'),
            'col-lg-3' => __('col-lg-3', 'nionx-addon'),
            'col-lg-4' => __('col-lg-4', 'nionx-addon'),
            'col-lg-6' => __('col-lg-6', 'nionx-addon'),
            'col-lg-8' => __('col-lg-8', 'nionx-addon'),

        ]
    ]
);

$this->add_control(
    'gallery_list_three',
    [
        'label' => __('Gallery Images', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_three_projects->get_controls(),
        'prevent_empty' => false,
        'default' => [
            [
                'title' => esc_html__('Title', 'nionx-addon'),
            ]
        ],
    ]

);

$this->end_controls_section();
