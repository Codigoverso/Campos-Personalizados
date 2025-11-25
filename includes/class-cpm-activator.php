<?php
/**
 * Plugin Activator
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Activator class
 */
class CPM_Activator {

	/**
	 * Run on plugin activation
	 */
	public static function activate() {
		// Set default options
		self::set_default_options();

		// Create database tables if needed (for future use)
		self::create_tables();

		// Flush rewrite rules
		flush_rewrite_rules();

		// Set activation flag
		update_option( 'cpm_activated', true );
		update_option( 'cpm_version', CPM_VERSION );
	}

	/**
	 * Set default plugin options
	 */
	private static function set_default_options() {
		$defaults = array(
			'cpm_enable_rest_api'     => true,
			'cpm_enable_gutenberg'    => true,
			'cpm_cache_enabled'       => true,
			'cpm_delete_data_on_uninstall' => false,
		);

		foreach ( $defaults as $key => $value ) {
			if ( get_option( $key ) === false ) {
				add_option( $key, $value );
			}
		}
	}

	/**
	 * Create custom database tables
	 *
	 * Note: Currently using postmeta, but this allows for future optimization
	 */
	private static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// Table for field values cache (optional, for future optimization)
		$table_name = $wpdb->prefix . 'cpm_values';

		$sql = "CREATE TABLE IF NOT EXISTS $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			post_id bigint(20) NOT NULL,
			field_key varchar(255) NOT NULL,
			field_value longtext,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY post_id (post_id),
			KEY field_key (field_key)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}
}

