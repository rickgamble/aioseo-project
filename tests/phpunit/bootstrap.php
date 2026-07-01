<?php
/**
 * PHPUnit bootstrap.
 *
 * Loads the WordPress test suite when WP_TESTS_DIR (or WP_PHPUNIT__DIR) is set,
 * then loads this plugin. Point WP_TESTS_DIR at a wordpress-develop checkout's
 * tests/phpunit/ directory (see https://make.wordpress.org/core/handbook/testing/automated-testing/).
 *
 * @package AIOSEOProject
 */

$_tests_dir = getenv( 'WP_TESTS_DIR' ) ?: getenv( 'WP_PHPUNIT__DIR' );

if ( ! $_tests_dir || ! file_exists( $_tests_dir . '/includes/functions.php' ) ) {
	fwrite( STDERR, "Could not find the WordPress test suite. Set WP_TESTS_DIR.\n" );
	exit( 1 );
}

require_once $_tests_dir . '/includes/functions.php';

// Load this plugin before WordPress finishes booting.
tests_add_filter(
	'muplugins_loaded',
	static function () {
		require dirname( __DIR__, 2 ) . '/aioseo-project.php';
	}
);

require $_tests_dir . '/includes/bootstrap.php';
