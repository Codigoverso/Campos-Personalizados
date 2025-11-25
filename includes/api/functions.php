<?php
/**
 * Public API functions
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get field value
 *
 * @param string $selector Field key or name.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @param bool   $format   Whether to format the value.
 * @return mixed Field value
 */
function get_field( $selector, $post_id = null, $format = true ) {
	if ( is_null( $post_id ) ) {
		$post_id = get_the_ID();
	}

	$database = new CPM_Database();
	$value    = $database->get_value( $selector, $post_id );

	if ( $format ) {
		$value = apply_filters( 'cpm_format_value', $value, $selector, $post_id );
	}

	return $value;
}

/**
 * Display field value
 *
 * @param string $selector Field key or name.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @param bool   $format   Whether to format the value.
 */
function the_field( $selector, $post_id = null, $format = true ) {
	$value = get_field( $selector, $post_id, $format );

	if ( is_array( $value ) ) {
		echo '<pre>';
		print_r( $value );
		echo '</pre>';
	} else {
		echo $value;
	}
}

/**
 * Update field value
 *
 * @param string $selector Field key or name.
 * @param mixed  $value    Field value.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @return bool Success status
 */
function update_field( $selector, $value, $post_id = null ) {
	if ( is_null( $post_id ) ) {
		$post_id = get_the_ID();
	}

	$database = new CPM_Database();
	return $database->update_value( $selector, $value, $post_id );
}

/**
 * Delete field value
 *
 * @param string $selector Field key or name.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @return bool Success status
 */
function delete_field( $selector, $post_id = null ) {
	if ( is_null( $post_id ) ) {
		$post_id = get_the_ID();
	}

	$database = new CPM_Database();
	return $database->delete_value( $selector, $post_id );
}

/**
 * Get all field values for a post
 *
 * @param int  $post_id Post ID. Defaults to current post.
 * @param bool $format  Whether to format the values.
 * @return array Field values
 */
function get_fields( $post_id = null, $format = true ) {
	if ( is_null( $post_id ) ) {
		$post_id = get_the_ID();
	}

	$database = new CPM_Database();
	$fields   = $database->get_all_values( $post_id );

	if ( $format ) {
		foreach ( $fields as $key => $value ) {
			$fields[ $key ] = apply_filters( 'cpm_format_value', $value, $key, $post_id );
		}
	}

	return $fields;
}

/**
 * Check if field has value
 *
 * @param string $selector Field key or name.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @return bool Has value
 */
function has_field( $selector, $post_id = null ) {
	$value = get_field( $selector, $post_id, false );
	return ! empty( $value );
}

/**
 * Get field object
 *
 * @param string $selector Field key or name.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @return array|false Field object or false
 */
function get_field_object( $selector, $post_id = null ) {
	if ( is_null( $post_id ) ) {
		$post_id = get_the_ID();
	}

	// Get all field groups
	$database     = new CPM_Database();
	$field_groups = $database->get_field_groups();

	// Search for field
	foreach ( $field_groups as $group ) {
		$fields = get_post_meta( $group->ID, 'cpm_fields', true );

		if ( empty( $fields ) ) {
			continue;
		}

		foreach ( $fields as $field ) {
			if ( isset( $field['name'] ) && $field['name'] === $selector ) {
				$field['value'] = get_field( $selector, $post_id, false );
				return $field;
			}
		}
	}

	return false;
}

/**
 * Check if repeater has rows
 *
 * @param string $selector Field key or name.
 * @param int    $post_id  Post ID. Defaults to current post.
 * @return bool Has rows
 */
function have_rows( $selector, $post_id = null ) {
	if ( is_null( $post_id ) ) {
		$post_id = get_the_ID();
	}

	$value = get_field( $selector, $post_id, false );

	if ( ! is_array( $value ) || empty( $value ) ) {
		return false;
	}

	// Initialize global row counter
	global $cpm_row_data;
	if ( ! isset( $cpm_row_data ) ) {
		$cpm_row_data = array();
	}

	$cpm_row_data[ $selector ] = array(
		'rows'    => $value,
		'current' => -1,
		'count'   => count( $value ),
	);

	return true;
}

/**
 * Get next row in repeater
 *
 * @param string $selector Field key or name.
 * @return bool Has next row
 */
function the_row( $selector = null ) {
	global $cpm_row_data;

	if ( empty( $cpm_row_data ) ) {
		return false;
	}

	// If selector not provided, use last one
	if ( is_null( $selector ) ) {
		end( $cpm_row_data );
		$selector = key( $cpm_row_data );
	}

	if ( ! isset( $cpm_row_data[ $selector ] ) ) {
		return false;
	}

	$cpm_row_data[ $selector ]['current']++;

	return $cpm_row_data[ $selector ]['current'] < $cpm_row_data[ $selector ]['count'];
}

/**
 * Get sub field value within repeater
 *
 * @param string $selector Sub field key or name.
 * @return mixed Sub field value
 */
function get_sub_field( $selector ) {
	global $cpm_row_data;

	if ( empty( $cpm_row_data ) ) {
		return false;
	}

	// Get last row data
	end( $cpm_row_data );
	$parent_selector = key( $cpm_row_data );
	$current_row     = $cpm_row_data[ $parent_selector ]['current'];
	$rows            = $cpm_row_data[ $parent_selector ]['rows'];

	if ( ! isset( $rows[ $current_row ][ $selector ] ) ) {
		return false;
	}

	return $rows[ $current_row ][ $selector ];
}

/**
 * Display sub field value
 *
 * @param string $selector Sub field key or name.
 */
function the_sub_field( $selector ) {
	echo get_sub_field( $selector );
}

/**
 * Get row index
 *
 * @return int Row index (0-based)
 */
function get_row_index() {
	global $cpm_row_data;

	if ( empty( $cpm_row_data ) ) {
		return false;
	}

	end( $cpm_row_data );
	$selector = key( $cpm_row_data );

	return $cpm_row_data[ $selector ]['current'];
}

/**
 * Reset postdata for repeater
 */
function reset_rows() {
	global $cpm_row_data;
	$cpm_row_data = array();
}

