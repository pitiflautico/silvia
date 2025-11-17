<?php

if(ASHTON_THEMEDEMO) {
	//Remove Gutenberg Block Library CSS from loading on the frontend
	function ashton_remove_wp_block_library_css(){
		wp_dequeue_style('wp-block-library');
		
		// This also removes some inline CSS variables for colors since 5.9 - global-styles-inline-css
		wp_dequeue_style('global-styles');
		
		// WooCommerce - you can remove the following if you don't use Woocommerce
		wp_dequeue_style('wc-block-style');
		wp_dequeue_style('wc-blocks-vendors-style');
		wp_dequeue_style('wc-blocks-style'); 
	} 
	add_action( 'wp_enqueue_scripts', 'ashton_remove_wp_block_library_css', 100 );
}

add_filter('wpcf7_autop_or_not', '__return_false');

/**
 * This function runs when WordPress completes its upgrade process
 * It iterates through each plugin updated to see if ours is included
 * @param $upgrader_object Array
 * @param $options Array
 */
function ashton_upgrade_completed( $upgrader_object, $hook_extra ) { 
	
	if ($hook_extra['type'] = 'theme' && !ASHTON_THEMEDEMO) {
		//Get verified purchase code data
		$is_verified_envato_purchase_code = ashton_is_registered();
		
		//Check if registered purchase code valid
		if(!empty($is_verified_envato_purchase_code)) {
			$site_domain = ashton_get_site_domain();
			
			if($site_domain != 'localhost') {
				$url = THEMEGOODS_API.'/check-purchase-domain';
				//var_dump($url);
				$data = array(
					'purchase_code' => $is_verified_envato_purchase_code, 
					'domain' => $site_domain,
				);
				$data = wp_json_encode( $data );
				$args = array( 
					'method'   	=> 'POST',
					'body'		=> $data,
				);
				//print '<pre>'; var_dump($args); print '</pre>';
				
				$response = wp_remote_post( $url, $args );
				$response_body = wp_remote_retrieve_body( $response );
				$response_obj = json_decode($response_body);
				
				$response_json = urlencode($response_body);
				
				//If no data then unregister theme
				if(!$response_obj->response_code OR empty($response_body)) {
					
				}
				else {
					if(!empty($response_body)) {
						$response_body_obj = json_decode($response_body);
						
						if(!$response_body_obj->response[0]->domain) {
							
						}
						else {
							/*print '<pre>'; var_dump($response_body_obj->response[0]->domain); print '</pre>';
							die;*/
							if(!empty($response_body_obj->response[0]->domain) && $response_body_obj->response[0]->domain != $site_domain) {
								ashton_unregister_theme();
							}
						}
					}
				}
			}
		}
	}
}
add_action( 'upgrader_process_complete', 'ashton_upgrade_completed', 10, 2 );

//Remove one click demo import plugin from admin menus
function ashton_plugin_page_setup( $default_settings ) {
	$default_settings['parent_slug'] = 'themes.php';
	$default_settings['page_title']  = esc_html__( 'Demo Import' , 'ashton' );
	$default_settings['menu_title']  = esc_html__( 'Import Demo Content' , 'ashton' );
	$default_settings['capability']  = 'import';
	$default_settings['menu_slug']   = 'tg-one-click-demo-import';

	return $default_settings;
}
add_filter( 'pt-ocdi/plugin_page_setup', 'ashton_plugin_page_setup' );

function ashton_menu_page_removing() {
    remove_submenu_page( 'themes.php', 'tg-one-click-demo-import' );
}
add_action( 'admin_menu', 'ashton_menu_page_removing', 99 );

$is_verified_envato_purchase_code = false;

//Get verified purchase code data
$is_verified_envato_purchase_code = ashton_is_registered();

if($is_verified_envato_purchase_code)
{
	function ashton_import_files() {
	  return array(
	    array(
	      'import_file_name'             => 'Demo 1',
	      'local_import_file'            => trailingslashit( get_template_directory() ) . 'data/demos/demo1/demo.xml',
	      'local_import_customizer_file' => trailingslashit( get_template_directory() ) . 'data/demos/demo1/demo.dat',
	      'preview_url'                  => 'https://themes.themegoods.com/ashton',
	    ),
	  );
	}
	add_filter( 'pt-ocdi/import_files', 'ashton_import_files' );
	
	function ashton_confirmation_dialog_options ( $options ) {
		return array_merge( $options, array(
			'width'       => 300,
			'dialogClass' => 'wp-dialog',
			'resizable'   => false,
			'height'      => 'auto',
			'modal'       => true,
		) );
	}
	add_filter( 'pt-ocdi/confirmation_dialog_options', 'ashton_confirmation_dialog_options', 10, 1 );
	
	function ashton_after_import( $selected_import ) {
		switch($selected_import['import_file_name'])
		{
			case 'Demo 1':
				// Assign menus to their locations.
				$main_menu = get_term_by( 'name', 'Main Menu', 'nav_menu' );
			
				set_theme_mod( 'nav_menu_locations', array(
						'primary-menu' => $main_menu->term_id,
						'side-menu' => $main_menu->term_id,
					)
				);
				
			break;
			
			default:
				wp_delete_nav_menu('Main Menu');
			break;
		}
		
		// Assign front page
		$front_page_id = get_page_by_title( 'Home 1' );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_page_id->ID );
		
		// Assign Woocommerce related page
		$shop_page_id = get_page_by_title( 'Shop' );
		update_option( 'woocommerce_shop_page_id', $shop_page_id->ID );
		
		$cart_page_id = get_page_by_title( 'Cart' );
		update_option( 'woocommerce_cart_page_id', $cart_page_id->ID );
		
		$checkout_page_id = get_page_by_title( 'Checkout' );
		update_option( 'woocommerce_checkout_page_id', $checkout_page_id->ID );
		
		$myaccount_page_id = get_page_by_title( 'My account' );
		update_option( 'woocommerce_myaccount_page_id', $myaccount_page_id->ID );
		
		//Set theme's default Elementor kit
		$default_kit = get_page_by_path('default-kit-2', OBJECT, 'elementor_library');
		if(is_object($default_kit)) {
			update_option( 'elementor_active_kit', $default_kit->ID );
		}
		
		// 'Hello World!' post
	    wp_delete_post( 3, true );
	
	    // 'Sample page' page
	    wp_delete_post( 5, true );
	    
	    //Set permalink
	    global $wp_rewrite;
		$wp_rewrite->set_permalink_structure('/%postname%/');
		
		//Set the option
		update_option( "rewrite_rules", FALSE ); 
		
		//Flush the rules and tell it to write htaccess
		$wp_rewrite->flush_rules( true );
		
		//Update all Elementor URLs
		ashton_elementor_replace_urls('https://themes.themegoods.com/ashton', home_url());
		
		//Update custom field URLs
		ashton_update_urls(array('custom'), 'https://themes.themegoods.com/ashton', home_url());
	}
	add_action( 'pt-ocdi/after_import', 'ashton_after_import' );
	add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );
}
	
add_filter( 'the_password_form', 'ashton_password_form' );
function ashton_password_form() {
    $post = ashton_get_wp_post();
    
    $label = 'pwbox-'.( empty( $post->ID ) ? rand() : $post->ID );
    
    $return_html = '<div class="protected-post-header"><h1>' . esc_html($post->post_title) . '</h1></div>';
    $return_html.= '<form class="protected-post-form" action="' .wp_login_url(). '?action=postpass" method="post">';
    $return_html.= '<div class="protected-post-text">'.esc_html__( "This content is password protected. To view it please enter your password below:", 'ashton'  ).'</div><input name="post_password" id="' . $label . '" type="password" size="40" />';
    
    $return_html.= '<input type="submit" name="Submit" class="button" value="' . esc_html__( "Authenticate", 'ashton' ) . '" />';
    $return_html.= '</form>';
    
    return $return_html;
}
	
if ( ! function_exists( 'ashton_theme_kirki_update_url' ) ) {
    function ashton_theme_kirki_update_url( $config ) {
        $config['url_path'] = get_template_directory_uri() . '/modules/kirki/';
        return $config;
    }
}
add_filter( 'kirki/config', 'ashton_theme_kirki_update_url' );

add_action( 'customize_register', function( $wp_customize ) {
	/**
	 * The custom control class
	 */
	class Kirki_Controls_Title_Control extends Kirki_Control_Base {
		public $type = 'title';
		public function render_content() { 
			echo esc_html($this->label);
		}
	}
	// Register our custom control with Kirki
	add_filter( 'kirki/control_types', function( $controls ) {
		$controls['title'] = 'Kirki_Controls_Title_Control';
		return $controls;
	} );

} );


/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function ashton_tag_pingback_header() {
	if ( is_singular() && pings_open() ) {
		echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
	}
}
add_action( 'wp_head', 'ashton_tag_pingback_header' );


function ashton_tag_cloud_filter($args = array()) {
   $args['smallest'] = 12;
   $args['largest'] = 12;
   $args['unit'] = 'px';
   return $args;
}

add_filter('widget_tag_cloud_args', 'ashton_tag_cloud_filter', 90);

//Customise Widget Title Code
add_filter( 'dynamic_sidebar_params', 'ashton_wrap_widget_titles', 1 );
function ashton_wrap_widget_titles( array $params ) 
{
	$widget =& $params[0];
	$widget['before_title'] = '<h2 class="widgettitle"><span>';
	$widget['after_title'] = '</span></h2>';
	
	return $params;
}

//Control post excerpt length
function ashton_custom_excerpt_length( $length ) {
	return 40;
}
add_filter( 'excerpt_length', 'ashton_custom_excerpt_length', 200 );


function ashton_theme_queue_js(){
  if (is_singular() AND comments_open() AND (get_option('thread_comments') == 1)) {
      wp_enqueue_script( 'comment-reply' );
  }
}
add_action('get_header', 'ashton_theme_queue_js');

add_filter( 'woocommerce_get_image_size_gallery_thumbnail', function( $size ) {
    return array(
        'width' => 330,
        'height' => 220,
        'crop' => 0,
    );
} );

function ashton_add_meta_tags() {
    $post = ashton_get_wp_post();
    
    echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
    
    //Check if responsive layout is enabled
    echo '<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />';
	
	//meta for phone number link on mobile
	echo '<meta name="format-detection" content="telephone=no">';
}
add_action( 'wp_head', 'ashton_add_meta_tags' , 1 );

add_filter('redirect_canonical','custom_disable_redirect_canonical');
function custom_disable_redirect_canonical($redirect_url) {if (is_paged() && is_singular()) $redirect_url = false; return $redirect_url; }

function ashton_body_class_names($classes) 
{
	$post = ashton_get_wp_post();
	
	if(isset($post->ID))
	{
		//Check if boxed layout is enable
		$page_boxed_layout = get_post_meta($post->ID, 'page_boxed_layout', true);
		if(!empty($page_boxed_layout))
		{
			$classes[] = esc_attr('boxed-layout');
		}
		
		//Get Page Menu Transparent Option
		$page_menu_transparent = get_post_meta($post->ID, 'page_menu_transparent', true);
		if(!empty($page_menu_transparent))
		{
			$classes[] = esc_attr('menu-transparent');
		}
	}
	
	//if password protected
	if(post_password_required())
	{
	   	$classes[] = esc_attr('password-protected');
		   
		//Get post featured image
		if(has_post_thumbnail($post->ID, 'original'))
		{
			$classes[] = esc_attr('password-protected-image');
		}
	}
	
	//Get lightbox activation
	$ashton_enable_lightbox = get_theme_mod('ashton_enable_lightbox', 1);
	if(!empty($ashton_enable_lightbox))
	{
		$classes[] = esc_attr('ashton-lightbox');
	}
	
	//Get lightbox color scheme
	$ashton_lightbox_color_scheme = get_theme_mod('ashton_lightbox_color_scheme', 'black');
	
	if(!empty($ashton_lightbox_color_scheme))
	{
		$classes[] = esc_attr('lightbox-'.$ashton_lightbox_color_scheme);
	}
	
	//Get sidemenu on desktop class
	$ashton_sidemenu = get_theme_mod('ashton_sidemenu', false);

	if(!empty($ashton_sidemenu))
	{
		$classes[] = esc_attr('sidemenu-desktop-disabled');
	}
	
	//Get main menu layout
	$ashton_menu_layout = ashton_menu_layout();
	if(!empty($ashton_menu_layout))
	{
		$classes[] = esc_attr($ashton_menu_layout);
	}
	
	//Get footer reveal class
	$ashton_footer_reveal = get_theme_mod('ashton_footer_reveal', false);
	if(!empty($ashton_footer_reveal))
	{
		$classes[] = esc_attr('footer-reveal');
	}
	
	if(is_page() && !comments_open($post->ID) && !class_exists('\\Elementor\\Plugin'))
	{
		$classes[] = esc_attr('comment-close');
	}
	
	//Get single course template
	if(is_single() && is_object($post))
	{
		$ashton_course_template = ashton_get_single_course_template($post->ID);
		$classes[] = esc_attr('tg-single-course-'.$ashton_course_template);
	}
	
	//Get single post template
	if(is_single() && is_object($post) && $post->post_type == 'post')
	{
		$post_layout = get_post_meta($post->ID, 'post_layout', true);
		$classes[] = esc_attr('themegoods-single-post-'.strtolower($post_layout));
	}
	
	//Get current user
	$current_user_id = get_current_user_id();

	if(!empty($current_user_id) && is_object($post) && function_exists('learn_press_is_enrolled_course'))
	{
		$is_enrolled = learn_press_is_enrolled_course($post->ID, $current_user_id);
		if($is_enrolled)
		{
			$classes[] = esc_attr('is-enrolled');
		}
	}

	return $classes;
}

function ashton_password_placeholder($output) {
	$placeholder = esc_html__( "Password", 'ashton' );
	$search = 'type="password"';
	return str_replace($search, $search . " placeholder=\"$placeholder\"", $output);
}
add_filter('the_password_form', 'ashton_password_placeholder');

//Now add test class to the filter
add_filter('body_class','ashton_body_class_names');

add_filter('wp_list_categories', 'ashton_add_span_cat_count');

function ashton_add_span_cat_count($links) {
	$links = str_replace('</a> (', '</a> <span class="cat-count">', $links);
	$links = str_replace(')', '</span>', $links);
	return $links;
}

add_filter('get_archives_link', 'ashton_add_span_archive_count');

function ashton_add_span_archive_count($links) {
	$links = str_replace('</a>&nbsp;(', '</a> <span class="archive-count">', $links);
	$links = str_replace(')', '</span>', $links);
	return $links;
}

//Custom font installation after importing demo
$ashton_installed_default_font = get_option('ashton_installed_default_font');

if(class_exists('Bsf_Custom_Fonts_Taxonomy') && empty($ashton_installed_default_font)) {
	add_action('init', 'ashton_update_font_url_after_import');
	
	function ashton_update_font_url_after_import() {
		Bsf_Custom_Fonts_Taxonomy::create_custom_fonts_taxonomies();
	    $bsf_custom_fonts = get_terms(  array('taxonomy' => 'bsf_custom_fonts','hide_empty' => false) );
		$count_installed_font = 0;
		
		if(is_array($bsf_custom_fonts) && !empty($bsf_custom_fonts))
		{
			foreach($bsf_custom_fonts as $bsf_custom_font)
			{
				//1st demo font
				if($bsf_custom_font->name == 'beyond_infinity_-_demoregular')
				{	
					//Get current font data
					$current_font_data = Bsf_Custom_Fonts_Taxonomy::get_font_links($bsf_custom_font->term_id);
					//var_dump($current_font_data);
					
					//Get font URL
					$uploaded_font_file_url = ashton_get_attachment_url_by_slug('beyond_infinity_400-webfont');
					//var_dump($uploaded_font_file_url); 
					
					//If empty then fallback to default file from theme folder
					if(empty($uploaded_font_file_url)) {
						$uploaded_font_file_url = get_template_directory_uri().'/fonts/beyond_infinity_400-webfont.woff';
					}
					
					if(!empty($uploaded_font_file_url))
					{
						$new_font_arr = array();
						$new_font_arr['font-weight-0'] = '400';
						$new_font_arr['font_woff-0'] = $uploaded_font_file_url;
						Bsf_Custom_Fonts_Taxonomy::update_font_links($new_font_arr, $bsf_custom_font->term_id);
						update_option( 'ashton_installed_default_font', true );
						
						break;
					}
				}
				
				//If install all fonts then mark as font installed
				if($count_installed_font == 1)
				{
					update_option( 'ashton_installed_default_font', true );
				}
			}
		}
	}
}

if( is_admin() ){
	add_action( 'wp_default_scripts', 'ashton_default_custom_scripts' );
	function ashton_default_custom_scripts( $scripts ){
		$scripts->add( 'wp-color-picker', "/wp-admin/js/color-picker.js", array( 'iris' ), false, 1 );
		did_action( 'init' ) && $scripts->localize(
			'wp-color-picker',
			'wpColorPickerL10n',
			array(
				'clear'            => esc_html__( 'Clear', 'ashton' ),
				'clearAriaLabel'   => esc_html__( 'Clear color', 'ashton' ),
				'defaultString'    => esc_html__( 'Default', 'ashton' ),
				'defaultAriaLabel' => esc_html__( 'Select default color', 'ashton' ),
				'pick'             => esc_html__( 'Select Color', 'ashton' ),
				'defaultLabel'     => esc_html__( 'Color value', 'ashton' ),
			)
		);
	}
}
?>