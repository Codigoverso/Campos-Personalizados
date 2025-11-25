<?php
/**
 * WYSIWYG field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WYSIWYG field class
 */
class CPM_Field_Wysiwyg extends CPM_Field {

	public $type = 'wysiwyg';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$editor_height = $field['editor_height'] ?? 200;
		$media_buttons = $field['media_buttons'] ?? true;

		$editor_settings = array(
			'textarea_name' => $field_name,
			'textarea_rows' => 10,
			'editor_height' => $editor_height,
			'media_buttons' => $media_buttons,
			'teeny'         => false,
			'quicktags'     => true,
		);

		wp_editor( $value, sanitize_key( $field_name ), $editor_settings );
	}
}

