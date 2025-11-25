<?php
/**
 * Field Group Location Template
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="cpm-location-container">
	<p><?php esc_html_e( 'Define dónde debe aparecer este grupo de campos personalizados.', 'campos-personalizados' ); ?></p>

	<div class="cpm-location-groups" id="cpm-location-groups">
		<?php if ( ! empty( $location ) ) : ?>
			<?php foreach ( $location as $group_index => $rule_group ) : ?>
				<div class="cpm-location-group" data-group-index="<?php echo esc_attr( $group_index ); ?>">
					<div class="cpm-location-rules">
						<?php if ( ! empty( $rule_group ) ) : ?>
							<?php foreach ( $rule_group as $rule_index => $rule ) : ?>
								<div class="cpm-location-rule" data-rule-index="<?php echo esc_attr( $rule_index ); ?>">
									<select class="cpm-location-param">
										<?php foreach ( $location_params as $param_key => $param_data ) : ?>
											<option value="<?php echo esc_attr( $param_key ); ?>" <?php selected( $rule['param'] ?? '', $param_key ); ?>>
												<?php echo esc_html( $param_data['label'] ); ?>
											</option>
										<?php endforeach; ?>
									</select>

									<select class="cpm-location-operator">
										<option value="==" <?php selected( $rule['operator'] ?? '', '==' ); ?>><?php esc_html_e( 'es igual a', 'campos-personalizados' ); ?></option>
										<option value="!=" <?php selected( $rule['operator'] ?? '', '!=' ); ?>><?php esc_html_e( 'no es igual a', 'campos-personalizados' ); ?></option>
									</select>

									<select class="cpm-location-value">
										<?php
										$current_param = $rule['param'] ?? 'post_type';
										if ( isset( $location_params[ $current_param ]['choices'] ) ) {
											foreach ( $location_params[ $current_param ]['choices'] as $choice_value => $choice_label ) {
												printf(
													'<option value="%s" %s>%s</option>',
													esc_attr( $choice_value ),
													selected( $rule['value'] ?? '', $choice_value, false ),
													esc_html( $choice_label )
												);
											}
										}
										?>
									</select>

									<?php if ( $rule_index > 0 ) : ?>
										<button type="button" class="button cpm-remove-rule"><?php esc_html_e( 'Eliminar', 'campos-personalizados' ); ?></button>
									<?php endif; ?>

									<?php if ( $rule_index === count( $rule_group ) - 1 ) : ?>
										<div class="cpm-rule-and">
											<button type="button" class="button cpm-add-rule"><?php esc_html_e( 'y', 'campos-personalizados' ); ?></button>
										</div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						<?php else : ?>
							<div class="cpm-location-rule" data-rule-index="0">
								<select class="cpm-location-param">
									<?php foreach ( $location_params as $param_key => $param_data ) : ?>
										<option value="<?php echo esc_attr( $param_key ); ?>">
											<?php echo esc_html( $param_data['label'] ); ?>
										</option>
									<?php endforeach; ?>
								</select>

								<select class="cpm-location-operator">
									<option value="=="><?php esc_html_e( 'es igual a', 'campos-personalizados' ); ?></option>
									<option value="!="><?php esc_html_e( 'no es igual a', 'campos-personalizados' ); ?></option>
								</select>

								<select class="cpm-location-value">
									<?php
									$first_param = array_key_first( $location_params );
									if ( isset( $location_params[ $first_param ]['choices'] ) ) {
										foreach ( $location_params[ $first_param ]['choices'] as $choice_value => $choice_label ) {
											printf(
												'<option value="%s">%s</option>',
												esc_attr( $choice_value ),
												esc_html( $choice_label )
											);
										}
									}
									?>
								</select>

								<div class="cpm-rule-and">
									<button type="button" class="button cpm-add-rule"><?php esc_html_e( 'y', 'campos-personalizados' ); ?></button>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $group_index < count( $location ) - 1 ) : ?>
						<div class="cpm-location-or">
							<span><?php esc_html_e( 'o', 'campos-personalizados' ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<p class="cpm-no-location"><?php esc_html_e( 'No hay reglas de ubicación configuradas.', 'campos-personalizados' ); ?></p>
		<?php endif; ?>
	</div>

	<button type="button" class="button" id="cpm-add-location-group">
		<?php esc_html_e( 'Añadir grupo de reglas (o)', 'campos-personalizados' ); ?>
	</button>

	<input type="hidden" name="cpm_location" id="cpm-location-data" value="" />
</div>

