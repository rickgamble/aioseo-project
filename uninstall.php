<?php
/**
 * Runs when the plugin is deleted from wp-admin. Removes all persisted data.
 *
 * @package AIOSEOProject
 */

// Only run in the context of a real uninstall.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'aioseo_project_options' );
delete_option( 'aioseo_project_db_version' );
