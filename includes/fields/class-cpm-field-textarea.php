<?php
/**
 * Textarea field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Textarea field class
 */
class CPM_Field_Textarea extends CPM_Field {

	/**
	 * Field type
	 *
	 * @var string
	 */
	public $type = 'textarea';

	/**
	 * Render field
	 *
	 * @param array $field Field configuration.
	 * @param mixed $value Field value.
	 */
	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$placeholder = $field['placeholder'] ?? '';
		$rows = $field['rows'] ?? 4;
		$readonly = isset( $field['readonly'] ) && $field['readonly'] ? 'readonly' : '';

		printf(
			'<textarea name="%s" rows="%s" placeholder="%s" class="large-text" %s>%s</textarea>',
			esc_attr( $field_name ),
			esc_attr( $rows ),
			esc_attr( $placeholder ),
			$readonly,
			esc_textarea( $value )
		);
	}
}

