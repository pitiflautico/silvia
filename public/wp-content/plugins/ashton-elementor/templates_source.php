<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ashton_Templates_Source extends Elementor\TemplateLibrary\Source_Base {

	/**
	 * Template prefix
	 *
	 * @var string
	 */
	protected $template_prefix = 'ashton_';

	/**
	 * Return templates prefix
	 *
	 * @return [type] [description]
	 */
	public function get_prefix() {
		return $this->template_prefix;
	}

	public function get_id() {
		return 'ashton-templates';
	}

	public function get_title() {
		return __( 'Ashton Templates', 'ashton-elementor' );
	}

	public function register_data() {}

	public function get_items( $args = array() ) {
		
		$templates = array();

		$templates_data = array(
			1 	=> array(
				'template_id'      	=> $this->template_prefix .'1',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_1.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/',
			),
			2 	=> array(
				'template_id'      	=> $this->template_prefix .'2',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_2.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-2/',
			),
			3 	=> array(
				'template_id'      	=> $this->template_prefix .'3',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_3.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-3/',
			),
			4 	=> array(
				'template_id'      	=> $this->template_prefix .'4',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 4',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_4.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-4/',
			),
			5 	=> array(
				'template_id'      	=> $this->template_prefix .'5',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 5',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_5.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-5/',
			),
			6 	=> array(
				'template_id'      	=> $this->template_prefix .'6',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 6',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_6.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-6/',
			),
			7 	=> array(
				'template_id'      	=> $this->template_prefix .'7',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 7',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_7.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-7/',
			),
			8 	=> array(
				'template_id'      	=> $this->template_prefix .'8',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 8',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_8.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-8/',
			),
			9 	=> array(
				'template_id'      	=> $this->template_prefix .'9',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 9',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_9.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-9/',
			),
			/*10 	=> array(
				'template_id'      	=> $this->template_prefix .'10',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 10',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_10.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-10/',
			),
			11 	=> array(
				'template_id'      	=> $this->template_prefix .'11',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 11',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_11.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-11/',
			),
			12 	=> array(
				'template_id'      	=> $this->template_prefix .'12',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Home 12',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_12.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('home'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/home-12/',
			),*/
			13 	=> array(
				'template_id'      	=> $this->template_prefix .'13',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - About 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_13.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('about'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/about-us-1/',
			),
			14 	=> array(
				'template_id'      	=> $this->template_prefix .'14',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - About 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_14.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('about'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/about-us-2/',
			),
			15 	=> array(
				'template_id'      	=> $this->template_prefix .'15',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - About 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_15.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('about'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/about-us-3/',
			),
			16 	=> array(
				'template_id'      	=> $this->template_prefix .'16',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Practice Areas 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_16.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('practice'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/practice-areas-1/',
			),
			17 	=> array(
				'template_id'      	=> $this->template_prefix .'17',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Practice Areas 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_17.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('practice'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/practice-areas-2/',
			),
			18 	=> array(
				'template_id'      	=> $this->template_prefix .'18',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Practice Areas 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_18.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('practice'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/practice-areas-3/',
			),
			19 	=> array(
				'template_id'      	=> $this->template_prefix .'19',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Attorney',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_19.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('attorney'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/attorney/',
			),
			20 	=> array(
				'template_id'      	=> $this->template_prefix .'20',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Single Attorney',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_20.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('attorney'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/single-attorney/',
			),
			21 	=> array(
				'template_id'      	=> $this->template_prefix .'21',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Contact 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_21.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('contact'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/contact-us-1/',
			),
			22 	=> array(
				'template_id'      	=> $this->template_prefix .'22',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Contact 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_22.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('contact'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/contact-us-2/',
			),
			23 	=> array(
				'template_id'      	=> $this->template_prefix .'23',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Contact 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_23.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('contact'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/contact-us-3/',
			),
			/*23 	=> array(
				'template_id'      	=> $this->template_prefix .'23',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Classic',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_23.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-classic/',
			),
			24 	=> array(
				'template_id'      	=> $this->template_prefix .'24',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Grid',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_24.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-grid/',
			),
			25 	=> array(
				'template_id'      	=> $this->template_prefix .'25',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Grid Overlay',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_25.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-grid-overlay/',
			),
			26 	=> array(
				'template_id'      	=> $this->template_prefix .'26',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio 3D Overlay',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_26.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-3d-overlay/',
			),
			27 	=> array(
				'template_id'      	=> $this->template_prefix .'27',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Contain',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_27.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-contain/',
			),
			28 	=> array(
				'template_id'      	=> $this->template_prefix .'28',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Masonry',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_28.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-masonry/',
			),
			29 	=> array(
				'template_id'      	=> $this->template_prefix .'29',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Masonry Grid',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_29.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-masonry-grid/',
			),
			30 	=> array(
				'template_id'      	=> $this->template_prefix .'30',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Carousel',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_30.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-carousel/',
			),
			31 	=> array(
				'template_id'      	=> $this->template_prefix .'31',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Portfolio Coverflow',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_31.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/portfolio-coverflow/',
			),
			32 	=> array(
				'template_id'      	=> $this->template_prefix .'32',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Single Portfolio 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_32.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/single-portfolio-1/',
			),
			33 	=> array(
				'template_id'      	=> $this->template_prefix .'33',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Single Portfolio 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_33.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/single-portfolio-2/',
			),
			34 	=> array(
				'template_id'      	=> $this->template_prefix .'34',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Single Portfolio 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_34.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/single-portfolio-3/',
			),
			35 	=> array(
				'template_id'      	=> $this->template_prefix .'35',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Single Portfolio 4',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_35.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('portfolio'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/single-portfolio-4/',
			),
			36 	=> array(
				'template_id'      	=> $this->template_prefix .'36',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog Grid',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_36.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-grid/',
			),
			37 	=> array(
				'template_id'      	=> $this->template_prefix .'37',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog Grid Overlay',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_37.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-grid-overlay/',
			),
			38 	=> array(
				'template_id'      	=> $this->template_prefix .'38',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog Masonry',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_38.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-masonry/',
			),
			39 	=> array(
				'template_id'      	=> $this->template_prefix .'39',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog Metro',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_39.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-metro/',
			),
			40 	=> array(
				'template_id'      	=> $this->template_prefix .'40',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog Metro Overlay',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_40.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-metro-overlay/',
			),
			41 	=> array(
				'template_id'      	=> $this->template_prefix .'41',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog Classic',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_41.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-classic/',
			),
			42 	=> array(
				'template_id'      	=> $this->template_prefix .'42',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Blog List',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_42.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog-list/',
			),*/
			43 	=> array(
				'template_id'      	=> $this->template_prefix .'43',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Single Post',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_43.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'page',
				'subtype'			=> 'page',
				'author'            => 'ThemeGoods',

				'keywords'          => array('blog'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/what-can-paralegals-do-a-guide-for-lawyers/',
			),
						
			//Adding navigation menu block templates
			501 => array(
				'template_id'      	=> $this->template_prefix .'501',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_501.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-1/',
			),
			502 => array(
				'template_id'      	=> $this->template_prefix .'502',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_502.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-2/',
			),
			503 => array(
				'template_id'      	=> $this->template_prefix .'503',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_503.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-3/',
			),
			504 => array(
				'template_id'      	=> $this->template_prefix .'504',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 4',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_504.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-4/',
			),
			505 => array(
				'template_id'      	=> $this->template_prefix .'505',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 5',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_505.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-5-transparent/',
			),
			506 => array(
				'template_id'      	=> $this->template_prefix .'506',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 6',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_506.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-6-sticky/',
			),
			507 => array(
				'template_id'      	=> $this->template_prefix .'507',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 7',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_507.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-7/',
			),
			/*508 => array(
				'template_id'      	=> $this->template_prefix .'508',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 8',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_508.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-8/',
			),
			509 => array(
				'template_id'      	=> $this->template_prefix .'509',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 9',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_509.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-9/',
			),
			510 => array(
				'template_id'      	=> $this->template_prefix .'510',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Header 9',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_510.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme navigation menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('navigation'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/header/header-10/',
			),*/
			
			//Adding mega menu block templates
			/*601 => array(
				'template_id'      	=> $this->template_prefix .'601',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Mega Menu Home Grid',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_601.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme mega menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('megamenu'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/megamenu/demo-mega-menu/',
			),
			602 => array(
				'template_id'      	=> $this->template_prefix .'602',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Mega Menu Page',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_602.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme mega menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('megamenu'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/megamenu/page-mega-menu/',
			),
			603 => array(
				'template_id'      	=> $this->template_prefix .'603',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Mega Menu Shop',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_603.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme mega menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('megamenu'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/megamenu/shop-mega-menu/',
			),
			/*604 => array(
				'template_id'      	=> $this->template_prefix .'604',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Mega Menu Pages',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_604.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme mega menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('megamenu'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/megamenu/pages-mega-menu/',
			),
			605 => array(
				'template_id'      	=> $this->template_prefix .'605',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Mega Menu Portfolio',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_605.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme mega menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('megamenu'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/megamenu/portfolio-mega-menu/',
			),*/
			
			//Adding footer block templates
			701 => array(
				'template_id'      	=> $this->template_prefix .'701',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 1',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_701.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-1/',
			),
			702 => array(
				'template_id'      	=> $this->template_prefix .'702',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 2',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_702.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-2/',
			),
			703 => array(
				'template_id'      	=> $this->template_prefix .'703',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 3',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_703.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-3/',
			),
			704 => array(
				'template_id'      	=> $this->template_prefix .'704',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 4',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_704.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-4/',
			),
			/*705 => array(
				'template_id'      	=> $this->template_prefix .'705',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 5',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_705.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-5/',
			),
			706 => array(
				'template_id'      	=> $this->template_prefix .'706',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 6',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_706.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-6/',
			),
			707 => array(
				'template_id'      	=> $this->template_prefix .'707',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 7',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_707.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-7/',
			),
			708 => array(
				'template_id'      	=> $this->template_prefix .'708',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Footer 8',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_708.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme footer',
				'author'            => 'ThemeGoods',

				'keywords'          => array('footer'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/footer/footer-8/',
			),*/
			801 => array(
				'template_id'      	=> $this->template_prefix .'801',
				'source'            => $this->get_id(),
				'title'             => 'Ashton - Fullscreen Menu',
				'thumbnail'         => 'https://assets.themegoods.com/demo/ashton/templates/screenshots/ashton_801.jpg',
				'date'      		=> date( get_option( 'date_format' ), 1626666268 ),
				'type'				=> 'block',
				'subtype'			=> 'theme fullscreen menu',
				'author'            => 'ThemeGoods',

				'keywords'          => array('fullscreen'),
				'is_pro'            => false,
				'has_page_settings' => false,
				'url'               => 'https://themes.themegoods.com/ashton/blog/fullmenu/default-fullscreen-menu/',
			),
		);
		
		if ( ! empty( $templates_data ) ) {
			foreach ( $templates_data as $template_data ) 
			{
				$templates_data['popularityIndex'] = 260;
				$templates_data['trendIndex'] = 125;
				
				$templates[] = $this->get_item( $template_data );
			}
		}

		if ( ! empty( $args ) ) {
			$templates = wp_list_filter( $templates, $args );
		}
		
		return $templates;
	}
	
	public function get_item( $template_data ) {
		return array(
			'template_id'     => $template_data['template_id'],
			'source'          => 'remote',
			'type'            => $template_data['type'],
			'subtype'         => $template_data['subtype'],
			'title'           => $template_data['title'],
			'thumbnail'       => $template_data['thumbnail'],
			'date'            => $template_data['date'],
			'author'          => $template_data['author'],
			'tags'            => $template_data['keywords'],
			'isPro'           => ( 1 == $template_data['is_pro'] ),
			'popularityIndex' => 260,
			'trendIndex'      => 125,
			'hasPageSettings' => 1,
			'url'             => $template_data['url'],
			'favorite'        => 0,
			'accessLevel'     => 0,
		);
	}

	public function save_item( $template_data ) {
		return false;
	}

	public function update_item( $new_data ) {
		return false;
	}

	public function delete_template( $template_id ) {
		return false;
	}

	public function export_template( $template_id ) {
		return false;
	}

	public function get_data( array $args, $context = 'display' ) {
		$url	  = 'https://assets.themegoods.com/demo/ashton/templates/json/'.$args['template_id'].'.json';
		$response = wp_remote_get( $url, array( 'timeout' => 60 ) );
		$body     = wp_remote_retrieve_body( $response );
		$body     = json_decode( $body, true );
		$data     = ! empty( $body['content'] ) ? $body['content'] : false;
		
		$result = array();

		$result['content']       = $this->replace_elements_ids($data);
		$result['content']       = $this->process_export_import_content( $result['content'], 'on_import' );
		$result['page_settings'] = array();

		return $result;
	}
}
