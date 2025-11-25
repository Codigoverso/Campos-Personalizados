<?php
/**
 * Main plugin class
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main CPM Class
 */
class CPM {

	/**
	 * The single instance of the class
	 *
	 * @var CPM
	 */
	protected static $_instance = null;

	/**
	 * Admin instance
	 *
	 * @var CPM_Admin
	 */
	public $admin = null;

	/**
	 * Post Types instance
	 *
	 * @var CPM_Post_Types
	 */
	public $post_types = null;

	/**
	 * Database instance
	 *
	 * @var CPM_Database
	 */
	public $database = null;

	/**
	 * Field Groups instance
	 *
	 * @var CPM_Field_Group
	 */
	public $field_groups = null;

	/**
	 * Main CPM Instance
	 *
	 * @return CPM
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->init_hooks();
		$this->includes();
		$this->init();
	}

	/**
	 * Hook into actions and filters
	 */
	private function init_hooks() {
		add_action( 'init', array( $this, 'load_plugin_textdomain' ) );
	}

	/**
	 * Include required files
	 */
	private function includes() {
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-database.php';
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-post-types.php';
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-field-group.php';
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-field.php';
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-location.php';
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-admin.php';
		require_once CPM_PLUGIN_DIR . 'includes/class-cpm-rest-api.php';
		require_once CPM_PLUGIN_DIR . 'includes/api/functions.php';
	}

	/**
	 * Initialize components
	 */
	private function init() {
		$this->database     = new CPM_Database();
		$this->post_types   = new CPM_Post_Types();
		$this->field_groups = new CPM_Field_Group();
		$this->admin        = new CPM_Admin();

		// Initialize REST API
		new CPM_Rest_API();
	}

	/**
	 * Load plugin textdomain for translations
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'campos-personalizados',
			false,
			dirname( CPM_PLUGIN_BASENAME ) . '/languages/'
		);
	}

	/**
	 * Get the plugin version
	 *
	 * @return string
	 */
	public function get_version() {
		return CPM_VERSION;
	}
}

