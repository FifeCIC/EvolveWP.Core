<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Table;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Categories_Table extends Table {

	protected string $name    = 'evolvewp_categories';
	protected string $version = '1.0.0';

	protected function get_schema(): string {
		return "id bigint(20) NOT NULL AUTO_INCREMENT,
			category_type varchar(50) NOT NULL,
			category_key varchar(50) NOT NULL,
			category_label varchar(100) NOT NULL,
			sort_order int NOT NULL DEFAULT 0,
			PRIMARY KEY (id),
			UNIQUE KEY type_key (category_type, category_key),
			KEY category_type (category_type)";
	}
}
