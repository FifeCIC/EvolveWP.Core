<?php
/**
 * Abstract database query builder.
 *
 * ROLE: data-model
 *
 * Single responsibility: Provide type-safe CRUD operations for a custom
 * database table. Handles prepared statements, column whitelisting, type
 * casting, pagination, and ordering. Does NOT define schemas — that is
 * the Table class.
 *
 * DEPENDS ON:
 *   - WordPress globals: $wpdb
 *
 * CONSUMED BY:
 *   - Concrete query classes (Companies_Query, Audit_Log_Query, etc.)
 *   - Any code that reads/writes to custom tables
 *
 * DATA FLOW:
 *   Input  → Method calls with typed parameters
 *   Output → Database rows as associative arrays with type-cast values
 *
 * @package  EvolveWP\Core\Database
 * @since    1.0.0
 */

namespace EvolveWP\Core\Database;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract base for all EvolveWP custom table queries.
 *
 * Concrete classes define $table_name and $columns. This base provides
 * get, insert, update, delete, query, and count with prepared statements.
 *
 * @since 1.0.0
 */
abstract class Query {

	/**
	 * Table name without prefix.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	protected string $table_name = '';

	/**
	 * Column definitions for whitelisting and type casting.
	 *
	 * Format: 'column_name' => 'type' where type is one of:
	 * 'int', 'float', 'string', 'bool', 'datetime'.
	 *
	 * @since 1.0.0
	 * @var array<string, string>
	 */
	protected array $columns = array();

	/**
	 * Get the full table name with WordPress prefix.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	protected function table(): string {
		global $wpdb;

		return $wpdb->prefix . $this->table_name;
	}

	/**
	 * Get a single row by ID.
	 *
	 * @since 1.0.0
	 *
	 * @param int $id Row ID.
	 *
	 * @return array|null Row data or null if not found.
	 */
	public function get( int $id ): ?array {
		global $wpdb;

		$row = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"SELECT * FROM {$this->table()} WHERE id = %d",
				$id
			),
			ARRAY_A
		);

		return $row ? $this->cast_row( $row ) : null;
	}

	/**
	 * Get a single row by a specific column value.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column Column name (must be in $columns whitelist).
	 * @param mixed  $value  Value to match.
	 *
	 * @return array|null Row data or null if not found.
	 */
	public function get_by( string $column, $value ): ?array {
		if ( ! $this->is_valid_column( $column ) ) {
			return null;
		}

		global $wpdb;

		$row = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"SELECT * FROM {$this->table()} WHERE {$column} = %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Column is whitelisted.
				$value
			),
			ARRAY_A
		);

		return $row ? $this->cast_row( $row ) : null;
	}

	/**
	 * Query rows with filtering, pagination, and ordering.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args {
	 *     Optional. Query arguments.
	 *
	 *     @type array  $where    Column => value pairs for WHERE clause.
	 *     @type string $orderby  Column to order by. Default 'id'.
	 *     @type string $order    'ASC' or 'DESC'. Default 'DESC'.
	 *     @type int    $per_page Results per page. Default 20.
	 *     @type int    $page     Page number. Default 1.
	 * }
	 *
	 * @return array List of row arrays.
	 */
	public function query( array $args = array() ): array {
		global $wpdb;

		$defaults = array(
			'where'    => array(),
			'orderby'  => 'id',
			'order'    => 'DESC',
			'per_page' => 20,
			'page'     => 1,
		);

		$args    = wp_parse_args( $args, $defaults );
		$where   = $this->build_where( $args['where'] );
		$orderby = $this->sanitise_orderby( $args['orderby'] );
		$order   = 'ASC' === strtoupper( $args['order'] ) ? 'ASC' : 'DESC';
		$offset  = max( 0, ( (int) $args['page'] - 1 ) * (int) $args['per_page'] );
		$limit   = (int) $args['per_page'];

		$sql = "SELECT * FROM {$this->table()} {$where} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d";

		$results = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare( $sql, $limit, $offset ), // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Built from whitelisted columns.
			ARRAY_A
		);

		return array_map( array( $this, 'cast_row' ), $results ?: array() );
	}

	/**
	 * Insert a new row.
	 *
	 * @since 1.0.0
	 *
	 * @param array $data Column => value pairs.
	 *
	 * @return int Inserted row ID, or 0 on failure.
	 */
	public function insert( array $data ): int {
		global $wpdb;

		$filtered = $this->filter_columns( $data );

		if ( empty( $filtered ) ) {
			return 0;
		}

		$result = $wpdb->insert( $this->table(), $filtered ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery

		return $result ? (int) $wpdb->insert_id : 0;
	}

	/**
	 * Update an existing row by ID.
	 *
	 * @since 1.0.0
	 *
	 * @param int   $id   Row ID.
	 * @param array $data Column => value pairs to update.
	 *
	 * @return bool True on success.
	 */
	public function update( int $id, array $data ): bool {
		global $wpdb;

		$filtered = $this->filter_columns( $data );

		if ( empty( $filtered ) ) {
			return false;
		}

		$result = $wpdb->update( $this->table(), $filtered, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		return false !== $result;
	}

	/**
	 * Delete a row by ID.
	 *
	 * @since 1.0.0
	 *
	 * @param int $id Row ID.
	 *
	 * @return bool True on success.
	 */
	public function delete( int $id ): bool {
		global $wpdb;

		$result = $wpdb->delete( $this->table(), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		return false !== $result;
	}

	/**
	 * Count rows matching the given criteria.
	 *
	 * @since 1.0.0
	 *
	 * @param array $where Column => value pairs for WHERE clause.
	 *
	 * @return int Row count.
	 */
	public function count( array $where = array() ): int {
		global $wpdb;

		$where_sql = $this->build_where( $where );

		return (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			"SELECT COUNT(*) FROM {$this->table()} {$where_sql}" // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Built from whitelisted columns.
		);
	}

	/**
	 * Check whether a column name is in the whitelist.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column Column name.
	 *
	 * @return bool
	 */
	protected function is_valid_column( string $column ): bool {
		return isset( $this->columns[ $column ] ) || 'id' === $column;
	}

	/**
	 * Filter data to only include whitelisted columns.
	 *
	 * @since 1.0.0
	 *
	 * @param array $data Raw data.
	 *
	 * @return array Filtered data with only valid columns.
	 */
	private function filter_columns( array $data ): array {
		$filtered = array();

		foreach ( $data as $key => $value ) {
			if ( $this->is_valid_column( $key ) && 'id' !== $key ) {
				$filtered[ $key ] = $value;
			}
		}

		return $filtered;
	}

	/**
	 * Build a WHERE clause from column => value pairs.
	 *
	 * Only whitelisted columns are included. Values are escaped via prepare().
	 *
	 * @since 1.0.0
	 *
	 * @param array $conditions Column => value pairs.
	 *
	 * @return string SQL WHERE clause (including 'WHERE') or empty string.
	 */
	private function build_where( array $conditions ): string {
		if ( empty( $conditions ) ) {
			return '';
		}

		global $wpdb;

		$clauses = array();

		foreach ( $conditions as $column => $value ) {
			if ( ! $this->is_valid_column( $column ) ) {
				continue;
			}

			$type = $this->columns[ $column ] ?? 'string';

			if ( 'int' === $type ) {
				$clauses[] = $wpdb->prepare( "{$column} = %d", $value ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			} elseif ( 'float' === $type ) {
				$clauses[] = $wpdb->prepare( "{$column} = %f", $value ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			} else {
				$clauses[] = $wpdb->prepare( "{$column} = %s", $value ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			}
		}

		return ! empty( $clauses ) ? 'WHERE ' . implode( ' AND ', $clauses ) : '';
	}

	/**
	 * Sanitise an orderby column name against the whitelist.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column Requested column.
	 *
	 * @return string Valid column name, defaults to 'id'.
	 */
	private function sanitise_orderby( string $column ): string {
		return $this->is_valid_column( $column ) ? $column : 'id';
	}

	/**
	 * Cast a database row's values to their registered PHP types.
	 *
	 * @since 1.0.0
	 *
	 * @param array $row Raw database row.
	 *
	 * @return array Row with typed values.
	 */
	private function cast_row( array $row ): array {
		if ( isset( $row['id'] ) ) {
			$row['id'] = (int) $row['id'];
		}

		foreach ( $this->columns as $column => $type ) {
			if ( ! array_key_exists( $column, $row ) ) {
				continue;
			}

			if ( null === $row[ $column ] ) {
				continue;
			}

			switch ( $type ) {
				case 'int':
					$row[ $column ] = (int) $row[ $column ];
					break;
				case 'float':
					$row[ $column ] = (float) $row[ $column ];
					break;
				case 'bool':
					$row[ $column ] = (bool) $row[ $column ];
					break;
				case 'datetime':
				case 'string':
				default:
					$row[ $column ] = (string) $row[ $column ];
					break;
			}
		}

		return $row;
	}
}
