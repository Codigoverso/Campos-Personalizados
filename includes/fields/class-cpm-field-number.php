<?php
/**
 * Number field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Number field class
 */
class CPM_Field_Number extends CPM_Field {

	/**
	 * Field type
	 *
	 * @var string
	 */
	public $type = 'number';

	/**
	 * Render field
	 *
	 * @param array $field Field configuration.
	 * @param mixed $value Field value.
	 */
	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$placeholder = $field['placeholder'] ?? '';
		$min = $field['min'] ?? '';
		$max = $field['max'] ?? '';
		$step = $field['step'] ?? '';

		printf(
			'<input type="number" name="%s" value="%s" placeholder="%s" min="%s" max="%s" step="%s" class="regular-text" />',
			esc_attr( $field_name ),
			esc_attr( $value ),
			esc_attr( $placeholder ),
			esc_attr( $min ),
			esc_attr( $max ),
			esc_attr( $step )
		);
	}
}

