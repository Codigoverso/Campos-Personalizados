<?php
/**
 * Tools Page Template
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap">
	<h1><?php esc_html_e( 'Herramientas de Campos Personalizados', 'campos-personalizados' ); ?></h1>

	<div class="cpm-tools-section">
		<h2><?php esc_html_e( 'Exportar Grupos de Campos', 'campos-personalizados' ); ?></h2>
		<p><?php esc_html_e( 'Exporta grupos de campos como JSON para importarlos en otro sitio.', 'campos-personalizados' ); ?></p>
		<button type="button" class="button button-primary" id="cpm-export-fields">
			<?php esc_html_e( 'Exportar JSON', 'campos-personalizados' ); ?>
		</button>
	</div>

	<div class="cpm-tools-section">
		<h2><?php esc_html_e( 'Importar Grupos de Campos', 'campos-personalizados' ); ?></h2>
		<p><?php esc_html_e( 'Importa grupos de campos desde un archivo JSON.', 'campos-personalizados' ); ?></p>
		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'cpm_import_fields', 'cpm_import_nonce' ); ?>
			<input type="file" name="cpm_import_file" accept=".json" />
			<button type="submit" name="cpm_import_submit" class="button button-primary">
				<?php esc_html_e( 'Importar JSON', 'campos-personalizados' ); ?>
			</button>
		</form>
	</div>

	<div class="cpm-tools-section">
		<h2><?php esc_html_e( 'Limpiar Caché', 'campos-personalizados' ); ?></h2>
		<p><?php esc_html_e( 'Limpia todos los datos en caché del plugin.', 'campos-personalizados' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'cpm_clear_cache', 'cpm_clear_cache_nonce' ); ?>
			<button type="submit" name="cpm_clear_cache_submit" class="button">
				<?php esc_html_e( 'Limpiar Caché', 'campos-personalizados' ); ?>
			</button>
		</form>
	</div>

	<div class="cpm-tools-section">
		<h2><?php esc_html_e( 'Información del Sistema', 'campos-personalizados' ); ?></h2>
		<table class="widefat">
			<tbody>
				<tr>
					<td><strong><?php esc_html_e( 'Versión del Plugin', 'campos-personalizados' ); ?></strong></td>
					<td><?php echo esc_html( CPM_VERSION ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Versión de WordPress', 'campos-personalizados' ); ?></strong></td>
					<td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Versión de PHP', 'campos-personalizados' ); ?></strong></td>
					<td><?php echo esc_html( phpversion() ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Grupos de Campos Totales', 'campos-personalizados' ); ?></strong></td>
					<td><?php echo esc_html( wp_count_posts( 'cpm_field_group' )->publish ); ?></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<?php
// Handle form submissions
if ( isset( $_POST['cpm_clear_cache_submit'] ) && check_admin_referer( 'cpm_clear_cache', 'cpm_clear_cache_nonce' ) ) {
	wp_cache_flush();
	delete_transient( 'cpm_active_field_groups' );
	echo '<div class="notice notice-success"><p>' . esc_html__( 'Caché limpiada correctamente.', 'campos-personalizados' ) . '</p></div>';
}
?>

