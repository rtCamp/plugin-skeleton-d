<?php
/**
 * Plugin setup: activation, deactivation, and textdomain.
 *
 * @package rtCamp\Plugin_Skeleton_D\Core
 */

declare( strict_types = 1 );

namespace rtCamp\Plugin_Skeleton_D\Core;

use rtCamp\Plugin_Skeleton_D\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class - PluginSetup
 */
final class PluginSetup implements Registrable {
	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		register_activation_hook( PLUGIN_SKELETON_D_FILE, [ $this, 'activate' ] );
		register_deactivation_hook( PLUGIN_SKELETON_D_FILE, [ $this, 'deactivate' ] );

		add_action( 'init', [ $this, 'load_textdomain' ] );
	}

	/**
	 * Runs on successful plugin activation.
	 */
	public function activate(): void {
		update_option( 'plugin_skeleton_d_version', PLUGIN_SKELETON_D_VERSION );
	}

	/**
	 * Runs on successful plugin deactivation.
	 *
	 * For uninstall-time cleanup, use the root `uninstall.php` file instead.
	 */
	public function deactivate(): void {
		// Undo what activate() set up that should not outlive an inactive plugin, e.g. scheduled events.
	}

	/**
	 * Points WordPress at the bundled translations.
	 *
	 * WordPress doesn't read `Domain Path` that are loaded indirectly (a must-use loader, a Composer dependency).
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'plugin-skeleton-d',
			false,
			dirname( plugin_basename( PLUGIN_SKELETON_D_FILE ) ) . '/languages'
		);
	}
}
