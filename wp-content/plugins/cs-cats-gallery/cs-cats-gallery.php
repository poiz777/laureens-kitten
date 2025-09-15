<?php
/**
 * CS Cats Gallery
 *
 * @package       CSG
 * @author        Poiz Campbell
 * @license       gplv3-or-later
 * @version       1.0.0
 *
 * @wordpress-plugin
 * Plugin Name:   CS Cats Gallery
 * Plugin URI:    https://campbellsolutionz.ch
 * Description:   This is some demo short description...
 * Version:       1.0.0
 * Author:        Poiz Campbell
 * Author URI:    https://campbellsolutionz.ch
 * Text Domain:   cs_cg
 * Domain Path:   /languages
 * License:       GPLv3 or later
 * License URI:   https://www.gnu.org/licenses/gpl-3.0.html
 *
 * You should have received a copy of the GNU General Public License
 * along with CS Cats Gallery. If not, see <https://www.gnu.org/licenses/gpl-3.0.html/>.
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * HELPER COMMENT START
 *
 * This file contains the main information about the plugin.
 * It is used to register all components necessary to run the plugin.
 *
 * The comment above contains all information about the plugin
 * that are used by WordPress to differenciate the plugin and register it properly.
 * It also contains further PHPDocs parameter for a better documentation
 *
 * The function CSG() is the main function that you will be able to
 * use throughout your plugin to extend the logic. Further information
 * about that is available within the sub classes.
 *
 * HELPER COMMENT END
 */

// Plugin name
define( 'CSG_NAME',			'CS Cats Gallery' );

// Plugin version
define( 'CSG_VERSION',		'1.0.0' );

// Plugin Root File
define( 'CSG_PLUGIN_FILE',	__FILE__ );

// Plugin base
define( 'CSG_PLUGIN_BASE',	plugin_basename( CSG_PLUGIN_FILE ) );

// Plugin Folder Path
define( 'CSG_PLUGIN_DIR',	plugin_dir_path( CSG_PLUGIN_FILE ) );

// Plugin Folder URL
define( 'CSG_PLUGIN_URL',	plugin_dir_url( CSG_PLUGIN_FILE ) );

/**
 * Load the main class for the core functionality
 */
require_once CSG_PLUGIN_DIR . 'core/class-cs-cats-gallery.php';

/**
 * The main function to load the only instance
 * of our master class.
 *
 * @author  Poiz Campbell
 * @since   1.0.0
 * @return  object|Cs_Cats_Gallery
 */
function CSG() {
	return Cs_Cats_Gallery::instance();
}

CSG();
