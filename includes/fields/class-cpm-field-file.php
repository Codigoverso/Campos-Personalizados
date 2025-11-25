<?php
/**
 * File field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * File field class
 */
class CPM_Field_File extends CPM_Field {

	public $type = 'file';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';

		// Get file ID
		$file_id = 0;
		if ( is_numeric( $value ) ) {
			$file_id = $value;
		} elseif ( is_array( $value ) && isset( $value['ID'] ) ) {
			$file_id = $value['ID'];
		}

		$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
		$file_name = $file_id ? basename( get_attached_file( $file_id ) ) : '';

		?>
		<div class="cpm-file-field" data-field-name="<?php echo esc_attr( $field_name ); ?>">
			<div class="cpm-file-preview" style="<?php echo $file_url ? '' : 'display:none;'; ?>">
				<?php if ( $file_url ) : ?>
					<a href="<?php echo esc_url( $file_url ); ?>" target="_blank">
						<span class="dashicons dashicons-media-default"></span>
						<?php echo esc_html( $file_name ); ?>
					</a>
				<?php endif; ?>
				<div class="cpm-file-actions">
					<button type="button" class="button cpm-remove-file"><?php esc_html_e( 'Eliminar', 'campos-personalizados' ); ?></button>
				</div>
			</div>
			<div class="cpm-file-upload" style="<?php echo $file_url ? 'display:none;' : ''; ?>">
				<button type="button" class="button cpm-upload-file"><?php esc_html_e( 'Añadir archivo', 'campos-personalizados' ); ?></button>
			</div>
			<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $file_id ); ?>" class="cpm-file-id" />
		</div>
		<?php
	}
}

