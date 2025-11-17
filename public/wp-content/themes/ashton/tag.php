<?php
/**
 * The main template file for display tag page.
 *
 * @package WordPress
*/
	
//Get tag page layout setting
$ashton_blog_tag_layout = get_theme_mod('ashton_blog_tag_layout', 'blog-r');
get_template_part($ashton_blog_tag_layout);
?>