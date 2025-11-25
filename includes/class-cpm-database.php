<?php
/**
 * Database operations
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database class
 */
class CPM_Database {

	/**
	 * Get field value
	 *
	 * @param string $field_key Field key or name.
	 * @param int    $post_id   Post ID.
	 * @return mixed Field value or false
	 */
	public function get_value( $field_key, $post_id = null ) {
		if ( is_null( $post_id ) ) {
			$post_id = get_the_ID();
		}

		// Try cache first
		$cache_key = 'cpm_field_' . $field_key . '_' . $post_id;
		$cached    = wp_cache_get( $cache_key, 'cpm_fields' );

		if ( false !== $cached ) {
			return $cached;
		}

		// Get from postmeta
		$value = get_post_meta( $post_id, $field_key, true );

		// Cache the value
		wp_cache_set( $cache_key, $value, 'cpm_fields', 3600 );

		return $value;
	}

	/**
	 * Update field value
	 *
	 * @param string $field_key Field key.
	 * @param mixed  $value     Field value.
	 * @param int    $post_id   Post ID.
	 * @return bool Success status
	 */
	public function update_value( $field_key, $value, $post_id = null ) {
		if ( is_null( $post_id ) ) {
			$post_id = get_the_ID();
		}

		// Update postmeta
		$result = update_post_meta( $post_id, $field_key, $value );

		// Clear cache
		$cache_key = 'cpm_field_' . $field_key . '_' . $post_id;
		wp_cache_delete( $cache_key, 'cpm_fields' );

		return $result !== false;
	}

	/**
	 * Delete field value
	 *
	 * @param string $field_key Field key.
	 * @param int    $post_id   Post ID.
	 * @return bool Success status
	 */
	public function delete_value( $field_key, $post_id = null ) {
		if ( is_null( $post_id ) ) {
			$post_id = get_the_ID();
		}

		// Delete postmeta
		$result = delete_post_meta( $post_id, $field_key );

		// Clear cache
		$cache_key = 'cpm_field_' . $field_key . '_' . $post_id;
		wp_cache_delete( $cache_key, 'cpm_fields' );

		return $result;
	}

	/**
	 * Get all field values for a post
	 *
	 * @param int $post_id Post ID.
	 * @return array Field values
	 */
	public function get_all_values( $post_id = null ) {
		if ( is_null( $post_id ) ) {
			$post_id = get_the_ID();
		}

		// Get all meta for post
		$meta = get_post_meta( $post_id );

		// Filter out WordPress internal fields
		$fields = array();
		foreach ( $meta as $key => $value ) {
			if ( substr( $key, 0, 1 ) !== '_' ) {
				$fields[ $key ] = maybe_unserialize( $value[0] );
			}
		}

		return $fields;
	}

	/**
	 * Get field groups
	 *
	 * @param array $args Query arguments.
	 * @return array Field groups
	 */
	public function get_field_groups( $args = array() ) {
		$defaults = array(
			'post_type'      => 'cpm_field_group',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		);

		$args = wp_parse_args( $args, $defaults );

		$query = new WP_Query( $args );

		return $query->posts;
	}

	/**
	 * Get field group by ID
	 *
	 * @param int $group_id Field group ID.
	 * @return WP_Post|null Field group post or null
	 */
	public function get_field_group( $group_id ) {
		$post = get_post( $group_id );

		if ( $post && 'cpm_field_group' === $post->post_type ) {
			return $post;
		}

		return null;
	}

	/**
	 * Save field group
	 *
	 * @param array $data Field group data.
	 * @return int|WP_Error Post ID on success or WP_Error on failure
	 */
	public function save_field_group( $data ) {
		$post_data = array(
			'post_title'  => $data['title'],
			'post_type'   => 'cpm_field_group',
			'post_status' => isset( $data['status'] ) ? $data['status'] : 'publish',
		);

		if ( isset( $data['id'] ) && $data['id'] > 0 ) {
			$post_data['ID'] = $data['id'];
			$post_id         = wp_update_post( $post_data );
		} else {
			$post_id = wp_insert_post( $post_data );
		}

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		// Save meta data
		if ( isset( $data['fields'] ) ) {
			update_post_meta( $post_id, 'cpm_fields', $data['fields'] );
		}

		if ( isset( $data['location'] ) ) {
			update_post_meta( $post_id, 'cpm_location', $data['location'] );
		}

		if ( isset( $data['settings'] ) ) {
			update_post_meta( $post_id, 'cpm_settings', $data['settings'] );
		}

		return $post_id;
	}

	/**
	 * Delete field group
	 *
	 * @param int $group_id Field group ID.
	 * @return bool Success status
	 */
	public function delete_field_group( $group_id ) {
		$result = wp_delete_post( $group_id, true );
		return $result !== false;
	}
}

