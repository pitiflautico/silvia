<?php

if(!function_exists('ashton_get_course_price_html') && function_exists('learn_press_get_course'))
{	
	function ashton_get_course_price_html($course_id = '')
	{
		$price_html = '';
		if(!empty($course_id))
		{
			$course = learn_press_get_course($course_id);
			$price_html = $course->get_price_html();
		}
		
		return $price_html;
	}
}

if(!function_exists('ashton_highlight_keyword'))
{
	function ashton_highlight_keyword($str, $search) {
	    $occurrences = substr_count(strtolower($str), strtolower($search));
	    $newstring = $str;
	    $match = array();
	 
	    for ($i=0;$i<$occurrences;$i++) {
	        $match[$i] = stripos($str, $search, $i);
	        $match[$i] = substr($str, $match[$i], strlen($search));
	        $newstring = str_replace($match[$i], '[#]'.$match[$i].'[@]', strip_tags($newstring));
	    }
	 
	    $newstring = str_replace('[#]', '<strong>', $newstring);
	    $newstring = str_replace('[@]', '</strong>', $newstring);
	    return $newstring;
	}
}
	
if(!function_exists('ashton_sanitize_title'))
{
	function ashton_sanitize_title($title = '')
	{
		if(!empty($title))
		{
			$title = str_replace(' ', '-', $title);
			$title = preg_replace('/[^A-Za-z0-9]/', '-', $title);
			$title = strtolower($title);
			return $title;
		}
	}
}
	
if(!function_exists('ashton_get_lazy_img_attr'))
{
	function ashton_get_lazy_img_attr()
	{
		$tg_enable_lazy_loading = get_theme_mod('tg_enable_lazy_loading');
		$return_attr = array('class' => '','source' => 'src');
		
		if(!empty($tg_enable_lazy_loading))
		{
			$return_attr = array('class' => 'lazy','source' => 'data-src');
		}
		
		return $return_attr;
	}
}
	
if(!function_exists('ashton_get_blank_img_attr'))
{
	function ashton_get_blank_img_attr()
	{
		$tg_enable_lazy_loading = get_theme_mod('tg_enable_lazy_loading');
		$return_attr = '';
		
		if(!empty($tg_enable_lazy_loading))
		{
			$return_attr = 'src=""';
		}
		
		return $return_attr;
	}
}

if(!function_exists('ashton_get_post_format_icon'))
{
	function ashton_get_post_format_icon($post_id = '')
	{
		$return_html = '';
		
		if(!empty($post_id))
		{
			$post_format = get_post_format($post_id);
			
			if($post_format == 'video')
			{
				$return_html = '<div class="post-type-icon"><span class="ti-control-play"></span></div>';	
			}
		}
		
		return $return_html;
	}
}

if(!function_exists('ashton_limit_get_excerpt'))
{
	function ashton_limit_get_excerpt($excerpt = '', $limit = 50, $string = '...')
	{
		$excerpt = preg_replace(" ([.*?])",'',$excerpt);
		$excerpt = strip_shortcodes($excerpt);
		$excerpt = strip_tags($excerpt);
		$excerpt = substr($excerpt, 0, $limit);
		$excerpt = substr($excerpt, 0, strripos($excerpt, " "));
		$excerpt = $excerpt.$string;
		
		return '<p>'.$excerpt.'</p>';
	}
}

if(!function_exists('ashton_get_image_id'))
{
	function ashton_get_image_id($url) 
	{
		$attachment_id = attachment_url_to_postid($url);
		
		if(!empty($attachment_id))
		{
			return $attachment_id;
		}
		else
		{
			return $url;
		}
	}
}

function ashton_get_instagram_response_without_token_from_json( $user ) {

    $user = trim( $user );
    $url  = 'https://instagram.com/' .$user.'/?__a=1';

    $request = wp_remote_get( $url );

    if (is_wp_error($request) || 200 != wp_remote_retrieve_response_code($request)) {
        return new WP_Error('instagram error', $request);
    }

    $result = json_decode( wp_remote_retrieve_body( $request ) );

    if ( empty( $result ) ) {
        return new WP_Error('instagram error', 'empty result');
    }

    return $result;
}

function ashton_get_instagram_response_without_token( $user ) {
	
	$user = trim( $user );
    $url  = 'https://instagram.com/' .$user;

    $request = wp_remote_get( $url );

    if (is_wp_error($request) || 200 != wp_remote_retrieve_response_code($request)) {
        return new WP_Error('instagram error', $request);
    }
    
	$body = wp_remote_retrieve_body( $request );

    $doc = new DOMDocument();

    @$doc->loadHTML( $body );

    $script_tags = $doc->getElementsByTagName( 'script' );

    $json = '';

    foreach ( $script_tags as $script_tag ) {
        if ( strpos( $script_tag->nodeValue, 'window._sharedData = ' ) !== false ) {
            $json = $script_tag->nodeValue;
            break;
        }
    }

    $json   = str_replace( array( 'window._sharedData = ', '};' ), array( '', '}' ), $json );
    $result = json_decode( $json );

    if ( empty( $result ) ) {
        return new WP_Error('instagram error', 'empty result');
    }

    return $result;
}

function ashton_get_instagram($username, $access_token, $items = 8)
{   
	$wp_filesystem = ashton_get_wp_filesystem();
	
	$photos_arr = array();

    if(!empty($username))
    {
	    $instagram_cache_path = ASHTON_UPLOAD.'/instagram_'.$username.'_'.$items.'.cache';
	    
		if(file_exists($instagram_cache_path))
		{
		    $instagram_cache_timer = intval((time()-filemtime($instagram_cache_path))/60);
		}
		else
		{
		    $instagram_cache_timer = 0;
		}
		
		$photos_arr = array();
		
		//Check if already update Instagram cache to new API
		$pp_is_update_instagram_ashton = get_option('pp_is_update_instagram_ashton');
		
		if(!file_exists($instagram_cache_path) OR $instagram_cache_timer > 240 OR empty($pp_is_update_instagram_ashton))
		{
			$result = ashton_get_instagram_response_without_token_from_json($username);
		    $result_photos = $result->graphql->user->edge_owner_to_timeline_media->edges;
		
			if(is_array($result_photos) && !empty($result_photos))
			{
				foreach ($result_photos as $key => $item)
				{
					$small_thumb_url = $item->node->thumbnail_resources[0]->src;
					$thumb_url = $item->node->thumbnail_resources[3]->src;
					$large_url = $item->node->thumbnail_resources[4]->src;
					
					$photos_arr[] = array(
						'thumb_url' => $thumb_url,
						'url' => $large_url,
						'link' => 'https://instagram.com/p/'.$item->node->shortcode,
					);
					
					if(($key+1) == $items)
					{
						break;
					}
				} 
			}
			
			if(!empty($photos_arr))
			{
				if(file_exists($instagram_cache_path))
				{
				    unlink($instagram_cache_path);
				}
				
				if(ashton_connect_fs())
				{
					//Writing cache file
					$result = $wp_filesystem->put_contents(
					  $instagram_cache_path,
					  serialize($photos_arr)
					);
				}
				else
				{
					$result = file_put_contents($instagram_cache_path, serialize($photos_arr));
				}
				
				if(empty($pp_is_update_instagram_ashton))
				{
					//updated Instagram cache to new API
					update_option('pp_is_update_instagram_ashton', 1);
				}
			}
			else
			{
				if(ashton_connect_fs())
				{
					$file = $wp_filesystem->get_contents($instagram_cache_path);
				}
				else
				{
					$file = file_get_contents($instagram_cache_path);
				}
					
				if(!empty($file))
				{
				    $photos_arr = unserialize($file);			
				}
			}
		}
		else
		{
			if(ashton_connect_fs())
			{
				$file = $wp_filesystem->get_contents($instagram_cache_path);
			}
			else
			{
				$file = file_get_contents($instagram_cache_path);
			}
		
			if(!empty($file))
			{
			    $photos_arr = unserialize($file);
			}
		}
    } 
    else 
    {
    	echo 'Invalid Instagram username';
    }
    
    return $photos_arr;
}

function ashton_connect_fs()
{
  $wp_filesystem = ashton_get_wp_filesystem();

  if( false === ($credentials = request_filesystem_credentials('')) ) 
  {
    return false;
  }

  //check if credentials are correct or not.
  if(!WP_Filesystem($credentials)) 
  { 
    request_filesystem_credentials('');
    return false;
  }

  return true;
}

function ashton_get_flickr($settings) 
{
	if (!function_exists('MagpieRSS')) {
	    // Check if another plugin is using RSS, may not work
	    require_once ABSPATH . WPINC . '/class-simplepie.php';
	}
	
	if(!isset($settings['items']) || empty($settings['items']))
	{
		$settings['items'] = 9;
	}
	
	// get the feeds
	if ($settings['type'] == "user") { $rss_url = 'https://api.flickr.com/services/feeds/photos_public.gne?id=' . $settings['id'] . '&per_page='.$settings['items'].'&format=rss_200'; }
	elseif ($settings['type'] == "favorite") { $rss_url = 'https://api.flickr.com/services/feeds/photos_faves.gne?id=' . $settings['id'] . '&format=rss_200'; }
	elseif ($settings['type'] == "set") { $rss_url = 'https://api.flickr.com/services/feeds/photoset.gne?set=' . $settings['set'] . '&nsid=' . $settings['id'] . '&format=rss_200'; }
	elseif ($settings['type'] == "group") { $rss_url = 'https://api.flickr.com/services/feeds/groups_pool.gne?id=' . $settings['id'] . '&format=rss_200'; }
	elseif ($settings['type'] == "public" || $settings['type'] == "community") { $rss_url = 'https://api.flickr.com/services/feeds/photos_public.gne?tags=' . $settings['tags'] . '&format=rss_200'; }
	else {
	    print esc_html__('No "type" parameter has been setup. Check your settings, or provide the parameter as an argument.','ashton');
	    die();
	}
	
	$flickr_cache_path = ASHTON_UPLOAD.'/flickr_'.$settings['id'].'_'.$settings['items'].'.cache';
		
	if(file_exists($flickr_cache_path))
	{
	    $flickr_cache_timer = intval((time()-filemtime($flickr_cache_path))/60);
	}
	else
	{
	    $flickr_cache_timer = 0;
	}
	
	$photos_arr = array();
	
	if(!file_exists($flickr_cache_path) OR $flickr_cache_timer > 15)
	{
		# get rss file
		$feed = new SimplePie();
		$feed->set_feed_url($rss_url);
		$feed->enable_cache(FALSE);
		$feed->init();
		$feed->handle_content_type();
		
		foreach ($feed->get_items() as $key => $item)
		{
			$enclosure = $item->get_enclosure();
			$img = ashton_image_from_description($item->get_description()); 
			$thumb_url = ashton_select_image($img, 1);
			$large_url = ashton_select_image($img, 4);
			
			$photos_arr[] = array(
				'title' => $enclosure->get_title(),
				'thumb_url' => $thumb_url,
				'url' => $large_url,
				'link' => $item->get_link(),
			);
			
			$current = intval($key+1);
			
			if($current == $settings['items'])
			{
				break;
			}
		} 
		
		if(!empty($photos_arr))
		{
			if(file_exists($flickr_cache_path))
			{
			    unlink($flickr_cache_path);
			}
			
			//Writing cache file
			$wp_filesystem = ashton_get_wp_filesystem();
			$wp_filesystem->put_contents(
			  $flickr_cache_path,
			  serialize($photos_arr),
			  FS_CHMOD_FILE
			);
		}
	}
	else
	{
		$wp_filesystem = ashton_get_wp_filesystem();
		$file = $wp_filesystem->get_contents($flickr_cache_path);
					
		if(!empty($file))
		{
		    $photos_arr = unserialize($file);			
		}
	}

	return $photos_arr;
}

function ashton_get_gallery_images($gallery_id = '', $sorting = 'drag') {
	//Get selected gallery
	$images = array();
	
	if(!empty($gallery_id))
	{
		$images = get_post_meta($gallery_id, 'wpsimplegallery_gallery', true);
		
		//Re sort images
		$images = ashton_resort_gallery_img($images, $sorting);
	}
	
	return $images;
}

function ashton_resort_gallery_img($all_photo_arr, $sorting = 'drag')
{
	$sorted_all_photo_arr = array();

	if(!empty($sorting) && !empty($all_photo_arr))
	{
		switch($sorting)
		{
			case 'drag':
			default:
				foreach($all_photo_arr as $key => $gallery_img)
				{
					$sorted_all_photo_arr[$key] = $gallery_img;
				}
			break;
			case 'post_date':
				foreach($all_photo_arr as $key => $gallery_img)
				{
					$gallery_img_meta = get_post($gallery_img);
					$gallery_img_date = strtotime($gallery_img_meta->post_date);
					
					$sorted_all_photo_arr[$gallery_img_date] = $gallery_img;
					krsort($sorted_all_photo_arr);
				}
			break;
			
			case 'post_date_old':
				foreach($all_photo_arr as $key => $gallery_img)
				{
					$gallery_img_meta = get_post($gallery_img);
					$gallery_img_date = strtotime($gallery_img_meta->post_date);
					
					$sorted_all_photo_arr[$gallery_img_date] = $gallery_img;
					ksort($sorted_all_photo_arr);
				}
			break;
			
			case 'rand':
				shuffle($all_photo_arr);
				$sorted_all_photo_arr = $all_photo_arr;
			break;
			
			case 'title':
				foreach($all_photo_arr as $key => $gallery_img)
				{
					$gallery_img_meta = get_post($gallery_img);
					$gallery_img_title = $gallery_img_meta->post_title;
					
					$sorted_all_photo_arr[$gallery_img_title] = $gallery_img;
					ksort($sorted_all_photo_arr);
				}
			break;
		}
		
		return $sorted_all_photo_arr;
	}
	else
	{
		return array();
	}
}

/**
 * Retrieve galleries posts
 *
 * @since 1.0.0
 *
 * @access public
 *
 * @return array galleries
 */
function ashton_get_galleries() {
	//Get all galleries
	$args = array(
		'numberposts' => -1,
		'post_type' => array('galleries'),
		'orderby'   => 'post_title',
		'order'     => 'ASC',
		'suppress_filters'   => false
	);
	
	$galleries_arr = get_posts($args);
	$galleries_select = array();
	$galleries_select[''] = '';
	
	foreach($galleries_arr as $gallery)
	{
		$galleries_select[$gallery->ID] = $gallery->post_title;
	}

	return $galleries_select;
}

/**
 * Retrieve portfolios posts
 *
 * @since 1.0.0
 *
 * @access public
 *
 * @return array portfolios
 */
function ashton_get_portfolios() {
	//Get all galleries
	$args = array(
		'numberposts' => -1,
		'post_type' => array('portfolios'),
		'orderby'   => 'post_title',
		'order'     => 'ASC',
		'suppress_filters'   => false
	);
	
	$portfolios_arr = get_posts($args);
	$portfolios_select = array();
	$portfolios_select[''] = '';
	
	foreach($portfolios_arr as $portfolio)
	{
		$portfolios_select[$portfolio->ID] = $portfolio->post_title;
	}

	return $portfolios_select;
}

/**
 * Retrieve fullscreen menu posts
 *
 * @since 1.0.0
 *
 * @access public
 *
 * @return array fullscreen menu
 */
function ashton_get_fullmenu() {
	//Get all fullscreen menus
	$args = array(
		'numberposts' => -1,
		'post_type' => array('fullmenu'),
		'orderby'   => 'post_title',
		'order'     => 'ASC',
	);
	
	$fullmenu_arr = get_posts($args);
	$fullmenu_select = array();
	$fullmenu_select[''] = '';
	
	foreach($fullmenu_arr as $fullmenu)
	{
		$fullmenu_select[$fullmenu->ID] = $fullmenu->post_title;
	}

	return $fullmenu_select;
}

function ashton_get_portfolio_cat() {
	$portfolio_cats_arr = get_terms('portfolio_cat', 'hide_empty=0&hierarchical=0&parent=0&orderby=name');
	$portfolio_cats_select = array();
	
	foreach ($portfolio_cats_arr as $cat) {
		$portfolio_cats_select[$cat->term_id] = $cat->name;
	}

	return $portfolio_cats_select;
}
 
function ashton_attachment_field_credit ($form_fields, $post) {
	$form_fields['ashton-purchase-url'] = array(
		'label' => esc_html__('Purchase URL', 'ashton-elementor'),
		'input' => 'text',
		'value' => esc_url(get_post_meta( $post->ID, 'ashton_purchase_url', true )),
	);

	return $form_fields;
}

add_filter( 'attachment_fields_to_edit', 'ashton_attachment_field_credit', 10, 2 );

function ashton_attachment_field_credit_save ($post, $attachment) {
	if( isset( $attachment['ashton-purchase-url'] ) )
update_post_meta( $post['ID'], 'ashton_purchase_url', esc_url( $attachment['ashton-purchase-url'] ) );

	return $post;
}

add_filter( 'attachment_fields_to_save', 'ashton_attachment_field_credit_save', 10, 2 );

add_filter('upload_mimes', 'ashton_add_custom_upload_mimes');
function ashton_add_custom_upload_mimes($existing_mimes) 
{
	  $existing_mimes['woff'] = 'application/x-font-woff';
	  return $existing_mimes;
}

//Disable Elementor getting started
add_action( 'admin_init', function() {
	if ( did_action( 'elementor/loaded' ) ) {
		remove_action( 'admin_init', [ \Elementor\Plugin::$instance->admin, 'maybe_redirect_to_getting_started' ] );
	}
}, 1 );

add_action('init','ashton_shop_sorting_remove');
function ashton_shop_sorting_remove() {
	$ashton_shop_filter_sorting = get_theme_mod('ashton_shop_filter_sorting', true);
	
	if(empty($ashton_shop_filter_sorting))
	{
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		remove_action( 'woocommerce_after_shop_loop', 'woocommerce_catalog_ordering', 30 );
		
		remove_action( 'woocommerce_after_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	}
}

add_action( 'admin_enqueue_scripts', 'ashton_admin_pointers_header' );

function ashton_admin_pointers_header() {
   if ( ashton_admin_pointers_check() ) {
	  add_action( 'admin_print_footer_scripts', 'ashton_admin_pointers_footer' );

	  wp_enqueue_script( 'wp-pointer' );
	  wp_enqueue_style( 'wp-pointer' );
   }
}

function ashton_admin_pointers_check() {
   $admin_pointers = ashton_admin_pointers();
   foreach ( $admin_pointers as $pointer => $array ) {
	  if ( $array['active'] )
		 return true;
   }
}

function ashton_admin_pointers_footer() {
   $admin_pointers = ashton_admin_pointers();
?>
<script type="text/javascript">
/* <![CDATA[ */
( function($) {
   <?php
   foreach ( $admin_pointers as $pointer => $array ) {
	  if ( $array['active'] ) {
		 ?>
		 $( '<?php echo esc_js($array['anchor_id']); ?>' ).pointer( {
			content: '<?php echo wp_kses_post($array['content']); ?>',
			position: {
			edge: '<?php echo esc_js($array['edge']); ?>',
			align: '<?php echo esc_js($array['align']); ?>'
		 },
			close: function() {
			   $.post( ajaxurl, {
				  pointer: '<?php echo esc_js($pointer); ?>',
				  action: 'dismiss-wp-pointer'
			   } );
			}
		 } ).pointer( 'open' );
		 <?php
	  }
   }
   ?>
} )(jQuery);
/* ]]> */
</script>
   <?php
}

function ashton_admin_pointers() {
   $dismissed = explode( ',', (string) get_user_meta( get_current_user_id(), 'dismissed_wp_pointers', true ) );
   $prefix = 'ashton_admin_pointer';
   
   //Page help pointers
   $elementor_builder_content = '<h3>Page Builder</h3>';
   $elementor_builder_content .= '<p>Basically you can use WordPress visual editor to create page content but theme also has another way to create page content. By using Elementor Page Builder, you would be ale to drag&drop each content block without coding knowledge. Click here to enable Elementor.</p>';
   
   $page_options_content = '<h3>Page Options</h3>';
   $page_options_content .= '<p>You can customise various options for this page including menu styling, page templates etc.</p>';
   
   $page_featured_image_content = '<h3>Page Featured Image</h3>';
   $page_featured_image_content .= '<p>Upload or select featured image for this page to displays it as background header.</p>';
   
   //Post help pointers
   $post_options_content = '<h3>Post Options</h3>';
   $post_options_content .= '<p>You can customise various options for this post including its layout and featured content type.</p>';
   
   $post_featured_image_content = '<h3>Post Featured Image (*Required)</h3>';
   $post_featured_image_content .= '<p>Upload or select featured image for this post to displays it as post image on blog, archive, category, tag and search pages.</p>';

   $ashton_pointer_arr = array(   
		 //Page help pointers
	  $prefix . '_elementor_builder' => array(
		 'content' => $elementor_builder_content,
		 'anchor_id' => '#elementor-switch-mode-button .elementor-switch-mode-off',
		 'edge' => 'top',
		 'align' => 'left',
		 'active' => ( ! in_array( $prefix . '_elementor_builder', $dismissed ) )
	  ),
	  
	  $prefix . '_page_options' => array(
		 'content' => $page_options_content,
		 'anchor_id' => 'body.post-type-page #page_option_page_menu_transparent',
		 'edge' => 'top',
		 'align' => 'left',
		 'active' => ( ! in_array( $prefix . '_page_options', $dismissed ) )
	  ),
	  
	  $prefix . '_page_featured_image' => array(
		 'content' => $page_featured_image_content,
		 'anchor_id' => 'body.post-type-page #set-post-thumbnail',
		 'edge' => 'top',
		 'align' => 'left',
		 'active' => ( ! in_array( $prefix . '_page_featured_image', $dismissed ) )
	  ),
	  
	  //Post help pointers
	  $prefix . '_post_options' => array(
		 'content' => $post_options_content,
		 'anchor_id' => 'body.post-type-post #post-option-post-layout',
		 'edge' => 'top',
		 'align' => 'left',
		 'active' => ( ! in_array( $prefix . '_post_options', $dismissed ) )
	  ),
	  
	  $prefix . '_post_featured_image' => array(
		 'content' => $post_featured_image_content,
		 'anchor_id' => 'body.post-type-post #set-post-thumbnail',
		 'edge' => 'top',
		 'align' => 'left',
		 'active' => ( ! in_array( $prefix . '_post_featured_image', $dismissed ) )
	  ),
   );

   return $ashton_pointer_arr;
}

remove_action( 'wp_head', 'rest_output_link_header', 10);    
remove_action( 'template_redirect', 'rest_output_link_header', 11);
?>