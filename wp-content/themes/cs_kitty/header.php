<!DOCTYPE HTML>

<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset');?>"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no"/>
  <?php wp_head(); ?>
</head>
<body <?php body_class(['is-preload', 'cs-root', 'cs-main']) ?>  id="cs-root">
<div id="page-wrapper">

  <!-- Header -->
  <div id="header">

    <!-- Logo -->
    <?php
      $site_title = get_bloginfo( 'name' );
      $site_url = network_site_url( '/' );
      $site_description = get_bloginfo( 'description' );
      $site_slogan = get_option('site_slogan', __('mit ❤️ von Laureen'))
	    /**
	     
	     *   Optional array of arguments.
	     *
	     *   @type int    $dropdown               The list is displayed as dropdown if set to 1, defaults to 0.
	     *   @type int    $echo                   Echoes the list if set to 1, defaults to 1.
	     *   @type int    $hide_if_empty          Hides languages with no posts ( or pages ) if set to 1, defaults to 1.
	     *   @type int    $show_flags             Displays flags if set to 1, defaults to 0.
	     *   @type int    $show_names             Shows language names if set to 1, defaults to 1.
	     *   @type string $display_names_as       Whether to display the language name or its slug, valid options are 'slug' and 'name', defaults to name.
	     *   @type int    $force_home             Will always link to the homepage in the translated language if set to 1, defaults to 0.
	     *   @type int    $hide_if_no_translation Hides the link if there is no translation if set to 1, defaults to 0.
	     *   @type int    $hide_current           Hides the current language if set to 1, defaults to 0.
	     *   @type int    $post_id                Returns links to the translations of the post defined by post_id if set, defaults to not set.
	     *   @type int    $raw                    Return a raw array instead of html markup if set to 1, defaults to 0.
	     *   @type string $item_spacing           Whether to preserve or discard whitespace between list items, valid options are 'preserve' and 'discard', defaults to 'preserve'.
	     */
    ?>
    <?php the_custom_logo(); ?>
    <h1 class="logo-title">
      <!-- <a href="#" id="logo">Laureen's Kitties <em> - mit ❤️ von Laureen</em></a> -->
      <a href="<?php echo $site_url; ?>" id="logo"><?php echo $site_title; ?> - <em><?php echo $site_slogan; ?></em></a>
	    <ul style="display: inline-flex;margin-left: 2rem;list-style: none;">
		    <?php pll_the_languages([
			    'echo' => 1,
			    'dropdown' => 0,
			    'show_flags' => 1,
			    'show_names' => 0,
		    
		    ]); ?>
	    </ul>
    </h1>
    <!-- SEARCH WIDGET SECTION -->
	  <?php get_sidebar('search') ?>
	  <!--
    <section class="search-box">
      <form action="" class="search-form" id="search-form">
        <label for="search-field" class="search-label" id="search-label">
          <input type="text" class="search-field" id="search-field" placeholder="< ?php echo __('Search', 'csk'); ?>">
        </label>
        <button class="button search-btn" id="search-btn">Search</button>
      </form>
    </section>
	  -->
	  
    <!-- NAVIGATION  -->
    <nav id="nav">
      <?php wp_nav_menu([
          'theme_locations' => 'primary',
          'container' => '',
      ]) ?>
    </nav>

  </div>
  <!-- HEADER ENDS HERE -->