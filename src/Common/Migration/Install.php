<?php
/**
 * Activation / deactivation + migrations runner.
 *
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Common\Migration;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles plugin activation, deactivation, and version-driven upgrades.
 */
class Install {

	/**
	 * Option key tracking the installed DB/schema version.
	 */
	const DB_VERSION_KEY = 'aioseo_project_db_version';

	/**
	 * Runs on plugin activation. Seeds defaults and runs any pending migrations.
	 *
	 * @return void
	 */
	public static function activate() {
		self::maybe_migrate();
		flush_rewrite_rules();
	}

	/**
	 * Runs on plugin deactivation. Keep this side-effect free besides cleanup
	 * that must not persist while inactive (e.g. rewrite rules, scheduled events).
	 *
	 * @return void
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Compares stored DB version to the current plugin version and runs
	 * incremental upgrade routines. Call this on activation and on upgrade.
	 *
	 * @return void
	 */
	public static function maybe_migrate() {
		$installed = get_option( self::DB_VERSION_KEY, '0.0.0' );

		if ( version_compare( $installed, AIOSEO_PROJECT_VERSION, '>=' ) ) {
			return;
		}

		// Ensure default options exist without clobbering existing values.
		$options = new \AIOSEOProject\Common\Options\Options();
		$options->replace( $options->all() );

		// Add version-specific migration steps here, e.g.:
		// if ( version_compare( $installed, '1.1.0', '<' ) ) { ... }

		update_option( self::DB_VERSION_KEY, AIOSEO_PROJECT_VERSION );
	}
}
