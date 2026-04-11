<?php
/**
 * @package  EvolveWP\Core\Database\Tables
 * @since    1.0.0
 */

namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Table;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Audit log table — records every significant action across the ecosystem.
 *
 * @since 1.0.0
 */
class Audit_Log_Table extends Table {

	protected string $name    = 'evolvewp_audit_log';
	protected string $version = '1.0.0';

	protected function get_schema(): string {
		return "id bigint(20) NOT NULL AUTO_INCREMENT,
			event_type varchar(50) NOT NULL,
			event_category varchar(30) NOT NULL,
			plugin_slug varchar(50) NOT NULL,
			object_type varchar(50) NOT NULL,
			object_id bigint(20) DEFAULT NULL,
			object_label varchar(255) DEFAULT NULL,
			user_id bigint(20) DEFAULT NULL,
			user_display_name varchar(100) DEFAULT NULL,
			ip_address varchar(45) DEFAULT NULL,
			user_agent text,
			description text NOT NULL,
			old_value longtext,
			new_value longtext,
			meta longtext,
			created_at datetime NOT NULL,
			PRIMARY KEY (id),
			KEY event_type (event_type),
			KEY event_category (event_category),
			KEY plugin_slug (plugin_slug),
			KEY object_type_id (object_type, object_id),
			KEY user_id (user_id),
			KEY created_at (created_at)";
	}
}
