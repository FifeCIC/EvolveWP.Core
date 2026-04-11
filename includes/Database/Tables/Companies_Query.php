<?php
namespace EvolveWP\Core\Database\Tables;

use EvolveWP\Core\Database\Query;

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * @since 1.0.0
 */
class Companies_Query extends Query {

	protected string $table_name = 'evolvewp_companies';

	protected array $columns = array(
		'name'           => 'string',
		'company_number' => 'string',
		'company_type'   => 'string',
		'address'        => 'string',
		'phone'          => 'string',
		'email'          => 'string',
		'website'        => 'string',
		'logo_id'        => 'int',
		'status'         => 'string',
		'created_at'     => 'datetime',
		'updated_at'     => 'datetime',
		'created_by'     => 'int',
		'updated_by'     => 'int',
	);
}
