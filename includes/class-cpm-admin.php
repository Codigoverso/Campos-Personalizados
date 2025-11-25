<?php
/**
 * Admin functionality
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin class
 */
class CPM_Admin {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_assets' ) );
		add_action( 'add_meta_boxes_cpm_field_group', array( $this, 'add_field_group_meta_boxes' ) );
		add_action( 'save_post_cpm_field_group', array( $this, 'save_field_group' ), 10, 2 );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'Campos Personalizados', 'campos-personalizados' ),
			__( 'Campos Personalizados', 'campos-personalizados' ),
			'manage_options',
			'edit.php?post_type=cpm_field_group',
			'',
			'dashicons-list-view',
			58
		);

		add_submenu_page(
			'edit.php?post_type=cpm_field_group',
			__( 'Grupos de Campos', 'campos-personalizados' ),
			__( 'Grupos de Campos', 'campos-personalizados' ),
			'manage_options',
			'edit.php?post_type=cpm_field_group'
		);

		add_submenu_page(
			'edit.php?post_type=cpm_field_group',
			__( 'Añadir Nuevo', 'campos-personalizados' ),
			__( 'Añadir Nuevo', 'campos-personalizados' ),
			'manage_options',
			'post-new.php?post_type=cpm_field_group'
		);

		add_submenu_page(
			'edit.php?post_type=cpm_field_group',
			__( 'Herramientas', 'campos-personalizados' ),
			__( 'Herramientas', 'campos-personalizados' ),
			'manage_options',
			'cpm-tools',
			array( $this, 'render_tools_page' )
		);
	}

	/**
	 * Enqueue admin assets
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook ) {
		// Enqueue on CPM pages and on post editors where field groups are shown
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$on_cpm_pages = ( strpos( $hook, 'cpm' ) !== false );
		$on_post_editor = ( $screen && in_array( $screen->base, array( 'post', 'post-new' ), true ) );

		if ( $on_cpm_pages || $on_post_editor ) {
			wp_enqueue_style(
				'cpm-admin',
				CPM_PLUGIN_URL . 'assets/css/admin.css',
				array(),
				CPM_VERSION
			);

			wp_enqueue_script(
				'cpm-admin',
				CPM_PLUGIN_URL . 'assets/js/admin.js',
				array( 'jquery', 'jquery-ui-sortable' ),
				CPM_VERSION,
				true
			);

			wp_localize_script(
				'cpm-admin',
				'cpmAdmin',
				array(
					'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
					'nonce'    => wp_create_nonce( 'cpm_admin_nonce' ),
					'strings'  => array(
						'confirmDelete' => __( '¿Estás seguro de que quieres eliminar este campo?', 'campos-personalizados' ),
						'addField'      => __( 'Añadir Campo', 'campos-personalizados' ),
						'loading'       => __( 'Cargando...', 'campos-personalizados' ),
					),
				)
			);

			// Ensure WordPress media library is available for image/file fields
			wp_enqueue_media();

			// Color picker (used by some fields/settings)
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_script( 'wp-color-picker' );
		}
	}

	/**
	 * Enqueue block editor assets
	 */
	public function enqueue_block_editor_assets() {
		// Ensure assets are available in the block editor (Gutenberg)
		wp_enqueue_style(
			'cpm-admin',
			CPM_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			CPM_VERSION
		);

		wp_enqueue_script(
			'cpm-admin',
			CPM_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			CPM_VERSION,
			true
		);

		wp_localize_script(
			'cpm-admin',
			'cpmAdmin',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'cpm_admin_nonce' ),
				'strings'  => array(
					'confirmDelete' => __( '¿Estás seguro de que quieres eliminar este campo?', 'campos-personalizados' ),
					'addField'      => __( 'Añadir Campo', 'campos-personalizados' ),
					'loading'       => __( 'Cargando...', 'campos-personalizados' ),
				),
			)
		);

		// Media library for image/file fields within Gutenberg
		wp_enqueue_media();

		// Color picker just in case it is used within editor context
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
	}

	/**
	 * Add meta boxes to field group edit screen
	 */
	public function add_field_group_meta_boxes() {
		add_meta_box(
			'cpm_field_group_fields',
			__( 'Campos', 'campos-personalizados' ),
			array( $this, 'render_fields_meta_box' ),
			'cpm_field_group',
			'normal',
			'high'
		);

		add_meta_box(
			'cpm_field_group_location',
			__( 'Ubicación', 'campos-personalizados' ),
			array( $this, 'render_location_meta_box' ),
			'cpm_field_group',
			'normal',
			'high'
		);

		add_meta_box(
			'cpm_field_group_settings',
			__( 'Configuración', 'campos-personalizados' ),
			array( $this, 'render_settings_meta_box' ),
			'cpm_field_group',
			'side',
			'default'
		);
	}

	/**
	 * Render fields meta box
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_fields_meta_box( $post ) {
		$fields = get_post_meta( $post->ID, 'cpm_fields', true );
		if ( ! is_array( $fields ) ) {
			$fields = array();
		}

		wp_nonce_field( 'cpm_save_field_group', 'cpm_field_group_nonce' );

		include CPM_PLUGIN_DIR . 'templates/admin/field-group-fields.php';
	}

	/**
	 * Render location meta box
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_location_meta_box( $post ) {
		$location = get_post_meta( $post->ID, 'cpm_location', true );
		if ( ! is_array( $location ) ) {
			$location = array( array() );
		}

		$location_obj = new CPM_Location();
		$location_params = $location_obj->get_location_params();

		include CPM_PLUGIN_DIR . 'templates/admin/field-group-location.php';
	}

	/**
	 * Render settings meta box
	 *
	 * @param WP_Post $post Current post object.
	 */
	public function render_settings_meta_box( $post ) {
		$settings = get_post_meta( $post->ID, 'cpm_settings', true );
		if ( ! is_array( $settings ) ) {
			$settings = array(
				'position'     => 'normal',
				'style'        => 'default',
				'label_placement' => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen' => array(),
			);
		}

		include CPM_PLUGIN_DIR . 'templates/admin/field-group-settings.php';
	}

	/**
	 * Save field group
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post Post object.
	 */
	public function save_field_group( $post_id, $post ) {
		// Check nonce
		if ( ! isset( $_POST['cpm_field_group_nonce'] ) || ! wp_verify_nonce( $_POST['cpm_field_group_nonce'], 'cpm_save_field_group' ) ) {
			return;
		}

		// Check autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check permissions
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Save fields
		if ( isset( $_POST['cpm_fields'] ) ) {
			$fields = json_decode( stripslashes( $_POST['cpm_fields'] ), true );
			update_post_meta( $post_id, 'cpm_fields', $fields );
		}

		// Save location
		if ( isset( $_POST['cpm_location'] ) ) {
			$location = json_decode( stripslashes( $_POST['cpm_location'] ), true );
			update_post_meta( $post_id, 'cpm_location', $location );
		}

		// Save settings
		if ( isset( $_POST['cpm_settings'] ) ) {
			$settings = array(
				'position'     => sanitize_text_field( $_POST['cpm_settings']['position'] ?? 'normal' ),
				'style'        => sanitize_text_field( $_POST['cpm_settings']['style'] ?? 'default' ),
				'label_placement' => sanitize_text_field( $_POST['cpm_settings']['label_placement'] ?? 'top' ),
				'instruction_placement' => sanitize_text_field( $_POST['cpm_settings']['instruction_placement'] ?? 'label' ),
				'hide_on_screen' => isset( $_POST['cpm_settings']['hide_on_screen'] ) ? array_map( 'sanitize_text_field', $_POST['cpm_settings']['hide_on_screen'] ) : array(),
			);
			update_post_meta( $post_id, 'cpm_settings', $settings );
		}

		// Clear cache
		wp_cache_delete( 'cpm_active_field_groups', 'cpm' );
	}

	/**
	 * Render tools page
	 */
	public function render_tools_page() {
		include CPM_PLUGIN_DIR . 'templates/admin/tools.php';
	}
}
