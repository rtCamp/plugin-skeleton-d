<?php
/**
 * Integration tests for PluginSetup class.
 *
 * @package rtCamp\Plugin_Skeleton_D\Tests\Integration\Core
 */

declare( strict_types = 1 );

namespace rtCamp\Plugin_Skeleton_D\Tests\Integration\Core;

use PHPUnit\Framework\Attributes\CoversClass;
use rtCamp\Plugin_Skeleton_D\Core\PluginSetup;
use rtCamp\Plugin_Skeleton_D\Tests\TestCase;

/**
 * Class - PluginSetupTest
 */
#[CoversClass( \rtCamp\Plugin_Skeleton_D\Core\PluginSetup::class )]
class PluginSetupTest extends TestCase {
	/**
	 * Test that register_hooks() wires activation, deactivation and the textdomain.
	 */
	public function test_register_hooks(): void {
		$setup    = new PluginSetup();
		$basename = plugin_basename( PLUGIN_SKELETON_D_FILE );

		$setup->register_hooks();

		$this->assertSame( 10, has_action( 'activate_' . $basename, [ $setup, 'activate' ] ) );
		$this->assertSame( 10, has_action( 'deactivate_' . $basename, [ $setup, 'deactivate' ] ) );
		$this->assertSame( 10, has_action( 'init', [ $setup, 'load_textdomain' ] ) );
	}

	/**
	 * Test that activate() sets the version option.
	 */
	public function test_activate_sets_version_option(): void {
		( new PluginSetup() )->activate();

		$this->assertSame( PLUGIN_SKELETON_D_VERSION, get_option( 'plugin_skeleton_d_version' ) );
	}

	/**
	 * Test that load_textdomain() registers the bundled languages directory.
	 */
	public function test_load_textdomain_registers_languages_directory(): void {
		global $wp_textdomain_registry;

		( new PluginSetup() )->load_textdomain();

		$this->assertSame(
			PLUGIN_SKELETON_D_PATH . 'languages/',
			$wp_textdomain_registry->get( 'plugin-skeleton-d', 'de_DE' )
		);
	}
}
