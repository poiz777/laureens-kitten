<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * HELPER COMMENT START
 *
 * This class is used to bring your plugin to life.
 * All the other registered classed bring features which are
 * controlled and managed by this class.
 *
 * Within the add_hooks() function, you can register all of
 * your WordPress related actions and filters as followed:
 *
 * add_action( 'my_action_hook_to_call', array( $this, 'the_action_hook_callback', 10, 1 ) );
 * or
 * add_filter( 'my_filter_hook_to_call', array( $this, 'the_filter_hook_callback', 10, 1 ) );
 * or
 * add_shortcode( 'my_shortcode_tag', array( $this, 'the_shortcode_callback', 10 ) );
 *
 * Once added, you can create the callback function, within this class, as followed:
 *
 * public function the_action_hook_callback( $some_variable ){}
 * or
 * public function the_filter_hook_callback( $some_variable ){}
 * or
 * public function the_shortcode_callback( $attributes = array(), $content = '' ){}
 *
 *
 * HELPER COMMENT END
 */

/**
 * Class Cs_Cats_Gallery_Run
 *
 * Thats where we bring the plugin to life
 *
 * @package		CSG
 * @subpackage	Classes/Cs_Cats_Gallery_Run
 * @author		Poiz Campbell
 * @since		1.0.0
 */
class Cs_Cats_Gallery_Run{

	/**
	 * Our Cs_Cats_Gallery_Run constructor
	 * to run the plugin logic.
	 *
	 * @since 1.0.0
	 */
	function __construct(){
		$this->add_hooks();
	}

	/**
	 * ######################
	 * ###
	 * #### WORDPRESS HOOKS
	 * ###
	 * ######################
	 */

	/**
	 * Registers all WordPress and plugin related hooks
	 *
	 * @access	private
	 * @since	1.0.0
	 * @return	void
	 */
	private function add_hooks(){

		add_action( 'plugin_action_links_' . CSG_PLUGIN_BASE, array( $this, 'add_plugin_action_link' ), 20 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_backend_scripts_and_styles' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_scripts_and_styles' ), 20 );
		add_action( 'wp_ajax_nopriv_my_demo_ajax_call', array( $this, 'my_demo_ajax_call_callback' ), 20 );
		add_action( 'wp_ajax_my_demo_ajax_call', array( $this, 'my_demo_ajax_call_callback' ), 20 );
		add_action( 'heartbeat_nopriv_received', array( $this, 'myplugin_receive_heartbeat' ), 20, 2 );
		add_action( 'heartbeat_received', array( $this, 'myplugin_receive_heartbeat' ), 20, 2 );
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_menu_items' ), 100, 1 );
		add_action( 'plugins_loaded', array( $this, 'add_wp_webhooks_integrations' ), 9 );
		add_filter( 'wpwhpro/admin/settings/menu_data', array( $this, 'add_main_settings_tabs' ), 20 );
		add_action( 'wpwhpro/admin/settings/menu/place_content', array( $this, 'add_main_settings_content' ), 20 );

		add_action('init', array($this, 'initialize_cs_cg_shortcodes'), 10);
		// add_shortcode( 'cs_cg', array( $this, 'cs_cg_render_gallery', 10 ) );
		// add_filter( 'my_filter_hook_to_call', array( $this, 'the_filter_hook_callback', 10, 1 ) );

		// add_filter( 'my_filter_hook_to_call', array( $this, 'the_filter_hook_callback', 10, 1 ) );
		// add_shortcode( 'my_shortcode_tag', array( $this, 'the_shortcode_callback', 10 ) );

	}

	/**
	 * ######################
	 * ###
	 * #### WORDPRESS HOOK CALLBACKS
	 * ###
	 * ######################
	 */

	/**
	* Adds action links to the plugin list table
	*
	* @access	public
	* @since	1.0.0
	*
	* @param	array	$links An array of plugin action links.
	*
	* @return	array	An array of plugin action links.
	*/
	public function add_plugin_action_link( $links ) {

		$links['our_shop'] = sprintf( '<a href="%s" title="Custom Link" style="font-weight:700;">%s</a>', 'https://test.test', __( 'Custom Link', 'cs_cg' ) );

		return $links;
	}

	/**
	 * Enqueue the backend related scripts and styles for this plugin.
	 * All of the added scripts andstyles will be available on every page within the backend.
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @return	void
	 */
	public function enqueue_backend_scripts_and_styles() {
		wp_enqueue_style( 'csg-backend-styles', CSG_PLUGIN_URL . 'core/includes/assets/css/backend-styles.css', array(), CSG_VERSION, 'all' );

		if( ! wp_script_is( 'heartbeat' ) ){
			//enqueue the Heartbeat API
			wp_enqueue_script( 'heartbeat' );
		}

		wp_enqueue_script( 'csg-backend-scripts', CSG_PLUGIN_URL . 'core/includes/assets/js/backend-scripts.js', array( 'jquery' ), CSG_VERSION, true );
		wp_localize_script( 'csg-backend-scripts', 'csg', array(
			'plugin_name'   	=> __( CSG_NAME, 'cs_cg' ),
			'ajaxurl' 			=> admin_url( 'admin-ajax.php' ),
			'security_nonce'	=> wp_create_nonce( "your-nonce-name" ),
		));
	}


	/**
	 * Enqueue the frontend related scripts and styles for this plugin.
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @return	void
	 */
	public function enqueue_frontend_scripts_and_styles() {
		$CSS_VERSION = filemtime(CSG_PLUGIN_DIR . '/core/includes/assets/css/frontend-styles.css');
		wp_enqueue_style( 'csg-frontend-styles', CSG_PLUGIN_URL . 'core/includes/assets/css/frontend-styles.css', array(), $CSS_VERSION, 'all' );
		wp_enqueue_style( 'csg-external-styles', CSG_PLUGIN_URL . 'core/includes/assets/css/lightbox.min.css', array(), CSG_VERSION, 'all' );
		# wp_enqueue_style( 'csg-external-styles', CSG_PLUGIN_URL . 'core/includes/assets/css/jAlert.min.css', array(), CSG_VERSION, 'all' );

		if( ! wp_script_is( 'heartbeat' ) ){
			//enqueue the Heartbeat API
			wp_enqueue_script( 'heartbeat' );
		}

		# wp_enqueue_script( 'csg-external-script-1', CSG_PLUGIN_URL . 'core/includes/assets/js/jAlert.min.js', array( 'jquery' ), CSG_VERSION, true );
		wp_enqueue_script( 'csg-external-script-1', CSG_PLUGIN_URL . 'core/includes/assets/js/lightbox.min.js', array( 'jquery' ), CSG_VERSION, true );
		wp_enqueue_script( 'csg-frontend-scripts1', CSG_PLUGIN_URL . 'core/includes/assets/js/frontend-scripts.js', array( 'jquery', 'jAlert' ), CSG_VERSION, true );
		wp_enqueue_script( 'csg-frontend-scripts2', CSG_PLUGIN_URL . 'core/includes/assets/js/extras-cs.js', array( 'jquery'), CSG_VERSION, true );
		wp_localize_script( 'csg-frontend-scripts', 'csg', array(
			'demo_var'   		=> __( 'This is some demo text coming from the backend through a variable within javascript.', 'cs_cg' ),
			'ajaxurl' 			=> admin_url( 'admin-ajax.php' ),
			'security_nonce'	=> wp_create_nonce( "your-nonce-name" ),
		));
	}


	/**
	 * The callback function for my_demo_ajax_call
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @return	void
	 */
	public function my_demo_ajax_call_callback() {
		check_ajax_referer( 'your-nonce-name', 'ajax_nonce_parameter' );

		$demo_data = isset( $_REQUEST['demo_data'] ) ? sanitize_text_field( $_REQUEST['demo_data'] ) : '';
		$response = array( 'success' => false );

		if ( ! empty( $demo_data ) ) {
			$response['success'] = true;
			$response['msg'] = __( 'The value was successfully filled.', 'cs_cg' );
		} else {
			$response['msg'] = __( 'The sent value was empty.', 'cs_cg' );
		}

		if( $response['success'] ){
			wp_send_json_success( $response );
		} else {
			wp_send_json_error( $response );
		}

		die();
	}


	/**
	 * The callback function for heartbeat_received
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @param	array	$response	Heartbeat response data to pass back to front end.
	 * @param	array	$data		Data received from the front end (unslashed).
	 *
	 * @return	array	$response	The adjusted heartbeat response data
	 */
	public function myplugin_receive_heartbeat( $response, $data ) {

		//If we didn't receive our data, don't send any back.
		if( empty( $data['myplugin_customfield'] ) ){
			return $response;
		}

		// Calculate our data and pass it back. For this example, we'll hash it.
		$received_data = $data['myplugin_customfield'];

		$response['myplugin_customfield_hashed'] = sha1( $received_data );

		return $response;
	}

	/**
	 * Add a new menu item to the WordPress topbar
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @param	object $admin_bar The WP_Admin_Bar object
	 *
	 * @return	void
	 */
	public function add_admin_bar_menu_items( $admin_bar ) {

		$admin_bar->add_menu( array(
			'id'		=> 'cs-cats-gallery-id', // The ID of the node.
			'title'		=> __( 'CS Gallery', 'cs_cg' ), // The text that will be visible in the Toolbar. Including html tags is allowed.
			'parent'	=> false, // The ID of the parent node.
			'href'		=> '#', // The ‘href’ attribute for the link. If ‘href’ is not set the node will be a text node.
			'group'		=> false, // This will make the node a group (node) if set to ‘true’. Group nodes are not visible in the Toolbar, but nodes added to it are.
			'meta'		=> array(
				'title'		=> __( 'CS Gallery', 'cs_cg' ), // The title attribute. Will be set to the link or to a div containing a text node.
				'target'	=> '_blank', // The target attribute for the link. This will only be set if the ‘href’ argument is present.
				'class'		=> 'cs-cats-gallery-class', // The class attribute for the list item containing the link or text node.
				'html'		=> false, // The html used for the node.
				'rel'		=> false, // The rel attribute.
				'onclick'	=> false, // The onclick attribute for the link. This will only be set if the ‘href’ argument is present.
				'tabindex'	=> false, // The tabindex attribute. Will be set to the link or to a div containing a text node.
			),
		));

		$admin_bar->add_menu( array(
			'id'		=> 'cs-cats-gallery-sub-id',
			'title'		=> __( 'Manage', 'cs_cg' ),
			'parent'	=> 'cs-cats-gallery-id',
			'href'		=> '#',
			'group'		=> false,
			'meta'		=> array(
				'title'		=> __( 'Manage', 'cs_cg' ),
				'target'	=> '_blank',
				'class'		=> 'cs-cats-gallery-sub-class',
				'html'		=> false,
				'rel'		=> false,
				'onclick'	=> false,
				'tabindex'	=> false,
			),
		));

	}

	/**
	 * ####################
	 * ### WP Webhooks
	 * ####################
	 */

	/*
	 * Register dynamically all integrations
	 * The integrations are available within core/includes/integrations.
	 * A new folder is considered a new integration.
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @return	void
	 */
	public function add_wp_webhooks_integrations(){

		// Abort if WP Webhooks is not active
		if( ! function_exists('WPWHPRO') ){
			return;
		}

		$custom_integrations = array();
		$folder = CSG_PLUGIN_DIR . 'core' . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'integrations';

		try {
			$custom_integrations = WPWHPRO()->helpers->get_folders( $folder );
		} catch ( Exception $e ) {
			WPWHPRO()->helpers->log_issue( $e->getTraceAsString() );
		}

		if( ! empty( $custom_integrations ) ){
			foreach( $custom_integrations as $integration ){
				$file_path = $folder . DIRECTORY_SEPARATOR . $integration . DIRECTORY_SEPARATOR . $integration . '.php';
				WPWHPRO()->integrations->register_integration( array(
					'slug' => $integration,
					'path' => $file_path,
				) );
			}
		}
	}

	/*
	 * Add the setting tabs
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @param	mixed	$tabs	All available tabs
	 *
	 * @return	array	$data
	 */
	public function add_main_settings_tabs( $tabs ){

		$tabs['demo'] = WPWHPRO()->helpers->translate( 'Demo', 'admin-menu' );

		return $tabs;

	}

	/*
	 * Output the content of the tab
	 *
	 * @access	public
	 * @since	1.0.0
	 *
	 * @param	mixed	$tab	The current tab
	 *
	 * @return	void
	 */
	public function add_main_settings_content( $tab ){

		switch($tab){
			case 'demo':
				echo '<div class="wpwh-container">This is some custom text for our very own demo tab.</div>';
				break;
		}

	}

	public function cs_cg_render_gallery( $attributes, $content, $tag ){
		$output = '';
		$query = new WP_Query( [
			'post_type'         => 'attachment',
			'hide_empty'        => 1,
			'posts_per_page'    => -1,
			'post_status'       => ['publish', 'inherit', ], //'any',

			'tax_query' => array(
				array(
					'taxonomy' => 'language',
					'field'    => 'slug',
					'terms'    => array( 'de', 'en', 'fr' , 'it' ),
					'operator' => 'IN',
				)
			),
			'meta_query'    => array(
				'relation' => 'AND',
				array(
					'key' => '_wp_attached_file',  // Replace with the actual post title meta key
					'value' => $attributes['type'],
					'compare' => 'LIKE',
				),
			),
		] );

		if( $query->have_posts() ){
			$pixGroupId = !!stristr($attributes['type'], 'bkh') ? 'BKH' : 'HEILIGE BIRMA';
			$posts = $query->get_posts();
			$output .= "<section class='cs-outer-wrapper'>";
			$output .= "<div class='cs-inner-wrapper'>";

			foreach ( $posts as $post ) {
				$uniqueKey = $pixGroupId; //$post->ID;
				$output .= "<div class='cs-pix-wrapper'>";
				$output .= "<a class='cs-pix-link' href='$post->guid' data-lightbox='{$uniqueKey}'>";
				$output .= "<img data-src='{$post->guid}' src='{$post->guid}' alt='{$post->post_title}' class='cs-pix' />";
				$output .= "</a>";
				$output .= "</div>";
			}

			$output .= "</div>";
			$output .= "</section>";

		}
		return $output;
	}

	public function initialize_cs_cg_shortcodes(){
		add_shortcode( 'cs_cg', array( $this, 'cs_cg_render_gallery' ) );
		// add_action('init', array($this, 'initialize_cs_cg_shortcodes', 10));
		// add_shortcode( 'shortcode_name', 'shortcode_handler_function' );
	}
}


/*



		// $pidReal = get_the_ID();
		$combo = [
			"__PHP_VERSION" => phpversion(),
			"__TRUE PID" => $pidReal,
			'attributes' => $attributes,
			'content' => $content,
			'tag' => $tag,
		];


	'tax_query' => array(
		'taxonomy' => 'categories',
		'field'    => 'slug',
		'terms'    => array( 'special-offers', 'other-terms' ),
		'operator' => 'NOT IN',
	),
	'tax_query' => array(
		array(
			'taxonomy' => 'categories',
			'field'    => 'slug',
			'terms'    => array( 'special-offers', 'other-terms' ),
			'operator' => 'NOT IN',
		)
	),
 */


/*


			// 's'             => 'bkh-', // $attributes['type'],
			// 'post_status'   => 'publish',
			// 'post_status'   => 'publish',
			// 's'             => 'bkh-', // $attributes['type'],

			'meta_query' => array(
				'relation' => 'AND',
				/ *array(
					'key' => 'post_title',  // Replace with the actual post title meta key
					'value' => 'bkh-', // $attributes['type'],
					'compare' => 'LIKE',
				),
				array(
					'key' => 'post_status',  // Replace with the actual post content meta key
					'value' => ['Publish', 'Future', 'Draft', 'Pending', 'Private', 'Trash', 'Auto-Draft', 'Inherit',],  // ['publish', 'inherit', 'draft'],
					'compare' => 'IN',
				),* /
	array(
		'key' => 'id',  // Replace with the actual post content meta key
		'value' => [62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73],  // ['publish', 'inherit', 'draft'],
		'compare' => 'IN',
	),
	),
 */



	/*
	'tax_query' => array(
		array(
			'taxonomy' => 'language',
			'field'    => 'slug',
			'terms'    => array( 'de', 'en', 'fr' , 'it' ),
			'operator' => 'IN',
		)
	),
	'meta_query' => array(
		'relation' => 'AND',
		array(
			'key' => 'post_title',  // Replace with the actual post title meta key
			'value' => 'bkh-', // $attributes['type'],
			'compare' => 'LIKE',
		),
		array(
			'key' => 'post_status',  // Replace with the actual post content meta key
			'value' => ['Publish', 'Future', 'Draft', 'Pending', 'Private', 'Trash', 'Auto-Draft', 'Inherit',],  // ['publish', 'inherit', 'draft'],
			'compare' => 'IN',
		),
	),
	*/
