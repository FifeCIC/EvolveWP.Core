<?php
/**
 * Audit hook listeners — automatically log core WordPress events.
 *
 * ROLE: event-listener
 *
 * Single responsibility: Hook into WordPress actions and log them via
 * the Audit API. Does NOT handle custom plugin events — those are logged
 * directly by the plugin that fires them.
 *
 * DEPENDS ON:
 *   - EvolveWP\Core\Core\Audit
 *   - WordPress hooks: wp_login, wp_login_failed, wp_logout, user_register,
 *     profile_update, set_user_role, activated_plugin, deactivated_plugin
 *
 * CONSUMED BY:
 *   - loader.php (initialised during bootstrap)
 *
 * @package  EvolveWP\Core\Core
 * @since    1.0.0
 */

namespace EvolveWP\Core\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers WordPress hook listeners for automatic audit logging.
 *
 * @since 1.0.0
 */
class Audit_Hooks {

	/**
	 * Register all hook listeners.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {
		// Auth events.
		add_action( 'wp_login', array( __CLASS__, 'on_login' ), 10, 2 );
		add_action( 'wp_login_failed', array( __CLASS__, 'on_login_failed' ) );
		add_action( 'wp_logout', array( __CLASS__, 'on_logout' ) );

		// User events.
		add_action( 'user_register', array( __CLASS__, 'on_user_created' ) );
		add_action( 'profile_update', array( __CLASS__, 'on_user_updated' ), 10, 2 );
		add_action( 'set_user_role', array( __CLASS__, 'on_role_changed' ), 10, 3 );

		// Plugin events.
		add_action( 'activated_plugin', array( __CLASS__, 'on_plugin_activated' ) );
		add_action( 'deactivated_plugin', array( __CLASS__, 'on_plugin_deactivated' ) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param string   $user_login Username.
	 * @param \WP_User $user       User object.
	 *
	 * @return void
	 */
	public static function on_login( string $user_login, \WP_User $user ): void {
		Audit::log( array(
			'event_type'     => 'login',
			'event_category' => 'auth',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'user',
			'object_id'      => $user->ID,
			'object_label'   => $user->display_name,
			'description'    => sprintf( '%s logged in.', $user->display_name ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param string $username Attempted username.
	 *
	 * @return void
	 */
	public static function on_login_failed( string $username ): void {
		Audit::log( array(
			'event_type'     => 'login_failed',
			'event_category' => 'auth',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'user',
			'object_label'   => $username,
			'description'    => sprintf( 'Failed login attempt for username: %s', $username ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param int $user_id User ID.
	 *
	 * @return void
	 */
	public static function on_logout( int $user_id ): void {
		$user = get_userdata( $user_id );
		$name = $user ? $user->display_name : "User #{$user_id}";

		Audit::log( array(
			'event_type'     => 'logout',
			'event_category' => 'auth',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'user',
			'object_id'      => $user_id,
			'object_label'   => $name,
			'description'    => sprintf( '%s logged out.', $name ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param int $user_id New user ID.
	 *
	 * @return void
	 */
	public static function on_user_created( int $user_id ): void {
		$user = get_userdata( $user_id );

		Audit::log( array(
			'event_type'     => 'created',
			'event_category' => 'data',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'user',
			'object_id'      => $user_id,
			'object_label'   => $user ? $user->display_name : "User #{$user_id}",
			'description'    => sprintf( 'User account created: %s', $user ? $user->user_email : $user_id ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param int      $user_id       User ID.
	 * @param \WP_User $old_user_data Previous user data.
	 *
	 * @return void
	 */
	public static function on_user_updated( int $user_id, \WP_User $old_user_data ): void {
		$user = get_userdata( $user_id );

		Audit::log( array(
			'event_type'     => 'updated',
			'event_category' => 'data',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'user',
			'object_id'      => $user_id,
			'object_label'   => $user ? $user->display_name : "User #{$user_id}",
			'description'    => sprintf( 'User profile updated: %s', $user ? $user->display_name : $user_id ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param int    $user_id   User ID.
	 * @param string $new_role  New role.
	 * @param array  $old_roles Previous roles.
	 *
	 * @return void
	 */
	public static function on_role_changed( int $user_id, string $new_role, array $old_roles ): void {
		$user = get_userdata( $user_id );

		Audit::log( array(
			'event_type'     => 'role_changed',
			'event_category' => 'data',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'user',
			'object_id'      => $user_id,
			'object_label'   => $user ? $user->display_name : "User #{$user_id}",
			'description'    => sprintf(
				'Role changed from %s to %s.',
				implode( ', ', $old_roles ),
				$new_role
			),
			'old_value'      => $old_roles,
			'new_value'      => array( $new_role ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param string $plugin Plugin basename.
	 *
	 * @return void
	 */
	public static function on_plugin_activated( string $plugin ): void {
		Audit::log( array(
			'event_type'     => 'plugin_activated',
			'event_category' => 'system',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'plugin',
			'object_label'   => $plugin,
			'description'    => sprintf( 'Plugin activated: %s', $plugin ),
		) );
	}

	/**
	 * @since 1.0.0
	 *
	 * @param string $plugin Plugin basename.
	 *
	 * @return void
	 */
	public static function on_plugin_deactivated( string $plugin ): void {
		Audit::log( array(
			'event_type'     => 'plugin_deactivated',
			'event_category' => 'system',
			'plugin_slug'    => 'evolvewp-core',
			'object_type'    => 'plugin',
			'object_label'   => $plugin,
			'description'    => sprintf( 'Plugin deactivated: %s', $plugin ),
		) );
	}
}
