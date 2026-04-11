<?php
/**
 * @package  EvolveWP\Core\Database\Tables
 * @since    1.0.0
 */

namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @since 1.0.0
 */
class Audit_Log_Query extends Query {

	protected string $table_name = 'evolvewp_audit_log';

	protected array $columns = array(
		'event_type'        => 'string',
		'event_category'    => 'string',
		'plugin_slug'       => 'string',
		'object_type'       => 'string',
		'object_id'         => 'int',
		'object_label'      => 'string',
		'user_id'           => 'int',
		'user_display_name' => 'string',
		'ip_address'        => 'string',
		'user_agent'        => 'string',
		'description'       => 'string',
		'old_value'         => 'string',
		'new_value'         => 'string',
		'meta'              => 'string',
		'created_at'        => 'datetime',
	);
}
