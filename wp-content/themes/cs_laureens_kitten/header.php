<!DOCTYPE HTML>

<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset');?>"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no"/>
  <?php wp_head(); ?>
</head>
<body <?php body_class(['is-preload', 'cs-root', 'cs-main']) ?>  id="cs-root">
<main class="cs-root-container">

    <!-- TOP HEADER SECTION -->
    <header class="cs-main-header">
        <nav aria-labelledby="nav--home nav--about nav--bkh nav--birma nav--castrated nav--info nav--contact"
             class="cs-nav cs-nav--desktop">
            <div class="cs-title-bar" id="cs-title-bar">
                <a class="toggle" href="">
                    <span class="title">Laureen's Kitties <em> - mit ❤️ von Laureen</em></span>
                </a>
                <span class="cs-mobile-trigger" id="cs-mobile-trigger">
									<svg class="cs-mobile-trigger--icon" id="cs-mobile-trigger--icon" viewBox="0 0 96 120" x="0px"
					                     xmlns="http://www.w3.org/2000/svg" y="0px">
										<g class="cs-mobile-trigger-graphics" fill="#FFFFFF" style="width: 24px;">
											<rect class="cs-mobile-trigger-rect" height="8" width="96" y="14"/>
											<rect class="cs-mobile-trigger-rect" height="8" width="96" y="44"/>
											<rect class="cs-mobile-trigger-rect" height="8" width="96" y="74"/>
										</g>
									</svg>
								</span>
            </div>
            <!-- NAVIGATION  -->
            <?php
                wp_nav_menu([
                    'theme_locations' => 'primary',
                    'container'       => '',
                    'menu_class'      => 'cs-nav-list',
                    'menu'            => 'cs-nav-list-item',
                    'before'          => '', // '<li class="cs-nav-list-item">'
                    'after'           => '',   // '</li>'
                    'link_before'     => '<span class="cs-nav-link-text">',
                    'link_after'      => '</span>',
                    'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                ]);
          /*

          $defaults = array(
              'menu'                 => '',
              'container'            => 'div',
              'container_class'      => '',
              'container_id'         => '',
              'container_aria_label' => '',
              'menu_class'           => 'menu',
              'menu_id'              => '',
              'echo'                 => true,
              'fallback_cb'          => 'wp_page_menu',
              'before'               => '',
              'after'                => '',
              'link_before'          => '',
              'link_after'           => '',
              'items_wrap'           => '<ul id="%1$s" class="%2$s">%3$s</ul>',
              'item_spacing'         => 'preserve',
              'depth'                => 0,
              'walker'               => '',
              'theme_location'       => '',
          );
         */
	            $translations = pll_the_languages( array( 'raw' => 1 ) );
	            // var_dump($translations);

            ?>
	        
	        <div>
		        <?php
			        include_once (__DIR__ . '/helpers/helper_functions.php');
			        $translations     = pll_the_languages( [ 'raw' => 1 ] );
			        $languageSwitcher = buildMenuSwitcher( $translations, false);
			        echo $languageSwitcher;
		        ?>
	        </div>
	        
        </nav>

    </header>
    <div id="page-wrapper">

      <!-- Header -->
      <div id="header">

        <!-- Logo -->
        <!--
        < ?php
          $site_title = get_bloginfo( 'name' );
          $site_url = network_site_url( '/' );
          $site_description = get_bloginfo( 'description' );
          $site_slogan = get_option('site_slogan', __('mit ❤️ von Laureen'))
        ? >
        < ?php the_custom_logo(); ? >
        <h1 class="logo-title">
          <a href="< ?php echo $site_url; ? >" id="logo">< ?php echo $site_title; ?> - <em>< ?php echo $site_slogan; ?></em></a>
            <ul style="display: inline-flex;margin-left: 2rem;list-style: none;">
              < ?php pll_the_languages([
                    'echo' => 1,
                    'dropdown' => 0,
                    'show_flags' => 1,
                    'show_names' => 0,

                ]); ? >
            </ul>
        </h1>
          -->
        <!-- SEARCH WIDGET SECTION -->
          <?php /*get_sidebar('search')*/ ?>

      </div>
  <!-- HEADER ENDS HERE -->