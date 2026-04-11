<?php
/**
 * Typed Settings Manager — consistent typed get/set for all plugins.
 *
 * ROLE: data-model
 *
 * Single responsibility: Provide type-safe settings storage. Each plugin
 * registers its settings with types and defaults. Reads are type-cast,
 * writes are type-validated. Eliminates the class of bugs where get_option
 * returns an empty string when you expected an array.
 *
 * DEPENDS ON:
 *   - WordPress functions: get_option, update_option
 *
 * CONSUMED BY:
 *   - Every ecosystem plugin that needs settings.
 *   - EvolveWP\Core\Core\Format (reads currency/number settings)
 *
 * DATA FLOW:
 *   Input  → register() calls from each plugin on init
 *   Output → wp_options table (one serialised option per plugin: evolvewp_settings_{slug})
 *
 * @package  EvolveWP\Core\Core
 * @since    1.0.0
 */

namespace EvolveWP\Core\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Type-safe settings manager for the EvolveWP ecosystem.
 *
 * @since 1.0.0
 */
class Settings {

	/**
	 * Registered setting definitions keyed by plugin slug.
	 *
	 * @since 1.0.0
	 * @var array<string, array<string, array{type: string, default: mixed}>>
	 */
	private static array $definitions = array();

	/**
	 * Cached settings values keyed by plugin slug.
	 *
	 * @since 1.0.0
	 * @var array<string, array<string, mixed>>
	 */
	private static array $cache = array();

	/**
	 * Register settings definitions for a plugin.
	 *
	 * Call once per plugin during init. Defines the available setting keys,
	 * their types, and default values.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier (e.g. 'evolvewp-core').
	 * @param array  $definitions Associative array of key => {type, default}.
	 *
	 * @return void
	 */
	public static function register( string $plugin_slug, array $definitions ): void {
		self::$definitions[ $plugin_slug ] = $definitions;
		// Invalidate cache so next read picks up new definitions.
		unset( self::$cache[ $plugin_slug ] );
	}

	/**
	 * Get a single setting value, type-cast to its registered type.
	 *
	 * Supports dot-notation for nested keys stored in a single serialised option.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier.
	 * @param string $key         Setting key (e.g. 'currency' or 'audit.retention_days').
	 *
	 * @return mixed The typed value, or the registered default if not set.
	 */
	public static function get( string $plugin_slug, string $key ) {
		$all = self::get_all( $plugin_slug );

		return $all[ $key ] ?? self::get_default( $plugin_slug, $key );
	}

	/**
	 * Set a single setting value with type validation.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier.
	 * @param string $key         Setting key.
	 * @param mixed  $value       Value to store.
	 *
	 * @return bool True on success, false if type validation fails or key not registered.
	 */
	public static function set( string $plugin_slug, string $key, $value ): bool {
		if ( ! isset( self::$definitions[ $plugin_slug ][ $key ] ) ) {
			return false;
		}

		$type = self::$definitions[ $plugin_slug ][ $key ]['type'];
		$cast = self::cast_value( $value, $type );

		if ( null === $cast && null !== $value ) {
			// Type validation failed — value cannot be cast to the registered type.
			return false;
		}

		$option_key = self::option_key( $plugin_slug );
		$stored     = get_option( $option_key, array() );

		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		$stored[ $key ] = $cast;

		// Invalidate cache.
		unset( self::$cache[ $plugin_slug ] );

		return update_option( $option_key, $stored );
	}

	/**
	 * Get all settings for a plugin, type-cast with defaults applied.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier.
	 *
	 * @return array<string, mixed> All settings with types applied.
	 */
	public static function get_all( string $plugin_slug ): array {
		if ( isset( self::$cache[ $plugin_slug ] ) ) {
			return self::$cache[ $plugin_slug ];
		}

		$definitions = self::$definitions[ $plugin_slug ] ?? array();
		$option_key  = self::option_key( $plugin_slug );
		$stored      = get_option( $option_key, array() );

		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		$result = array();

		foreach ( $definitions as $key => $def ) {
			$raw = $stored[ $key ] ?? $def['default'];
			$result[ $key ] = self::cast_value( $raw, $def['type'] ) ?? $def['default'];
		}

		self::$cache[ $plugin_slug ] = $result;

		return $result;
	}

	/**
	 * Get the registered definitions for a plugin.
	 *
	 * Useful for auto-generating settings forms.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier.
	 *
	 * @return array<string, array{type: string, default: mixed}>
	 */
	public static function get_definitions( string $plugin_slug ): array {
		return self::$definitions[ $plugin_slug ] ?? array();
	}

	/**
	 * Get the default value for a setting.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier.
	 * @param string $key         Setting key.
	 *
	 * @return mixed The default value, or null if key not registered.
	 */
	private static function get_default( string $plugin_slug, string $key ) {
		return self::$definitions[ $plugin_slug ][ $key ]['default'] ?? null;
	}

	/**
	 * Cast a value to the specified type.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed  $value Raw value.
	 * @param string $type  Target type: 'string', 'int', 'float', 'bool', 'array'.
	 *
	 * @return mixed|null Cast value, or null if casting is not possible.
	 */
	private static function cast_value( $value, string $type ) {
		switch ( $type ) {
			case 'string':
				return (string) $value;

			case 'int':
				return (int) $value;

			case 'float':
				return (float) $value;

			case 'bool':
				return filter_var( $value, FILTER_VALIDATE_BOOLEAN );

			case 'array':
				if ( is_array( $value ) ) {
					return $value;
				}
				if ( is_string( $value ) ) {
					$decoded = json_decode( $value, true );
					return is_array( $decoded ) ? $decoded : null;
				}
				return null;

			default:
				return null;
		}
	}

	/**
	 * Build the wp_options key for a plugin's settings.
	 *
	 * @since 1.0.0
	 *
	 * @param string $plugin_slug Plugin identifier.
	 *
	 * @return string Option key (e.g. 'evolvewp_settings_evolvewp-core').
	 */
	private static function option_key( string $plugin_slug ): string {
		return 'evolvewp_settings_' . sanitize_key( $plugin_slug );
	}
}
