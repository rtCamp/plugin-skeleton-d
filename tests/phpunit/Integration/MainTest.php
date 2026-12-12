<?php
/**
 * Integration tests for Main.
 *
 * @package rtCamp\Plugin_Skeleton_D\Tests\Integration
 */

declare( strict_types = 1 );

namespace rtCamp\Plugin_Skeleton_D\Tests\Integration;

use PHPUnit\Framework\Attributes\CoversClass;
use rtCamp\Plugin_Skeleton_D\Main;
use rtCamp\Plugin_Skeleton_D\Tests\TestCase;

/**
 * Class - MainTest
 */
#[CoversClass( \rtCamp\Plugin_Skeleton_D\Main::class )]
class MainTest extends TestCase {
	/**
	 * Reset the Main singleton instance.
	 */
	private function reset_main_instance(): void {
		$ref  = new \ReflectionClass( Main::class );
		$prop = $ref->getProperty( 'instance' );
		$prop->setValue( null, null );
	}

	/**
	 * Clean up after each test.
	 */
	protected function tearDown(): void {
		remove_all_actions( 'init' );
		remove_all_actions( 'admin_enqueue_scripts' );

		parent::tearDown();
	}

	/**
	 * Test that get_instance returns the same singleton instance.
	 */
	public function test_get_instance_returns_singleton(): void {
		$this->reset_main_instance();
		$a = Main::get_instance();
		$b = Main::get_instance();
		$this->assertSame( $a, $b );
	}
}
