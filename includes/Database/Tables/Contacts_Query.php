<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Query;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Contacts_Query extends Query {

	protected string $table_name = 'evolvewp_contacts';

	protected array $columns = array(
		'company_id' => 'int',
		'first_name' => 'string',
		'last_name'  => 'string',
		'email'      => 'string',
		'phone'      => 'string',
		'role'       => 'string',
		'is_primary' => 'bool',
		'status'     => 'string',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'created_by' => 'int',
	);
}
