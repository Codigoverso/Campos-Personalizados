<?php
/**
 * Select field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Select field class
 */
class CPM_Field_Select extends CPM_Field {

	public $type = 'select';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$choices = $field['choices'] ?? array();
		$allow_null = $field['allow_null'] ?? false;
		$multiple = $field['multiple'] ?? false;

		$name_attr = $multiple ? $field_name . '[]' : $field_name;
		$multiple_attr = $multiple ? 'multiple' : '';

		echo '<select name="' . esc_attr( $name_attr ) . '" ' . $multiple_attr . ' class="regular-text">';

		if ( $allow_null ) {
			echo '<option value="">- ' . esc_html__( 'Seleccionar', 'campos-personalizados' ) . ' -</option>';
		}

		foreach ( $choices as $choice_value => $choice_label ) {
			$selected = '';
			if ( $multiple && is_array( $value ) ) {
				$selected = in_array( $choice_value, $value ) ? 'selected' : '';
			} else {
				$selected = selected( $value, $choice_value, false );
			}

			printf(
				'<option value="%s" %s>%s</option>',
				esc_attr( $choice_value ),
				$selected,
				esc_html( $choice_label )
			);
		}

		echo '</select>';
	}
}

