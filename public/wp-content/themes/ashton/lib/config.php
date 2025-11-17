<?php
//Setup theme constant and default data
$theme_obj = wp_get_theme('ashton');

define("ASHTON_THEMENAME", $theme_obj['Name']);
if (!defined('ASHTON_THEMEDEMO'))
{
	define("ASHTON_THEMEDEMO", false);
}

define("ASHTON_THEMEVERSION", $theme_obj['Version']);
define("ASHTON_THEMEDEMOURL", $theme_obj['ThemeURI']);
define("ASHTON_MEGAMENU", true);

define("THEMEGOODS_API", 'http://license.themegoods.com/manager/wp-json/envato');
define("THEMEGOODS_PURCHASE_URL", 'https://1.envato.market/LPnBBL');

if (!defined('ASHTON_THEMEDATEFORMAT'))
{
	define("ASHTON_THEMEDATEFORMAT", get_option('date_format'));
}

if (!defined('ASHTON_THEMETIMEFORMAT'))
{
	define("ASHTON_THEMETIMEFORMAT", get_option('time_format'));
}

//Theme Envato item ID
if (!defined('ENVATOITEMID'))
{
	define("ENVATOITEMID", 33173835);
}

//Get default WP uploads folder
$wp_upload_arr = wp_upload_dir();
define("ASHTON_THEMEUPLOAD", $wp_upload_arr['basedir']."/".strtolower(sanitize_title(ASHTON_THEMENAME))."/");
define("ASHTON_THEMEUPLOADURL", $wp_upload_arr['baseurl']."/".strtolower(sanitize_title(ASHTON_THEMENAME))."/");

if(!is_dir(ASHTON_THEMEUPLOAD))
{
	wp_mkdir_p(ASHTON_THEMEUPLOAD);
}

/**
*  Begin Global variables functions
*/

//Get default WordPress post variable
function ashton_get_wp_post() {
	global $post;
	return $post;
}

//Get default WordPress file system variable
function ashton_get_wp_filesystem() {
	require_once(ABSPATH . 'wp-admin/includes/file.php');
	WP_Filesystem();
	global $wp_filesystem;
	return $wp_filesystem;
}

//Get default WordPress wpdb variable
function ashton_get_wpdb() {
	global $wpdb;
	return $wpdb;
}

//Get default WordPress wp_query variable
function ashton_get_wp_query() {
	global $wp_query;
	return $wp_query;
}

//Get default WordPress customize variable
function ashton_get_wp_customize() {
	global $wp_customize;
	return $wp_customize;
}

//Get default WordPress current screen variable
function ashton_get_current_screen() {
	global $current_screen;
	return $current_screen;
}

//Get default WordPress paged variable
function ashton_get_paged() {
	global $paged;
	return $paged;
}

//Get default WordPress registered widgets variable
function ashton_get_registered_widget_controls() {
	global $wp_registered_widget_controls;
	return $wp_registered_widget_controls;
}

//Get default WordPress registered sidebars variable
function ashton_get_registered_sidebars() {
	global $wp_registered_sidebars;
	return $wp_registered_sidebars;
}

//Get default Woocommerce variable
function ashton_get_woocommerce() {
	global $woocommerce;
	return $woocommerce;
}

//Get all google font usages in customizer
function ashton_get_google_fonts() {
	$ashton_google_fonts = array('ashton_body_font', 'ashton_header_font', 'ashton_menu_font', 'ashton_sidemenu_font', 'ashton_sidebar_title_font', 'ashton_button_font');
	
	global $ashton_google_fonts;
	return $ashton_google_fonts;
}

//Get menu transparent variable
function ashton_get_page_menu_transparent() {
	global $ashton_page_menu_transparent;
	return $ashton_page_menu_transparent;
}

//Set menu transparent variable
function ashton_set_page_menu_transparent($new_value = '') {
	global $ashton_page_menu_transparent;
	$ashton_page_menu_transparent = $new_value;
}

//Get no header checker variable
function ashton_get_is_no_header() {
	global $ashton_is_no_header;
	return $ashton_is_no_header;
}

//Get deafult theme screen CSS class
function ashton_get_screen_class() {
	global $ashton_screen_class;
	return $ashton_screen_class;
}

//Set deafult theme screen CSS class
function ashton_set_screen_class($new_value = '') {
	global $ashton_screen_class;
	$ashton_screen_class = $new_value;
}

//Get theme homepage style
function ashton_get_homepage_style() {
	global $ashton_homepage_style;
	return $ashton_homepage_style;
}

//Set theme homepage style
function ashton_set_homepage_style($new_value = '') {
	global $ashton_homepage_style;
	$ashton_homepage_style = $new_value;
}

//Get page gallery ID
function ashton_get_page_gallery_id() {
	global $ashton_page_gallery_id;
	return $ashton_page_gallery_id;
}

//Get default theme options variable
function ashton_get_options() {
	global $ashton_options;
	return $ashton_options;
}

//Set default theme options variable
function ashton_set_options($new_value = '') {
	global $ashton_options;
	$ashton_options = $new_value;
}

//Get top bar setting
function ashton_get_topbar() {
	global $ashton_topbar;
	$ashton_topbar = get_theme_mod('ashton_topbar', false);
	
	return $ashton_topbar;
}

//Set top bar setting
function ashton_set_topbar($new_value = '') {
	global $ashton_topbar;
	$ashton_topbar = $new_value;
}

//Get is hide title option
function ashton_get_hide_title() {
	global $ashton_hide_title;
	return $ashton_hide_title;
}

//Set is hide title option
function ashton_set_hide_title($new_value = '') {
	global $ashton_hide_title;
	$ashton_hide_title = $new_value;
}

//Get theme page content CSS class
function ashton_get_page_content_class() {
	global $ashton_page_content_class;
	return $ashton_page_content_class;
}

//Set theme page content CSS class
function ashton_set_page_content_class($new_value = '') {
	global $ashton_page_content_class;
	$ashton_page_content_class = $new_value;
}

//Get Kirki global variable
function ashton_get_kirki() {
	global $kirki;
	return $kirki;
}

//Get admin theme global variable
function ashton_get_wp_admin_css_colors() {
	global $_wp_admin_css_colors;
	return $_wp_admin_css_colors;
}

//Get theme plugins
function ashton_get_plugins() {
	global $ashton_tgm_plugins;
	return $ashton_tgm_plugins;
}

//Set theme plugins
function ashton_set_plugins($new_value = '') {
	global $ashton_tgm_plugins;
	$ashton_tgm_plugins = $new_value;
}

$is_verified_envato_purchase_code = false;

//Get verified purchase code data
$pp_verified_envato_ashton = get_option("pp_verified_envato_ashton");
if(!empty($pp_verified_envato_ashton))
{
	$is_verified_envato_purchase_code = true;
}

$is_imported_elementor_templates_ashton = false;
$pp_imported_elementor_templates_ashton = get_option("pp_imported_elementor_templates_ashton");
if(!empty($pp_imported_elementor_templates_ashton))
{
	$is_imported_elementor_templates_ashton = true;
}
?>