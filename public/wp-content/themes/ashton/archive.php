<?php
/**
 * The main template file for display archive page.
 *
 * @package WordPress
*/

//Get archive page layout setting
$ashton_blog_archive_layout = get_theme_mod('ashton_blog_archive_layout', 'blog-r');
get_template_part($ashton_blog_archive_layout);
?>