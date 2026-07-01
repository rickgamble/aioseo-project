<?php
/**
 * Typed options wrapper.
 *
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Common\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads/writes plugin settings through a single option row with defaults
 * and an in-request cache. Always go through this — never raw get_option().
 */
class Options {

	/**
	 * The wp_options key that stores all plugin settings as one array.
	 */
	const OPTION_KEY = 'aioseo_project_options';

	/**
	 * In-request cache of the merged options array.
	 *
	 * @var array|null
	 */
	private $cache = null;

	/**
	 * Default values. New settings must be added here so reads stay consistent.
	 *
	 * @return array
	 */
	public function defaults() {
		return array(
			'version'          => AIOSEO_PROJECT_VERSION,
			'separator'        => '-',
			'home_title'       => '%site_title% %separator% %tagline%',
			'home_description' => '',
			'noindex_search'   => true,
		);
	}

	/**
	 * Get a single setting.
	 *
	 * @param string $key     Setting key.
	 * @param mixed  $default Fallback when the key is absent.
	 * @return mixed
	 */
	public function get( $key, $default = null ) {
		$all = $this->all();

		return array_key_exists( $key, $all ) ? $all[ $key ] : $default;
	}

	/**
	 * Get all settings, merged over defaults.
	 *
	 * @return array
	 */
	public function all() {
		if ( null === $this->cache ) {
			$stored      = get_option( self::OPTION_KEY, array() );
			$this->cache = wp_parse_args( is_array( $stored ) ? $stored : array(), $this->defaults() );
		}

		return $this->cache;
	}

	/**
	 * Update a single setting and persist.
	 *
	 * @param string $key   Setting key.
	 * @param mixed  $value New value.
	 * @return void
	 */
	public function set( $key, $value ) {
		$all         = $this->all();
		$all[ $key ] = $value;
		$this->replace( $all );
	}

	/**
	 * Replace the entire options array and persist.
	 *
	 * @param array $values Full settings array (unknown keys are dropped against defaults).
	 * @return void
	 */
	public function replace( array $values ) {
		$merged      = wp_parse_args( $values, $this->defaults() );
		$this->cache = $merged;
		update_option( self::OPTION_KEY, $merged );
	}
}
