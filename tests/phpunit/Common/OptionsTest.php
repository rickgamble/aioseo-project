<?php
/**
 * @package AIOSEOProject
 */

namespace AIOSEOProject\Tests\Common;

use AIOSEOProject\Common\Options\Options;
use WP_UnitTestCase;

/**
 * Covers the options wrapper defaults + persistence round-trip.
 */
class OptionsTest extends WP_UnitTestCase {

	public function test_get_returns_default_when_unset() {
		$options = new Options();
		$this->assertSame( '-', $options->get( 'separator' ) );
	}

	public function test_set_persists_and_merges_over_defaults() {
		$options = new Options();
		$options->set( 'separator', '|' );

		$fresh = new Options();
		$this->assertSame( '|', $fresh->get( 'separator' ) );
		// Unset keys still resolve to their defaults.
		$this->assertTrue( $fresh->get( 'noindex_search' ) );
	}
}
