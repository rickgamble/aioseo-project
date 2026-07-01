<?php
/**
 * Plugin Name: AIOSEO Project
 * Description: An AIOSEO-style SEO plugin scaffold (PHP backend + Vue admin).
 * Version:     1.0.0
 * Author:      AIOSEO Project
 * Text Domain: aioseo-project
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires at least: 6.0
 *
 * @package AIOSEOProject
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Core constants. Everything else derives from these.
define( 'AIOSEO_PROJECT_VERSION', '1.0.0' );
define( 'AIOSEO_PROJECT_FILE', __FILE__ );
define( 'AIOSEO_PROJECT_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIOSEO_PROJECT_URL', plugin_dir_url( __FILE__ ) );

// Composer autoloader (PSR-4). Fails loudly during development if missing.
$aioseo_project_autoload = AIOSEO_PROJECT_DIR . 'vendor/autoload.php';
if ( ! is_readable( $aioseo_project_autoload ) ) {
	add_action(
		'admin_notices',
		static function () {
			echo '<div class="notice notice-error"><p>';
			echo esc_html__( 'AIOSEO Project: run "composer install" to generate the autoloader.', 'aioseo-project' );
			echo '</p></div>';
		}
	);
	return;
}
require $aioseo_project_autoload;

/**
 * Global accessor for the service container.
 *
 * This is the single entry point into the plugin. Every subsystem hangs off
 * the returned instance (e.g. aioseo_project()->options, ->admin, ->api).
 *
 * @return \AIOSEOProject\Common\Main
 */
function aioseo_project() {
	return \AIOSEOProject\Common\Main::instance();
}

// Activation / deactivation. Migrations run from within the installer.
register_activation_hook( __FILE__, array( \AIOSEOProject\Common\Migration\Install::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( \AIOSEOProject\Common\Migration\Install::class, 'deactivate' ) );

// Boot the container once WordPress and all plugins are loaded.
add_action( 'plugins_loaded', 'aioseo_project', 5 );
