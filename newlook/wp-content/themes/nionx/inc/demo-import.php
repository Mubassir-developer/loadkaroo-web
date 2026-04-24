<?php
function nionx_demo_import()
{
	return array(
		array(
			'import_file_name'             => 'Nionx Demo Import',
			'categories'                   => array('nionx'),
			'local_import_file'            => trailingslashit(get_template_directory()) . 'inc/demo-data/sample-data.xml',
			'local_import_widget_file'     => trailingslashit(get_template_directory()) . 'inc/demo-data/widgets.wie',
			'local_import_customizer_file' => trailingslashit(get_template_directory()) . 'inc/demo-data/customizer.dat',
			'import_notice'                => esc_html__('Please keep patients while importing sample data.', 'nionx'),
		),
	);
}
add_filter('pt-ocdi/import_files', 'nionx_demo_import');

function nionx_after_import_setup()
{
	// Assign menus to their locations.
	$main_menu = get_term_by('name', 'Main Menu', 'nav_menu');

	set_theme_mod('nav_menu_locations', array(
		'menu-1' => $main_menu->term_id
	));

	// Assign front page and posts page (blog page).
	$front_page_id = nionx_get_page_by_title('Home One');
	$blog_page_id  = nionx_get_page_by_title('News List');

	update_option('show_on_front', 'page');
	update_option('page_on_front', $front_page_id->ID);
	update_option('page_for_posts', $blog_page_id->ID);

	//woocommerce
	$woocommerce_shop = nionx_get_page_by_title('Nionx Shop');
	$woocommerce_checkout = nionx_get_page_by_title('Nionx Checkout');
	$woocommerce_cart = nionx_get_page_by_title('Nionx Cart');
	$woocommerce_myaccount = nionx_get_page_by_title('Nionx My Account');

	update_option('woocommerce_cart', $woocommerce_cart->ID);
	update_option('woocommerce_checkout_page_id', $woocommerce_checkout->ID);
	update_option('woocommerce_cart_page_id', $woocommerce_cart->ID);
	update_option('woocommerce_myaccount_page_id', $woocommerce_myaccount->ID);
	update_option('woocommerce_shop_page_id', $woocommerce_shop->ID);

	// smart quick view and wishlist
	$woosq_settings = get_option('woosq_settings');

	$woosq_settings['button_type'] = 'link';
	$woosq_settings['button_icon'] = 'only';
	$woosq_settings['button_position'] = '0';

	$woosw_settings = get_option('woosw_settings');

	$woosw_settings['button_type'] = 'link';
	$woosw_settings['button_icon'] = 'right';
	$woosw_settings['button_position_archive'] = '0';
	$woosw_settings['button_position_single'] = '0';

	update_option('woosq_settings', $woosq_settings);
	update_option('woosw_settings', $woosw_settings);
}
add_action('pt-ocdi/after_import', 'nionx_after_import_setup');
add_filter('pt-ocdi/disable_pt_branding', '__return_true');
