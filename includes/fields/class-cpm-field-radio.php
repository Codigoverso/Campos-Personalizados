<?php
/**
 * Radio field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Radio field class
 */
class CPM_Field_Radio extends CPM_Field {

	public $type = 'radio';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$choices = $field['choices'] ?? array();
		$allow_null = $field['allow_null'] ?? false;

		echo '<div class="cpm-radio-list">';

		if ( $allow_null ) {
			printf(
				'<label><input type="radio" name="%s" value="" %s /> %s</label><br/>',
				esc_attr( $field_name ),
				checked( $value, '', false ),
				esc_html__( 'Ninguno', 'campos-personalizados' )
			);
		}

		foreach ( $choices as $choice_value => $choice_label ) {
			printf(
				'<label><input type="radio" name="%s" value="%s" %s /> %s</label><br/>',
				esc_attr( $field_name ),
				esc_attr( $choice_value ),
				checked( $value, $choice_value, false ),
				esc_html( $choice_label )
			);
		}

		echo '</div>';
	}
}

