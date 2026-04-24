<?php

namespace Layerdrops\Nionx\Widgets;


class Features extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'nionx-features';
	}

	public function get_title()
	{
		return __('Features', 'nionx-addon');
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
					'layout_two' => __('Layout Two', 'nionx-addon'),
				]
			]
		);

		$this->end_controls_section();

		include nionx_get_elementor_option('features-one-option.php');
		include nionx_get_elementor_option('features-two-option.php');

		//General style
		$this->start_controls_section(
			'general_style',
			[
				'label' => esc_html__('Content Style', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		nionx_elementor_general_style_options($this, 'Top Title', '{{WRAPPER}} .feature-one__item__title a,{{WRAPPER}} .seo-help-one__head__title', ['layout_one', 'layout_two']);
		nionx_elementor_general_style_options($this, 'Title', '{{WRAPPER}} .feature-one__item__title a,{{WRAPPER}} .seo-help-one__inner__title', ['layout_one']);
		nionx_elementor_general_style_options($this, 'Summary', '{{WRAPPER}} .feature-one__item__text,{{WRAPPER}} .seo-help-one__inner__text', ['layout_one', 'layout_two']);
		nionx_elementor_general_style_options($this, 'Check List', '{{WRAPPER}} .feature-one__item__text,{{WRAPPER}} .seo-help-one__inner__list__item', ['layout_two']);

		$this->end_controls_section();

		//button style
		$this->start_controls_section(
			'button_style',
			[
				'label' => esc_html__('Button Style', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'layout_type' => 'layout_two'
				]
			]
		);

		nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .nionx-btn', '{{WRAPPER}} .nionx-btn::before', ['layout_two']);

		$this->end_controls_section();
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();
		include nionx_get_template('features-one.php');
		include nionx_get_template('features-two.php');
	}
}
