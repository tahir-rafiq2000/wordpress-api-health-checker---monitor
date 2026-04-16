<?php
/**
 * Plugin Name: API Health Checker & Monitor
 * Plugin URI:  https://github.com/example/api-health-checker
 * Description: Monitors external API endpoints and alerts if they go down.
 * Version:     1.0.0
 * Author:      WP Developer
 * Author URI:  https://github.com/wp-developer
 * License:     GPL2
 * Text Domain: api-health-checker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define constants.
define( 'AHC_VERSION', '1.0.0' );
define( 'AHC_PATH', plugin_dir_path( __FILE__ ) );
define( 'AHC_URL', plugin_dir_url( __FILE__ ) );

// Autoload classes.
if ( file_exists( AHC_PATH . 'vendor/autoload.php' ) ) {
	require_once AHC_PATH . 'vendor/autoload.php';
} else {
	// Fallback autoloader if composer is not used.
	spl_autoload_register( function ( $class ) {
		$prefix   = 'APIHealthChecker\\';
		$base_dir = AHC_PATH . 'includes/';

		$len = strlen( $prefix );
		if ( strncmp( $prefix, $class, $len ) !== 0 ) {
			return;
		}

		$relative_class = substr( $class, $len );
		$file           = $base_dir . 'class-' . strtolower( str_replace( [ '\\', '_' ], [ '/', '-' ], $relative_class ) ) . '.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	} );
}

/**
 * Initialize the plugin.
 */
function run_api_health_checker() {
	$plugin = new \APIHealthChecker\Main();
	$plugin->init();
}

run_api_health_checker();
