<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Table;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Priorities_Table extends Table {

	protected string $name    = 'evolvewp_priorities';
	protected string $version = '1.0.0';

	protected function get_schema(): string {
		return "id bigint(20) NOT NULL AUTO_INCREMENT,
			priority_key varchar(50) NOT NULL,
			priority_label varchar(100) NOT NULL,
			priority_value int NOT NULL,
			colour_hex varchar(7) DEFAULT NULL,
			sort_order int NOT NULL DEFAULT 0,
			PRIMARY KEY (id),
			UNIQUE KEY priority_key (priority_key)";
	}
}
