<?php
/**
 * Front-end SEO output.
 *
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Frontend;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generates SEO output on public requests (meta tags today; schema/sitemaps
 * are the natural extension points). This is entirely separate from the admin
 * Vue apps — it runs on the front end for anonymous visitors.
 */
class Frontend {

	/**
	 * Hook the head output. Runs on public requests only.
	 */
	public function __construct() {
		if ( is_admin() ) {
			return;
		}

		add_action( 'wp_head', array( $this, 'output_meta' ), 1 );
	}

	/**
	 * Print the meta description tag.
	 *
	 * @return void
	 */
	public function output_meta() {
		$description = $this->description();
		if ( '' === $description ) {
			return;
		}

		printf(
			'<meta name="description" content="%s" />' . "\n",
			esc_attr( $description )
		);
	}

	/**
	 * Resolve the description for the current request. Front page falls back to
	 * the configured home description; other contexts can be added here.
	 *
	 * @return string
	 */
	private function description() {
		if ( is_front_page() ) {
			return (string) aioseo_project()->options->get( 'home_description', '' );
		}

		if ( is_singular() ) {
			return wp_strip_all_tags( get_the_excerpt() );
		}

		return '';
	}
}
