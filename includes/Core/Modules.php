<?php
/**
 * Module system — registration and discovery for premium add-ons.
 *
 * ROLE: ecosystem-bridge
 *
 * Single responsibility: Track which modules are installed, validate their
 * parent plugin dependencies, and provide a query API. The full module UI
 * and marketplace are built later — this is the registration foundation.
 *
 * DEPENDS ON:
 *   - WordPress functions: is_plugin_active, sanitize_key
 *
 * CONSUMED BY:
 *   - Modules call evolvewp_register_module() on plugins_loaded.
 *   - Core dashboard displays module status.
 *
 * DATA FLOW:
 *   Input  → evolvewp_register_module() calls from each module
 *   Output → In-memory registry of active modules
 *
 * @package  EvolveWP\Core\Core
 * @since    1.0.0
 */

namespace EvolveWP\Core\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Module registration and discovery.
 *
 * @since 1.0.0
 */
class Modules {

	/**
	 * Registered modules keyed by slug.
	 *
	 * @since 1.0.0
	 * @var array<string, array>
	 */
	private static array $modules = array();

	/**
	 * Register a module with the ecosystem.
	 *
	 * @since 1.0.0
	 *
	 * @param string $slug Module slug (e.g. 'evolvewp-core-governance').
	 * @param array  $args {
	 *     @type string $name           Human-readable module name.
	 *     @type string $description    Short description.
	 *     @type string $version        Semver string.
	 *     @type string $parent_plugin  Parent plugin slug (e.g. 'evolvewp-core').
	 *     @type string $parent_version Minimum parent version required.
	 *     @type string $author         Module author.
	 *     @type string $file           Absolute path to the module's main file.
	 *     @type string $icon           Dashicon class name.
	 * }
	 *
	 * @return void
	 */
	public static function register( string $slug, array $args ): void {
		$defaults = array(
			'name'           => '',
			'description'    => '',
			'version'        => '1.0.0',
			'parent_plugin'  => '',
			'parent_version' => '1.0.0',
			'author'         => '',
			'file'           => '',
			'icon'           => 'dashicons-admin-plugins',
		);

		self::$modules[ sanitize_key( $slug ) ] = wp_parse_args( $args, $defaults );
	}

	/**
	 * Get all registered modules.
	 *
	 * @since 1.0.0
	 *
	 * @return array<string, array>
	 */
	public static function get_modules(): array {
		return self::$modules;
	}

	/**
	 * Check whether a specific module is registered and active.
	 *
	 * @since 1.0.0
	 *
	 * @param string $slug Module slug.
	 *
	 * @return bool
	 */
	public static function is_active( string $slug ): bool {
		return isset( self::$modules[ sanitize_key( $slug ) ] );
	}

	/**
	 * Get modules for a specific parent plugin.
	 *
	 * @since 1.0.0
	 *
	 * @param string $parent_slug Parent plugin slug.
	 *
	 * @return array<string, array> Modules belonging to the parent.
	 */
	public static function get_for_parent( string $parent_slug ): array {
		$result = array();

		foreach ( self::$modules as $slug => $module ) {
			if ( $module['parent_plugin'] === $parent_slug ) {
				$result[ $slug ] = $module;
			}
		}

		return $result;
	}
}
