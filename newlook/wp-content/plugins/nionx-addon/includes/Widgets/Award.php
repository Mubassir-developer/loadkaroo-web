<?php

namespace Layerdrops\Nionx\Widgets;


class Award extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'nionx-award';
	}

	public function get_title()
	{
		return __('Award', 'nionx-addon');
	}

	public function get_icon()
	{
		return 'eicon-cogs';
	}

	public function get_categories()
	{
		return ['nionx-category'];
	}

	protected function register_controls()
	{
		$this->start_controls_section(
			'layout_section',
			[
				'label' => __('Layout', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout_type',
			[
				'label' => __('Select Layout', 'nionx-addon'),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'default' => 'layout_one',
				'options' => [
					'layout_one' => __('Layout One', 'nionx-addon'),
				]
			]
		);

		$this->end_controls_section();

		include nionx_get_elementor_option('award-one-option.php');

		//General style
		$this->start_controls_section(
			'general_style',
			[
				'label' => esc_html__('Content Style', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .awards-one__title', ['layout_one']);
		nionx_elementor_general_style_options($this, 'Year', '{{WRAPPER}} .awards-one__year', ['layout_one']);
		nionx_elementor_general_style_options($this, 'Summary', '{{WRAPPER}} .awards-one__text', ['layout_one']);

		$this->end_controls_section();
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();
		include nionx_get_template('award-one.php');
	}
}
