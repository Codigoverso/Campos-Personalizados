<?php
/**
 * Checkbox field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checkbox field class
 */
class CPM_Field_Checkbox extends CPM_Field {

	public $type = 'checkbox';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$choices = $field['choices'] ?? array();

		if ( ! is_array( $value ) ) {
			$value = array();
		}

		echo '<div class="cpm-checkbox-list">';

		foreach ( $choices as $choice_value => $choice_label ) {
			$checked = in_array( $choice_value, $value ) ? 'checked' : '';

			printf(
				'<label><input type="checkbox" name="%s[]" value="%s" %s /> %s</label><br/>',
				esc_attr( $field_name ),
				esc_attr( $choice_value ),
				$checked,
				esc_html( $choice_label )
			);
		}

		echo '</div>';
	}
}

