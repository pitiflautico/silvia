<?php
/**
 * The template for displaying the footer.
 *
 * @package WordPress
 */
 
?>
</div>
<?php
//if no password protected then display footer
if(!post_password_required()){
	$ashton_footer_content = get_theme_mod('ashton_footer_content', 'sidebar');
	$ashton_footer_sidebar = get_theme_mod('ashton_footer_sidebar', 3);
	
	//Check if blank template
	$ashton_is_no_header = ashton_get_is_no_header();
	$ashton_screen_class = ashton_get_screen_class();
	
	if(!is_bool($ashton_is_no_header) OR !$ashton_is_no_header)
	{

	$ashton_homepage_style = ashton_get_homepage_style();
	$ashton_page_hide_footer_default = 0;
	
	if(is_page())
	{
		//Check if hide footer
		$ashton_page_hide_footer_default = get_post_meta($post->ID, 'page_hide_footer', false);
	}
	
	if(empty($ashton_page_hide_footer_default))
	{
?>
<div id="footer-wrapper">
<?php
//if using footer post content
if($ashton_footer_content == 'content')
{
	if(is_page())
	{
		$ashton_footer_content_default = get_post_meta($post->ID, 'page_footer', true);
		
		if(empty($ashton_footer_content_default))
		{
			$ashton_footer_content_default = get_theme_mod('ashton_footer_content_default');
		}
	}
	else
	{
		$ashton_footer_content_default = get_theme_mod('ashton_footer_content_default');
	}
	
	//Add Polylang plugin support
	if (function_exists('pll_get_post')) {
		$ashton_footer_content_default = pll_get_post($ashton_footer_content_default);
	}
	
	//Add WPML plugin support
	if (function_exists('icl_object_id')) {
		$ashton_footer_content_default = icl_object_id($ashton_footer_content_default, 'page', false, ICL_LANGUAGE_CODE);
	}

	if(!empty($ashton_footer_content_default) && class_exists("\\Elementor\\Plugin"))
	{
		echo ashton_get_elementor_content($ashton_footer_content_default);
	}	
}
//end if using footer post content

//if use footer sidebar as content
else if($ashton_footer_content == 'sidebar')
{
	//Check if page type
	if(is_page())
	{
		$page_show_footer_sidebar = get_post_meta($post->ID, 'page_show_footer_sidebar', true);
	}
	else
	{
		$page_show_footer_sidebar = 0;
	}
	
    if(!empty($ashton_footer_sidebar) && empty($page_show_footer_sidebar))
    {
    	$footer_class = '';
    	
    	switch($ashton_footer_sidebar)
    	{
    		case 1:
    			$footer_class = 'one';
    		break;
    		case 2:
    			$footer_class = 'two';
    		break;
    		case 3:
    			$footer_class = 'three';
    		break;
    		case 4:
    			$footer_class = 'four';
    		break;
    		default:
    			$footer_class = 'four';
    		break;
    	}
?>
<div id="footer" class="<?php if(isset($ashton_homepage_style) && !empty($ashton_homepage_style)) { echo esc_attr($ashton_homepage_style); } ?> <?php if(!empty($ashton_screen_class)) { echo esc_attr($ashton_screen_class); } ?>">
<?php
	if(is_active_sidebar('Footer Sidebar')) 
	{
?>
	<ul class="sidebar-widget <?php echo esc_attr($footer_class); ?>">
	    <?php dynamic_sidebar('Footer Sidebar'); ?>
	</ul>
<?php
	}
?>
</div>
<?php
    }
    
	//Check if page type
	if(is_page())
	{
		$page_show_copyright = get_post_meta($post->ID, 'page_show_copyright', true);
	}
	else
	{
		$page_show_copyright = 0;
	}
	
	if(empty($page_show_copyright))
	{
	?>
	<div class="footer-main-container <?php if(isset($ashton_homepage_style) && !empty($ashton_homepage_style)) { echo esc_attr($ashton_homepage_style); } ?> <?php if(!empty($ashton_screen_class)) { echo esc_attr($ashton_screen_class); } ?> <?php if(empty($ashton_footer_sidebar)) { ?>noborder<?php } ?>">
	
		<div class="footer-main-container-wrapper <?php if(isset($ashton_homepage_style) && !empty($ashton_homepage_style)) { echo esc_attr($ashton_homepage_style); } ?>">
			<?php
				//Check if display social icons or footer menu
				$ashton_footer_copyright_right_area = get_theme_mod('ashton_footer_copyright_right_area', 'menu');
				
				if($ashton_footer_copyright_right_area=='social')
				{
					if($ashton_homepage_style!='flow' && $ashton_homepage_style!='fullscreen' && $ashton_homepage_style!='carousel' && $ashton_homepage_style!='flip' && $ashton_homepage_style!='fullscreen_video')
					{	
						//Get Soical Icon
						get_template_part("/templates/template-socials");
					}
				} //End if display social icons
				else
				{
					if ( has_nav_menu( 'footer-menu' ) ) 
				    {
					    wp_nav_menu( 
					        	array( 
					        		'menu_id'			=> 'footer-menu',
					        		'menu_class'		=> 'footer_nav',
					        		'theme_location' 	=> 'footer-menu',
					        	) 
					    ); 
					}
				}
			?>
		    <?php
		    	//Display copyright text
		        $ashton_footer_copyright_text = get_theme_mod('ashton_footer_copyright_text', 'Copyright');
	
		        if(!empty($ashton_footer_copyright_text))
		        {
		        	echo '<div id="copyright">'.wp_kses_post(wp_specialchars_decode($ashton_footer_copyright_text)).'</div><br class="clear"/>';
		        }
		    ?>
		</div>
	</div>
	<?php
	}
} //end if using footer sidebar as content
?>
</div>
<?php
    } //End if not blank template
?>

<?php
	//Check if display to top button
	$ashton_footer_copyright_totop = get_theme_mod('ashton_footer_copyright_totop', true);
	
	if(!empty($ashton_footer_copyright_totop))
	{
?>
 	<a id="go-to-top" href="<?php echo esc_js('javascript:;'); ?>"><span class="ti-arrow-up"></span></a>
<?php
 	}
?>

<?php
    //Check if theme demo then enable layout switcher
    if(ASHTON_THEMEDEMO)
    {	
?>
    <div id="option_btn">
	    <a href="https://themegoods.com/contact/" class="demotip" title="Presale Question" target="_blank"><span class="ti-comment"></span></a>
    	<a href="https://docs.themegoods.com/docs/ashton/" class="demotip" title="Theme Documentation" target="_blank"><span class="ti-book"></span></a>
    	
    	<a href="<?php echo esc_url(THEMEGOODS_PURCHASE_URL); ?>" title="Purchase Theme" class="demotip" target="_blank"><span class="ti-shopping-cart"></span></a>
    </div>
<?php
    	wp_enqueue_script("tooltipster", get_template_directory_uri()."/js/jquery-tooltipster.js", false, ASHTON_THEMEDEMO, true);
    }
?>

<?php
    $ashton_frame = get_theme_mod('ashton_frame', false);
    
    if(!empty($ashton_frame))
    {
?>
    <div class="frame_top"></div>
    <div class="frame_bottom"></div>
    <div class="frame_left"></div>
    <div class="frame_right"></div>
<?php
    }
?>

<?php
	//Check if display fly-out mini cart
	$ashton_mini_cart = get_theme_mod('ashton_mini_cart', 1);
	
	if(!empty($ashton_mini_cart) && class_exists('WooCommerce'))
	{
?>
<div id="woocommerce-mini-cart-wrapper">
	<?php
		//Display when in single product
		get_template_part("/templates/template-mini-cart");
	?>
</div>
<?php
	}
?>

</div>
<?php
	} //End if page hide footer
?>
<?php
    $ashton_enable_right_click = get_theme_mod('ashton_enable_right_click', false);
    $ashton_enable_right_click_content = get_theme_mod('ashton_enable_right_click_content', false);

    if(!empty($ashton_enable_right_click) && !empty($ashton_enable_right_click_content))
    {
	    $ashton_enable_right_click_content_text = get_theme_mod('ashton_enable_right_click_content_text');
?>
    <div id="right-click-content">
	    <div class="right-click-content-table">
		    <div class="right-click-content-cell">
		    	<div><?php echo esc_html($ashton_enable_right_click_content_text); ?></div>
	    	</div>
	    </div>
    </div>
<?php
    }

	//Display fullscreen menu
	$ashton_fullmenu_default = get_theme_mod('ashton_fullmenu_default');
	if(!empty($ashton_fullmenu_default))
	{
		//Add Polylang plugin support
		if (function_exists('pll_get_post')) {
			$ashton_fullmenu_default = pll_get_post($ashton_fullmenu_default);
		}
		
		//Add WPML plugin support
		if (function_exists('icl_object_id')) {
			$ashton_fullmenu_default = icl_object_id($ashton_fullmenu_default, 'page', false, ICL_LANGUAGE_CODE);
		}
		
		if(!empty($ashton_fullmenu_default) && class_exists("\\Elementor\\Plugin"))
		{
?>
	<div id="fullmenu-wrapper-<?php echo esc_attr($ashton_fullmenu_default); ?>" class="fullmenu-wrapper">
<?php
			echo ashton_get_elementor_content($ashton_fullmenu_default);
?>
	</div>
<?php
		}
	}
} //End if no password protected then display footer

	/* Always have wp_footer() just before the closing </body>
	 * tag of your theme, or you will break many plugins, which
	 * generally use this hook to reference JavaScript files.
	 */

	wp_footer();
?>
</body>
</html>
