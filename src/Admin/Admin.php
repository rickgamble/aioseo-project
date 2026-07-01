<?php
/**
 * Admin subsystem: menu pages + Vue asset enqueue.
 *
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the admin menu and mounts the Vue apps.
 */
class Admin {

	/**
	 * Menu slug for the top-level settings page.
	 */
	const MENU_SLUG = 'aioseo-project';

	/**
	 * Hook everything on construction.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register the top-level admin page. The page body is just a mount node;
	 * Vue takes over from there.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_menu_page(
			__( 'AIOSEO Project', 'aioseo-project' ),
			__( 'AIOSEO Project', 'aioseo-project' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_page' ),
			'dashicons-search'
		);
	}

	/**
	 * Output the SPA mount point.
	 *
	 * @return void
	 */
	public function render_page() {
		echo '<div class="wrap"><div id="aioseo-project-app"></div></div>';
	}

	/**
	 * Enqueue the built Vue bundle only on our screen, and hand the app its
	 * bootstrap data (REST root + nonce) via wp_localize_script.
	 *
	 * @param string $hook Current admin page hook suffix.
	 * @return void
	 */
	public function enqueue_assets( $hook ) {
		if ( 'toplevel_page_' . self::MENU_SLUG !== $hook ) {
			return;
		}

		$script = AIOSEO_PROJECT_DIR . 'dist/settings.js';
		if ( ! is_readable( $script ) ) {
			return;
		}

		wp_enqueue_script(
			'aioseo-project-settings',
			AIOSEO_PROJECT_URL . 'dist/settings.js',
			array(),
			AIOSEO_PROJECT_VERSION,
			true
		);

		$style = AIOSEO_PROJECT_DIR . 'dist/settings.css';
		if ( is_readable( $style ) ) {
			wp_enqueue_style(
				'aioseo-project-settings',
				AIOSEO_PROJECT_URL . 'dist/settings.css',
				array(),
				AIOSEO_PROJECT_VERSION
			);
		}

		wp_localize_script(
			'aioseo-project-settings',
			'aioseoProject',
			array(
				'restUrl' => esc_url_raw( rest_url( \AIOSEOProject\Api\Api::NAMESPACE ) ),
				'nonce'   => wp_create_nonce( 'wp_rest' ),
			)
		);
	}
}
