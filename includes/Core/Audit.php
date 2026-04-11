<?php
/**
 * Audit Trail — public API for logging actions across the ecosystem.
 *
 * ROLE: data-model
 *
 * Single responsibility: Provide a simple log() method that any plugin calls
 * to record an action. Automatically captures user, IP, timestamp. Provides
 * query() for reading and render_entity_log() for per-entity activity tabs.
 *
 * DEPENDS ON:
 *   - EvolveWP\Core\Database\Tables\Audit_Log_Query
 *   - WordPress functions: get_current_user_id, wp_get_current_user
 *
 * CONSUMED BY:
 *   - Every ecosystem plugin via EvolveWP_Core_Audit::log()
 *   - Audit_Hooks (Core event listeners)
 *   - Admin audit log viewer
 *
 * DATA FLOW:
 *   Input  → log() calls with event data
 *   Output → Rows in evolvewp_audit_log table
 *
 * @package  EvolveWP\Core\Core
 * @since    1.0.0
 */

namespace EvolveWP\Core\Core;

use EvolveWP\Core\Database\Tables\Audit_Log_Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Centralised audit trail for the EvolveWP ecosystem.
 *
 * @since 1.0.0
 */
class Audit {

	/**
	 * Log an audit event.
	 *
	 * Automatically captures user_id, user_display_name, ip_address,
	 * user_agent, and created_at. Plugins only need to supply the
	 * event-specific fields.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args {
	 *     @type string $event_type     Action: created, updated, deleted, login, etc.
	 *     @type string $event_category Grouping: auth, data, settings, financial, approval, system.
	 *     @type string $plugin_slug    Which plugin triggered this (e.g. 'evolvewp-core').
	 *     @type string $object_type    Entity affected: user, setting, project, etc.
	 *     @type int    $object_id      Primary key of the affected entity. Optional.
	 *     @type string $object_label   Human-readable label. Optional.
	 *     @type string $description    What happened in plain English.
	 *     @type mixed  $old_value      Previous state. Optional. Will be JSON-encoded.
	 *     @type mixed  $new_value      New state. Optional. Will be JSON-encoded.
	 *     @type mixed  $meta           Additional context. Optional. Will be JSON-encoded.
	 * }
	 *
	 * @return int Inserted row ID, or 0 on failure.
	 */
	public static function log( array $args ): int {
		$user = wp_get_current_user();

		$data = array(
			'event_type'        => $args['event_type'] ?? 'unknown',
			'event_category'    => $args['event_category'] ?? 'system',
			'plugin_slug'       => $args['plugin_slug'] ?? 'evolvewp-core',
			'object_type'       => $args['object_type'] ?? '',
			'object_id'         => $args['object_id'] ?? null,
			'object_label'      => $args['object_label'] ?? '',
			'user_id'           => get_current_user_id() ?: null,
			'user_display_name' => $user->exists() ? $user->display_name : '',
			'ip_address'        => self::get_ip(),
			'user_agent'        => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
			'description'       => $args['description'] ?? '',
			'old_value'         => isset( $args['old_value'] ) ? wp_json_encode( $args['old_value'] ) : null,
			'new_value'         => isset( $args['new_value'] ) ? wp_json_encode( $args['new_value'] ) : null,
			'meta'              => isset( $args['meta'] ) ? wp_json_encode( $args['meta'] ) : null,
			'created_at'        => gmdate( 'Y-m-d H:i:s' ),
		);

		$query = new Audit_Log_Query();

		return $query->insert( $data );
	}

	/**
	 * Query audit log entries.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Query arguments passed to Audit_Log_Query::query().
	 *
	 * @return array List of audit log entries.
	 */
	public static function query( array $args = array() ): array {
		$query = new Audit_Log_Query();

		return $query->query( $args );
	}

	/**
	 * Count audit log entries matching criteria.
	 *
	 * @since 1.0.0
	 *
	 * @param array $where Column => value pairs.
	 *
	 * @return int
	 */
	public static function count( array $where = array() ): int {
		$query = new Audit_Log_Query();

		return $query->count( $where );
	}

	/**
	 * Get the client IP address.
	 *
	 * @since 1.0.0
	 *
	 * @return string IP address or empty string.
	 */
	private static function get_ip(): string {
		// Check for proxy headers in order of reliability.
		$headers = array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' );

		foreach ( $headers as $header ) {
			if ( ! empty( $_SERVER[ $header ] ) ) {
				$ip = sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) );
				// X-Forwarded-For can contain multiple IPs — take the first.
				if ( strpos( $ip, ',' ) !== false ) {
					$ip = trim( explode( ',', $ip )[0] );
				}
				if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
					return $ip;
				}
			}
		}

		return '';
	}
}
