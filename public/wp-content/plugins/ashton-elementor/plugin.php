<?php
namespace AshtonElementor;

use AshtonElementor\Widgets\Ashton_Navigation_Menu;
use AshtonElementor\Widgets\Ashton_Blog_Posts;
use AshtonElementor\Widgets\Ashton_Gallery_Grid;
use AshtonElementor\Widgets\Ashton_Gallery_Masonry;
//use AshtonElementor\Widgets\Ashton_Gallery_Proofing;
use AshtonElementor\Widgets\Ashton_Gallery_Justified;
use AshtonElementor\Widgets\Ashton_Gallery_Horizontal;
use AshtonElementor\Widgets\Ashton_Gallery_Fullscreen;
use AshtonElementor\Widgets\Ashton_Gallery_Preview;
//use AshtonElementor\Widgets\Ashton_Gallery_Animated;
//use AshtonElementor\Widgets\Ashton_Album_Grid;
use AshtonElementor\Widgets\Ashton_Distortion_Grid;
use AshtonElementor\Widgets\Ashton_Slider_Vertical_Parallax;
use AshtonElementor\Widgets\Ashton_Slider_Horizontal;
use AshtonElementor\Widgets\Ashton_Slider_Animated_Frame;
use AshtonElementor\Widgets\Ashton_Slider_Room;
use AshtonElementor\Widgets\Ashton_Slider_Multi_Layouts;
use AshtonElementor\Widgets\Ashton_Slider_Velo;
use AshtonElementor\Widgets\Ashton_Slider_Split_Carousel;
use AshtonElementor\Widgets\Ashton_Slider_Popout;
use AshtonElementor\Widgets\Ashton_Slider_Clip_Path;
use AshtonElementor\Widgets\Ashton_Slider_Split_Slick;
use AshtonElementor\Widgets\Ashton_Slider_Transitions;
use AshtonElementor\Widgets\Ashton_Slider_Property_Clip;
use AshtonElementor\Widgets\Ashton_Slider_Slice;
use AshtonElementor\Widgets\Ashton_Slider_Flip;
use AshtonElementor\Widgets\Ashton_Slider_Parallax;
use AshtonElementor\Widgets\Ashton_Slider_Animated;
use AshtonElementor\Widgets\Ashton_Slider_Fade_UP;
use AshtonElementor\Widgets\Ashton_Slider_Motion_Reveal;
use AshtonElementor\Widgets\Ashton_Slider_Image_Carousel;
use AshtonElementor\Widgets\Ashton_Slider_Synchronized_Carousel;
use AshtonElementor\Widgets\Ashton_Slider_Zoom;
use AshtonElementor\Widgets\Ashton_Mouse_Drive_Vertical_Carousel;
use AshtonElementor\Widgets\Ashton_Slider_Glitch_Slideshow;
//use AshtonElementor\Widgets\Ashton_Slider_Diagonal;
use AshtonElementor\Widgets\Ashton_Horizontal_Timeline;
use AshtonElementor\Widgets\Ashton_Portfolio_Classic;
use AshtonElementor\Widgets\Ashton_Portfolio_Contain;
use AshtonElementor\Widgets\Ashton_Portfolio_Grid;
use AshtonElementor\Widgets\Ashton_Portfolio_Grid_Overlay;
use AshtonElementor\Widgets\Ashton_Portfolio_3D_Overlay;
//use AshtonElementor\Widgets\Ashton_Portfolio_Masonry;
//use AshtonElementor\Widgets\Ashton_Portfolio_Masonry_Grid;
//use AshtonElementor\Widgets\Ashton_Portfolio_Timeline;
//use AshtonElementor\Widgets\Ashton_Portfolio_Timeline_Vertical;
//use AshtonElementor\Widgets\Ashton_Portfolio_Coverflow;
use AshtonElementor\Widgets\Ashton_Background_List;
use AshtonElementor\Widgets\Ashton_Testimonial_Card;
use AshtonElementor\Widgets\Ashton_Testimonial_Slider;
use AshtonElementor\Widgets\Ashton_Video_Grid;
//use AshtonElementor\Widgets\Ashton_Course_Grid;
//use AshtonElementor\Widgets\Ashton_Music_Player;
use AshtonElementor\Widgets\Ashton_Flip_Box;
use AshtonElementor\Widgets\Ashton_Search;
use AshtonElementor\Widgets\Ashton_Search_Form;
use AshtonElementor\Widgets\Ashton_Team_Grid;
use AshtonElementor\Widgets\Ashton_Service_Grid;
use AshtonElementor\Widgets\Ashton_Pricing_Table;
//use AshtonElementor\Widgets\Ashton_Food_Menu;
use AshtonElementor\Widgets\Ashton_Timeline;
use AshtonElementor\Widgets\Ashton_WooCommerce_Grid;
use AshtonElementor\Widgets\Ashton_Animated_Text;
use AshtonElementor\Widgets\Ashton_Animated_Headline;
use AshtonElementor\Widgets\Ashton_Portfolio_Carousel;
use AshtonElementor\Widgets\Ashton_Marquee_Menu_Effect;
use AshtonElementor\Widgets\Ashton_Service_Carousel;
use AshtonElementor\Widgets\Ashton_Team_Carousel;
use AshtonElementor\Widgets\Ashton_Blog_Carousel;

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die();
}

/**
 * Main Plugin Class
 *
 * Register new elementor widget.
 *
 * @since 1.0.0
 */
class Ashton_Elementor {

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {
		$this->add_actions();
		
		add_action( 'init', array( $this, 'init' ), -999 );
	}

	/**
	 * Add Actions
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function add_actions() {
		add_action( 'elementor/init', [ $this, 'on_elementor_init' ] );
		add_action( 'elementor/widgets/widgets_registered', [ $this, 'on_widgets_registered' ] );

		//Enqueue javascript files
		add_action( 'elementor/frontend/after_register_scripts', function() {
			
			//Check if enable lazy load image
			wp_enqueue_script('masonry');
			wp_enqueue_script( 'jquery-effects-core' );
			wp_enqueue_script('lazy', plugins_url( '/ashton-elementor/assets/js/jquery.lazy.js' ), array(), false, true );
			wp_enqueue_script('modulobox', plugins_url( '/ashton-elementor/assets/js/modulobox.js' ), array(), false, true );
			wp_enqueue_script('parallax-scroll', plugins_url( '/ashton-elementor/assets/js/jquery.parallax-scroll.js' ), array(), false, true );
			wp_enqueue_script('smoove', plugins_url( '/ashton-elementor/assets/js/jquery.smoove.js' ), array(), false, true );
			wp_enqueue_script('parallax', plugins_url( '/ashton-elementor/assets/js/parallax.js' ), array(), false, true );
			wp_enqueue_script('blast', plugins_url( '/ashton-elementor/assets/js/jquery.blast.js' ), array(), false, true );
			
			//Add parallax script effect
			//wp_enqueue_script('parallaxator', plugins_url().'/ashton-elementor/assets/js/parallaxator.js', false, '', true);
			wp_enqueue_script('jarallax', plugins_url().'/ashton-elementor/assets/js/jarallax.js', false, '', true);
			
			//Registered scripts
			wp_register_script('lodash', plugins_url( '/ashton-elementor/assets/js/lodash.core.min.js' ), array(), false, true );
			wp_register_script('anime', plugins_url( '/ashton-elementor/assets/js/anime.min.js' ), array(), false, true );
			wp_register_script('anime-old', plugins_url( '/ashton-elementor/assets/js/anime-old.js' ), array(), false, true );
			wp_register_script('hover', plugins_url( '/ashton-elementor/assets/js/hover.js' ), array(), false, true );
			wp_register_script('three', plugins_url( '/ashton-elementor/assets/js/three.min.js' ), array(), false, true );
			wp_register_script('mls', plugins_url( '/ashton-elementor/assets/js/mls.js' ), array(), false, true );
			wp_register_script('velocity', plugins_url( '/ashton-elementor/assets/js/velocity.js' ), array(), false, true );
			wp_register_script('velocity-ui', plugins_url( '/ashton-elementor/assets/js/velocity.ui.js' ), array(), false, true );
			wp_register_script('slick', plugins_url( '/ashton-elementor/assets/js/slick.min.js' ), array(), false, true );
			wp_register_script('mousewheel', plugins_url( '/ashton-elementor/assets/js/jquery.mousewheel.min.js' ), array(), false, true );
			wp_register_script('tweenmax', plugins_url( '/ashton-elementor/assets/js/tweenmax.min.js' ), array(), false, true );
			wp_register_script('flickity', plugins_url( '/ashton-elementor/assets/js/flickity.pkgd.js' ), array(), false, true );
			wp_register_script('tilt', plugins_url( '/ashton-elementor/assets/js/tilt.jquery.js' ), array(), false, true );
			wp_register_script('ashton-album-tilt', plugins_url( '/ashton-elementor/assets/js/album-tilt.js' ), array(), false, true );
			wp_register_script('justifiedGallery', plugins_url( '/ashton-elementor/assets/js/justifiedGallery.js' ), array(), false, true );
			wp_register_script('touchSwipe', plugins_url( '/ashton-elementor/assets/js/jquery.touchSwipe.js' ), array(), false, true );
			wp_register_script('momentum-slider', plugins_url( '/ashton-elementor/assets/js/momentum-slider.js' ), array(), false, true );
			wp_register_script('animatedheadline', plugins_url( '/ashton-elementor/assets/js/jquery.animatedheadline.js' ), array(), false, true );
			wp_register_script('owl-carousel', plugins_url( '/ashton-elementor/assets/js/owl.carousel.min.js' ), array(), false, true );
			wp_register_script('switchery', plugins_url( '/ashton-elementor/assets/js/switchery.js' ), array(), false, true );
			wp_register_script('modernizr', plugins_url( '/ashton-elementor/assets/js/modernizr.js' ), array(), false, true );
			wp_register_script('gridrotator', plugins_url( '/ashton-elementor/assets/js/jquery.gridrotator.js' ), array(), false, true );
			//wp_register_script('diagonal', plugins_url( '/ashton-elementor/assets/js/diagonal.js' ), array(), false, true );
			wp_register_script('sticky-sidebar', plugins_url( '/ashton-elementor/assets/js/jquery.sticky-sidebar.js' ), array(), false, true );
			wp_register_script('ashton-elementor', plugins_url( '/ashton-elementor/assets/js/ashton-elementor.js' ), array('sticky-sidebar'), false, true );
			
			$params = array(
			  'ajaxurl' => esc_url(admin_url('admin-ajax.php')),
			  'ajax_nonce' => wp_create_nonce('ashton-post-contact-nonce'),
			);
			
			wp_localize_script("ashton-elementor", 'tgAjax', $params );
			
			wp_enqueue_script('ashton-elementor', plugins_url( '/ashton-elementor/assets/js/ashton-elementor.js' ), array('sticky-sidebar'), false, true );
		} );
		
		//Enqueue CSS style files
		add_action( 'elementor/frontend/after_enqueue_styles', function() {
			wp_enqueue_style('modulobox', plugins_url( '/ashton-elementor/assets/css/modulobox.css' ), false, false, 'all' );
			wp_enqueue_style('swiper', plugins_url( '/ashton-elementor/assets/css/swiper.css' ), false, false, 'all' );
			wp_enqueue_style('animatedheadline', plugins_url( '/ashton-elementor/assets/css/animatedheadline.css' ), false, false, 'all' );
			wp_enqueue_style('justifiedGallery', plugins_url( '/ashton-elementor/assets/css/justifiedGallery.css' ), false, false, 'all' );
			wp_enqueue_style('flickity', plugins_url( '/ashton-elementor/assets/css/flickity.css' ), false, false, 'all' );
			wp_enqueue_style('owl-carousel-theme', plugins_url( '/ashton-elementor/assets/css/owl.theme.default.min.css' ), false, false, 'all' );
			wp_enqueue_style('switchery', plugins_url( '/ashton-elementor/assets/css/switchery.css' ), false, false, 'all' );
			wp_enqueue_style('ashton-elementor', plugins_url( '/ashton-elementor/assets/css/ashton-elementor.css' ), false, false, 'all' );
			wp_enqueue_style('ashton-elementor-responsive', plugins_url( '/ashton-elementor/assets/css/ashton-elementor-responsive.css' ), false, false, 'all' );
		});
	}
	
	/**
	 * Manually init required modules.
	 *
	 * @return void
	 */
	public function init() {
		
		ashton_templates_manager()->init();
		$this->register_extension();

	}
	
	/**
	 * On Elementor Init
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function on_elementor_init() {
		$this->register_category();
	}

	/**
	 * On Widgets Registered
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function on_widgets_registered() {
		$this->includes();
		$this->register_widget();
	}

	/**
	 * Includes
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function includes() {
		require __DIR__ . '/widgets/navigation-menu.php';
		require __DIR__ . '/widgets/blog-posts.php';
		require __DIR__ . '/widgets/gallery-grid.php';
		require __DIR__ . '/widgets/gallery-masonry.php';
		//require __DIR__ . '/widgets/gallery-proofing.php';
		require __DIR__ . '/widgets/gallery-justified.php';
		require __DIR__ . '/widgets/gallery-fullscreen.php';
		require __DIR__ . '/widgets/gallery-horizontal.php';
		require __DIR__ . '/widgets/gallery-preview.php';
		//require __DIR__ . '/widgets/gallery-animated.php';
		//require __DIR__ . '/widgets/album-grid.php';
		require __DIR__ . '/widgets/distortion-grid.php';
		require __DIR__ . '/widgets/slider-vertical-parallax.php';
		require __DIR__ . '/widgets/slider-horizontal.php';
		require __DIR__ . '/widgets/slider-animated-frame.php';
		require __DIR__ . '/widgets/slider-room.php';
		require __DIR__ . '/widgets/slider-multi-layouts.php';
		require __DIR__ . '/widgets/slider-velo.php';
		require __DIR__ . '/widgets/slider-split-carousel.php';
		require __DIR__ . '/widgets/mouse-driven-vertical-carousel.php';
		require __DIR__ . '/widgets/slider-popout.php';
		require __DIR__ . '/widgets/slider-clip-path.php';
		require __DIR__ . '/widgets/slider-split-slick.php';
		require __DIR__ . '/widgets/slider-transitions.php';
		require __DIR__ . '/widgets/slider-property-clip.php';
		require __DIR__ . '/widgets/slider-slice.php';
		require __DIR__ . '/widgets/slider-flip.php';
		require __DIR__ . '/widgets/slider-parallax.php';
		require __DIR__ . '/widgets/slider-animated.php';
		require __DIR__ . '/widgets/slider-fade-up.php';
		require __DIR__ . '/widgets/slider-motion-reveal.php';
		require __DIR__ . '/widgets/slider-image-carousel.php';
		require __DIR__ . '/widgets/slider-synchronized-carousel.php';
		require __DIR__ . '/widgets/slider-glitch-slideshow.php';
		require __DIR__ . '/widgets/slider-zoom.php';
		//require __DIR__ . '/widgets/slider-diagonal.php';
		require __DIR__ . '/widgets/horizontal-timeline.php';
		require __DIR__ . '/widgets/portfolio-classic.php';
		require __DIR__ . '/widgets/portfolio-contain.php';
		require __DIR__ . '/widgets/portfolio-grid.php';
		require __DIR__ . '/widgets/portfolio-grid-overlay.php';
		require __DIR__ . '/widgets/portfolio-3d-overlay.php';
		//require __DIR__ . '/widgets/portfolio-masonry.php';
		//require __DIR__ . '/widgets/portfolio-masonry-grid.php';
		//require __DIR__ . '/widgets/portfolio-timeline.php';
		//require __DIR__ . '/widgets/portfolio-timeline-vertical.php';
		//require __DIR__ . '/widgets/portfolio-coverflow.php';
		require __DIR__ . '/widgets/portfolio-carousel.php';
		require __DIR__ . '/widgets/background-list.php';
		require __DIR__ . '/widgets/testimonial-card.php';
		require __DIR__ . '/widgets/testimonial-slider.php';
		require __DIR__ . '/widgets/video-grid.php';
		//require __DIR__ . '/widgets/course-grid.php';
		//require __DIR__ . '/widgets/music-player.php';
		require __DIR__ . '/widgets/flip-box.php';
		require __DIR__ . '/widgets/search.php';
		require __DIR__ . '/widgets/search-form.php';
		require __DIR__ . '/widgets/team-grid.php';
		require __DIR__ . '/widgets/service-grid.php';
		require __DIR__ . '/widgets/service-carousel.php';
		require __DIR__ . '/widgets/pricing-table.php';
		//require __DIR__ . '/widgets/food-menu.php';
		require __DIR__ . '/widgets/timeline.php';
		require __DIR__ . '/widgets/woocommerce-grid.php';
		require __DIR__ . '/widgets/animated-headline.php';
		require __DIR__ . '/widgets/animated-text.php';
		require __DIR__ . '/widgets/marquee-menu-effect.php';
		require __DIR__ . '/widgets/team-carousel.php';
		require __DIR__ . '/widgets/blog-carousel.php';
	}
	
	/**
	 * Register Category
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function register_category() {
		\Elementor\Plugin::instance()->elements_manager->add_category(
			'ashton-theme-widgets-category-fullscreen',
			array(
				'title' => 'Theme Fullscreen Elements',
				'icon'  => 'fonts',
			),
			1
		);
		
		\Elementor\Plugin::instance()->elements_manager->add_category(
			'ashton-theme-widgets-category',
			array(
				'title' => 'Theme General Elements',
				'icon'  => 'fonts',
			),
			2
		);
	}

	/**
	 * Register Widget
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function register_widget() {
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Navigation_Menu() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Blog_Posts() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Masonry() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Proofing() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Justified() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Fullscreen() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Preview() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Horizontal() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Gallery_Animated() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Album_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Distortion_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Vertical_Parallax() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Horizontal() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Animated_Frame() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Room() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Multi_Layouts() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Velo() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Split_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Mouse_Drive_Vertical_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Popout() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Clip_Path() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Split_Slick() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Transitions() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Property_Clip() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Slice() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Flip() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Parallax() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Animated() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Motion_Reveal() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Fade_UP() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Image_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Synchronized_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Glitch_Slideshow() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Zoom() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Slider_Diagonal() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Horizontal_Timeline() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Classic() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Contain() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Grid_Overlay() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_3D_Overlay() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Masonry() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Masonry_Grid() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Timeline() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Timeline_Vertical() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Coverflow() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Portfolio_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Background_list() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Testimonial_Card() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Testimonial_Slider() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Video_Grid() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Course_Grid() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Music_Player() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Flip_Box() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Search() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Search_Form() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Team_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Service_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Service_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Pricing_Table() );
		//\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Food_Menu() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Timeline() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_WooCommerce_Grid() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Animated_Text() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Animated_Headline() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Marquee_Menu_Effect() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Team_Carousel() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new Ashton_Blog_Carousel() );
	}
	
	/**
	 * Register Extension
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function register_extension() {
		//Custom Elementor extensions
		require __DIR__ . '/extensions.php';
		
		ashton_ext()->init();
	}
}

new Ashton_Elementor();
