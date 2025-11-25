<?php
/**
 * Field Group Fields Template
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="cpm-fields-container">
	<div class="cpm-fields-list" id="cpm-fields-list">
		<?php if ( ! empty( $fields ) ) : ?>
			<?php foreach ( $fields as $index => $field ) : ?>
				<div class="cpm-field-item" data-index="<?php echo esc_attr( $index ); ?>">
					<div class="cpm-field-item-header">
						<span class="cpm-field-handle dashicons dashicons-move"></span>
						<span class="cpm-field-label"><?php echo esc_html( $field['label'] ?? __( 'Sin título', 'campos-personalizados' ) ); ?></span>
						<span class="cpm-field-type">(<?php echo esc_html( $field['type'] ?? 'text' ); ?>)</span>
						<button type="button" class="button-link cpm-field-toggle">
							<span class="dashicons dashicons-arrow-down-alt2"></span>
						</button>
					</div>
					<div class="cpm-field-item-content" style="display:none;">
						<div class="cpm-field-settings">
							<table class="form-table">
								<tr>
									<th><label><?php esc_html_e( 'Etiqueta del campo', 'campos-personalizados' ); ?></label></th>
									<td><input type="text" class="regular-text cpm-field-label-input" value="<?php echo esc_attr( $field['label'] ?? '' ); ?>" /></td>
								</tr>
								<tr>
									<th><label><?php esc_html_e( 'Nombre del campo', 'campos-personalizados' ); ?></label></th>
									<td><input type="text" class="regular-text cpm-field-name-input" value="<?php echo esc_attr( $field['name'] ?? '' ); ?>" /></td>
								</tr>
								<tr>
									<th><label><?php esc_html_e( 'Tipo de campo', 'campos-personalizados' ); ?></label></th>
									<td>
										<select class="cpm-field-type-input">
											<option value="text" <?php selected( $field['type'] ?? '', 'text' ); ?>><?php esc_html_e( 'Texto', 'campos-personalizados' ); ?></option>
											<option value="textarea" <?php selected( $field['type'] ?? '', 'textarea' ); ?>><?php esc_html_e( 'Área de texto', 'campos-personalizados' ); ?></option>
											<option value="number" <?php selected( $field['type'] ?? '', 'number' ); ?>><?php esc_html_e( 'Número', 'campos-personalizados' ); ?></option>
											<option value="email" <?php selected( $field['type'] ?? '', 'email' ); ?>><?php esc_html_e( 'Email', 'campos-personalizados' ); ?></option>
											<option value="url" <?php selected( $field['type'] ?? '', 'url' ); ?>><?php esc_html_e( 'URL', 'campos-personalizados' ); ?></option>
											<option value="select" <?php selected( $field['type'] ?? '', 'select' ); ?>><?php esc_html_e( 'Selector', 'campos-personalizados' ); ?></option>
											<option value="checkbox" <?php selected( $field['type'] ?? '', 'checkbox' ); ?>><?php esc_html_e( 'Casilla', 'campos-personalizados' ); ?></option>
											<option value="radio" <?php selected( $field['type'] ?? '', 'radio' ); ?>><?php esc_html_e( 'Radio', 'campos-personalizados' ); ?></option>
											<option value="true-false" <?php selected( $field['type'] ?? '', 'true-false' ); ?>><?php esc_html_e( 'Verdadero/Falso', 'campos-personalizados' ); ?></option>
											<option value="image" <?php selected( $field['type'] ?? '', 'image' ); ?>><?php esc_html_e( 'Imagen', 'campos-personalizados' ); ?></option>
											<option value="file" <?php selected( $field['type'] ?? '', 'file' ); ?>><?php esc_html_e( 'Archivo', 'campos-personalizados' ); ?></option>
											<option value="gallery" <?php selected( $field['type'] ?? '', 'gallery' ); ?>><?php esc_html_e( 'Galería', 'campos-personalizados' ); ?></option>
											<option value="wysiwyg" <?php selected( $field['type'] ?? '', 'wysiwyg' ); ?>><?php esc_html_e( 'WYSIWYG', 'campos-personalizados' ); ?></option>
										</select>
									</td>
								</tr>
								<tr>
									<th><label><?php esc_html_e( 'Instrucciones', 'campos-personalizados' ); ?></label></th>
									<td><textarea class="large-text cpm-field-description-input" rows="3"><?php echo esc_textarea( $field['description'] ?? '' ); ?></textarea></td>
								</tr>
								<tr>
									<th><label><?php esc_html_e( 'Obligatorio', 'campos-personalizados' ); ?></label></th>
									<td><label><input type="checkbox" class="cpm-field-required-input" <?php checked( $field['required'] ?? false, true ); ?> /> <?php esc_html_e( '¿Campo obligatorio?', 'campos-personalizados' ); ?></label></td>
								</tr>
							</table>
						</div>
						<div class="cpm-field-actions">
							<button type="button" class="button button-link-delete cpm-delete-field"><?php esc_html_e( 'Eliminar campo', 'campos-personalizados' ); ?></button>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<p class="cpm-no-fields"><?php esc_html_e( 'No hay campos. Haz clic en "Añadir Campo" para empezar.', 'campos-personalizados' ); ?></p>
		<?php endif; ?>
	</div>

	<button type="button" class="button button-primary" id="cpm-add-field">
		<?php esc_html_e( 'Añadir Campo', 'campos-personalizados' ); ?>
	</button>

	<input type="hidden" name="cpm_fields" id="cpm-fields-data" value="" />
</div>
