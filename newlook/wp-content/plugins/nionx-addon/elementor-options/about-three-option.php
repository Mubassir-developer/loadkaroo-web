<?php

//content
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



$this->add_control(
    'layout_three_sec_title',
    [
        'label' => __('Section Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add title', 'nionx-addon'),
        'default' => __('Default Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Title', 'h3', 'layout_three');

$this->add_control(
    'layout_three_sec_sub_title',
    [
        'label' => __('Section Sub Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add sub title', 'nionx-addon'),
        'default' => __('Default Sub Title', 'nionx-addon'),
    ]
);

nionx_elementor_heading_option($this, 'Section Sub Title', 'h6', 'layout_three');


$this->add_control(
    'layout_three_summary',
    [
        'label' => __('Summary', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'placeholder' => __('Add Text', 'nionx-addon'),
        'default' => __('Default Summary Text', 'nionx-addon'),
    ]
);



$this->add_control(
    'about_three_summary_hr',
    [
        'type' => \Elementor\Controls_Manager::DIVIDER,
    ]
);

$this->add_control(
    'layout_three_progressbar_title',
    [
        'label' => __('Progressbar Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Add Progressbar Title', 'nionx-addon'),
        'default' => __('Experience', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_progressbar_count',
    [
        'label' => __('Progressbar Count', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['count'],
        'range' => [
            'count' => [
                'min' => 1,
                'max' => 100,
                'step' => 1,
            ],
        ],
        'default' => [
            'unit' => 'count',
            'size' => 80,
        ],
    ]
);


$this->add_control(
    'layout_three_client_images',
    [
        'label' => __('Client Images', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::GALLERY,
        'default' => [],
    ]
);

$this->add_control(
    'layout_three_client_images_text',
    [
        'label' => __('Client Image Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Client Image Text', 'nionx-addon'),
        'default' => __('5k+', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_client_image_title',
    [
        'label' => __('Client Image Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Client Image Title', 'nionx-addon'),
        'default' => __('Default Image Title', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->end_controls_section();

$this->start_controls_section(
    'layout_three_section_image',
    [
        'label' => __('Images', 'nionx-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
            'layout_type' => 'layout_three'
        ]
    ]
);

$this->add_control(
    'layout_three_image',
    [
        'label' => __('Image', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
    ]
);

$this->add_control(
    'layout_three_caption_one_title',
    [
        'label' => __('Image Caption One Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Caption Title', 'nionx-addon'),
        'default' => __('Drive Website Traffic', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_caption_one_url',
    [
        'label' => __('Caption One Url', 'nionx-addon'),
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
    'layout_three_caption_one_summary',
    [
        'label' => __('Image Caption One Summary Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Caption Summary', 'nionx-addon'),
        'default' => __('Default Summary', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_caption_one_icon',
    [
        'label' => __('Caption One Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-statistics-1',
            'library' => 'icon-megaphone-1',
        ],
    ]
);

$this->add_control(
    'layout_three_caption_two_title',
    [
        'label' => __('Image Caption Two Title', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Caption Title', 'nionx-addon'),
        'default' => __('Drive Website Traffic', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_caption_two_url',
    [
        'label' => __('Caption Two Url', 'nionx-addon'),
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
    'layout_three_caption_two_summary',
    [
        'label' => __('Image Caption Two Summary Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Caption Summary', 'nionx-addon'),
        'default' => __('Default Summary', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_caption_two_icon',
    [
        'label' => __('Caption Two Icon', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'icon-campaign-1',
            'library' => 'icon-megaphone-1',
        ],
    ]
);

$this->add_control(
    'layout_three_discount_number',
    [
        'label' => __('Image Discount Number', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Discount Number', 'nionx-addon'),
        'default' => __('40', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_discount_symbol',
    [
        'label' => __('Image Discount Symbol', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Discount Symbol', 'nionx-addon'),
        'default' => __('%', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->add_control(
    'layout_three_discount_text',
    [
        'label' => __('Image Discount Text', 'nionx-addon'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'placeholder' => __('Caption Summary', 'nionx-addon'),
        'default' => __('Default Text', 'nionx-addon'),
        'label_block' => true
    ]
);

$this->end_controls_section();
