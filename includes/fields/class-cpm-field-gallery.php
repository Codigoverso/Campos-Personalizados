<?php
/**
 * Gallery field
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gallery field class
 */
class CPM_Field_Gallery extends CPM_Field {

	public $type = 'gallery';

	public function render_field( $field, $value ) {
		$field_name = $field['name'] ?? '';
		$preview_size = $field['preview_size'] ?? 'thumbnail';

		// Get image IDs
		$image_ids = array();
		if ( is_string( $value ) ) {
			$image_ids = explode( ',', $value );
		} elseif ( is_array( $value ) ) {
			$image_ids = $value;
		}

		?>
		<div class="cpm-gallery-field" data-field-name="<?php echo esc_attr( $field_name ); ?>">
			<div class="cpm-gallery-preview">
				<?php if ( ! empty( $image_ids ) ) : ?>
					<?php foreach ( $image_ids as $image_id ) : ?>
						<?php
						$image_id = intval( $image_id );
						if ( $image_id > 0 ) :
							$image_url = wp_get_attachment_image_url( $image_id, $preview_size );
							if ( $image_url ) :
						?>
							<div class="cpm-gallery-item" data-id="<?php echo esc_attr( $image_id ); ?>">
								<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
								<button type="button" class="button-link cpm-remove-gallery-item">
									<span class="dashicons dashicons-no-alt"></span>
								</button>
							</div>
						<?php
							endif;
						endif;
						?>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<div class="cpm-gallery-actions">
				<button type="button" class="button cpm-add-gallery-images"><?php esc_html_e( 'Añadir imágenes', 'campos-personalizados' ); ?></button>
			</div>
			<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( implode( ',', $image_ids ) ); ?>" class="cpm-gallery-ids" />
		</div>
		<?php
	}
}

