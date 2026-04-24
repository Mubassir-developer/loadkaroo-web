<?php

namespace Layerdrops\Nionx\Widgets;


class Benefit extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'nionx-benefit';
	}

	public function get_title()
	{
		return __('Benefit', 'nionx-addon');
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

		include nionx_get_elementor_option('benefit-one-option.php');

		//General style
		$this->start_controls_section(
			'general_style',
			[
				'label' => esc_html__('Content Style', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .service-details__benefit__title', ['layout_one']);
		nionx_elementor_general_style_options($this, 'Summary', '{{WRAPPER}} .service-details__benefit__text', ['layout_one']);
		nionx_elementor_general_style_options($this, 'Highlighted Text', '{{WRAPPER}} .service-details__benefit__sub_title', ['layout_one']);
		nionx_elementor_general_style_options($this, 'Check List', '{{WRAPPER}} .service-details__list li', ['layout_one']);

		$this->end_controls_section();
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();
		include nionx_get_template('benefit-one.php');
	}
}
