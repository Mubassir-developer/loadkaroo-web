<?php

namespace Layerdrops\Nionx\Widgets;


class About extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'nionx-about';
	}

	public function get_title()
	{
		return __('About', 'nionx-addon');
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
					'layout_three' => __('Layout Three', 'nionx-addon'),
					'layout_four' => __('Layout Four', 'nionx-addon'),
					'layout_five' => __('Layout Five', 'nionx-addon'),
					'layout_six' => __('Layout Six', 'nionx-addon'),
					'layout_seven' => __('Layout Seven', 'nionx-addon'),
					'layout_eight' => __('Layout Eight', 'nionx-addon'),
					'layout_nine' => __('Layout Nine', 'nionx-addon'),
					'layout_ten' => __('Layout Ten', 'nionx-addon'),
					'layout_eleven' => __('Layout Eleven', 'nionx-addon'),
					'layout_twelve' => __('Layout Twelve', 'nionx-addon'),
					'layout_thirteen' => __('Layout Thirteen', 'nionx-addon'),
					'layout_fourteen' => __('Layout Fourteen', 'nionx-addon'),
				]
			]
		);

		$this->end_controls_section();

		include nionx_get_elementor_option('about-one-option.php');
		include nionx_get_elementor_option('about-two-option.php');
		include nionx_get_elementor_option('about-three-option.php');
		include nionx_get_elementor_option('about-four-option.php');
		include nionx_get_elementor_option('about-five-option.php');
		include nionx_get_elementor_option('about-six-option.php');
		include nionx_get_elementor_option('about-seven-option.php');
		include nionx_get_elementor_option('about-eight-option.php');
		include nionx_get_elementor_option('about-nine-option.php');
		include nionx_get_elementor_option('about-ten-option.php');
		include nionx_get_elementor_option('about-eleven-option.php');
		include nionx_get_elementor_option('about-twelve-option.php');
		include nionx_get_elementor_option('about-thirteen-option.php');
		include nionx_get_elementor_option('about-fourteen-option.php');

		//General style
		$this->start_controls_section(
			'general_style',
			[
				'label' => esc_html__('Content Style', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		nionx_elementor_general_style_options($this, 'Section Title', '{{WRAPPER}} .sec-title__title', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven', 'layout_eight', 'layout_nine', 'layout_ten', 'layout_eleven', 'layout_twelve', 'layout_thirteen', 'layout_fourteen']);
		nionx_elementor_general_style_options($this, 'Section Sub Title', '{{WRAPPER}} .sec-title__tagline', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven', 'layout_eight', 'layout_nine', 'layout_ten', 'layout_eleven', 'layout_twelve', 'layout_thirteen', 'layout_fourteen']);

		nionx_elementor_general_style_options($this, 'Summary Text', '{{WRAPPER}} .about-one__right__text,{{WRAPPER}} .why-choose-one__text,{{WRAPPER}} .benefit-two__text,{{WRAPPER}} .about-two__content__text,{{WRAPPER}} .why-choose-two__top__text,{{WRAPPER}} .our-benefit-one__top__content__text,{{WRAPPER}} .about-us-three__top__text,{{WRAPPER}} .why-choose-fore__content__text,{{WRAPPER}} .about-us-fore__top__text,{{WRAPPER}} .why-choose-five__top__text, {{WRAPPER}} .about-three__right__text,{{WRAPPER}} .our-tatistic__text', ['layout_one', 'layout_two', 'layout_three', 'layout_four', 'layout_five', 'layout_six', 'layout_seven', 'layout_eight', 'layout_ten', 'layout_twelve', 'layout_thirteen', 'layout_fourteen']);
		nionx_elementor_general_style_options($this, 'Highlighted Text', '{{WRAPPER}} .about-us-three__text', ['layout_seven']);

		//	nionx_elementor_general_style_options($this, 'Progress Title', '{{WRAPPER}} .why-choose-two__text', ['layout_one']);
		//nionx_elementor_general_style_options($this, 'Progress Number', '{{WRAPPER}} .why-choose-two__progress__number', ['layout_one']);

		//	nionx_elementor_general_style_options($this, 'Content Title', '{{WRAPPER}} .about-one__content__list li,{{WRAPPER}} .about-two__content__list li,{{WRAPPER}} .about-three__con-right__title', ['layout_two', 'layout_three', 'layout_four']);
		//	nionx_elementor_general_style_options($this, 'Author Content', '{{WRAPPER}} .about-one__content__author__meta,{{WRAPPER}} .about-two__content__author__meta', ['layout_two', 'layout_three']);

		nionx_elementor_general_style_options($this, 'Check List Title', '{{WRAPPER}} .about-one__list__item,{{WRAPPER}} .about-two__list__item,{{WRAPPER}} .our-benefit-one__bottom__list__item, {{WRAPPER}} .about-us-three__list__item,{{WRAPPER}} .benefit-one__list__item,{{WRAPPER}} .about-us-fore__list__item', ['layout_one', 'layout_four', 'layout_six', 'layout_seven', 'layout_nine', 'layout_ten']);

		nionx_elementor_general_style_options($this, 'Progressbar Title', '{{WRAPPER}} .benefit-two__progress__title, {{WRAPPER}} .about-two__progress__title,{{WRAPPER}} .about-us-fore__card__text,{{WRAPPER}} .our-tatistic__progress__dec', ['layout_three', 'layout_four', 'layout_fourteen']);

		nionx_elementor_general_style_options($this, 'Progressbar Count', '{{WRAPPER}} .about-two__progress__number', ['layout_four']);

		nionx_elementor_general_style_options($this, 'Client Image Title', '{{WRAPPER}} .benefit-two__instagram__text', ['layout_three']);

		nionx_elementor_general_style_options($this, 'Features List Title', '{{WRAPPER}} .about-one__list__item,{{WRAPPER}} .why-choose-two__feature__item__content__title a,{{WRAPPER}} .our-benefit-one__reature__title,{{WRAPPER}} .why-choose-fore__reature__title,{{WRAPPER}} .about-us-fore__item__title,{{WRAPPER}} .why-choose-five__feature__item__content__title', ['layout_one', 'layout_five', 'layout_six', 'layout_eight', 'layout_ten', 'layout_twelve']);
		nionx_elementor_general_style_options($this, 'Features List Content', '{{WRAPPER}} .why-choose-two__feature__item__content__text, {{WRAPPER}} .why-choose-fore__reature__text,{{WRAPPER}} .about-us-fore__item__text,{{WRAPPER}} .why-choose-five__feature__item__content__text', ['layout_five', 'layout_eight', 'layout_ten', 'layout_twelve']);

		nionx_elementor_general_style_options($this, 'Image Caption Title', '{{WRAPPER}} .benefit-two__content__item__title a,{{WRAPPER}} .about-us-fore__thumb__box__text', ['layout_three', 'layout_ten']);
		nionx_elementor_general_style_options($this, 'Image Caption Text', '{{WRAPPER}} .benefit-two__content__item__text,{{WRAPPER}} .about-us-three__thumb__award__text', ['layout_three', 'layout_seven']);

		nionx_elementor_general_style_options($this, 'Tab Name', '{{WRAPPER}} .why-choose-one__inner__filter button,{{WRAPPER}} .service-fore__inner__filter button,{{WRAPPER}} .about-three__right__tab__link button', ['layout_two', 'layout_eleven', 'layout_thirteen']);
		nionx_elementor_general_style_options($this, 'Active Tab Name', '{{WRAPPER}} button.why-choose-one__inner__btn.tab-btn.active-btn,{{WRAPPER}} .service-fore__inner__filter button.active-btn,{{WRAPPER}} .about-three__right__tab__link button.active-btn', ['layout_two', 'layout_eleven', 'layout_thirteen']);
		nionx_elementor_general_style_options($this, 'Tab Title', '{{WRAPPER}} .why-choose-one__item__top__title,{{WRAPPER}} .service-fore__item__top__title,{{WRAPPER}} .about-three__features__item__title', ['layout_two', 'layout_eleven', 'layout_thirteen']);
		nionx_elementor_general_style_options($this, 'Tab Content', '{{WRAPPER}} .why-choose-one__item__top__text,{{WRAPPER}} .service-fore__item__top__text', ['layout_two', 'layout_eleven']);
		nionx_elementor_general_style_options($this, 'Tab Checklist', '{{WRAPPER}} .service-fore__item__list__item', ['layout_eleven']);

		nionx_elementor_general_style_options($this, 'Icon', '{{WRAPPER}} .benefit-one__features__item__icon i', ['layout_nine']);
		nionx_elementor_general_style_options($this, 'Icon Text', '{{WRAPPER}} .benefit-one__features__item__title', ['layout_nine']);

		// nionx_elementor_general_style_options($this, 'Info Title', '{{WRAPPER}} .about-two__info__title', ['layout_three']);
		// nionx_elementor_general_style_options($this, 'INfo Text', '{{WRAPPER}} .about-two__info__text', ['layout_three']);
		// nionx_elementor_general_style_options($this, 'Date', '{{WRAPPER}} .about-two__info__list__item', ['layout_three']);
		// nionx_elementor_general_style_options($this, 'Time', '{{WRAPPER}} .about-two__info__list__time', ['layout_three']);
		$this->end_controls_section();

		//Button style
		$this->start_controls_section(
			'button_style',
			[
				'label' => esc_html__('Button Style', 'nionx-addon'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		nionx_elementor_button_style_options($this, 'Button', '{{WRAPPER}} .nionx-btn', '{{WRAPPER}} .nionx-btn::before', ['layout_one', 'layout_two', 'layout_four', 'layout_six', 'layout_seven', 'layout_eight', 'layout_ten', 'layout_eleven', 'layout_fourteen']);

		$this->end_controls_section();
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();
		include nionx_get_template('about-one.php');
		include nionx_get_template('about-two.php');
		include nionx_get_template('about-three.php');
		include nionx_get_template('about-four.php');
		include nionx_get_template('about-five.php');
		include nionx_get_template('about-six.php');
		include nionx_get_template('about-seven.php');
		include nionx_get_template('about-eight.php');
		include nionx_get_template('about-nine.php');
		include nionx_get_template('about-ten.php');
		include nionx_get_template('about-eleven.php');
		include nionx_get_template('about-twelve.php');
		include nionx_get_template('about-thirteen.php');
		include nionx_get_template('about-fourteen.php');
	}
}
