<?php

$this->start_controls_section(
    'content_section_two',
    [
        'label' => __('Gallery Content', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_two'
        ]
    ]
);

$layout_two_gallery_images = new \Elementor\Repeater();

$layout_two_gallery_images->add_control(
    'image',
    [
        'label' => __('Add Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);


$this->add_control(
    'layout_two_gallery_images',
    [
        'label' => __('Gallery Items', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => $layout_two_gallery_images->get_controls(),
    ]
);


$this->end_controls_section();
