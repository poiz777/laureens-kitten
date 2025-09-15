<?php
  /**
   * @package cs_cats_gala
   * @version 1.0.0
   */
  /*
  Plugin Name: CS Cats Gala
  Plugin URI: http://campbellsolutionz.ch/wp-plugins/cs-cats-gala/
  Description: Custom Plugin for rendering a collection of <cite>Kitty Cats</cite> within a Grids as a Gallery. Click on each Cat Thumbnail renders a Light-Box with Bigger Pix, Cat's Details, Comments, Ratings, Likes, etc.
  Author: Poiz Campbell
  Version: 1.0.0
  Author URI: http://poiz.me/
  Requires at least: 5.0
  Tested up to: 5.4
  Requires PHP: 7.0
  License: GNU General Public License v2 or later
  License URI: http://www.gnu.org/licenses/gpl-2.0.html
  Text Domain: csk
  */

// Do not load directly.  ABSPATH
  if ( ! defined( 'WPINC' ) ) {
    die();
  }

	function renderCsCatsGala($attributes, $content, $tag){
		$showPaginator = !!$attributes['pagination'] ? 'TRUE' : 'FALSE';
		$combo = [
			'attributes' => $attributes,
			'content' => $content,
			'tag' => $tag,
			'action' => ['status' => 'We are inside SHORT-CODE RENDERER!!!'],
		];
		// wp_send_json( $combo );
		// var_dump(['status' => 'We are inside SHORT-CODE RENDERER!!!']);
		// wp_send_json(['status' => 'We are inside SHORT-CODE RENDERER!!!']);
		// wp_send_json($attributes, $content, $tag);
		
		echo "<div>
						<h3>
							<strong style='color: red'>RENDERING SHORTCODE WITH ATTRIBUTES.</strong><BR />
							<span>PID: {$attributes['pid']}</span><br />
							<span>ITEMS PER PAGE: {$attributes['ppp']}</span><br />
							<span>ALLOW PAGINATION: {$showPaginator}</span><br />
						</h3>
				  </div>";
	}

	function cs_initialize_cats_gala(){
		add_shortcode('cs_cats_gala', 'renderCsCatsGala');
	}
	
	add_action('init', 'cs_initialize_cats_gala');
	// wp_enqueue_script('');
