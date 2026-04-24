<?php

namespace Layerdrops\Nionx\Metaboxes;


class Post
{
    function __construct()
    {
        add_action('cmb2_admin_init', [$this, 'add_metabox']);
    }

    function add_metabox()
    {
        $prefix = 'nionx_';


        $page_options = new_cmb2_box(array(
            'id'           => $prefix . 'page_general_option',
            'title'        => __('General Options', 'nionx-addon'),
            'object_types' => array('post'),
            'context'      => 'normal',
            'priority'     => 'default',
        ));

        $page_options->add_field(array(
            'name' => __('Header Image', 'nionx-addon'),
            'id' => $prefix . 'set_header_image',
            'type' => 'file',
        ));
    }
}
