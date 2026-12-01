<?php
/**
 * @package       Cake.Model.Datasource
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

/**
 * A raw SQL expression or identifier made by DboSource::expression() or
 * DboSource::identifier(). DboSource inserts only this class unquoted, so an
 * object decoded from input (json_decode() without $assoc) cannot pose as one.
 *
 * @package       Cake.Model.Datasource
 */
final class DboSqlFragment {

/**
 * Either 'expression' or 'identifier'
 *
 * @var string
 */
	public $type;

/**
 * The SQL inserted into the query, unquoted
 *
 * @var string
 */
	public $value;

/**
 * Constructor
 *
 * @param string $type Either 'expression' or 'identifier'
 * @param string $value The SQL inserted into the query, unquoted
 */
	public function __construct($type, $value) {
		$this->type = $type;
		$this->value = $value;
	}

}
