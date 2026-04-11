<?php
/**
 * Feature Gate — cross-plugin feature detection.
 *
 * ROLE: ecosystem-bridge
 *
 * Single responsibility: Check whether a feature is available based on which
 * plugins are active, and render appropriate notices when features require
 * a missing plugin.
 *
 * DEPENDS ON:
 *   - WordPress functions: apply_filters, esc_html, esc_url, esc_html__
 *
 * CONSUMED BY:
 *   - Any plugin template or admin page that conditionally renders UI based
 *     on which ecosystem plugins are active.
 *
 * DATA FLOW:
 *   Input  → evolvewp_register_features filter (each plugin adds its features)
 *   Output → Boolean availability checks, admin notice HTML
 *
 * @package  EvolveWP\Core\Core
 * @since    1.0.0
 */

namespace EvolveWP\Core\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cross-plugin feature detection and availability UI.
 *
 * @since 1.0.0
 */
class Feature_Gate {

	/**
	 * Check whether a specific feature is available.
	 *
	 * Features are registered by each plugin via the evolvewp_register_features
	 * filter. A feature is available when its key exists and its value is true.
	 *
	 * @since 1.0.0
	 *
	 * @param string $feature_key Feature identifier (e.g. 'ops_projects').
	 *
	 * @return bool
	 */
	public static function is_available( string $feature_key ): bool {
		$features = apply_filters( 'evolvewp_register_features', array() );

		return isset( $features[ $feature_key ] ) && true === $features[ $feature_key ];
	}

	/**
	 * Check whether all specified features are available.
	 *
	 * Useful for cross-plugin features that require multiple plugins.
	 *
	 * @since 1.0.0
	 *
	 * @param array $feature_keys List of feature identifiers.
	 *
	 * @return bool True only if every feature is available.
	 */
	public static function require_features( array $feature_keys ): bool {
		foreach ( $feature_keys as $key ) {
			if ( ! self::is_available( $key ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Render an admin notice indicating a feature requires a missing plugin.
	 *
	 * Outputs a styled info notice with the feature name, required plugin,
	 * and an optional link to install or learn more.
	 *
	 * @since 1.0.0
	 *
	 * @param string $feature_name Human-readable feature name.
	 * @param string $plugin_name  Human-readable plugin name that provides the feature.
	 * @param string $url          Optional. URL to the plugin page or install screen.
	 *
	 * @return void
	 */
	public static function render_unavailable_notice( string $feature_name, string $plugin_name, string $url = '' ): void {
		$message = sprintf(
			/* translators: 1: feature name, 2: required plugin name */
			esc_html__( '%1$s requires %2$s to be installed and activated.', 'evolvewp-core' ),
			'<strong>' . esc_html( $feature_name ) . '</strong>',
			'<strong>' . esc_html( $plugin_name ) . '</strong>'
		);

		if ( ! empty( $url ) ) {
			$message .= ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Learn more', 'evolvewp-core' ) . '</a>';
		}

		printf(
			'<div class="notice notice-info inline"><p>%s</p></div>',
			wp_kses_post( $message )
		);
	}
}
