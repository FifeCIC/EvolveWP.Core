<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Table;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Contacts_Table extends Table {

	protected string $name    = 'evolvewp_contacts';
	protected string $version = '1.0.0';

	protected function get_schema(): string {
		return "id bigint(20) NOT NULL AUTO_INCREMENT,
			company_id bigint(20) NOT NULL,
			first_name varchar(100) NOT NULL,
			last_name varchar(100) NOT NULL,
			email varchar(255) DEFAULT NULL,
			phone varchar(20) DEFAULT NULL,
			role varchar(100) DEFAULT NULL,
			is_primary tinyint(1) NOT NULL DEFAULT 0,
			status varchar(20) NOT NULL DEFAULT 'active',
			created_at datetime NOT NULL,
			updated_at datetime DEFAULT NULL,
			created_by bigint(20) DEFAULT NULL,
			PRIMARY KEY (id),
			KEY company_id (company_id),
			KEY email (email),
			KEY status (status)";
	}
}
