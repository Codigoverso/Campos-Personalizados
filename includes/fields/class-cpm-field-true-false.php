<?php
/**
 * True/False field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * True False field class
 */
class CPM_Field_True_False extends CPM_Field {

	public $type = 'true-false';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$message = $field['message'] ?? '';
		$checked = ! empty( $value ) ? 'checked' : '';

		printf(
			'<label><input type="checkbox" name="%s" value="1" %s /> %s</label>',
			esc_attr( $field_name ),
			$checked,
			esc_html( $message )
		);
	}
}

