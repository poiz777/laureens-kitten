<?php


  $GLOBALS['CSS_DIR'] = get_stylesheet_directory();
  $GLOBALS['CSS_DIR_URI'] = get_stylesheet_directory_uri();
  $GLOBALS['CSS_URI'] = get_stylesheet_uri();


  // include_once($GLOBALS['CSS_DIR'] . '/inc/theme-options.php');
  /**
   * Add Theme Support
   * @return void
   */
  function csk_theme_support() {
    // add_theme_support( 'custom-logo', array('height' => 480, 'width'  => 720,));
    add_theme_support( 'custom-logo');
    add_theme_support( 'title-tag');
    add_theme_support( 'post-thumbnails');
    add_theme_support( 'home-featured', 680, 400, array('center', 'center'));
    add_theme_support( 'automatic-feed-links');
    register_nav_menus([
      'primary' => __('Primary Menu', 'csk')
    ]);
  }

  /**
   * Enqueue all relevant CSS Files
   * @return void
   */
  function csk_enqueue_styles() {
	  $cssOverridesFileLocation = $GLOBALS['CSS_DIR'] .  '/assets/css/overrides.css';
    wp_enqueue_style('font_awesome', $GLOBALS['CSS_DIR_URI'] .  '/assets/css/fontawesome-all.min.css', [], '4.7');
    wp_enqueue_style('csk_styles_primary', $GLOBALS['CSS_DIR_URI'] .  '/assets/css/main.css', [], '1.0.0');
    wp_enqueue_style('csk_styles_overrides', $GLOBALS['CSS_DIR_URI'] .  '/assets/css/overrides.css', [],  filemtime($cssOverridesFileLocation));
  }

  /**
   * Enqueue all relevant JavaScript Files
   * @return void
   */
  function csk_enqueue_scripts() {
    $mainJsFileLocation = $GLOBALS['CSS_DIR'] .  '/assets/js/main.js';
    $extrasJsFileLocation = $GLOBALS['CSS_DIR'] .  '/assets/js/extras.js';
    wp_enqueue_script('jquery');
    wp_enqueue_script('csk_dropotron', $GLOBALS['CSS_DIR_URI'] .  '/assets/js/jquery.dropotron.min.js', ['jquery'], '1.0', true);
    wp_enqueue_script('csk_browser', $GLOBALS['CSS_DIR_URI'] .  '/assets/js/browser.min.js', ['jquery'], '1.0', true);
    wp_enqueue_script('csk_breakpoints', $GLOBALS['CSS_DIR_URI'] .  '/assets/js/breakpoints.min.js', ['jquery'], '1.0', true);
    wp_enqueue_script('csk_utils', $GLOBALS['CSS_DIR_URI'] .  '/assets/js/util.js', ['jquery'], '1.0', true);
    wp_enqueue_script('csk_main', $GLOBALS['CSS_DIR_URI'] .  '/assets/js/main.js', ['jquery'], filemtime($mainJsFileLocation), true);
    wp_enqueue_script('csk_extras', $GLOBALS['CSS_DIR_URI'] .  '/assets/js/extras.js', ['jquery'], filemtime($extrasJsFileLocation), true);
  }

  function csk_widgets_init(){
    register_sidebar([
      'name' => __('Main Sidebar', 'csk'),
      'id' => 'main-sidebar',
      'description' => 'Primary Right Sidebar',
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget' => '</section>',
      'before_title' => '<h2 class="widget-title">',
      'after_title' => '</h2>',
    ]);
		
    register_sidebar([
      'name' => __('Search Widget', 'csk'),
      'id' => 'search-widget',
      'description' => 'Search Widget',
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget' => '</section>',
      'before_title' => '<h2 class="widget-title">',
      'after_title' => '</h2>',
    ]);

    register_sidebar([
      'name' => __('Left Footer Sidebar', 'csk'),
      'id' => 'footer-sidebar-left',
      'description' => 'Left Footer Sidebar',
      'before_widget' => '<section id="%1$s" class="widget col-3 col-6-narrower col-12-mobilep %2$s">',
      'after_widget' => '</section>',
      'before_title' => '<h3 class="widget-title">',
      'after_title' => '</h3>',
    ]);

    register_sidebar([
      'name' => __('Central Footer Sidebar', 'csk'),
      'id' => 'footer-sidebar-center',
      'description' => 'Central Footer Sidebar',
      'before_widget' => '<section id="%1$s" class="widget col-3 col-6-narrower col-12-mobilep %2$s">',
      'after_widget' => '</section>',
      'before_title' => '<h3 class="widget-title">',
      'after_title' => '</h3>',
    ]);

    register_sidebar([
      'name' => __('Right Footer Sidebar', 'csk'),
      'id' => 'footer-sidebar-right',
      'description' => 'Right Footer Sidebar',
      'before_widget' => '<section id="%1$s" class="widget col-6 col-12-narrower %2$s">',
      'after_widget' => '</section>',
      'before_title' => '<h3 class="widget-title">',
      'after_title' => '</h3>',
    ]);

    register_sidebar([
      'name' => __('Social Links Footer Sidebar', 'csk'),
      'id' => 'footer-sidebar-social-links',
      'description' => 'Social Links Footer Sidebar',
      'before_widget' => '<section id="%1$s" class="widget">',
      'after_widget' => '</section>',
      'before_title' => '<h3 class="widget-title">',
      'after_title' => '</h3>',
    ]);

    register_sidebar([
      'name' => __('Copyright Footer Sidebar', 'csk'),
      'id' => 'footer-sidebar-copyright',
      'description' => 'Copyright Footer Sidebar',
      'before_widget' => '<div id="%1$s" class="copyright widget">',
      'after_widget' => '</div>',
      'before_title' => '<h3 class="widget-title">',
      'after_title' => '</h3>',
    ]);
  }

  function csk_register_post_type() {
    $args = [
      'label'               => esc_html__( 'Cat Breeds', 'csk' ),
      'labels'              => [
        'menu_name'          => esc_html__( 'Cat Breeds', 'csk' ),
        'name_admin_bar'     => esc_html__( 'Cat Breed', 'csk' ),
        'add_new'            => esc_html__( 'Add Cat Breed', 'csk' ),
        'add_new_item'       => esc_html__( 'Add new Cat Breed', 'csk' ),
        'new_item'           => esc_html__( 'New Cat Breed', 'csk' ),
        'edit_item'          => esc_html__( 'Edit Cat Breed', 'csk' ),
        'view_item'          => esc_html__( 'View Cat Breed', 'csk' ),
        'update_item'        => esc_html__( 'View Cat Breed', 'csk' ),
        'all_items'          => esc_html__( 'All Cat Breeds', 'csk' ),
        'search_items'       => esc_html__( 'Search Cat Breeds', 'csk' ),
        'parent_item_colon'  => esc_html__( 'Parent Cat Breed', 'csk' ),
        'not_found'          => esc_html__( 'No Cat Breeds found', 'csk' ),
        'not_found_in_trash' => esc_html__( 'No Cat Breeds found in Trash', 'csk' ),
        'name'               => esc_html__( 'Cat Breeds', 'csk' ),
        'singular_name'      => esc_html__( 'Cat Breed', 'csk' ),
      ],
      'public'              => true,
      'exclude_from_search' => false,
      'publicly_queryable'  => true,
      'show_ui'             => true,
      'show_in_nav_menus'   => true,
      'show_in_admin_bar'   => true,
      'show_in_rest'        => true,
      'capability_type'     => 'post',
      'hierarchical'        => false,
      'has_archive'         => true,
      'query_var'           => true,
      'can_export'          => true,
      'rewrite_no_front'    => false,
      'show_in_menu'        => true,
      'menu_position'       => 5,
      'rest_base'           => 'cat-breed',
      'menu_icon'           => 'dashicons-heart',
      'supports'            => [
        'title',
        'editor',
        'thumbnail',
        'custom-fields',
        'page-attributes',
        'comments',
        'post-formats',
        'revisions',
        'author',
        'slug',

        'template',
        'parent',
        'status',
      ],
      /*
       * 'title',
 *                                                         'editor', 'comments', 'revisions', 'trackbacks', 'author', 'excerpt',
 *                                                         'page-attributes', 'thumbnail', 'custom-fields', and 'post-formats'
       */
      'taxonomies'          => [
        'category',
        'post_tag',
      ],
      'rewrite'             => true
    ];

    register_post_type( 'cat-breed', $args );
  }


  add_action( 'init', 'csk_register_post_type' );
  add_action('wp_enqueue_scripts', 'csk_enqueue_styles', 32);
  add_action('wp_enqueue_scripts', 'csk_enqueue_scripts', 33);
  add_action('after_setup_theme', 'csk_theme_support', 33);
  add_action('widgets_init', 'csk_widgets_init', 20);

  // USE THIS TO RENDER THE TOP/MAIN MENU-POST EG: BKH KATZEN(ONLY) - SHOW GALLERY THERE:
  add_filter( 'single_template', function( $template ) {
    global $post;
    if ( $post->post_type === 'cat-breed' ) {
      $locate_template = locate_template( "single-cat-breed-{$post->post_name}.php" );
      if ( ! empty( $locate_template ) ) {
        $template = $locate_template;
      }
    }
    return $template;
  } );