<?php
/**
 * Plugin Deactivator
 *
 * @package Campos_Personalizados
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deactivator class
 */
class CPM_Deactivator {

	/**
	 * Run on plugin deactivation
	 */
	public static function deactivate() {
		// Clear scheduled events
		wp_clear_scheduled_hook( 'cpm_cleanup_cache' );

		// Flush rewrite rules
		flush_rewrite_rules();

		// Clear cache
		self::clear_cache();

		// Set deactivation flag
		update_option( 'cpm_deactivated', true );
	}

	/**
	 * Clear all plugin caches
	 */
	private static function clear_cache() {
		global $wpdb;

		// Delete all transients related to the plugin
		$wpdb->query(
			"DELETE FROM {$wpdb->options}
			WHERE option_name LIKE '_transient_cpm_%'
			OR option_name LIKE '_transient_timeout_cpm_%'"
		);

		// Clear WordPress cache
		wp_cache_flush();
	}
}

