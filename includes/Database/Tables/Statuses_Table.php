<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Table;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Statuses_Table extends Table {

	protected string $name    = 'evolvewp_statuses';
	protected string $version = '1.0.0';

	protected function get_schema(): string {
		return "id bigint(20) NOT NULL AUTO_INCREMENT,
			entity_type varchar(50) NOT NULL,
			status_key varchar(50) NOT NULL,
			status_label varchar(100) NOT NULL,
			colour_hex varchar(7) DEFAULT NULL,
			sort_order int NOT NULL DEFAULT 0,
			PRIMARY KEY (id),
			UNIQUE KEY entity_status (entity_type, status_key),
			KEY entity_type (entity_type)";
	}
}
