<?php
/**
 * The main template file for display category page.
 *
 * @package WordPress
*/
	
//Get category page layout setting
$ashton_blog_category_layout = get_theme_mod('ashton_blog_category_layout', 'blog-r');
get_template_part($ashton_blog_category_layout);
?>