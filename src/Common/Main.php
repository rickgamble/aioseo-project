<?php
/**
 * The service container / bootstrap.
 *
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Common;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Singleton service container. Lazy-loads and wires subsystems.
 *
 * Access via the global aioseo_project() helper — never instantiate directly.
 */
final class Main {

	/**
	 * The single instance.
	 *
	 * @var Main|null
	 */
	private static $instance = null;

	/**
	 * Options wrapper.
	 *
	 * @var \AIOSEOProject\Common\Options\Options
	 */
	public $options;

	/**
	 * Admin subsystem (only loaded in wp-admin).
	 *
	 * @var \AIOSEOProject\Admin\Admin|null
	 */
	public $admin = null;

	/**
	 * REST API subsystem.
	 *
	 * @var \AIOSEOProject\Api\Api
	 */
	public $api;

	/**
	 * Front-end SEO output (meta, schema, sitemaps).
	 *
	 * @var \AIOSEOProject\Frontend\Frontend
	 */
	public $frontend;

	/**
	 * Get (and lazily create) the container.
	 *
	 * @return Main
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
			self::$instance->load();
		}

		return self::$instance;
	}

	/**
	 * Private constructor — use instance().
	 */
	private function __construct() {}

	/**
	 * Wire up subsystems. Order matters: options first, everything else reads it.
	 *
	 * @return void
	 */
	private function load() {
		$this->options  = new Options\Options();
		$this->api      = new \AIOSEOProject\Api\Api();
		$this->frontend = new \AIOSEOProject\Frontend\Frontend();

		if ( is_admin() ) {
			$this->admin = new \AIOSEOProject\Admin\Admin();
		}
	}
}
