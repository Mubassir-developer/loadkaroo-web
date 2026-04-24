<?php

$this->start_controls_section(
    'content_section',
    [
        'label' => __('Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_one'
        ]
    ]
);

$gallery_images = new \Elementor\Repeater();

$gallery_images->add_control(
    'image',
    [
        'label' => __('Add Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);

$gallery_images->add_control(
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
    'gallery_images',
    [
        'label' => __('Gallery Items', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $gallery_images->get_controls(),
    ]
);

$this->end_controls_section();
