<?php

/**
 * Plugin Name: Poiz Migrator
 * Plugin URI: https://duplicator.com/
 * Description: Migrate and backup a copy of your WordPress files and database. Duplicate and move a site from one location to another quickly.
 * Version: 1.5.13.1
 * Requires at least: 5.3
 * Tested up to: 6.8
 * Requires PHP: 7.4
 * Author: Poiz Campbell
 * Author URI: https://campbellsolutionz.ch/
 * Network: true
 * Text Domain: duplicator
 * License: GPLv2 or later
 *
 * Copyright 2025 Campbell Solutionz GmbH
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License, version 2, as
 * published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
 */

defined('ABSPATH') || exit;

// CHECK PHP VERSION
define('DUPLICATOR_LITE_PHP_MINIMUM_VERSION', '7.4');
define('DUPLICATOR_LITE_PHP_SUGGESTED_VERSION', '7.4');
require_once dirname(__FILE__) . "/src/Utils/DuplicatorPhpVersionCheck.php";
if (DuplicatorPhpVersionCheck::check(DUPLICATOR_LITE_PHP_MINIMUM_VERSION, DUPLICATOR_LITE_PHP_SUGGESTED_VERSION) === false) {
    return;
}
$currentPluginBootFile = __FILE__;

require_once dirname(__FILE__) . '/duplicator-main.php';

function AS_disable_plugin_updates( $value ) {
  //create an array of plugins you want to exclude from updates ( string composed by folder/main_file.php)
  $pluginsNotUpdatable = [
    'poiz_migrator/poiz_migrator.php',
    'duplicator/duplicator.php',
    // 'plugin2/plugin2.php'
  ];

  if ( isset($value) && is_object($value) ) {
    foreach ($pluginsNotUpdatable as $plugin) {
      if ( isset( $value->response[$plugin] ) ) {
        unset( $value->response[$plugin] );
      }
    }
  }
  return $value;
}
add_filter( 'site_transient_update_plugins', 'AS_disable_plugin_updates' );
