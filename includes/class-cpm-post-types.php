<?php
/**
 * Custom Post Types
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post Types class
 */
class CPM_Post_Types {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_post_types' ) );
	}

	/**
	 * Register custom post types
	 */
	public function register_post_types() {
		$this->register_field_group_post_type();
	}

	/**
	 * Register field group post type
	 */
	private function register_field_group_post_type() {
		$labels = array(
			'name'                  => __( 'Grupos de Campos', 'campos-personalizados' ),
			'singular_name'         => __( 'Grupo de Campos', 'campos-personalizados' ),
			'menu_name'             => __( 'Campos Personalizados', 'campos-personalizados' ),
			'name_admin_bar'        => __( 'Grupo de Campos', 'campos-personalizados' ),
			'add_new'               => __( 'Añadir nuevo', 'campos-personalizados' ),
			'add_new_item'          => __( 'Añadir nuevo grupo de campos', 'campos-personalizados' ),
			'new_item'              => __( 'Nuevo grupo de campos', 'campos-personalizados' ),
			'edit_item'             => __( 'Editar grupo de campos', 'campos-personalizados' ),
			'view_item'             => __( 'Ver grupo de campos', 'campos-personalizados' ),
			'all_items'             => __( 'Grupos de Campos', 'campos-personalizados' ),
			'search_items'          => __( 'Buscar grupos de campos', 'campos-personalizados' ),
			'not_found'             => __( 'No se encontraron grupos de campos', 'campos-personalizados' ),
			'not_found_in_trash'    => __( 'No se encontraron grupos de campos en la papelera', 'campos-personalizados' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => false, // We'll create custom menu
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => false,
			'query_var'           => false,
			'rewrite'             => false,
			'capability_type'     => 'post',
			'capabilities'        => array(
				'edit_post'          => 'manage_options',
				'read_post'          => 'manage_options',
				'delete_post'        => 'manage_options',
				'edit_posts'         => 'manage_options',
				'edit_others_posts'  => 'manage_options',
				'delete_posts'       => 'manage_options',
				'publish_posts'      => 'manage_options',
				'read_private_posts' => 'manage_options',
			),
			'has_archive'         => false,
			'hierarchical'        => false,
			'menu_position'       => null,
			'supports'            => array( 'title' ),
			'show_in_rest'        => true,
			'rest_base'           => 'cpm-field-groups',
		);

		register_post_type( 'cpm_field_group', $args );
	}
}

