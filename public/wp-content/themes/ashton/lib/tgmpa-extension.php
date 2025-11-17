<?php
require_once get_template_directory() . "/modules/class-tgm-plugin-activation.php";
add_action( 'tgmpa_register', 'ashton_require_plugins' );
 
function ashton_require_plugins() {
 
    $plugins = array(
	    array(
	        'name'      		 => 'Elementor Page Builder',
	        'slug'      		 => 'elementor',
	        'required'  		 => true, 
	    ),
	    array(
	        'name'               => 'One Click Demo Import',
	        'slug'      		 => 'one-click-demo-import',
	        'required'           => true, 
	    ),
	    array(
	        'name'               => 'Ashton Theme Elements for Elementor',
	        'slug'      		 => 'ashton-elementor',
	        'source'             => 'https://themegoods-assets.b-cdn.net/ashton-elementor/ashton-elementor-v1.3.4.zip',
	        'required'           => true, 
	        'version'            => '1.3.4',
	    ),
	    array(
			'name'               => 'Envato Market',
			'slug'               => 'envato-market',
			'source'             => 'https://themegoods-assets.b-cdn.net/envato-market/envato-market-v2.0.7.zip',
			'required'           => true, 
			'version'            => '2.0.7',
		),
	    array(
	        'name'      => 'Contact Form 7',
	        'slug'      => 'contact-form-7',
	        'required'  => true, 
	    ),
	    array(
	        'name'      => 'WooCommerce',
	        'slug'      => 'woocommerce',
	        'required'  => true, 
	    ),
	    array(
	        'name'      => 'LoftLoader',
	        'slug'      => 'loftloader',
	        'required'  => false, 
	    ),
		array(
			'name'      => 'Custom Fonts',
			'slug'      => 'custom-fonts',
			'required'  => true, 
		),
		array(
			'name'      => 'Extended Google Map for Elementor',
			'slug'      => 'extended-google-map-for-elementor',
			'required'  => false, 
			'source'    => 'https://themegoods-assets.b-cdn.net/extended-google-map-for-elementor/extended-google-map-for-elementor-v1.2.3.zip',
			'version'   => '1.2.3',
		),
	);
	
	//If theme demo site add other plugins
	if(ASHTON_THEMEDEMO)
	{
		$plugins[] = array(
			'name'      => 'EWWW Image Optimizer',
	        'slug'      => 'ewww-image-optimizer',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Disable Comments',
	        'slug'      => 'disable-comments',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Customizer Export/Import',
	        'slug'      => 'customizer-export-import',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Display All Image Sizes',
	        'slug'      => 'display-all-image-sizes',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Easy Theme and Plugin Upgrades',
	        'slug'      => 'easy-theme-and-plugin-upgrades',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Widget Importer & Exporter',
	        'slug'      => 'widget-importer-exporter',
	        'required'  => false, 
		);
		
		$plugins[] = array(
	        'name'      => 'Imsanity',
	        'slug'      => 'imsanity',
	        'required'  => false, 
	    );
		
		$plugins[] = array(
			'name'      => 'Go Live Update URLs',
	        'slug'      => 'go-live-update-urls',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Duplicate Menu',
	        'slug'      => 'duplicate-menu',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Quick remove menu item',
	        'slug'      => 'quick-remove-menu-item',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'WP-Optimize',
	        'slug'      => 'wp-optimize',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Regenerate post permalinks',
	        'slug'      => 'regenerate-post-permalinks',
	        'required'  => false, 
		);
		
		$plugins[] = array(
			'name'      => 'Duplicate Post',
	        'slug'      => 'duplicate-post',
	        'required'  => false, 
		);
	}
	
	$config = array(
		'domain'	=> 'ashton',
        'default_path' => '',                      // Default absolute path to pre-packaged plugins.
        'menu'         => 'install-required-plugins', // Menu slug.
        'has_notices'  => true,                    // Show admin notices or not.
        'is_automatic' => true,                   // Automatically activate plugins after installation or not.
        'message'      => '',                      // Message to output right before the plugins table.
        'strings'          => array(
	        'page_title'                      => esc_html__('Install Required Plugins', 'ashton' ),
	        'menu_title'                      => esc_html__('Install Plugins', 'ashton' ),
	        'installing'                      => esc_html__('Installing Plugin: %s', 'ashton' ),
	        'oops'                            => esc_html__('Something went wrong with the plugin API.', 'ashton' ),
	        'return'                          => esc_html__('Return to Required Plugins Installer', 'ashton' ),
	        'plugin_activated'                => esc_html__('Plugin activated successfully.', 'ashton' ),
	        'complete'                        => esc_html__('All plugins installed and activated successfully. %s', 'ashton' ),
	        'nag_type'                        => 'update-nag'
	    )
    );
 
    tgmpa( $plugins, $config );
}

function ashton_get_require_plugins() {
 
    $plugins = array(
		array(
			'name'               => 'Ashton Theme Elements for Elementor',
			'desc'      		 => 'Add theme’s custom widgets to Elementor page builder.',
			'required'           => true, 
		),
		array(
			'name'      => 'Contact Form 7',
			'desc'      => 'Add custom contact and registration forms functionality.',
			'required'  => true, 
		),
		array(
			'name'      => 'Custom Fonts',
			'desc'      => 'Add custom uploaded fonts functionality.',
			'required'  => true, 
		),
	    array(
	        'name'      		 => 'Elementor Page Builder',
	        'desc'      		 => 'Add theme page builder main functionality.',
	        'required'  		 => true, 
	    ),
		array(
			'name'               => 'Envato Market',
			'desc'               => 'Activate theme license and add automatic theme update',
			'required'           => true, 
		),
		array(
			'name'               => 'LearnPress – WordPress LMS Plugin',
			'desc'      		 => 'Add online courses & LMS functionality',
			'required'           => true, 
		),
	    array(
	        'name'               => 'One Click Demo Import',
	        'desc'      		 => 'Add demo import functionality.',
	        'required'           => true, 
	    ),
	    array(
	        'name'      => 'WooCommerce',
	        'desc'      => 'Add shop and online payment functionality.',
	        'required'  => true, 
	    ),
	    array(
	        'name'      => 'LoftLoader',
	        'desc'      => 'Add page loading screen functionality.',
	        'required'  => false, 
	    ),
	);
	
	return $plugins;
}
?>