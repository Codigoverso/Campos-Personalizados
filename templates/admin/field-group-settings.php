<?php
/**
 * Field Group Settings Template
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="cpm-settings-container">
	<table class="form-table">
		<tr>
			<th><label><?php esc_html_e( 'Posición', 'campos-personalizados' ); ?></label></th>
			<td>
				<select name="cpm_settings[position]">
					<option value="normal" <?php selected( $settings['position'] ?? 'normal', 'normal' ); ?>><?php esc_html_e( 'Normal (después del contenido)', 'campos-personalizados' ); ?></option>
					<option value="side" <?php selected( $settings['position'] ?? 'normal', 'side' ); ?>><?php esc_html_e( 'Lateral', 'campos-personalizados' ); ?></option>
					<option value="advanced" <?php selected( $settings['position'] ?? 'normal', 'advanced' ); ?>><?php esc_html_e( 'Avanzado', 'campos-personalizados' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label><?php esc_html_e( 'Estilo', 'campos-personalizados' ); ?></label></th>
			<td>
				<select name="cpm_settings[style]">
					<option value="default" <?php selected( $settings['style'] ?? 'default', 'default' ); ?>><?php esc_html_e( 'Por defecto', 'campos-personalizados' ); ?></option>
					<option value="seamless" <?php selected( $settings['style'] ?? 'default', 'seamless' ); ?>><?php esc_html_e( 'Sin bordes', 'campos-personalizados' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label><?php esc_html_e( 'Ubicación de etiqueta', 'campos-personalizados' ); ?></label></th>
			<td>
				<select name="cpm_settings[label_placement]">
					<option value="top" <?php selected( $settings['label_placement'] ?? 'top', 'top' ); ?>><?php esc_html_e( 'Arriba', 'campos-personalizados' ); ?></option>
					<option value="left" <?php selected( $settings['label_placement'] ?? 'top', 'left' ); ?>><?php esc_html_e( 'Izquierda', 'campos-personalizados' ); ?></option>
				</select>
			</td>
		</tr>
	</table>
</div>

