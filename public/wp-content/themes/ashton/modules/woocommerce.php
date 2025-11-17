<?php
//Change number of products per page
add_filter( 'loop_shop_per_page', 'ashton_shop_per_page', 20 );
function ashton_shop_per_page()
{
	$ashton_shop_items = get_theme_mod('ashton_shop_items', 16);
	return $ashton_shop_items;
}

// Change number or products per row to 3
add_filter('loop_shop_columns', 'ashton_loop_columns');
if (!function_exists('ashton_loop_columns')) {
	function ashton_loop_columns() {
		//Get Shop columns Settting
		$ashton_shop_columns = get_theme_mod('ashton_shop_columns', 3);
		if(empty($ashton_shop_columns))
		{
			$ashton_shop_columns = 3;
		}
		
		//If theme demo, then display columns options
		if(ASHTON_THEMEDEMO && isset($_GET['shop_columns']))
		{
			$ashton_shop_columns = $_GET['shop_columns'];
		}
		
		return $ashton_shop_columns; // products per row
	}
}

/**
 * WooCommerce Extra Feature
 * --------------------------
 *
 * Change number of related products on product page
 * Set your own value for 'posts_per_page'
 *
 */ 
add_filter( 'woocommerce_output_related_products_args', 'ashton_related_products_args' );

function ashton_related_products_args( $args ) 
{
  	//Check if display related products
	$ashton_shop_related_products = get_theme_mod('ashton_shop_related_products', true);
	
	if(!empty($ashton_shop_related_products))
	{
		$args['posts_per_page'] = 4; // 4 related products
		$args['columns'] = 4; // arranged in 2 columns
	}
	else
	{
		$args['posts_per_page'] = 0;
	}
	
	return $args;
}

//Check if display fly-out mini cart
$ashton_mini_cart = get_theme_mod('ashton_mini_cart', 1);

if(!empty($ashton_mini_cart))
{
	function ashton_update_mini_cart() {
	  echo get_template_part("/templates/template-mini-cart");
	  die();
	}
	add_filter( 'wp_ajax_nopriv_ashton_update_mini_cart', 'ashton_update_mini_cart' );
	add_filter( 'wp_ajax_ashton_update_mini_cart', 'ashton_update_mini_cart' );
	
	function ashton_ajax_add_to_cart_js() {
	    wp_enqueue_script('ashton-mini-cart-ajax-add-to-cart', get_template_directory_uri() . '/js/ajax-add-to-cart.js', array('jquery'), '', true);
	}
	
	add_action('wp_enqueue_scripts', 'ashton_ajax_add_to_cart_js', 99);
	add_action('wp_enqueue_scripts', 'ashton_ajax_add_to_cart_js', 99);
	
	
	add_action('wp_footer', 'ashton_single_added_to_cart_event');
	function ashton_single_added_to_cart_event()
	{
	    if( isset($_POST['add-to-cart']) && isset($_POST['quantity']) ) {
	        // Get added to cart product ID (or variation ID) and quantity (if needed)
	        $quantity   = $_POST['quantity'];
	        $product_id = isset($_POST['variation_id']) ? $_POST['variation_id'] : $_POST['add-to-cart'];
	
	        // JS code goes here below
	        ?>
	        <script>
	        jQuery(document).ready(function(){ 
				if(jQuery('#woocommerce-mini-cart-wrapper').length) {
					jQuery('#woocommerce-mini-cart-wrapper').addClass('visible');
			     
				    jQuery('#woocommerce-mini-cart-overlay').on( 'click', function(){
					   jQuery('#woocommerce-mini-cart-wrapper').removeClass('visible');
					   jQuery('#go-to-top').css('opacity', 1);
					});
				}
			});
	        </script>
	        <?php
	    }
	}
	
	function ashton_remove_added_to_cart_notice()
	{
	    $notices = WC()->session->get('wc_notices', array());
	
		if(is_array($notices) && !empty($notices)) {
		    foreach( $notices['success'] as $key => &$notice){
		        if( strpos( $notice, 'has been added' ) !== false){
		            $added_to_cart_key = $key;
		            break;
		        }
		    }
		    unset( $notices['success'][$added_to_cart_key] );
		
		    WC()->session->set('wc_notices', $notices);
		}
	}
	//add_action('woocommerce_before_single_product','ashton_remove_added_to_cart_notice',1);
	//add_action('woocommerce_shortcode_before_product_cat_loop','ashton_remove_added_to_cart_notice',1);
	//add_action('woocommerce_before_shop_loop','ashton_remove_added_to_cart_notice',1);
}
?>