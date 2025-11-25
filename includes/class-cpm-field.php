<?php
/**
 * Base Field class
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Abstract Field class
 */
abstract class CPM_Field {

	/**
	 * Field type
	 *
	 * @var string
	 */
	public $type = '';

	/**
	 * Field name
	 *
	 * @var string
	 */
	public $name = '';

	/**
	 * Field label
	 *
	 * @var string
	 */
	public $label = '';

	/**
	 * Field default value
	 *
	 * @var mixed
	 */
	public $default = '';

	/**
	 * Render field
	 *
	 * @param array $field Field configuration.
	 * @param mixed $value Field value.
	 */
	abstract public function render_field( $field, $value );

	/**
	 * Format value for display
	 *
	 * @param mixed $value Field value.
	 * @param array $field Field configuration.
	 * @return mixed Formatted value
	 */
	public function format_value( $value, $field ) {
		return $value;
	}

	/**
	 * Validate field value
	 *
	 * @param mixed $value Field value.
	 * @param array $field Field configuration.
	 * @return bool|string True if valid, error message if invalid
	 */
	public function validate_value( $value, $field ) {
		// Check required
		if ( isset( $field['required'] ) && $field['required'] && empty( $value ) ) {
			return sprintf(
				__( 'El campo "%s" es obligatorio.', 'campos-personalizados' ),
				$field['label']
			);
		}

		return true;
	}

	/**
	 * Prepare value for saving
	 *
	 * @param mixed $value Field value.
	 * @param array $field Field configuration.
	 * @return mixed Prepared value
	 */
	public function prepare_value( $value, $field ) {
		return $value;
	}

	/**
	 * Get field default value
	 *
	 * @param array $field Field configuration.
	 * @return mixed Default value
	 */
	public function get_default_value( $field ) {
		return isset( $field['default_value'] ) ? $field['default_value'] : '';
	}

	/**
	 * Render field settings in admin
	 *
	 * @param array $field Field configuration.
	 */
	public function render_field_settings( $field ) {
		// Common settings
		?>
		<div class="cpm-field-setting">
			<label><?php esc_html_e( 'Etiqueta del campo', 'campos-personalizados' ); ?></label>
			<input type="text" name="fields[label]" value="<?php echo esc_attr( $field['label'] ?? '' ); ?>" />
		</div>

		<div class="cpm-field-setting">
			<label><?php esc_html_e( 'Nombre del campo', 'campos-personalizados' ); ?></label>
			<input type="text" name="fields[name]" value="<?php echo esc_attr( $field['name'] ?? '' ); ?>" />
		</div>

		<div class="cpm-field-setting">
			<label><?php esc_html_e( 'Tipo de campo', 'campos-personalizados' ); ?></label>
			<select name="fields[type]">
				<option value="text" <?php selected( $field['type'] ?? '', 'text' ); ?>><?php esc_html_e( 'Texto', 'campos-personalizados' ); ?></option>
				<option value="textarea" <?php selected( $field['type'] ?? '', 'textarea' ); ?>><?php esc_html_e( 'Área de texto', 'campos-personalizados' ); ?></option>
				<option value="number" <?php selected( $field['type'] ?? '', 'number' ); ?>><?php esc_html_e( 'Número', 'campos-personalizados' ); ?></option>
				<option value="email" <?php selected( $field['type'] ?? '', 'email' ); ?>><?php esc_html_e( 'Email', 'campos-personalizados' ); ?></option>
				<option value="url" <?php selected( $field['type'] ?? '', 'url' ); ?>><?php esc_html_e( 'URL', 'campos-personalizados' ); ?></option>
				<option value="select" <?php selected( $field['type'] ?? '', 'select' ); ?>><?php esc_html_e( 'Selector', 'campos-personalizados' ); ?></option>
				<option value="checkbox" <?php selected( $field['type'] ?? '', 'checkbox' ); ?>><?php esc_html_e( 'Casilla de verificación', 'campos-personalizados' ); ?></option>
				<option value="radio" <?php selected( $field['type'] ?? '', 'radio' ); ?>><?php esc_html_e( 'Radio', 'campos-personalizados' ); ?></option>
				<option value="true-false" <?php selected( $field['type'] ?? '', 'true-false' ); ?>><?php esc_html_e( 'Verdadero/Falso', 'campos-personalizados' ); ?></option>
				<option value="wysiwyg" <?php selected( $field['type'] ?? '', 'wysiwyg' ); ?>><?php esc_html_e( 'WYSIWYG', 'campos-personalizados' ); ?></option>
				<option value="image" <?php selected( $field['type'] ?? '', 'image' ); ?>><?php esc_html_e( 'Imagen', 'campos-personalizados' ); ?></option>
				<option value="file" <?php selected( $field['type'] ?? '', 'file' ); ?>><?php esc_html_e( 'Archivo', 'campos-personalizados' ); ?></option>
				<option value="gallery" <?php selected( $field['type'] ?? '', 'gallery' ); ?>><?php esc_html_e( 'Galería', 'campos-personalizados' ); ?></option>
				<option value="date-picker" <?php selected( $field['type'] ?? '', 'date-picker' ); ?>><?php esc_html_e( 'Selector de fecha', 'campos-personalizados' ); ?></option>
				<option value="color-picker" <?php selected( $field['type'] ?? '', 'color-picker' ); ?>><?php esc_html_e( 'Selector de color', 'campos-personalizados' ); ?></option>
			</select>
		</div>

		<div class="cpm-field-setting">
			<label><?php esc_html_e( 'Instrucciones', 'campos-personalizados' ); ?></label>
			<textarea name="fields[description]" rows="3"><?php echo esc_textarea( $field['description'] ?? '' ); ?></textarea>
		</div>

		<div class="cpm-field-setting">
			<label>
				<input type="checkbox" name="fields[required]" value="1" <?php checked( $field['required'] ?? false, true ); ?> />
				<?php esc_html_e( '¿Campo obligatorio?', 'campos-personalizados' ); ?>
			</label>
		</div>
		<?php
	}
}

