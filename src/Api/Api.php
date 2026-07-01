<?php
/**
 * REST API subsystem.
 *
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Api;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers REST routes the Vue admin talks to.
 *
 * Route contracts must stay in sync with the frontend store
 * (src/vue/settings/store.js). Changing a route means updating both sides.
 */
class Api {

	/**
	 * REST namespace (also used by the admin enqueue to build the base URL).
	 */
	const NAMESPACE = 'aioseo-project/v1';

	/**
	 * Hook route registration.
	 */
	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register the settings read/write endpoints.
	 *
	 * @return void
	 */
	public function register_routes() {
		register_rest_route(
			self::NAMESPACE,
			'/settings',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_settings' ),
					'permission_callback' => array( $this, 'can_manage' ),
				),
				array(
					'methods'             => \WP_REST_Server::EDITABLE,
					'callback'            => array( $this, 'update_settings' ),
					'permission_callback' => array( $this, 'can_manage' ),
				),
			)
		);
	}

	/**
	 * Only administrators may read/write settings.
	 *
	 * @return bool
	 */
	public function can_manage() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * GET /settings — return the current options.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_settings() {
		return rest_ensure_response( aioseo_project()->options->all() );
	}

	/**
	 * POST /settings — persist submitted options.
	 *
	 * @param \WP_REST_Request $request Incoming request.
	 * @return \WP_REST_Response
	 */
	public function update_settings( \WP_REST_Request $request ) {
		$incoming = (array) $request->get_json_params();
		$clean    = array();

		foreach ( $incoming as $key => $value ) {
			$key           = sanitize_key( $key );
			$clean[ $key ] = is_bool( $value ) ? $value : sanitize_text_field( (string) $value );
		}

		aioseo_project()->options->replace( $clean );

		return rest_ensure_response( aioseo_project()->options->all() );
	}
}
