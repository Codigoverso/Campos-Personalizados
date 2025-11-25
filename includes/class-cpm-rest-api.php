<?php
/**
 * REST API endpoints
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API class
 */
class CPM_Rest_API {

	/**
	 * Namespace
	 *
	 * @var string
	 */
	private $namespace = 'cpm/v1';

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register REST API routes
	 */
	public function register_routes() {
		// Field groups
		register_rest_route(
			$this->namespace,
			'/field-groups',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_field_groups' ),
				'permission_callback' => array( $this, 'check_permission' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/field-groups/(?P<id>\d+)',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_field_group' ),
				'permission_callback' => array( $this, 'check_permission' ),
			)
		);

		// Field values
		register_rest_route(
			$this->namespace,
			'/fields/(?P<post_id>\d+)',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_fields' ),
					'permission_callback' => array( $this, 'check_permission' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'update_fields' ),
					'permission_callback' => array( $this, 'check_edit_permission' ),
				),
			)
		);

		// Single field value
		register_rest_route(
			$this->namespace,
			'/fields/(?P<post_id>\d+)/(?P<field_key>[a-zA-Z0-9_-]+)',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_field' ),
					'permission_callback' => array( $this, 'check_permission' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'update_field' ),
					'permission_callback' => array( $this, 'check_edit_permission' ),
				),
			)
		);
	}

	/**
	 * Get all field groups
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response Response object
	 */
	public function get_field_groups( $request ) {
		$database = new CPM_Database();
		$groups   = $database->get_field_groups();

		$data = array();
		foreach ( $groups as $group ) {
			$data[] = array(
				'id'       => $group->ID,
				'title'    => $group->post_title,
				'fields'   => get_post_meta( $group->ID, 'cpm_fields', true ),
				'location' => get_post_meta( $group->ID, 'cpm_location', true ),
				'settings' => get_post_meta( $group->ID, 'cpm_settings', true ),
			);
		}

		return new WP_REST_Response( $data, 200 );
	}

	/**
	 * Get single field group
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response Response object
	 */
	public function get_field_group( $request ) {
		$group_id = $request['id'];
		$database = new CPM_Database();
		$group    = $database->get_field_group( $group_id );

		if ( ! $group ) {
			return new WP_REST_Response(
				array( 'message' => __( 'Grupo de campos no encontrado', 'campos-personalizados' ) ),
				404
			);
		}

		$data = array(
			'id'       => $group->ID,
			'title'    => $group->post_title,
			'fields'   => get_post_meta( $group->ID, 'cpm_fields', true ),
			'location' => get_post_meta( $group->ID, 'cpm_location', true ),
			'settings' => get_post_meta( $group->ID, 'cpm_settings', true ),
		);

		return new WP_REST_Response( $data, 200 );
	}

	/**
	 * Get all fields for a post
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response Response object
	 */
	public function get_fields( $request ) {
		$post_id  = $request['post_id'];
		$database = new CPM_Database();
		$fields   = $database->get_all_values( $post_id );

		return new WP_REST_Response( $fields, 200 );
	}

	/**
	 * Get single field value
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response Response object
	 */
	public function get_field( $request ) {
		$post_id   = $request['post_id'];
		$field_key = $request['field_key'];
		$database  = new CPM_Database();
		$value     = $database->get_value( $field_key, $post_id );

		return new WP_REST_Response(
			array(
				'field' => $field_key,
				'value' => $value,
			),
			200
		);
	}

	/**
	 * Update multiple fields
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response Response object
	 */
	public function update_fields( $request ) {
		$post_id  = $request['post_id'];
		$fields   = $request->get_json_params();
		$database = new CPM_Database();

		foreach ( $fields as $field_key => $value ) {
			$database->update_value( $field_key, $value, $post_id );
		}

		return new WP_REST_Response(
			array( 'message' => __( 'Campos actualizados correctamente', 'campos-personalizados' ) ),
			200
		);
	}

	/**
	 * Update single field
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response Response object
	 */
	public function update_field( $request ) {
		$post_id   = $request['post_id'];
		$field_key = $request['field_key'];
		$value     = $request->get_json_params()['value'] ?? '';
		$database  = new CPM_Database();

		$result = $database->update_value( $field_key, $value, $post_id );

		if ( $result ) {
			return new WP_REST_Response(
				array( 'message' => __( 'Campo actualizado correctamente', 'campos-personalizados' ) ),
				200
			);
		}

		return new WP_REST_Response(
			array( 'message' => __( 'Error al actualizar el campo', 'campos-personalizados' ) ),
			500
		);
	}

	/**
	 * Check permission
	 *
	 * @return bool Has permission
	 */
	public function check_permission() {
		return current_user_can( 'edit_posts' );
	}

	/**
	 * Check edit permission
	 *
	 * @return bool Has permission
	 */
	public function check_edit_permission() {
		return current_user_can( 'edit_posts' );
	}
}

