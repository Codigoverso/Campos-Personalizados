<?php
/**
 * Plugin Name: Campos Personalizados
 * Plugin URI: https://codigoverso.es/campos-personalizados
 * Description: Una solución completa de campos personalizados para WordPress, similar a Advanced Custom Fields. Crea y gestiona campos personalizados con una interfaz intuitiva.
 * Version: 1.0.0
 * Author: Alejandro Gimeno Martin
 * Author URI: https://codigoverso.es
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: campos-personalizados
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Security check
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Plugin constants
define( 'CPM_VERSION', '1.0.0' );
define( 'CPM_PLUGIN_FILE', __FILE__ );
define( 'CPM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CPM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CPM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Autoloader
spl_autoload_register( function ( $class ) {
	// Check if class is in our namespace
	if ( strpos( $class, 'CPM_' ) !== 0 ) {
		return;
	}

	// Convert class name to file path base
	$base = strtolower( str_replace( '_', '-', $class ) ); // e.g., cpm-field-image

	if ( strpos( $class, 'CPM_Field_' ) === 0 ) {
		// Fields live under includes/fields and include the full class name in the file
		$file_path = CPM_PLUGIN_DIR . 'includes/fields/class-' . $base . '.php'; // class-cpm-field-image.php
	} else {
		// Core classes live under includes and use class-cpm-*.php without the CPM_ prefix in base
		$class_file = str_replace( '_', '-', strtolower( substr( $class, 4 ) ) );
		$file_path  = CPM_PLUGIN_DIR . 'includes/class-' . $class_file . '.php';
	}

	if ( file_exists( $file_path ) ) {
		require_once $file_path;
	}
} );

// Include main class
require_once CPM_PLUGIN_DIR . 'includes/class-cpm.php';

/**
 * Initialize the plugin
 */
function cpm_init() {
	return CPM::instance();
}

// Initialize plugin after WordPress is loaded
add_action( 'plugins_loaded', 'cpm_init' );

/**
 * Activation hook
 */
register_activation_hook( __FILE__, function() {
	require_once CPM_PLUGIN_DIR . 'includes/class-cpm-activator.php';
	CPM_Activator::activate();
} );

/**
 * Deactivation hook
 */
register_deactivation_hook( __FILE__, function() {
	require_once CPM_PLUGIN_DIR . 'includes/class-cpm-deactivator.php';
	CPM_Deactivator::deactivate();
} );
