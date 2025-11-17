<?php

/**
 * Class description
 *
 * @package   package_name
 * @author    ThemeG
 * @license   GPL-2.0+
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

if ( ! class_exists( 'Ashton_Ext' ) ) {

	/**
	 * Define Ashton_Ext class
	 */
	class Ashton_Ext {

		/**
		 * A reference to an instance of this class.
		 *
		 * @since  1.0.0
		 * @access private
		 * @var    object
		 */
		private static $instance = null;

		/**
		 * Init Handler
		 */
		public function init() {
			add_action( 'elementor/element/column/section_advanced/after_section_end', [ $this, 'widget_tab_advanced_add_section' ], 10, 2 );
			add_action( 'elementor/element/common/_section_style/after_section_end', array( $this, 'widget_tab_advanced_add_section' ), 10, 2 );
			
			add_action( 'elementor/element/section/section_background/after_section_end', [ $this, 'widget_tab_styled_add_section' ], 10, 2 );
			add_action( 'elementor/element/image/section_style_image/after_section_end', [ $this, 'widget_image_tab_styled_add_section' ], 10, 2 );
		}
		
		public function widget_image_tab_styled_add_section( $element, $args ) {
			$element->start_controls_section(
				'ashton_image_animation_section',
				[
					'label' => esc_html__( 'Image Animation', 'ashton-elementor' ),
					'tab'   => Elementor\Controls_Manager::TAB_STYLE,
				]
			);
			
			$element->add_control(
				'ashton_image_is_animation',
				[
					'label'        => esc_html__( 'Animation Effect', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add animation effect to image when scrolling', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_image_animation_effect',
				[
					'label'       => esc_html__( 'Effect', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => 'slide_down',
					'options' => [
						 'slide_down' => __( 'Slide Down', 'ashton-elementor' ),
						 'slide_up' => __( 'Slide Up', 'ashton-elementor' ),
						 'zoom_in' => __( 'Zoom In', 'ashton-elementor' ),
						 'zoom_out' => __( 'Zoom Out', 'ashton-elementor' ),
					],
					'condition' => [
						'ashton_image_is_animation' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_image_animation_overlay_color',
				[
					'label' => __( 'Overlay Color', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::COLOR,
					'condition' => [
						'ashton_image_is_animation' => 'true',
					],
					'default' => '#ffffff',
					'selectors' => [
						'{{WRAPPER}}:after' => 'border-color: {{VALUE}} !important',
					],
				]
			);
			
			$element->end_controls_section();
		}
		
		public function widget_tab_styled_add_section( $element, $args ) {
			$element->start_controls_section(
				'ashton_ext_parallax_section',
				[
					'label' => esc_html__( 'Background Parallax', 'ashton-elementor' ),
					'tab'   => Elementor\Controls_Manager::TAB_STYLE,
				]
			);
			
			$element->add_control(
				'ashton_ext_is_background_parallax',
				[
					'label'        => esc_html__( 'Background Parallax', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add parallax scrolling effect to background image', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
			    'ashton_ext_is_background_parallax_speed',
			    [
			        'label' => __( 'Scroll Speed', 'ashton-elementor' ),
			        'description' => __( 'factor that control speed of scroll animation', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0.8,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 1,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_background_parallax' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->end_controls_section();
			
			$element->start_controls_section(
				'ashton_ext_background_on_scroll_section',
				[
					'label' => esc_html__( 'Background On Scroll', 'ashton-elementor' ),
					'tab'   => Elementor\Controls_Manager::TAB_STYLE,
				]
			);
			
			$element->add_control(
				'ashton_ext_is_background_on_scroll',
				[
					'label'        => esc_html__( 'Background On Scroll', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add background color change on scroll', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_background_on_scroll_color',
				[
					'label' => __( 'Background Color', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::COLOR,
					'condition' => [
						'ashton_ext_is_background_on_scroll' => 'true',
					],
					'default' => '#000000',
					'frontend_available' => true,
				]
			);
			
			$element->end_controls_section();
		}
		
		/**
		 * [widget_tab_advanced_add_section description]
		 * @param  [type] $element [description]
		 * @param  [type] $args    [description]
		 * @return [type]          [description]
		 */
		public function widget_tab_advanced_add_section( $element, $args ) {

			$element->start_controls_section(
				'ashton_ext_link_section',
				[
					'label' => esc_html__( 'Link Options', 'ashton-elementor' ),
					'tab'   => Elementor\Controls_Manager::TAB_ADVANCED,
				]
			);
			
			$element->add_control(
				'ashton_ext_link_sidemenu',
				[
					'label'        => esc_html__( 'Link to side menu', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add link to element to open side menu when clicking', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_link_fullmenu',
				[
					'label'        => esc_html__( 'Link to fullscreen menu', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add link to element to open fullscreen menu when clicking', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			/*$element->add_control(
				'ashton_ext_link_minicart',
				[
					'label'        => esc_html__( 'Link to WooCommerce mini cart', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add link to element to open WooCommerce mini cart popup when clicking', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);*/
			
			$element->end_controls_section();
			
			$element->start_controls_section(
				'ashton_ext_sticky_section',
				[
					'label' => esc_html__( 'Sticky Options', 'ashton-elementor' ),
					'tab'   => Elementor\Controls_Manager::TAB_ADVANCED,
				]
			);
			
			$element->add_control(
				'ashton_ext_is_sticky',
				[
					'label'        => esc_html__( 'Enbale Sticky Effect', 'ashton-elementor' ),
					'description'  => esc_html__( 'Enbale this option to sticky this element to parent element', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_sticky_top_spacing',
				[
					'label' => __( 'Top Spacing (px)', 'ashton-elementor' ),
					'description' => __( 'Additional top spacing of the element when it becomes sticky', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SLIDER,
					'default' => [
						'size' => 100,
					],
					'range' => [
						'px' => [
							'min' => 0,
							'max' => 2000,
							'step' => 5,
						]
					],
					'size_units' => [ 'px' ],
					'condition' => [
						'ashton_ext_is_sticky' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			$element->end_controls_section();

			$element->start_controls_section(
				'ashton_ext_animation_section',
				[
					'label' => esc_html__( 'Custom Animation', 'ashton-elementor' ),
					'tab'   => Elementor\Controls_Manager::TAB_ADVANCED,
				]
			);

			$element->add_control(
				'ashton_ext_is_scrollme',
				[
					'label'        => esc_html__( 'Scroll Animation', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add animation to element when scrolling through page contents', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);

			$element->add_control(
				'ashton_ext_scrollme_disable',
				[
					'label'       => esc_html__( 'Disable for', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => 'mobile',
				    'options' => [
				     	'none' => __( 'None', 'ashton-elementor' ),
				     	'tablet' => __( 'Mobile and Tablet', 'ashton-elementor' ),
				     	'mobile' => __( 'Mobile', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			/*$element->add_control(
				'ashton_ext_scrollme_easing',
				[
					'label'       => esc_html__( 'Easing', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => 'swing',
				    'options' => [
					    'swing' => __( 'swing', 'ashton-elementor' ),
				     	'easeInQuad' => __( 'easeInQuad', 'ashton-elementor' ),
				     	'easeInCubic' => __( 'easeInCubic', 'ashton-elementor' ),
				     	'easeInQuart' => __( 'easeInQuart', 'ashton-elementor' ),
				     	'easeInQuint' => __( 'easeInQuint', 'ashton-elementor' ),
				     	'easeInSine' => __( 'easeInSine', 'ashton-elementor' ),
				     	'easeInExpo' => __( 'easeInExpo', 'ashton-elementor' ),
				     	'easeInCirc' => __( 'easeInCirc', 'ashton-elementor' ),
				     	'easeInBack' => __( 'easeInBack', 'ashton-elementor' ),
				     	'easeInElastic' => __( 'easeInElastic', 'ashton-elementor' ),
				     	'easeInBounce' => __( 'easeInBounce', 'ashton-elementor' ),
				     	'easeOutQuad' => __( 'easeOutQuad', 'ashton-elementor' ),
				     	'easeOutCubic' => __( 'easeOutCubic', 'ashton-elementor' ),
				     	'easeOutQuart' => __( 'easeOutQuart', 'ashton-elementor' ),
				     	'easeOutQuint' => __( 'easeOutQuint', 'ashton-elementor' ),
				     	'easeOutSine' => __( 'easeOutSine', 'ashton-elementor' ),
				     	'easeOutExpo' => __( 'easeOutExpo', 'ashton-elementor' ),
				     	'easeOutCirc' => __( 'easeOutCirc', 'ashton-elementor' ),
				     	'easeOutBack' => __( 'easeOutBack', 'ashton-elementor' ),
				     	'easeOutElastic' => __( 'easeOutElastic', 'ashton-elementor' ),
				     	'easeOutBounce' => __( 'easeOutBounce', 'ashton-elementor' ),
				     	'easeInOutQuad' => __( 'easeInOutQuad', 'ashton-elementor' ),
				     	'easeInOutCubic' => __( 'easeInOutCubic', 'ashton-elementor' ),
				     	'easeInOutQuart' => __( 'easeInOutQuart', 'ashton-elementor' ),
				     	'easeInOutQuint' => __( 'easeInOutQuint', 'ashton-elementor' ),
				     	'easeInOutSine' => __( 'easeInOutSine', 'ashton-elementor' ),
				     	'easeInOutExpo' => __( 'easeInOutExpo', 'ashton-elementor' ),
				     	'easeInOutCirc' => __( 'easeInOutCirc', 'ashton-elementor' ),
				     	'easeInOutBack' => __( 'easeInOutBack', 'ashton-elementor' ),
				     	'easeInOutElastic' => __( 'easeInOutElastic', 'ashton-elementor' ),
				     	'easeInOutBounce' => __( 'easeInOutBounce', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
				]
			);*/
			
			$element->add_control(
			    'ashton_ext_scrollme_smoothness',
			    [
			        'label' => __( 'Smoothness', 'ashton-elementor' ),
			        'description' => __( 'factor that slowdown the animation, the more the smoothier', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 30,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0,
			                'max' => 100,
			                'step' => 5,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			/*$element->add_control(
				'ashton_ext_scrollme_duration',
				[
					'label' => __( 'Animation Duration (ms)', 'ashton-elementor' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 5,
					'max' => 5000,
					'step' => 5,
					'default' => 400,
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => false,
					'selectors' => [
			            '.elementor-widget.elementor-element-{{ID}}' => 'transition-duration: {{VALUE}}ms !important',
			        ],
				]
			);*/
			
			$element->add_control(
			    'ashton_ext_scrollme_scalex',
			    [
			        'label' => __( 'Scale X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 1,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 2,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_scaley',
			    [
			        'label' => __( 'Scale Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 1,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 2,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_scalez',
			    [
			        'label' => __( 'Scale Z', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 1,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 2,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
		
			$element->add_control(
			    'ashton_ext_scrollme_rotatex',
			    [
			        'label' => __( 'Rotate X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -360,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_rotatey',
			    [
			        'label' => __( 'Rotate Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -360,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_rotatez',
			    [
			        'label' => __( 'Rotate Z', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -360,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_translatex',
			    [
			        'label' => __( 'Translate X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -1000,
			                'max' => 1000,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_translatey',
			    [
			        'label' => __( 'Translate Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -1000,
			                'max' => 1000,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_scrollme_translatez',
			    [
			        'label' => __( 'Translate Z', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -1000,
			                'max' => 1000,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_scrollme' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
				'ashton_ext_is_smoove',
				[
					'label'        => esc_html__( 'Entrance Animation', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add custom entrance animation to element', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);

			$element->add_control(
				'ashton_ext_smoove_disable',
				[
					'label'       => esc_html__( 'Disable for', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => 1,
				    'options' => [
				     	1 => __( 'None', 'ashton-elementor' ),
				     	769 => __( 'Mobile and Tablet', 'ashton-elementor' ),
				     	415 => __( 'Mobile', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_smoove_easing',
				[
					'label'       => esc_html__( 'Easing', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => '0.250, 0.250, 0.750, 0.750',
				    'options' => [
					    '0.250, 0.250, 0.750, 0.750' => __( 'linear', 'ashton-elementor' ),
				     	'0.250, 0.100, 0.250, 1.000' => __( 'ease', 'ashton-elementor' ),
				     	'0.420, 0.000, 1.000, 1.000' => __( 'ease-in', 'ashton-elementor' ),
				     	'0.000, 0.000, 0.580, 1.000' => __( 'ease-out', 'ashton-elementor' ),
				     	'0.420, 0.000, 0.580, 1.000' => __( 'ease-in-out', 'ashton-elementor' ),
				     	'0.550, 0.085, 0.680, 0.530' => __( 'easeInQuad', 'ashton-elementor' ),
				     	'0.550, 0.055, 0.675, 0.190' => __( 'easeInCubic', 'ashton-elementor' ),
				     	'0.895, 0.030, 0.685, 0.220' => __( 'easeInQuart', 'ashton-elementor' ),
				     	'0.755, 0.050, 0.855, 0.060' => __( 'easeInQuint', 'ashton-elementor' ),
				     	'0.470, 0.000, 0.745, 0.715' => __( 'easeInSine', 'ashton-elementor' ),
				     	'0.950, 0.050, 0.795, 0.035' => __( 'easeInExpo', 'ashton-elementor' ),
				     	'0.600, 0.040, 0.980, 0.335' => __( 'easeInCirc', 'ashton-elementor' ),
				     	'0.600, -0.280, 0.735, 0.045' => __( 'easeInBack', 'ashton-elementor' ),
				     	'0.250, 0.460, 0.450, 0.940' => __( 'easeOutQuad', 'ashton-elementor' ),
				     	'0.215, 0.610, 0.355, 1.000' => __( 'easeOutCubic', 'ashton-elementor' ),
				     	'0.165, 0.840, 0.440, 1.000' => __( 'easeOutQuart', 'ashton-elementor' ),
				     	'0.230, 1.000, 0.320, 1.000' => __( 'easeOutQuint', 'ashton-elementor' ),
				     	'0.390, 0.575, 0.565, 1.000' => __( 'easeOutSine', 'ashton-elementor' ),
				     	'0.190, 1.000, 0.220, 1.000' => __( 'easeOutExpo', 'ashton-elementor' ),
				     	'0.075, 0.820, 0.165, 1.000' => __( 'easeOutCirc', 'ashton-elementor' ),
				     	'0.175, 0.885, 0.320, 1.275' => __( 'easeOutBack', 'ashton-elementor' ),
				     	'0.455, 0.030, 0.515, 0.955' => __( 'easeInOutQuad', 'ashton-elementor' ),
				     	'0.645, 0.045, 0.355, 1.000' => __( 'easeInOutCubic', 'ashton-elementor' ),
				     	'0.770, 0.000, 0.175, 1.000' => __( 'easeInOutQuart', 'ashton-elementor' ),
				     	'0.860, 0.000, 0.070, 1.000' => __( 'easeInOutQuint', 'ashton-elementor' ),
				     	'0.445, 0.050, 0.550, 0.950' => __( 'easeInOutSine', 'ashton-elementor' ),
				     	'1.000, 0.000, 0.000, 1.000' => __( 'easeInOutExpo', 'ashton-elementor' ),
				     	'0.785, 0.135, 0.150, 0.860' => __( 'easeInOutCirc', 'ashton-elementor' ),
				     	'0.680, -0.550, 0.265, 1.550' => __( 'easeInOutBack', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => false,
					'selectors' => [
			            '.elementor-element.elementor-element-{{ID}}' => 'transition-timing-function: cubic-bezier({{VALUE}}) !important',
			        ],
				]
			);
			
			$element->add_control(
				'ashton_ext_smoove_delay',
				[
					'label' => __( 'Animation Delay (ms)', 'ashton-elementor' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 0,
					'max' => 5000,
					'step' => 5,
					'default' => 0,
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => false,
					'selectors' => [
			            '.elementor-element.elementor-element-{{ID}}' => 'transition-delay: {{VALUE}}ms !important',
			        ],
				]
			);
			
			$element->add_control(
				'ashton_ext_smoove_duration',
				[
					'label' => __( 'Animation Duration (ms)', 'ashton-elementor' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 5,
					'max' => 5000,
					'step' => 5,
					'default' => 400,
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
					/*'selectors' => [
			            '.elementor-widget.elementor-element-{{ID}}' => 'transition-duration: {{VALUE}}ms !important',
			        ],*/
				]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_opacity',
			    [
			        'label' => __( 'Opacity', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0,
			                'max' => 1,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => false,
					'selectors' => [
			            '.elementor-widget.elementor-element-{{ID}}' => 'opacity: {{SIZE}}',
			        ],
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_scalex',
			    [
			        'label' => __( 'Scale X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 1,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 2,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_scaley',
			    [
			        'label' => __( 'Scale Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 1,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 2,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_rotatex',
			    [
			        'label' => __( 'Rotate X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -360,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_rotatey',
			    [
			        'label' => __( 'Rotate Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -360,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_rotatez',
			    [
			        'label' => __( 'Rotate Z', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -360,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_translatex',
			    [
			        'label' => __( 'Translate X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -1000,
			                'max' => 1000,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_translatey',
			    [
			        'label' => __( 'Translate Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -1000,
			                'max' => 1000,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_translatez',
			    [
			        'label' => __( 'Translate Z', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => -1000,
			                'max' => 1000,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_skewx',
			    [
			        'label' => __( 'Skew X', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_skewy',
			    [
			        'label' => __( 'Skew Y', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0,
			                'max' => 360,
			                'step' => 1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
				'ashton_ext_smoove_transform_originx',
				[
					'label' => __( 'Transform Origin X', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SLIDER,
					'default' => [
						'size' => 50,
					],
					'range' => [
						'%' => [
							'min' => 0,
							'max' => 100,
							'step' => 1,
						]
					],
					'size_units' => [ '%' ],
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_smoove_transform_originy',
				[
					'label' => __( 'Transform Origin Y', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SLIDER,
					'default' => [
						'size' => 50,
					],
					'range' => [
						'%' => [
							'min' => 0,
							'max' => 100,
							'step' => 1,
						]
					],
					'size_units' => [ '%' ],
					'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
			    'ashton_ext_smoove_perspective',
			    [
			        'label' => __( 'Perspective', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 1000,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 5,
			                'max' => 4000,
			                'step' => 5,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_smoove' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
				'ashton_ext_is_parallax_mouse',
				[
					'label'        => esc_html__( 'Mouse Parallax', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add parallax to element when moving mouse position', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
			    'ashton_ext_is_parallax_mouse_depth',
			    [
			        'label' => __( 'Depth', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0.2,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 2,
			                'step' => 0.05,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_parallax_mouse' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
				'ashton_ext_is_infinite',
				[
					'label'        => esc_html__( 'Infinite Animation', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add custom infinite animation to element', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_infinite_animation',
				[
					'label'       => esc_html__( 'Easing', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => 'if_bounce',
				    'options' => [
					    'if_swing1' => __( 'Swing 1', 'ashton-elementor' ),
					    'if_swing2' => __( 'Swing 2', 'ashton-elementor' ),
				     	'if_wave' 	=> __( 'Wave', 'ashton-elementor' ),
				     	'if_tilt' 	=> __( 'Tilt', 'ashton-elementor' ),
				     	'if_bounce' => __( 'Bounce', 'ashton-elementor' ),
				     	'if_scale' 	=> __( 'Scale', 'ashton-elementor' ),
				     	'if_spin' 	=> __( 'Spin', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_infinite' => 'true',
					],
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
				'ashton_ext_infinite_easing',
				[
					'label'       => esc_html__( 'Easing', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => '0.250, 0.250, 0.750, 0.750',
				    'options' => [
					    '0.250, 0.250, 0.750, 0.750' => __( 'linear', 'ashton-elementor' ),
				     	'0.250, 0.100, 0.250, 1.000' => __( 'ease', 'ashton-elementor' ),
				     	'0.420, 0.000, 1.000, 1.000' => __( 'ease-in', 'ashton-elementor' ),
				     	'0.000, 0.000, 0.580, 1.000' => __( 'ease-out', 'ashton-elementor' ),
				     	'0.420, 0.000, 0.580, 1.000' => __( 'ease-in-out', 'ashton-elementor' ),
				     	'0.550, 0.085, 0.680, 0.530' => __( 'easeInQuad', 'ashton-elementor' ),
				     	'0.550, 0.055, 0.675, 0.190' => __( 'easeInCubic', 'ashton-elementor' ),
				     	'0.895, 0.030, 0.685, 0.220' => __( 'easeInQuart', 'ashton-elementor' ),
				     	'0.755, 0.050, 0.855, 0.060' => __( 'easeInQuint', 'ashton-elementor' ),
				     	'0.470, 0.000, 0.745, 0.715' => __( 'easeInSine', 'ashton-elementor' ),
				     	'0.950, 0.050, 0.795, 0.035' => __( 'easeInExpo', 'ashton-elementor' ),
				     	'0.600, 0.040, 0.980, 0.335' => __( 'easeInCirc', 'ashton-elementor' ),
				     	'0.600, -0.280, 0.735, 0.045' => __( 'easeInBack', 'ashton-elementor' ),
				     	'0.250, 0.460, 0.450, 0.940' => __( 'easeOutQuad', 'ashton-elementor' ),
				     	'0.215, 0.610, 0.355, 1.000' => __( 'easeOutCubic', 'ashton-elementor' ),
				     	'0.165, 0.840, 0.440, 1.000' => __( 'easeOutQuart', 'ashton-elementor' ),
				     	'0.230, 1.000, 0.320, 1.000' => __( 'easeOutQuint', 'ashton-elementor' ),
				     	'0.390, 0.575, 0.565, 1.000' => __( 'easeOutSine', 'ashton-elementor' ),
				     	'0.190, 1.000, 0.220, 1.000' => __( 'easeOutExpo', 'ashton-elementor' ),
				     	'0.075, 0.820, 0.165, 1.000' => __( 'easeOutCirc', 'ashton-elementor' ),
				     	'0.175, 0.885, 0.320, 1.275' => __( 'easeOutBack', 'ashton-elementor' ),
				     	'0.455, 0.030, 0.515, 0.955' => __( 'easeInOutQuad', 'ashton-elementor' ),
				     	'0.645, 0.045, 0.355, 1.000' => __( 'easeInOutCubic', 'ashton-elementor' ),
				     	'0.770, 0.000, 0.175, 1.000' => __( 'easeInOutQuart', 'ashton-elementor' ),
				     	'0.860, 0.000, 0.070, 1.000' => __( 'easeInOutQuint', 'ashton-elementor' ),
				     	'0.445, 0.050, 0.550, 0.950' => __( 'easeInOutSine', 'ashton-elementor' ),
				     	'1.000, 0.000, 0.000, 1.000' => __( 'easeInOutExpo', 'ashton-elementor' ),
				     	'0.785, 0.135, 0.150, 0.860' => __( 'easeInOutCirc', 'ashton-elementor' ),
				     	'0.680, -0.550, 0.265, 1.550' => __( 'easeInOutBack', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_infinite' => 'true',
					],
					'frontend_available' => true
				]
			);
			
			$element->add_control(
				'ashton_ext_infinite_duration',
				[
					'label' => __( 'Animation Duration (s)', 'ashton-elementor' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 1,
					'max' => 15,
					'step' => 1,
					'default' => 4,
					'condition' => [
						'ashton_ext_is_infinite' => 'true',
					],
					'frontend_available' => true
				]
			);
			
			$element->add_control(
				'ashton_ext_is_fadeout_animation',
				[
					'label'        => esc_html__( 'FadeOut Animation', 'ashton-elementor' ),
					'description'  => esc_html__( 'Add fadeout animation  to element when scrolling', 'ashton-elementor' ),
					'type'         => Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ashton-elementor' ),
					'label_off'    => esc_html__( 'No', 'ashton-elementor' ),
					'return_value' => 'true',
					'default'      => 'false',
					'frontend_available' => true,
				]
			);
			
			$element->add_control(
			    'ashton_ext_is_fadeout_animation_velocity',
			    [
			        'label' => __( 'Velocity', 'ashton-elementor' ),
			        'type' => Elementor\Controls_Manager::SLIDER,
			        'default' => [
			            'size' => 0.7,
			        ],
			        'range' => [
			            'px' => [
			                'min' => 0.1,
			                'max' => 1,
			                'step' => 0.1,
			            ]
			        ],
			        'size_units' => [ 'px' ],
			        'condition' => [
						'ashton_ext_is_fadeout_animation' => 'true',
					],
					'frontend_available' => true,
			    ]
			);
			
			$element->add_control(
				'ashton_ext_is_fadeout_animation_direction',
				[
					'label'       => esc_html__( 'FadeOut Direction', 'ashton-elementor' ),
					'type' => Elementor\Controls_Manager::SELECT,
					'default' => 'up',
				    'options' => [
					    'up' 		=> __( 'Up', 'ashton-elementor' ),
					    'down' 		=> __( 'Down', 'ashton-elementor' ),
				     	'still' 	=> __( 'Still', 'ashton-elementor' ),
				    ],
					'condition' => [
						'ashton_ext_is_fadeout_animation' => 'true',
					],
					'frontend_available' => true,
				]
			);

			$element->end_controls_section();
		}

		/**
		 * Returns the instance.
		 *
		 * @since  1.0.0
		 * @access public
		 * @return object
		 */
		public static function get_instance() {
			// If the single instance hasn't been set, set it now.
			if ( null == self::$instance ) {
				self::$instance = new self;
			}
			return self::$instance;
		}
	}
}

/**
 * Returns instance of Ashton_Ext
 *
 * @return object
 */
function ashton_ext() {
	return Ashton_Ext::get_instance();
}
