<?php

/**
 * Template part for displaying Header
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package nionx
 */

$nionx_page_id     = get_queried_object_id();
$nionx_custom_header_status = !empty(get_post_meta($nionx_page_id, 'nionx_custom_header_status', true)) ? get_post_meta($nionx_page_id, 'nionx_custom_header_status', true) : 'off';

$nionx_custom_header_id = '';
if (is_page() && 'on' === $nionx_custom_header_status) {
	$nionx_custom_header_id = get_post_meta($nionx_page_id, 'nionx_select_custom_header', 'no');
} elseif ('yes' == get_theme_mod('header_custom')) {
	$nionx_custom_header_id = get_theme_mod('header_custom_post');
} else {
	$nionx_custom_header_id = 'default_header';
}

$nionx_dynamic_header = isset($_GET['custom_header_id']) ? $_GET['custom_header_id'] : $nionx_custom_header_id;

$sticky_status = (get_theme_mod('header_sticky_menu') == 'yes'  && !is_admin_bar_showing()) ? 'sticky-header sticky-header--normal' : '';
?>

<?php if ('default_header' == $nionx_dynamic_header) : ?>

	<header class="main-header default-header <?php echo esc_attr($sticky_status); ?>">
		<div class="container">
			<div class="main-header__inner">
				<div class="main-header__logo">
					<a href="<?php echo esc_url(home_url('/')); ?>">
						<?php
						$nionx_logo_size = get_theme_mod('header_logo_width', 115);
						$nionx_custom_logo_id = get_theme_mod('custom_logo');
						$nionx_logo = wp_get_attachment_image_src($nionx_custom_logo_id, 'full');
						if (has_custom_logo()) {
							echo '<img width="' . esc_attr($nionx_logo_size) . '" src="' . esc_url($nionx_logo[0]) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
						} else {
							echo '<h1>' . esc_html(get_bloginfo('name')) . '</h1>';
						}
						?>
					</a>

					<div class="mobile-nav__btn mobile-nav__toggler">
						<span></span>
						<span></span>
						<span></span>
					</div><!-- /.mobile-nav__toggler -->
				</div><!-- /.main-header__logo -->

				<nav class="main-header__nav main-menu">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
							'fallback_cb' => 'nionx_menu_fallback_callback',
							'menu_class' => 'main-menu__list',
						)
					);
					?>
				</nav><!-- /.main-header__nav -->
			</div><!-- /.main-header__inner -->
		</div><!-- /.container-fluid -->
	</header><!-- /.main-header -->

	<?php if (get_theme_mod('header_sticky_menu' == 'yes') && !is_admin_bar_showing()) : ?>
		<div class="stricky-header stricked-menu main-menu">
			<div class="sticky-header__content"></div><!-- /.sticky-header__content -->
		</div><!-- /.stricky-header -->
	<?php endif; ?>

	<div class="mobile-nav__wrapper default-mobile-header">
		<div class="mobile-nav__overlay mobile-nav__toggler"></div>
		<!-- /.mobile-nav__overlay -->
		<div class="mobile-nav__content">
			<span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

			<div class="logo-box">
				<a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
					<?php
					$nionx_logo_size = get_theme_mod('header_logo_width', 115);
					$nionx_mobile_logo = get_theme_mod('nionx_mobile_menu_logo', '');
					if (!empty($nionx_mobile_logo)) {
						echo '<img width="' . esc_attr($nionx_logo_size) . '" src="' . esc_url($nionx_mobile_logo) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
					} else {
						echo '<h1>' . esc_html(get_bloginfo('name')) . '</h1>';
					}
					?>
				</a>
			</div>
			<!-- /.logo-box -->
			<div class="mobile-nav__container"></div>
			<!-- /.mobile-nav__container -->

			<ul class="mobile-nav__contact list-unstyled ml-0">
				<?php $nionx_mobile_menu_email = get_theme_mod('nionx_mobile_menu_email'); ?>
				<?php if (!empty($nionx_mobile_menu_email)) : ?>
					<li>
						<i class="fa fa-envelope"></i>
						<a href="mailto:<?php echo esc_attr($nionx_mobile_menu_email); ?>"><?php echo esc_html($nionx_mobile_menu_email); ?></a>
					</li>
				<?php endif; ?>
				<?php $nionx_mobile_menu_phone = get_theme_mod('nionx_mobile_menu_phone'); ?>
				<?php if (!empty($nionx_mobile_menu_phone)) : ?>
					<li>
						<i class="fa fa-phone-alt"></i>
						<a href="tel:<?php echo esc_url(str_replace(' ', '-', $nionx_mobile_menu_phone)); ?>"><?php echo esc_html($nionx_mobile_menu_phone); ?></a>
					</li>
				<?php endif; ?>
			</ul><!-- /.mobile-nav__contact -->
			<div class="mobile-nav__top">
				<div class="mobile-nav__social">
					<?php if (!empty(get_theme_mod('facebook_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('facebook_url')); ?>"><i class="fab fa-facebook"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('twitter_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('twitter_url')); ?>"><i class="fab fa-twitter"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('linkedin_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('linkedin_url')); ?>"><i class="fab fa-linkedin"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('pinterest_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('pinterest_url')); ?>"><i class="fab fa-pinterest"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('youtube_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('youtube_url')); ?>"><i class="fab fa-youtube"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('dribble_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('dribble_url')); ?>"><i class="fab fa-dribbble"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('instagram_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('instagram_url')); ?>"><i class="fab fa-instagram"></i></a>
					<?php endif; ?>
					<?php if (!empty(get_theme_mod('reddit_url'))) : ?>
						<a href="<?php echo esc_url(get_theme_mod('reddit_url')); ?>"><i class="fab fa-reddit"></i></a>
					<?php endif; ?>
				</div><!-- /.mobile-nav__social -->
			</div><!-- /.mobile-nav__top -->

		</div>
		<!-- /.mobile-nav__content -->
	</div>
	<!-- /.mobile-nav__wrapper -->

	<?php $nionx_back_to_top_status = get_theme_mod('scroll_to_top', 'no'); ?>
	<?php if ('yes' === $nionx_back_to_top_status) : ?>
		<a href="#" data-target="html" class="scroll-to-target scroll-to-top">
			<span class="scroll-to-top__text"><?php echo esc_html(get_theme_mod("scroll_to_top_text", false)); ?></span>
			<span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
		</a>
	<?php endif; ?>


<?php else : ?>
	<?php echo do_shortcode('[nionx-header id="' . $nionx_dynamic_header . '"]');
	?>
<?php endif; ?>