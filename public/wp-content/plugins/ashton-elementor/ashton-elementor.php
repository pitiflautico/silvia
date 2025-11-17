<?php
/*
 * Plugin Name: Ashton Theme Elements for Elementor
 * Description: Custom elements for Elementor using Ashton theme
 * Plugin URI:  https://themegoods.com/
 * Version:     1.3.4
 * Author:      ThemGoods
 * Author URI:  https://themegoods.com/
 * Elementor tested up to: 3.6.7
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die();
}

if (!defined('ENVATOITEMID'))
{
	define("ENVATOITEMID", 33173835);
}

define( 'ASHTON_ELEMENTOR_PATH', plugin_dir_path( __FILE__ ));

if (!defined('ASHTON_THEMEDATEFORMAT'))
{
	define("ASHTON_THEMEDATEFORMAT", get_option('date_format'));
}

if (!defined('ASHTON_THEMETIMEFORMAT'))
{
	define("ASHTON_THEMETIMEFORMAT", get_option('time_format'));
}

if (!defined('ASHTON_UPLOAD'))
{
	$wp_upload_arr = wp_upload_dir();
	define("ASHTON_UPLOAD", $wp_upload_arr['basedir']."/".strtolower(sanitize_title('ashton-elementor'))."/");
	
	if(!is_dir(ASHTON_UPLOAD))
	{
		mkdir(ASHTON_UPLOAD);
	}
}

if(!function_exists('ashton_is_registered'))
{
	function ashton_is_registered() {
		$ashton_is_registered = get_option("envato_purchase_code_".ENVATOITEMID);
		
		if(!empty($ashton_is_registered)) {
			return $ashton_is_registered;
		}
		else {
			return false;
		}
	}
}


$is_verified_envato_purchase_code = false;

//Check if verified
$is_verified_envato_purchase_code = ashton_is_registered();

if($is_verified_envato_purchase_code) {
	/**
 	* Load the plugin after Elementor (and other plugins) are loaded.
 	*
 	* @since 1.0.0
 	*/
	function ashton_elementor_load() {
		load_plugin_textdomain( 'ashton-elementor', FALSE, dirname( plugin_basename(__FILE__) ) . '/languages/' );
		
		// Require the main plugin file
		require(ASHTON_ELEMENTOR_PATH.'/tools.php');
		require(ASHTON_ELEMENTOR_PATH.'/actions.php');
		require(ASHTON_ELEMENTOR_PATH.'/templates.php' );
		require(ASHTON_ELEMENTOR_PATH.'/plugin.php' );
		require(ASHTON_ELEMENTOR_PATH.'/page-fields.php' );
		require(ASHTON_ELEMENTOR_PATH.'/post-fields.php' );
		require(ASHTON_ELEMENTOR_PATH.'/shortcode.php');
		require(ASHTON_ELEMENTOR_PATH.'/megamenu.php');
	}
	add_action( 'plugins_loaded', 'ashton_elementor_load' );
	
	
	function ashton_post_type_header() {
		$labels = array(
    		'name' => _x('Headers', 'post type general name', 'ashton-elementor'),
    		'singular_name' => _x('Header', 'post type singular name', 'ashton-elementor'),
    		'add_new' => _x('Add New Header', 'ashton-elementor'),
    		'add_new_item' => __('Add New Header', 'ashton-elementor'),
    		'edit_item' => __('Edit Header', 'ashton-elementor'),
    		'new_item' => __('New Header', 'ashton-elementor'),
    		'view_item' => __('View Header', 'ashton-elementor'),
    		'search_items' => __('Search Header', 'ashton-elementor'),
    		'not_found' =>  __('No Header found', 'ashton-elementor'),
    		'not_found_in_trash' => __('No Header found in Trash', 'ashton-elementor'), 
    		'parent_item_colon' => ''
		);		
		$args = array(
    		'labels' => $labels,
    		'public' => true,
    		'publicly_queryable' => true,
    		'show_ui' => true, 
    		'query_var' => true,
    		'rewrite' => true,
    		'capability_type' => 'post',
    		'hierarchical' => false,
    		'show_in_nav_menus' => false,
    		'show_in_admin_bar' => true,
    		'menu_position' => 10,
    		'exclude_from_search' => true,
    		'supports' => array('title', 'content'),
    		'menu_icon' => 'dashicons-editor-insertmore'
		); 		
	
		register_post_type( 'header', $args );
	} 
								  	
	add_action('init', 'ashton_post_type_header');
	
	add_action('elementor/widgets/widgets_registered', 'ashton_unregister_elementor_widgets');
	
	function ashton_unregister_elementor_widgets($obj){
		$obj->unregister_widget_type('sidebar');
	}
	
	function ashton_post_type_footer() {
		$labels = array(
    		'name' => _x('Footers', 'post type general name', 'ashton-elementor'),
    		'singular_name' => _x('Footer', 'post type singular name', 'ashton-elementor'),
    		'add_new' => _x('Add New Footer', 'ashton-elementor'),
    		'add_new_item' => __('Add New Footer', 'ashton-elementor'),
    		'edit_item' => __('Edit Footer', 'ashton-elementor'),
    		'new_item' => __('New Footer', 'ashton-elementor'),
    		'view_item' => __('View Footer', 'ashton-elementor'),
    		'search_items' => __('Search Footer', 'ashton-elementor'),
    		'not_found' =>  __('No Footer found', 'ashton-elementor'),
    		'not_found_in_trash' => __('No Footer found in Trash', 'ashton-elementor'), 
    		'parent_item_colon' => ''
		);		
		$args = array(
    		'labels' => $labels,
    		'public' => true,
    		'publicly_queryable' => true,
    		'show_ui' => true, 
    		'query_var' => true,
    		'rewrite' => true,
    		'capability_type' => 'post',
    		'hierarchical' => false,
    		'show_in_nav_menus' => false,
    		'show_in_admin_bar' => true,
    		'menu_position' => 20,
    		'exclude_from_search' => true,
    		'supports' => array('title', 'content'),
    		'menu_icon' => 'dashicons-editor-insertmore'
		); 		
	
		register_post_type( 'footer', $args );
	} 
								  	
	add_action('init', 'ashton_post_type_footer');
	
	
	function ashton_post_type_megamenu() {
		$labels = array(
    		'name' => _x('Mega Menus', 'post type general name', 'ashton-elementor'),
    		'singular_name' => _x('Mega Menu', 'post type singular name', 'ashton-elementor'),
    		'add_new' => _x('Add New Mega Menu', 'ashton-elementor'),
    		'add_new_item' => __('Add New Mega Menu', 'ashton-elementor'),
    		'edit_item' => __('Edit Mega Menu', 'ashton-elementor'),
    		'new_item' => __('New Mega Menu', 'ashton-elementor'),
    		'view_item' => __('View Mega Menu', 'ashton-elementor'),
    		'search_items' => __('Search Mega Menu', 'ashton-elementor'),
    		'not_found' =>  __('No Mega Menu found', 'ashton-elementor'),
    		'not_found_in_trash' => __('No Mega Menu found in Trash', 'ashton-elementor'), 
    		'parent_item_colon' => ''
		);		
		$args = array(
    		'labels' => $labels,
    		'public' => true,
    		'publicly_queryable' => true,
    		'show_ui' => true, 
    		'query_var' => true,
    		'rewrite' => true,
    		'capability_type' => 'post',
    		'hierarchical' => false,
    		'show_in_nav_menus' => false,
    		'show_in_admin_bar' => true,
    		'menu_position' => 10,
    		'exclude_from_search' => true,
    		'supports' => array('title', 'content'),
    		'menu_icon' => 'dashicons-welcome-widgets-menus'
		); 		
	
		register_post_type( 'megamenu', $args );
	} 
								  	
	add_action('init', 'ashton_post_type_megamenu');
	
	function ashton_post_type_fullscreen_menu() {
		$labels = array(
			'name' => _x('Fullscreen Menus', 'post type general name', 'ashton-elementor'),
			'singular_name' => _x('Fullscreen Menu', 'post type singular name', 'ashton-elementor'),
			'add_new' => _x('Add New Fullscreen Menu', 'ashton-elementor'),
			'add_new_item' => __('Add New Fullscreen Menu', 'ashton-elementor'),
			'edit_item' => __('Edit Fullscreen Menu', 'ashton-elementor'),
			'new_item' => __('New Fullscreen Menu', 'ashton-elementor'),
			'view_item' => __('View Fullscreen Menu', 'ashton-elementor'),
			'search_items' => __('Search Fullscreen Menu', 'ashton-elementor'),
			'not_found' =>  __('No Fullscreen Menu found', 'ashton-elementor'),
			'not_found_in_trash' => __('No Mega Menu found in Trash', 'ashton-elementor'), 
			'parent_item_colon' => ''
		);		
		$args = array(
			'labels' => $labels,
			'public' => true,
			'publicly_queryable' => true,
			'show_ui' => true, 
			'query_var' => true,
			'rewrite' => true,
			'capability_type' => 'post',
			'hierarchical' => false,
			'show_in_nav_menus' => false,
			'show_in_admin_bar' => true,
			'menu_position' => 10,
			'exclude_from_search' => true,
			'supports' => array('title', 'content'),
			'menu_icon' => 'dashicons-format-aside'
		); 		
	
		register_post_type( 'fullmenu', $args );
	} 
								  	
	add_action('init', 'ashton_post_type_fullscreen_menu');
	
	function ashton_post_type_galleries() {
		$tg_permalink_galleries = get_theme_mod('ashton_gallery_slug', 'gallery');
		
		$labels = array(
			'name' => _x('Galleries', 'post type general name', 'ashton-elementor'),
			'singular_name' => _x('Gallery', 'post type singular name', 'ashton-elementor'),
			'add_new' => _x('Add New Gallery', 'book', 'ashton-elementor'),
			'add_new_item' => __('Add New Gallery', 'ashton-elementor'),
			'edit_item' => __('Edit Gallery', 'ashton-elementor'),
			'new_item' => __('New Gallery', 'ashton-elementor'),
			'view_item' => __('View Gallery', 'ashton-elementor'),
			'search_items' => __('Search Gallery', 'ashton-elementor'),
			'not_found' =>  __('No Gallery found', 'ashton-elementor'),
			'not_found_in_trash' => __('No Gallery found in Trash', 'ashton-elementor'), 
			'parent_item_colon' => ''
		);		
		$args = array(
			'labels' => $labels,
			'public' => true,
			'publicly_queryable' => true,
			'show_ui' => true, 
			'query_var' => true,
			'rewrite' => array('slug' => $tg_permalink_galleries,'with_front' => false),
			'capability_type' => 'post',
			'hierarchical' => false,
			'menu_position' => 20,
			'supports' => array('title', 'thumbnail', 'revisions'),
			'menu_icon' => 'dashicons-format-gallery'
		); 		
	
		register_post_type( 'galleries', $args );
		
	  	$labels = array(			  
			'name' => _x( 'Gallery Categories', 'taxonomy general name', 'ashton-elementor' ),
			'singular_name' => _x( 'Gallery Category', 'taxonomy singular name', 'ashton-elementor' ),
			'search_items' =>  __( 'Search Gallery Categories', 'ashton-elementor' ),
			'all_items' => __( 'All Gallery Categories', 'ashton-elementor' ),
			'parent_item' => __( 'Parent Gallery Category', 'ashton-elementor' ),
			'parent_item_colon' => __( 'Parent Gallery Category:', 'ashton-elementor' ),
			'edit_item' => __( 'Edit Gallery Category', 'ashton-elementor' ), 
			'update_item' => __( 'Update Gallery Category', 'ashton-elementor' ),
			'add_new_item' => __( 'Add New Gallery Category', 'ashton-elementor' ),
			'new_item_name' => __( 'New Gallery Category Name', 'ashton-elementor' ),
	  	); 							  	  
	} 
								  	
	add_action('init', 'ashton_post_type_galleries');
	
	function post_type_portfolios() {
		$tg_permalink_portfolio = get_theme_mod('ashton_portfolio_slug', 'portfolio');
		
		$labels = array(
			'name' => _x('Portfolios', 'post type general name', 'ashton-elementor'),
			'singular_name' => _x('Portfolio', 'post type singular name', 'ashton-elementor'),
			'add_new' => _x('Add New Portfolio', 'book', 'ashton-elementor'),
			'add_new_item' => esc_html__('Add New Portfolio', 'ashton-elementor'),
			'edit_item' => esc_html__('Edit Portfolio', 'ashton-elementor'),
			'new_item' => esc_html__('New Portfolio', 'ashton-elementor'),
			'view_item' => esc_html__('View Portfolio', 'ashton-elementor'),
			'search_items' => esc_html__('Search Portfolios', 'ashton-elementor'),
			'not_found' =>  esc_html__('No Portfolio found', 'ashton-elementor'),
			'not_found_in_trash' => esc_html__('No Portfolio found in Trash', 'ashton-elementor'), 
			'parent_item_colon' => ''
		);		
		$args = array(
			'labels' => $labels,
			'public' => true,
			'publicly_queryable' => true,
			'show_ui' => true, 
			'query_var' => true,
			'rewrite' => array('slug' => $tg_permalink_portfolio,'with_front' => false),
			'capability_type' => 'post',
			'hierarchical' => false,
			'menu_position' => 20,
			'supports' => array('title','editor', 'thumbnail', 'excerpt', 'comments'),
			'show_in_rest' => true,
			'menu_icon' => 'dashicons-format-aside'
		); 		
	
		register_post_type( 'portfolios', $args );
		
	  	$labels = array(			  
			'name' => _x( 'Portfolio Categories', 'taxonomy general name', 'ashton-elementor' ),
			'singular_name' => _x( 'Portfolio Category', 'taxonomy singular name', 'ashton-elementor' ),
			'search_items' =>  __( 'Search Portfolio Categories', 'ashton-elementor' ),
			'all_items' => __( 'All Portfolio Categories', 'ashton-elementor' ),
			'parent_item' => __( 'Parent Portfolio Category', 'ashton-elementor' ),
			'parent_item_colon' => __( 'Parent Portfolio Category:', 'ashton-elementor' ),
			'edit_item' => __( 'Edit Portfolio Category', 'ashton-elementor' ), 
			'update_item' => __( 'Update Portfolio Category', 'ashton-elementor' ),
			'add_new_item' => __( 'Add New Portfolio Category', 'ashton-elementor' ),
			'new_item_name' => __( 'New Portfolio Category Name', 'ashton-elementor' ),
	  	); 							  
	  	
	  	register_taxonomy(
			'portfolio_cat',
			'portfolios',
			array(
				'public'=>true,
				'hierarchical' => true,
				'labels'=> $labels,
				'query_var' => 'portfolio_cat',
				'show_ui' => true,
				'show_in_rest' => true,
				'rewrite' => array( 'slug' => 'portfolio-cat', 'with_front' => false ),
			)
		);		  
	} 
								  	
	add_action('init', 'post_type_portfolios');
	
	add_action('add_meta_boxes', function () {
		global $post;
	
		// Check if its a correct post type/types to apply template
		if ( ! in_array( $post->post_type, [ 'header', 'footer', 'megamenu' ] ) ) {
			return;
		}
	
		// Check that a template is not set already
		if ( '' !== $post->page_template ) {
			return;
		}
	
		//Finally set the page template
		$post->page_template = 'elementor_canvas';
		update_post_meta($post->ID, '_wp_page_template', 'elementor_canvas');
	}, 5 );
	
	
	//Make widget support shortcode
	add_filter('widget_text', 'do_shortcode');
	
	/**
	*	Begin Recent Posts Custom Widgets
	**/
	
	class Ashton_Recent_Posts extends WP_Widget {
		function __construct() {
			$widget_ops = array('classname' => 'Ashton_Recent_Posts', 'description' => 'The recent posts with thumbnails' );
			parent::__construct('Ashton_Recent_Posts', 'Theme Recent Posts', $widget_ops);
		}
	
		function widget($args, $instance) {
			extract($args, EXTR_SKIP);
	
			echo stripslashes($before_widget);
			$items = empty($instance['items']) ? ' ' : apply_filters('widget_title', $instance['items']);
			$items = absint($items);
			
			$show_thumb = empty($instance['show_thumb']) ? ' ' : apply_filters('widget_title', $instance['show_thumb']);
			
			if(!is_numeric($items))
			{
				$items = 3;
			}
			
			if(!empty($items))
			{
				ashton_posts('recent', $items, TRUE, trim($show_thumb));
			}
			
			echo stripslashes($after_widget);
		}
	
		function update($new_instance, $old_instance) {
			$instance = $old_instance;
			$instance['items'] = strip_tags($new_instance['items']);
			$instance['show_thumb'] = strip_tags($new_instance['show_thumb']);
	
			return $instance;
		}
	
		function form($instance) {
			$instance = wp_parse_args( (array) $instance, array( 'items' => '', 'show_thumb' => '') );
			$items = strip_tags($instance['items']);
			$show_thumb = strip_tags($instance['show_thumb']);
	
	?>
				<p><label for="<?php echo esc_attr($this->get_field_id('items')); ?>"><?php esc_html_e('Items (default 3)', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('items')); ?>" name="<?php echo esc_attr($this->get_field_name('items')); ?>" type="text" value="<?php echo esc_attr($items); ?>" /></label></p>
				
				<p><label for="<?php echo esc_attr($this->get_field_id('show_thumb')); ?>"><?php esc_html_e('Display Thumbnails', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('show_thumb')); ?>" name="<?php echo esc_attr($this->get_field_name('show_thumb')); ?>" type="checkbox" value="1" <?php if(!empty($show_thumb)) { ?>checked<?php } ?> /></label></p>
	<?php
		}
	}
	
	add_action('widgets_init', 'ashton_recent_posts_widget');
	function ashton_recent_posts_widget() {
    	register_widget('Ashton_Recent_Posts');
	}
	
	/**
	*	End Recent Posts Custom Widgets
	**/
	
	
	/**
	*	Begin Flickr Feed Custom Widgets
	**/
	
	class Ashton_Flickr extends WP_Widget {
		function __construct() {
			$widget_ops = array('classname' => 'Ashton_Flickr', 'description' => 'Display your recent Flickr photos' );
			parent::__construct('Ashton_Flickr', 'Theme Flickr', $widget_ops);
		}
	
		function widget($args, $instance) {
			extract($args, EXTR_SKIP);
	
			echo stripslashes($before_widget);
			$flickr_id = empty($instance['flickr_id']) ? ' ' : apply_filters('widget_title', $instance['flickr_id']);
			$title = $instance['title'];
			$items = $instance['items'];
			$items = absint($items);
			
			if(!is_numeric($items))
			{
				$items = 9;
			}
			
			if(!empty($items) && !empty($flickr_id))
			{
				$photos_arr = ashton_get_flickr(array('type' => 'user', 'id' => $flickr_id, 'items' => $items));
	
				if(!empty($photos_arr))
				{
					echo stripslashes($before_title);
					echo esc_html($title);
					echo stripslashes($after_title);
					
					echo '<ul class="flickr">';
					
					foreach($photos_arr as $photo)
					{
						echo '<li>';
						echo '<a class="no_effect" target="_blank" href="'.esc_url($photo['link']).'"><img src="'.esc_url($photo['thumb_url']).'" alt="'.esc_attr($photo['title']).'" width="75" height="75" /></a>';
						echo '</li>';
					}
					
					echo '</ul><br class="clear"/>';
				}
			}
			
			echo stripslashes($after_widget);
		}
	
		function update($new_instance, $old_instance) {
			$instance = $old_instance;
			$instance['items'] = absint($new_instance['items']);
			$instance['title'] = strip_tags($new_instance['title']);
			$instance['flickr_id'] = strip_tags($new_instance['flickr_id']);
	
			return $instance;
		}
	
		function form($instance) {
			$instance = wp_parse_args( (array) $instance, array( 'items' => '', 'flickr_id' => '', 'title' => '') );
			$items = strip_tags($instance['items']);
			$flickr_id = strip_tags($instance['flickr_id']);
			$title = strip_tags($instance['title']);
	
	?>
				<p><label for="<?php echo esc_attr($this->get_field_id('flickr_id')); ?>"><?php esc_html_e('Flickr ID', 'ashton-elementor' ); ?> <a href="http://idgettr.com/"><?php esc_html_e('Find your Flickr ID here', 'ashton-elementor' ); ?></a>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('flickr_id')); ?>" name="<?php echo esc_attr($this->get_field_name('flickr_id')); ?>" type="text" value="<?php echo esc_attr($flickr_id); ?>" /></label></p>
				
				<p><label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></label></p>
	
				<p><label for="<?php echo esc_attr($this->get_field_id('items')); ?>"><?php esc_html_e('Items (default 9)', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('items')); ?>" name="<?php echo esc_attr($this->get_field_name('items')); ?>" type="text" value="<?php echo esc_attr($items); ?>" /></label></p>
	<?php
		}
	}
	
	add_action('widgets_init', 'ashton_flickr_widget');
	function ashton_flickr_widget() {
    	register_widget('Ashton_Flickr');
	}
	
	/**
	*	End Flickr Feed Custom Widgets
	**/
	
	
	/**
	*	Begin Instagram Feed Custom Widgets
	**/
	
	class Ashton_Instagram extends WP_Widget {
		function __construct() {
			$widget_ops = array('classname' => 'Ashton_Instagram', 'description' => 'Display your recent Instagram photos' );
			parent::__construct('Ashton_Instagram', 'Theme Instagram', $widget_ops);
		}
	
		function widget($args, $instance) {
			extract($args, EXTR_SKIP);
	
			echo stripslashes($before_widget);
			$title = $instance['title'];
			$items = $instance['items'];
			$items = absint($items);
			
			//Get Instagram Access Data
			$pp_instagram_username = get_theme_mod('ashton_instagram_url');
			
			if(!is_numeric($items) OR empty($items))
			{
				$items = 9;
			}
			
			if(!empty($items) && !empty($pp_instagram_username))
			{
				$photos_arr = ashton_get_instagram($pp_instagram_username, '', $items);
	
				if(!empty($photos_arr))
				{
					echo stripslashes($before_title);
					echo esc_html($title);
					echo stripslashes($after_title);
					
					echo '<ul class="flickr">';
					
					foreach($photos_arr as $photo)
					{
						echo '<li>';
						echo '<a class="no_effect" target="_blank" href="'.esc_url($photo['link']).'"><img src="'.esc_url($photo['thumb_url']).'" width="75" height="75" alt="" /></a>';
						echo '</li>';
					}
					
					echo '</ul><br class="clear"/>';
				}
			}
			else
			{
				echo  esc_html__('Error: Please check if you enter Instagram username in Theme Setting > Social Profiles', 'ashton-elementor' );
			}
			
			echo stripslashes($after_widget);
		}
	
		function update($new_instance, $old_instance) {
			$instance = $old_instance;
			$instance['items'] = absint($new_instance['items']);
			$instance['title'] = strip_tags($new_instance['title']);
	
			return $instance;
		}
	
		function form($instance) {
			$instance = wp_parse_args( (array) $instance, array( 'items' => '', 'title' => '') );
			$items = strip_tags($instance['items']);
			$title = strip_tags($instance['title']);
	
	?>
				<p><label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></label></p>
	
				<p><label for="<?php echo esc_attr($this->get_field_id('items')); ?>"><?php esc_html_e('Items (default 9)', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('items')); ?>" name="<?php echo esc_attr($this->get_field_name('items')); ?>" type="text" value="<?php echo esc_attr($items); ?>" /></label></p>
	<?php
		}
	}
	
	add_action('widgets_init', 'ashton_instagram_widget');
	function ashton_instagram_widget() {
    	register_widget('Ashton_Instagram');
	}
	
	/**
	*	End Instagram Feed Custom Widgets
	**/
	
	/**
	*	Begin Category Posts Custom Widgets
	**/
	
	class Ashton_Cat_Posts extends WP_Widget {
		function __construct() {
			$widget_ops = array('classname' => 'Ashton_Cat_Posts', 'description' => 'Display category\'s post' );
			parent::__construct('Ashton_Cat_Posts', 'Theme Category Posts', $widget_ops);
		}
	
		function widget($args, $instance) {
			extract($args, EXTR_SKIP);
	
			echo stripslashes($before_widget);
			$cat_id = empty($instance['cat_id']) ? 0 : $instance['cat_id'];
			$items = empty($instance['items']) ? 0 : $instance['items'];
			$items = absint($items);
			
			$show_thumb = empty($instance['show_thumb']) ? ' ' : apply_filters('widget_title', $instance['show_thumb']);
			
			if(empty($items))
			{
				$items = 5;
			}
			
			if(!empty($cat_id))
			{
				ashton_cat_posts($cat_id, $items, TRUE, trim($show_thumb));
			}
	
			echo stripslashes($after_widget);
		}
	
		function update($new_instance, $old_instance) {
			$instance = $old_instance;
			$instance['cat_id'] = strip_tags($new_instance['cat_id']);
			$instance['items'] = strip_tags($new_instance['items']);
			$instance['show_thumb'] = strip_tags($new_instance['show_thumb']);
	
			return $instance;
		}
	
		function form($instance) {
			$instance = wp_parse_args( (array) $instance, array( 'cat_id' => '', 'items' => '', 'show_thumb' => '') );
			$cat_id = strip_tags($instance['cat_id']);
			$items = strip_tags($instance['items']);
			$show_thumb = strip_tags($instance['show_thumb']);
			
			$categories = get_categories('hide_empty=0&orderby=name');
			$wp_cats = array(
				0		=> "Choose a category"
			);
			foreach ($categories as $category_list ) {
				$wp_cats[$category_list->cat_ID] = $category_list->cat_name;
			}
	
	?>
				
				<p><label for="<?php echo esc_attr($this->get_field_id('cat_id')); ?>"><?php esc_html_e('Category', 'ashton-elementor' ); ?>: 
					<select  id="<?php echo esc_attr($this->get_field_id('cat_id')); ?>" name="<?php echo esc_attr($this->get_field_name('cat_id')); ?>">
					<?php
						foreach($wp_cats as $wp_cat_id => $wp_cat)
						{
					?>
							<option value="<?php echo esc_attr($wp_cat_id); ?>" <?php if(esc_attr($cat_id) == $wp_cat_id) { echo 'selected="selected"'; } ?>><?php echo esc_html($wp_cat); ?></option>
					<?php
						}
					?>
					</select>
				</label></p>
				
				<p><label for="<?php echo esc_attr($this->get_field_id('items')); ?>"><?php esc_html_e('Items (default 5)', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('items')); ?>" name="<?php echo esc_attr($this->get_field_name('items')); ?>" type="text" value="<?php echo esc_attr($items); ?>" /></label></p>
				
				<p><label for="<?php echo esc_attr($this->get_field_id('show_thumb')); ?>"><?php esc_html_e('Display Thumbnails', 'ashton-elementor' ); ?>: <input class="widefat" id="<?php echo esc_attr($this->get_field_id('show_thumb')); ?>" name="<?php echo esc_attr($this->get_field_name('show_thumb')); ?>" type="checkbox" value="1" <?php if(!empty($show_thumb)) { ?>checked<?php } ?> /></label></p>
	<?php
		}
	}
	
	add_action('widgets_init', 'ashton_cat_posts_widget');
	function ashton_cat_posts_widget() {
    	register_widget('Ashton_Cat_Posts');
	}
	
	//Include gallery admin interface
	include_once (plugin_dir_path( __FILE__ ) . "/gallery/tg-gallery.php");
	
	/**
	*	End Category Posts Custom Widgets
	**/
}
?>