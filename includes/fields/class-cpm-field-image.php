<?php
/**
 * Image field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image field class
 */
class CPM_Field_Image extends CPM_Field {

	public $type = 'image';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$return_format = $field['return_format'] ?? 'id';
		$preview_size = $field['preview_size'] ?? 'thumbnail';

		// Get image ID
		$image_id = 0;
		if ( is_numeric( $value ) ) {
			$image_id = $value;
		} elseif ( is_array( $value ) && isset( $value['ID'] ) ) {
			$image_id = $value['ID'];
		}

		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, $preview_size ) : '';

		?>
		<div class="cpm-image-field" data-field-name="<?php echo esc_attr( $field_name ); ?>">
			<div class="cpm-image-preview" style="<?php echo $image_url ? '' : 'display:none;'; ?>">
				<?php if ( $image_url ) : ?>
					<img src="<?php echo esc_url( $image_url ); ?>" alt="" style="max-width: 150px; height: auto;" />
				<?php endif; ?>
				<div class="cpm-image-actions">
					<button type="button" class="button cpm-remove-image"><?php esc_html_e( 'Eliminar', 'campos-personalizados' ); ?></button>
				</div>
			</div>
			<div class="cpm-image-upload" style="<?php echo $image_url ? 'display:none;' : ''; ?>">
				<button type="button" class="button cpm-upload-image"><?php esc_html_e( 'Añadir imagen', 'campos-personalizados' ); ?></button>
			</div>
			<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $image_id ); ?>" class="cpm-image-id" />
		</div>
		<?php
	}
}

