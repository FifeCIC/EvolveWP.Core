<?php
/**
 * Abstract database table definition.
 *
 * ROLE: data-model
 *
 * Single responsibility: Define a custom database table's schema, handle
 * creation via dbDelta with version tracking, and provide install/uninstall
 * lifecycle methods. Does NOT handle queries — that is the Query class.
 *
 * DEPENDS ON:
 *   - WordPress functions: dbDelta, get_option, update_option, delete_option
 *   - WordPress globals: $wpdb
 *
 * CONSUMED BY:
 *   - Concrete table classes (Companies_Table, Audit_Log_Table, etc.)
 *   - Install routines that call $table->install()
 *
 * DATA FLOW:
 *   Input  → Schema definition from concrete subclass
 *   Output → Database table created/updated via dbDelta
 *
 * @package  EvolveWP\Core\Database
 * @since    1.0.0
 */

namespace EvolveWP\Core\Database;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract base for all EvolveWP custom database tables.
 *
 * Concrete classes define $name, $version, and get_schema(). This base
 * handles creation, version tracking, existence checking, and cleanup.
 *
 * @since 1.0.0
 */
abstract class Table {

	/**
	 * Table name without prefix.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	protected string $name = '';

	/**
	 * Schema version. Increment when the schema changes to trigger dbDelta.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	protected string $version = '1.0.0';

	/**
	 * Cached existence check result.
	 *
	 * @since 1.0.0
	 * @var bool|null
	 */
	private ?bool $exists_cache = null;

	/**
	 * Return the column definitions and keys for this table.
	 *
	 * Must return valid dbDelta-compatible SQL fragment (everything between
	 * the parentheses of CREATE TABLE). No ENUM, no FOREIGN KEY.
	 *
	 * @since 1.0.0
	 *
	 * @return string SQL schema fragment.
	 */
	abstract protected function get_schema(): string;

	/**
	 * Get the full table name with WordPress prefix.
	 *
	 * @since 1.0.0
	 *
	 * @return string Full table name (e.g. wp_evolvewp_companies).
	 */
	public function get_table_name(): string {
		global $wpdb;

		return $wpdb->prefix . $this->name;
	}

	/**
	 * Create or update the table via dbDelta.
	 *
	 * Only runs dbDelta if the stored schema version differs from the
	 * class version, or if the table does not exist.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function install(): void {
		$installed_version = get_option( $this->version_option_key(), '' );

		if ( $installed_version === $this->version && $this->exists() ) {
			return;
		}

		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();
		$table_name      = $this->get_table_name();
		$schema          = $this->get_schema();

		$sql = "CREATE TABLE {$table_name} (\n{$schema}\n) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		update_option( $this->version_option_key(), $this->version );

		// Invalidate existence cache after install.
		$this->exists_cache = null;
	}

	/**
	 * Drop the table and remove the version option.
	 *
	 * Only called on plugin uninstall — never on deactivation.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function uninstall(): void {
		global $wpdb;

		// Direct query required for DROP TABLE — no abstraction available.
		$wpdb->query( "DROP TABLE IF EXISTS {$this->get_table_name()}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange -- Uninstall cleanup.

		delete_option( $this->version_option_key() );

		$this->exists_cache = null;
	}

	/**
	 * Check whether the table exists in the database.
	 *
	 * Result is cached for the duration of the request.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	public function exists(): bool {
		if ( null !== $this->exists_cache ) {
			return $this->exists_cache;
		}

		global $wpdb;

		$result = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time check per request.
			$wpdb->prepare( 'SHOW TABLES LIKE %s', $this->get_table_name() )
		);

		$this->exists_cache = ( $result === $this->get_table_name() );

		return $this->exists_cache;
	}

	/**
	 * Get the current schema version.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public function get_version(): string {
		return $this->version;
	}

	/**
	 * Get the installed schema version from the database.
	 *
	 * @since 1.0.0
	 *
	 * @return string Empty string if never installed.
	 */
	public function get_installed_version(): string {
		return get_option( $this->version_option_key(), '' );
	}

	/**
	 * Build the wp_options key for storing this table's schema version.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	private function version_option_key(): string {
		return 'evolvewp_table_version_' . $this->name;
	}
}
