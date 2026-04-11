<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Table;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Companies_Table extends Table {

	protected string $name    = 'evolvewp_companies';
	protected string $version = '1.0.0';

	protected function get_schema(): string {
		return "id bigint(20) NOT NULL AUTO_INCREMENT,
			name varchar(255) NOT NULL,
			company_number varchar(20) DEFAULT NULL,
			company_type varchar(50) DEFAULT NULL,
			address text,
			phone varchar(20) DEFAULT NULL,
			email varchar(255) DEFAULT NULL,
			website varchar(255) DEFAULT NULL,
			logo_id bigint(20) DEFAULT NULL,
			status varchar(20) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL,
			updated_at datetime DEFAULT NULL,
			created_by bigint(20) DEFAULT NULL,
			updated_by bigint(20) DEFAULT NULL,
			PRIMARY KEY (id),
			KEY status (status),
			KEY company_number (company_number)";
	}
}
