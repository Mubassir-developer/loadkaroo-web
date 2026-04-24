<?php

/**
 * nionx functions for getting inline styles from theme customizer
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package nionx
 */

if (!function_exists('nionx_theme_customizer_styles')) :
	function nionx_theme_customizer_styles()
	{

		// nionx color option

		$nionx_inline_style = '';
		$nionx_inline_style .= ':root {
			' . nionx_source_color_meta('get') . '
		}';

		$nionx_inner_banner_bg = get_theme_mod('page_header_bg_image');
		$nionx_inline_style .= '.page-header__bg { background-image: url(' . $nionx_inner_banner_bg . '); } ';

		$nionx_inner_banner_shape_two = get_theme_mod('page_header_shape_two');
		$nionx_inline_style .= '.page-header__bg::before { background-image: url(' . $nionx_inner_banner_shape_two . '); } ';

		$nionx_preloader_icon = get_theme_mod('preloader_image');
		if ($nionx_preloader_icon) {
			$nionx_inline_style .= '.preloader .preloader__image { background-image: url(' . $nionx_preloader_icon . '); } ';
		}

		if (is_page()) {
			$nionx_page_header_bg = empty(get_post_meta(get_the_ID(), 'nionx_set_header_image', true)) ? get_theme_mod('page_header_bg_image') : get_post_meta(get_the_ID(), 'nionx_set_header_image', true);

			$nionx_inline_style .= '.page-header-bg { background-image: url(' . $nionx_page_header_bg . '); }';
		}

		if (is_singular('post')) {
			$nionx_post_header_bg = empty(get_post_meta(get_the_ID(), 'nionx_set_header_image', true)) ? get_theme_mod('page_header_bg_image') : get_post_meta(get_the_ID(), 'nionx_set_header_image', true);

			$nionx_inline_style .= '.page-header-bg  { background-image: url(' . $nionx_post_header_bg . '); }';
		}


		wp_add_inline_style('nionx-style', $nionx_inline_style);
	}
endif;

add_action('wp_enqueue_scripts', 'nionx_theme_customizer_styles');
