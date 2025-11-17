<?php

/**
 * The Header for the template.
 *
 * @package WordPress
 */

if (!isset($content_width)) $content_width = 960;

if (session_id() == '') {
	session_start();
}

$ashton_homepage_style = ashton_get_homepage_style();

$ashton_menu_layout = ashton_menu_layout();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> <?php if (isset($ashton_homepage_style) && !empty($ashton_homepage_style)) {
											echo 'data-style="' . esc_attr($ashton_homepage_style) . '"';
										} ?> data-menu="<?php echo esc_attr($ashton_menu_layout); ?>">

<head>

	<link rel="profile" href="//gmpg.org/xfn/11" />

	<?php
	/* Always have wp_head() just before the closing </head>
	 * tag of your theme, or you will break many plugins, which
	 * generally use this hook to add elements to <head> such
	 * as styles, scripts, and meta tags.
	 */
	wp_head();
	?>
	<head>
  <script src="https://www.google.com/recaptcha/enterprise.js?render=6Ld1x2ApAAAAADVF0WUFSdafmMOKBqJ2qmyW-ZUS"></script>
  <!-- Your code -->
</head>
</head>

<body <?php body_class(); ?>>
	<?php
	wp_body_open();

	$post = ashton_get_wp_post();
	$custom_bg_style = '';

	//if password protected
	if (post_password_required()) {
		$image_thumb = '';
		if (has_post_thumbnail(get_the_ID(), 'full')) {
			$image_id = get_post_thumbnail_id(get_the_ID());
			$image_thumb = wp_get_attachment_image_src($image_id, 'full', true);
		}

		if (isset($image_thumb[0]) && !empty($image_thumb[0])) {
			$custom_bg_style .= 'background-image:url(' . esc_url($image_thumb[0]) . ');';
		}
	}
	?>
	<div id="perspective" style="<?php echo esc_attr($custom_bg_style); ?>">

		<?php
		switch ($ashton_menu_layout) {
			case 'centeralign':
			case 'hammenuside':
			case 'leftalign':
			case 'leftmenu':
			default:
				get_template_part("/templates/template-sidemenu");
				break;

			case 'full-burger-menu':
				get_template_part("/templates/template-fullmenu");
				break;
		}
		?>

		<!-- Begin template wrapper -->
		<?php

		$ashton_page_menu_transparent = ashton_get_page_menu_transparent();

		if (isset($post->ID)) {
			$current_page_id = $post->ID;
		} else {
			$current_page_id = '';
		}

		//Get Page Menu Transparent Option
		$page_menu_transparent = get_post_meta($current_page_id, 'page_menu_transparent', true);

		$pp_page_bg = '';

		//Get page featured image
		if (has_post_thumbnail($current_page_id, 'full')) {
			$image_id = get_post_thumbnail_id($current_page_id);
			$image_thumb = wp_get_attachment_image_src($image_id, 'full', true);
			$pp_page_bg = $image_thumb[0];
		}

		if (!empty($pp_page_bg) && basename($pp_page_bg) == 'default.png') {
			$pp_page_bg = '';
		}

		if (is_search() or is_404() or is_archive() or is_category() or is_tag()) {
			$page_menu_transparent = 0;
		}

		//Check if default WordPress homepage
		if (is_front_page() && is_home()) {
			$page_menu_transparent = 0;
		}

		//Check if Woocommerce is installed	
		if (class_exists('Woocommerce') && ashton_is_woocommerce_page()) {
			$shop_page_id = get_option('woocommerce_shop_page_id');
			$page_menu_transparent = get_post_meta($shop_page_id, 'page_menu_transparent', true);
			$ashton_page_menu_transparent = $page_menu_transparent;
		}
		?>
		<div id="wrapper" class="<?php if (!empty($ashton_page_menu_transparent)) { ?>hasbg<?php } ?> <?php if (!empty($page_menu_transparent)) { ?>transparent<?php } ?>">

			<?php
			$ashton_header_content = get_theme_mod('ashton_header_content', 'menu');

			if ($ashton_header_content == 'content') {
				get_template_part("/templates/template-elementor-header");
			} else {
				//Get main menu layout
				$ashton_menu_layout = ashton_menu_layout();

				switch ($ashton_menu_layout) {
					case 'centeralign':
					case 'hammenuside':
					case 'full-burger-menu':
					default:
						get_template_part("/templates/template-topmenu");
						break;

					case 'leftalign':
						get_template_part("/templates/template-topmenu-left");
						break;

					case 'center-menu-logo':
						get_template_part("/templates/template-topmenu-center-menus");
						break;
				}
			}
			?>