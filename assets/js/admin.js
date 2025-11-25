/**
 * Admin Scripts
 *
 * @package Campos_Personalizados
 */

(function($) {
	'use strict';

	const CPM_Admin = {
		init: function() {
			this.initFieldEditor();
			this.initLocationEditor();
			this.initImageUpload();
			this.initSortable();
		},

		/**
		 * Initialize field editor
		 */
		initFieldEditor: function() {
			const self = this;

			// Add field
			$('#cpm-add-field').on('click', function() {
				self.addField();
			});

			// Toggle field settings
			$(document).on('click', '.cpm-field-item-header', function() {
				$(this).next('.cpm-field-item-content').slideToggle();
				$(this).find('.dashicons').toggleClass('dashicons-arrow-down-alt2 dashicons-arrow-up-alt2');
			});

			// Delete field
			$(document).on('click', '.cpm-delete-field', function() {
				if (confirm(cpmAdmin.strings.confirmDelete)) {
					$(this).closest('.cpm-field-item').remove();
					self.updateFieldsData();
				}
			});

			// Update field data on input change
			$(document).on('change input', '.cpm-field-label-input, .cpm-field-name-input, .cpm-field-type-input, .cpm-field-description-input, .cpm-field-required-input', function() {
				const $item = $(this).closest('.cpm-field-item');
				const label = $item.find('.cpm-field-label-input').val();
				const type = $item.find('.cpm-field-type-input').val();

				$item.find('.cpm-field-label').text(label || cpmAdmin.strings.addField);
				$item.find('.cpm-field-type').text('(' + type + ')');
			});

			// Auto-generate field name from label
			$(document).on('blur', '.cpm-field-label-input', function() {
				const $item = $(this).closest('.cpm-field-item');
				const $nameInput = $item.find('.cpm-field-name-input');

				if (!$nameInput.val()) {
					const name = $(this).val()
						.toLowerCase()
						.replace(/[^a-z0-9]+/g, '_')
						.replace(/^_|_$/g, '');
					$nameInput.val(name);
				}
			});

			// Save fields data before submit
			$('form#post').on('submit', function() {
				self.updateFieldsData();
			});
		},

		/**
		 * Add new field
		 */
		addField: function() {
			const index = $('.cpm-field-item').length;
			const fieldHTML = `
				<div class="cpm-field-item" data-index="${index}">
					<div class="cpm-field-item-header">
						<span class="cpm-field-handle dashicons dashicons-move"></span>
						<span class="cpm-field-label">${cpmAdmin.strings.addField}</span>
						<span class="cpm-field-type">(text)</span>
						<button type="button" class="button-link cpm-field-toggle">
							<span class="dashicons dashicons-arrow-down-alt2"></span>
						</button>
					</div>
					<div class="cpm-field-item-content">
						<div class="cpm-field-settings">
							<table class="form-table">
								<tr>
									<th><label>Etiqueta del campo</label></th>
									<td><input type="text" class="regular-text cpm-field-label-input" value="" /></td>
								</tr>
								<tr>
									<th><label>Nombre del campo</label></th>
									<td><input type="text" class="regular-text cpm-field-name-input" value="" /></td>
								</tr>
								<tr>
									<th><label>Tipo de campo</label></th>
									<td>
										<select class="cpm-field-type-input">
											<option value="text">Texto</option>
											<option value="textarea">Área de texto</option>
											<option value="number">Número</option>
											<option value="email">Email</option>
											<option value="url">URL</option>
											<option value="select">Selector</option>
											<option value="checkbox">Casilla</option>
											<option value="radio">Radio</option>
											<option value="true-false">Verdadero/Falso</option>
											<option value="image">Imagen</option>
											<option value="file">Archivo</option>
											<option value="gallery">Galería</option>
											<option value="wysiwyg">WYSIWYG</option>
										</select>
									</td>
								</tr>
								<tr>
									<th><label>Instrucciones</label></th>
									<td><textarea class="large-text cpm-field-description-input" rows="3"></textarea></td>
								</tr>
								<tr>
									<th><label>Obligatorio</label></th>
									<td><label><input type="checkbox" class="cpm-field-required-input" /> ¿Campo obligatorio?</label></td>
								</tr>
							</table>
						</div>
						<div class="cpm-field-actions">
							<button type="button" class="button button-link-delete cpm-delete-field">Eliminar campo</button>
						</div>
					</div>
				</div>
			`;

			$('.cpm-no-fields').remove();
			$('#cpm-fields-list').append(fieldHTML);
		},

		/**
		 * Update fields data in hidden input
		 */
		updateFieldsData: function() {
			const fields = [];

			$('.cpm-field-item').each(function() {
				const field = {
					label: $(this).find('.cpm-field-label-input').val(),
					name: $(this).find('.cpm-field-name-input').val(),
					type: $(this).find('.cpm-field-type-input').val(),
					description: $(this).find('.cpm-field-description-input').val(),
					required: $(this).find('.cpm-field-required-input').is(':checked')
				};

				fields.push(field);
			});

			$('#cpm-fields-data').val(JSON.stringify(fields));
		},

		/**
		 * Initialize location editor
		 */
		initLocationEditor: function() {
			const self = this;

			// Add rule
			$(document).on('click', '.cpm-add-rule', function() {
				const $group = $(this).closest('.cpm-location-group');
				self.addRule($group);
			});

			// Remove rule
			$(document).on('click', '.cpm-remove-rule', function() {
				$(this).closest('.cpm-location-rule').remove();
				self.updateLocationData();
			});

			// Add location group
			$('#cpm-add-location-group').on('click', function() {
				self.addLocationGroup();
			});

			// Update location data on change
			$(document).on('change', '.cpm-location-param, .cpm-location-operator, .cpm-location-value', function() {
				self.updateLocationData();
			});

			// Save location data before submit
			$('form#post').on('submit', function() {
				self.updateLocationData();
			});
		},

		/**
		 * Add location rule
		 */
		addRule: function($group) {
			const ruleIndex = $group.find('.cpm-location-rule').length;
			const ruleHTML = `
				<div class="cpm-location-rule" data-rule-index="${ruleIndex}">
					<select class="cpm-location-param">
						<option value="post_type">Tipo de entrada</option>
						<option value="post_template">Plantilla de página</option>
						<option value="post_category">Categoría</option>
					</select>
					<select class="cpm-location-operator">
						<option value="==">es igual a</option>
						<option value="!=">no es igual a</option>
					</select>
					<select class="cpm-location-value">
						<option value="post">Entrada</option>
						<option value="page">Página</option>
					</select>
					<button type="button" class="button cpm-remove-rule">Eliminar</button>
					<div class="cpm-rule-and">
						<button type="button" class="button cpm-add-rule">y</button>
					</div>
				</div>
			`;

			$group.find('.cpm-location-rules').append(ruleHTML);
		},

		/**
		 * Add location group
		 */
		addLocationGroup: function() {
			const groupIndex = $('.cpm-location-group').length;
			const groupHTML = `
				<div class="cpm-location-or">
					<span>o</span>
				</div>
				<div class="cpm-location-group" data-group-index="${groupIndex}">
					<div class="cpm-location-rules">
						<div class="cpm-location-rule" data-rule-index="0">
							<select class="cpm-location-param">
								<option value="post_type">Tipo de entrada</option>
								<option value="post_template">Plantilla de página</option>
								<option value="post_category">Categoría</option>
							</select>
							<select class="cpm-location-operator">
								<option value="==">es igual a</option>
								<option value="!=">no es igual a</option>
							</select>
							<select class="cpm-location-value">
								<option value="post">Entrada</option>
								<option value="page">Página</option>
							</select>
							<div class="cpm-rule-and">
								<button type="button" class="button cpm-add-rule">y</button>
							</div>
						</div>
					</div>
				</div>
			`;

			$('#cpm-location-groups').append(groupHTML);
		},

		/**
		 * Update location data in hidden input
		 */
		updateLocationData: function() {
			const location = [];

			$('.cpm-location-group').each(function() {
				const group = [];

				$(this).find('.cpm-location-rule').each(function() {
					const rule = {
						param: $(this).find('.cpm-location-param').val(),
						operator: $(this).find('.cpm-location-operator').val(),
						value: $(this).find('.cpm-location-value').val()
					};

					group.push(rule);
				});

				location.push(group);
			});

			$('#cpm-location-data').val(JSON.stringify(location));
		},

		/**
		 * Initialize image upload
		 */
		initImageUpload: function() {
			let mediaUploader;

			// Upload image
			$(document).on('click', '.cpm-upload-image', function(e) {
				e.preventDefault();

				const $field = $(this).closest('.cpm-image-field');

				mediaUploader = wp.media({
					title: 'Seleccionar imagen',
					button: {
						text: 'Usar esta imagen'
					},
					multiple: false
				});

				mediaUploader.on('select', function() {
					const attachment = mediaUploader.state().get('selection').first().toJSON();
					$field.find('.cpm-image-id').val(attachment.id);
					const $preview = $field.find('.cpm-image-preview');
					let $img = $preview.find('img');
					if ($img.length === 0) {
						$img = $('<img/>').css({ maxWidth: '150px', height: 'auto' });
						$preview.prepend($img);
					}
					$img.attr('src', attachment.url);
					$preview.show();
					$field.find('.cpm-image-upload').hide();
				});

				mediaUploader.open();
			});

			// Remove image
			$(document).on('click', '.cpm-remove-image', function(e) {
				e.preventDefault();

				const $field = $(this).closest('.cpm-image-field');
				$field.find('.cpm-image-id').val('');
				const $preview = $field.find('.cpm-image-preview');
				$preview.find('img').remove();
				$preview.hide();
				$field.find('.cpm-image-upload').show();
			});

			// Upload file
			$(document).on('click', '.cpm-upload-file', function(e) {
				e.preventDefault();

				const $field = $(this).closest('.cpm-file-field');

				const fileUploader = wp.media({
					title: 'Seleccionar archivo',
					button: {
						text: 'Usar este archivo'
					},
					multiple: false
				});

				fileUploader.on('select', function() {
					const attachment = fileUploader.state().get('selection').first().toJSON();
					$field.find('.cpm-file-id').val(attachment.id);
					$field.find('.cpm-file-preview a').attr('href', attachment.url).find('span').next().text(attachment.filename);
					$field.find('.cpm-file-preview').show();
					$field.find('.cpm-file-upload').hide();
				});

				fileUploader.open();
			});

			// Remove file
			$(document).on('click', '.cpm-remove-file', function(e) {
				e.preventDefault();

				const $field = $(this).closest('.cpm-file-field');
				$field.find('.cpm-file-id').val('');
				$field.find('.cpm-file-preview').hide();
				$field.find('.cpm-file-upload').show();
			});

			// Upload gallery images
			$(document).on('click', '.cpm-add-gallery-images', function(e) {
				e.preventDefault();

				const $field = $(this).closest('.cpm-gallery-field');
				const existingIds = $field.find('.cpm-gallery-ids').val().split(',').filter(id => id);

				const galleryUploader = wp.media({
					title: 'Seleccionar imágenes',
					button: { text: 'Añadir a la galería' },
					multiple: 'toggle'
				});

				// Preselect existing attachments so they appear checked
				galleryUploader.on('open', function(){
					const selection = galleryUploader.state().get('selection');
					existingIds.forEach(function(id){
						const attachment = wp.media.attachment(id);
						attachment.fetch();
						selection.add(attachment);
					});
				});

				galleryUploader.on('select', function() {
					const attachments = galleryUploader.state().get('selection').toJSON();
					const $preview = $field.find('.cpm-gallery-preview');
					const selectedIds = attachments.map(a => String(a.id));

					// Limpiar preview y reconstruir en el orden del modal
					$preview.empty();
					attachments.forEach(function(att){
						const idStr = String(att.id);
						const $item = $('<div class="cpm-gallery-item" data-id="' + idStr + '"></div>');
						$item.append('<img src="' + att.url + '" alt="" />');
						$item.append('<button type="button" class="button-link cpm-remove-gallery-item"><span class="dashicons dashicons-no-alt"></span></button>');
						$preview.append($item);
					});

					// Sync hidden con el orden exacto
					$field.find('.cpm-gallery-ids').val(selectedIds.join(','));

					// Re-inicializar sortable por si se perdió al vaciar el contenedor
					$preview.sortable({
						items: '.cpm-gallery-item',
						update: function() {
							const ids = [];
							$preview.find('.cpm-gallery-item').each(function() {
								ids.push($(this).data('id'));
							});
							$field.find('.cpm-gallery-ids').val(ids.join(','));
						}
					});
				});

				galleryUploader.open();
			});

			// Remove gallery item
			$(document).on('click', '.cpm-remove-gallery-item', function(e) {
				e.preventDefault();

				const $item = $(this).closest('.cpm-gallery-item');
				const $field = $item.closest('.cpm-gallery-field');
				const imageId = $item.data('id');

				$item.remove();

				const currentIds = $field.find('.cpm-gallery-ids').val().split(',').filter(id => id != imageId);
				$field.find('.cpm-gallery-ids').val(currentIds.join(','));
			});

			// Make gallery sortable
			$('.cpm-gallery-preview').sortable({
				items: '.cpm-gallery-item',
				tolerance: 'pointer',
				revert: 150,
				placeholder: 'cpm-gallery-placeholder',
				forcePlaceholderSize: true,
				distance: 5,
				scroll: true,
				scrollSensitivity: 60,
				opacity: 0.8,
				update: function() {
					const $field = $(this).closest('.cpm-gallery-field');
					const ids = [];
					$(this).find('.cpm-gallery-item').each(function() {
						ids.push($(this).data('id'));
					});
					$field.find('.cpm-gallery-ids').val(ids.join(','));
				}
			});
		},

		/**
		 * Initialize sortable
		 */
		initSortable: function() {
			$('#cpm-fields-list').sortable({
				handle: '.cpm-field-handle',
				placeholder: 'cpm-field-placeholder',
				update: function() {
					CPM_Admin.updateFieldsData();
				}
			});
		}
	};

	// Initialize on document ready
	$(document).ready(function() {
		CPM_Admin.init();
	});

})(jQuery);
