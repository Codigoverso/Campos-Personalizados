<?php
/**
 * Field Group management
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field Group class
 */
class CPM_Field_Group {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_field_values' ), 10, 2 );
	}

	/**
	 * Add meta boxes for field groups
	 */
	public function add_meta_boxes() {
		$field_groups = $this->get_active_field_groups();

		foreach ( $field_groups as $group ) {
			$location_rules = get_post_meta( $group->ID, 'cpm_location', true );

			if ( empty( $location_rules ) ) {
				continue;
			}

			// Get post types where this group should appear
			$post_types = $this->get_post_types_from_rules( $location_rules );

			foreach ( $post_types as $post_type ) {
				add_meta_box(
					'cpm_field_group_' . $group->ID,
					$group->post_title,
					array( $this, 'render_meta_box' ),
					$post_type,
					'normal',
					'high',
					array( 'group_id' => $group->ID )
				);
			}
		}
	}

	/**
	 * Render meta box
	 *
	 * @param WP_Post $post Current post object.
	 * @param array   $metabox Metabox data.
	 */
	public function render_meta_box( $post, $metabox ) {
		$group_id = $metabox['args']['group_id'];
		$fields   = get_post_meta( $group_id, 'cpm_fields', true );

		if ( empty( $fields ) ) {
			echo '<p>' . esc_html__( 'No hay campos configurados para este grupo.', 'campos-personalizados' ) . '</p>';
			return;
		}

		wp_nonce_field( 'cpm_save_fields_' . $group_id, 'cpm_nonce_' . $group_id );

		echo '<div class="cpm-fields-wrapper">';

		foreach ( $fields as $field ) {
			$this->render_field( $field, $post->ID );
		}

		echo '</div>';
	}

	/**
	 * Render a field
	 *
	 * @param array $field Field configuration.
	 * @param int   $post_id Post ID.
	 */
	private function render_field( $field, $post_id ) {
		$field_type = isset( $field['type'] ) ? $field['type'] : 'text';
		$field_name = isset( $field['name'] ) ? $field['name'] : '';
		$field_label = isset( $field['label'] ) ? $field['label'] : '';
		$field_value = get_post_meta( $post_id, $field_name, true );
		$field_description = isset( $field['description'] ) ? $field['description'] : '';
		$required = isset( $field['required'] ) && $field['required'] ? true : false;

		echo '<div class="cpm-field cpm-field-' . esc_attr( $field_type ) . '">';

		if ( $field_label ) {
			echo '<label class="cpm-field-label">';
			echo esc_html( $field_label );
			if ( $required ) {
				echo ' <span class="required">*</span>';
			}
			echo '</label>';
		}

		// Get field class
		$field_class_name = 'CPM_Field_' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $field_type ) ) );

		if ( class_exists( $field_class_name ) ) {
			$field_object = new $field_class_name();
			$field_object->render_field( $field, $field_value );
		} else {
			// Fallback to text input
			echo '<input type="text" name="' . esc_attr( $field_name ) . '" value="' . esc_attr( $field_value ) . '" class="regular-text" />';
		}

		if ( $field_description ) {
			echo '<p class="description">' . esc_html( $field_description ) . '</p>';
		}

		echo '</div>';
	}

	/**
	 * Save field values
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post Post object.
	 */
	public function save_field_values( $post_id, $post ) {
		// Check if this is an autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check user permissions
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$field_groups = $this->get_active_field_groups();

		foreach ( $field_groups as $group ) {
			// Verify nonce
			$nonce_name = 'cpm_nonce_' . $group->ID;
			if ( ! isset( $_POST[ $nonce_name ] ) || ! wp_verify_nonce( $_POST[ $nonce_name ], 'cpm_save_fields_' . $group->ID ) ) {
				continue;
			}

			$fields = get_post_meta( $group->ID, 'cpm_fields', true );

			if ( empty( $fields ) ) {
				continue;
			}

			foreach ( $fields as $field ) {
				$field_name = isset( $field['name'] ) ? $field['name'] : '';

				if ( empty( $field_name ) ) {
					continue;
				}

				if ( isset( $_POST[ $field_name ] ) ) {
					$value = $_POST[ $field_name ];

					// Sanitize based on field type
					$field_type = isset( $field['type'] ) ? $field['type'] : 'text';
					$value = $this->sanitize_field_value( $value, $field_type );

					update_post_meta( $post_id, $field_name, $value );
				} else {
					// Handle checkboxes that aren't checked
					if ( isset( $field['type'] ) && in_array( $field['type'], array( 'checkbox', 'true-false' ) ) ) {
						update_post_meta( $post_id, $field_name, 0 );
					}
				}
			}
		}
	}

	/**
	 * Sanitize field value
	 *
	 * @param mixed  $value Field value.
	 * @param string $type Field type.
	 * @return mixed Sanitized value
	 */
	private function sanitize_field_value( $value, $type ) {
		switch ( $type ) {
			case 'email':
				return sanitize_email( $value );
			case 'url':
				return esc_url_raw( $value );
			case 'number':
				return is_numeric( $value ) ? $value : 0;
			case 'textarea':
				return sanitize_textarea_field( $value );
			case 'wysiwyg':
				return wp_kses_post( $value );
			default:
				if ( is_array( $value ) ) {
					return array_map( 'sanitize_text_field', $value );
				}
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Get active field groups
	 *
	 * @return array Field groups
	 */
	private function get_active_field_groups() {
		$cache_key = 'cpm_active_field_groups';
		$groups    = wp_cache_get( $cache_key, 'cpm' );

		if ( false === $groups ) {
			$args = array(
				'post_type'      => 'cpm_field_group',
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			);

			$query  = new WP_Query( $args );
			$groups = $query->posts;

			wp_cache_set( $cache_key, $groups, 'cpm', 3600 );
		}

		return $groups;
	}

	/**
	 * Get post types from location rules
	 *
	 * @param array $rules Location rules.
	 * @return array Post types
	 */
	private function get_post_types_from_rules( $rules ) {
		$post_types = array();

		if ( ! is_array( $rules ) ) {
			return $post_types;
		}

		foreach ( $rules as $rule_group ) {
			if ( ! is_array( $rule_group ) ) {
				continue;
			}

			foreach ( $rule_group as $rule ) {
				if ( isset( $rule['param'] ) && $rule['param'] === 'post_type' && isset( $rule['value'] ) ) {
					$post_types[] = $rule['value'];
				}
			}
		}

		return array_unique( $post_types );
	}
}

