<?php
namespace AshtonElementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Elementor Blog Posts
 *
 * Elementor widget for blog posts
 *
 * @since 1.0.0
 */
class Ashton_Gallery_Animated extends Widget_Base {

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'ashton-gallery-animated';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Animated Gallery', 'ashton-elementor' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'ashton-theme-widgets-category' ];
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget scripts dependencies.
	 */
	public function get_script_depends() {
		return [ 'modernizr', 'gridrotator', 'ashton-elementor' ];
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'ashton-elementor' ),
			]
		);
		
		$this->add_control(
			'gallery_content_type',
			[
				'label' => __( 'Gallery Content Type', 'ashton-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'media_library',
				'options' => [
					 'media_library' => __( 'Media Library', 'ashton-elementor' ),
					 'gallery_post' => __( 'Gallery Post Type', 'ashton-elementor' ),
				],
			]
		);
		
		$this->add_control(
			'gallery',
			 [
				'label' => __( 'Add Images', 'ashton-elementor' ),
				'type' => Controls_Manager::GALLERY,
				'default' => [],
				'condition' => [
					'gallery_content_type' => 'media_library',
				],
			]
		);
		
		$this->add_control(
			'gallery_id',
			[
				'label' => __( 'Gallery', 'ashton-elementor' ),
				'type' => Controls_Manager::SELECT2,
				'options' => ashton_get_galleries(),
				'multiple' => false,
				'condition' => [
					'gallery_content_type' => 'gallery_post',
				],
			]
		);
		
		$this->add_control(
			'sort',
			[
				'label'       => esc_html__( 'Images Sorting', 'ashton-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'drag',
				'options' => [
					 'drag' => __( 'Default Gallery Images', 'ashton-elementor' ),
					 'post_date' => __( 'Newest', 'ashton-elementor' ),
					 'post_date_old' => __( 'Oldest', 'ashton-elementor' ),
					 'rand' => __( 'Random', 'ashton-elementor' ),
					 'title' => __( 'Title', 'ashton-elementor' ),
				],
				'condition' => [
					'gallery_content_type' => 'gallery_post',
				],
			]
		);

		$this->add_control(
		    'columns',
		    [
		        'label' => __( 'Columns', 'ashton-elementor' ),
		        'type' => Controls_Manager::SLIDER,
		        'default' => [
		            'size' => 7,
		        ],
		        'range' => [
		            'px' => [
		                'min' => 1,
		                'max' => 15,
		                'step' => 1,
		            ]
		        ],
		    ]
		);
		
		$this->add_control(
			'rows',
			[
				'label' => __( 'Rows', 'ashton-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 1,
				],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 30,
						'step' => 1,
					]
				],
			]
		);
		
		$this->add_control(
			'image_dimension',
			[
				'label'       => esc_html__( 'Image Dimension', 'ashton-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'ashton-gallery-list',
			    'options' => [
			     	'ashton-gallery-list' => __( 'Square', 'ashton-elementor' ),
					 'medium_large' => __( 'Original', 'ashton-elementor' ),
			    ]
			]
		);
		
		$this->add_control(
			'animation_type',
			[
				'label'       => esc_html__( 'Animation Type', 'ashton-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'random',
				'options' => [
					 'random' => __( 'Random', 'ashton-elementor' ),
					 'showHide' => __( 'Show Hide', 'ashton-elementor' ),
					 'fadeInOut' => __( 'Fade In/Out', 'ashton-elementor' ),
					 'slideLeft' => __( 'Slide Left', 'ashton-elementor' ),
					 'slideRight' => __( 'Slide Right', 'ashton-elementor' ),
					 'slideTop' => __( 'Slide Top', 'ashton-elementor' ),
					 'slideBottom' => __( 'Slide Bottom', 'ashton-elementor' ),
					 'rotateLeft' => __( 'Rotate Left', 'ashton-elementor' ),
					 'rotateRight' => __( 'Rotate Right', 'ashton-elementor' ),
					 'rotateTop' => __( 'Rotate Top', 'ashton-elementor' ),
					 'rotateBottom' => __( 'Rotate Bottom', 'ashton-elementor' ),
					 'scale' => __( 'Scale', 'ashton-elementor' ),
					 'rotate3d' => __( 'Rotate 3D', 'ashton-elementor' ),
					 'rotateLeftScale' => __( 'Rotate Left Scale', 'ashton-elementor' ),
					 'rotateRightScale' => __( 'Rotate Right Scale', 'ashton-elementor' ),
					 'rotateTopScale' => __( 'Rotate Top Scale', 'ashton-elementor' ),
					 'rotateBottomScale' => __( 'Rotate Bottom Scale', 'ashton-elementor' ),
				]
			]
		);
		
		$this->add_control(
			'animation_speed',
			[
				'label' => __( 'Animation Speed (in milliseconds)', 'ashton-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 800,
				],
				'range' => [
					'px' => [
						'min' => 100,
						'max' => 8000,
						'step' => 100,
					]
				],
				'size_units' => [ 'px' ],

			]
		);
		
		$this->add_control(
			'interval_time',
			[
				'label' => __( 'Interval Time (in milliseconds)', 'ashton-elementor' ),
				'description' => __( 'Images will be replaced every selected interval time', 'ashton-elementor' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'size' => 3000,
				],
				'range' => [
					'px' => [
						'min' => 500,
						'max' => 20000,
						'step' => 100,
					]
				],
				'size_units' => [ 'px' ],

			]
		);
		
		$this->add_control(
		    'background_color',
		    [
		        'label' => __( 'Background Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#ffffff',
		        'selectors' => [
		            '{{WRAPPER}} .ashton-gallery-animated-content-wrapper.ri-grid ul li a, {{WRAPPER}} .ashton-gallery-animated-content-wrapper.ri-grid ul li' => 'background: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->end_controls_section();
	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render() {
		include(ASHTON_ELEMENTOR_PATH.'templates/gallery-animated/index.php');
	}

	/**
	 * Render the widget output in the editor.
	 *
	 * Written as a Backbone JavaScript template and used to generate the live preview.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function content_template() {
		return '';
	}
}
