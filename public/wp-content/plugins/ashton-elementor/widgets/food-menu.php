<?php
namespace AshtonElementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Elementor Portfolio Classic
 *
 * Elementor widget for portfolio posts
 *
 * @since 1.0.0
 */
class Ashton_Food_Menu extends Widget_Base {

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
		return 'ashton-food-menu';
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
		return __( 'Food Menu', 'ashton-elementor' );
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
		return 'eicon-post-list';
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
		return [ 'ashton-elementor' ];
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
		
		/**
		*
		*	Begin slides repeat list
		*
		**/
		
		$repeater = new \Elementor\Repeater();
		
		$repeater->add_control(
			'slide_image', [
				'label' => __( 'Image', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'slide_title', [
				'label' => __( 'Title', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			]
		);
		
		$repeater->add_control(
			'slide_description', [
				'label' => __( 'Description', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'label_block' => true,
			]
		);
		
		$repeater->add_control(
			'slide_price', [
				'label' => __( 'Price', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __( '$10' , 'ashton-elementor' ),
			]
		);
		
		$repeater->add_control(
			'slide_sale_price', [
				'label' => __( 'Sale Price', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __( '$7' , 'ashton-elementor' ),
			]
		);
		
		$repeater->add_control(
			'slide_tag', [
				'label' => __( 'Tag', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'description' => __( 'Enter special tag for this menu ex. Barista Selection (optional)', 'ashton-elementor' ),
			]
		);
		
		$repeater->add_control(
			'slide_nutrition', [
				'label' => __( 'Nutrition Information', 'ashton-elementor' ),
				'description' => __( 'Enter Nutrition information ex. calories etc. for this menu (optional)', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::WYSIWYG,
				'label_block' => true,
			]
		);
		
		$this->add_control(
			'slides',
			[
				'label' => __( 'Menus', 'ashton-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{{ slide_title }}}',
			]
		);
		
		/**
		*
		*	End slides repeat list
		*
		**/
		
		$this->add_control(
			'show_tooltip',
			[
				'label' => __( 'Show Tooltip', 'ashton-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'default' => 'yes',
				'label_on' => __( 'Yes', 'ashton-elementor' ),
				'label_off' => __( 'No', 'ashton-elementor' ),
				'return_value' => 'yes',
			]
		);
		
		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_title_style',
			array(
				'label'      => esc_html__( 'Title', 'ashton-elementor' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'show_label' => false,
			)
		);
		
		$this->add_control(
		    'title_color',
		    [
		        'label' => __( 'Title Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-content-title-holder h3' => 'color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __( 'Title Typography', 'ashton-elementor' ),
				'selector' => '{{WRAPPER}} .food-menu-content-title-holder h3',
			]
		);
		
		$this->add_control(
		    'title_dotted_color',
		    [
		        'label' => __( 'Title Dotted Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-content-title-line' => 'border-color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_description_style',
			array(
				'label'      => esc_html__( 'Description', 'ashton-elementor' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'show_label' => false,
			)
		);
		
		$this->add_control(
		    'description_color',
		    [
		        'label' => __( 'Description Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-desc' => 'color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
				'label' => __( 'Description Typography', 'ashton-elementor' ),
				'selector' => '{{WRAPPER}} .food-menu-desc',
			]
		);
		
		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_price_style',
			array(
				'label'      => esc_html__( 'Price', 'ashton-elementor' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'show_label' => false,
			)
		);
		
		$this->add_control(
		    'price_color',
		    [
		        'label' => __( 'Price Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-content-price-holder .food-menu-content-price-normal' => 'color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_control(
		    'sale_price_color',
		    [
		        'label' => __( 'Sale Price Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#989898',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-content-price-holder .food-menu-content-price-sale' => 'color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'price_typography',
				'label' => __( 'Price Typography', 'ashton-elementor' ),
				'selector' => '{{WRAPPER}} .food-menu-content-price-holder',
			]
		);
		
		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_special_tag_style',
			array(
				'label'      => esc_html__( 'Special Tag', 'ashton-elementor' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'show_label' => false,
			)
		);
		
		$this->add_control(
		    'special_tag_color',
		    [
		        'label' => __( 'Special Tag Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#ffffff',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-content-highlight-holder h4' => 'color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_control(
		    'special_tag_bg_color',
		    [
		        'label' => __( 'Special Tag Background Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-content-highlight-holder' => 'background: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_control(
		    'special_tag_border_color',
		    [
		        'label' => __( 'Special Tag Border Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-highlight' => 'border-color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'special_tag_typography',
				'label' => __( 'Special Tag Typography', 'ashton-elementor' ),
				'selector' => '{{WRAPPER}} .food-menu-content-highlight-holder h4',
			]
		);
		
		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_nutrition_style',
			array(
				'label'      => esc_html__( 'Nutrition', 'ashton-elementor' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'show_label' => false,
			)
		);
		
		$this->add_control(
		    'special_nutrition_color',
		    [
		        'label' => __( 'Nutrition Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#000000',
		        'selectors' => [
		            '{{WRAPPER}} .food-menu-tooltip-content' => 'color: {{VALUE}}',
		            '{{WRAPPER}} .food-menu-tooltip-content h5' => 'color: {{VALUE}}',
		        ],
		    ]
		);
		
		$this->add_control(
		    'special_nutrition_bg_color',
		    [
		        'label' => __( 'Nutrition Background Color', 'ashton-elementor' ),
		        'type' => Controls_Manager::COLOR,
		        'default' => '#FFFBF2',
		        'selectors' => [
		            '{{WRAPPER}} .tooltipster-sidetip.tooltipster-shadow .tooltipster-box' => 'background: {{VALUE}}',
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
		include(ASHTON_ELEMENTOR_PATH.'templates/food-menu/index.php');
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
