<?php
/**
 * Text field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Text field class
 */
class CPM_Field_Text extends CPM_Field {

	/**
	 * Field type
	 *
	 * @var string
	 */
	public $type = 'text';

	/**
	 * Render field
	 *
	 * @param array $field Field configuration.
	 * @param mixed $value Field value.
	 */
	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$placeholder = $field['placeholder'] ?? '';
		$maxlength = $field['maxlength'] ?? '';
		$readonly = isset( $field['readonly'] ) && $field['readonly'] ? 'readonly' : '';
		$disabled = isset( $field['disabled'] ) && $field['disabled'] ? 'disabled' : '';

		printf(
			'<input type="text" name="%s" value="%s" placeholder="%s" maxlength="%s" class="regular-text" %s %s />',
			esc_attr( $field_name ),
			esc_attr( $value ),
			esc_attr( $placeholder ),
			esc_attr( $maxlength ),
			$readonly,
			$disabled
		);
	}
}

