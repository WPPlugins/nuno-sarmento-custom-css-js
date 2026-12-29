<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Takes the conversion lock, so that two requests cannot convert the same code.
 *
 * Uses the database directly because add_option() can report success when the row already exists.
 *
 * @return bool True when this request holds the lock.
 */
function nuno_sarmento_ccj_acquire_lock() {
	global $wpdb;

	// phpcs:disable WordPress.DB.DirectDatabaseQuery -- A lock must not be read from a cache.
	$inserted = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO $wpdb->options ( option_name, option_value, autoload ) VALUES ( %s, %s, 'off' )", 'nuno_sarmento_ccj_lock', (string) time() ) );

	if ( $inserted ) {
		return true;
	}

	// A lock older than five minutes was left behind by a request that crashed. The next request takes over.
	$wpdb->query( $wpdb->prepare( "DELETE FROM $wpdb->options WHERE option_name = %s AND CAST( option_value AS SIGNED ) < %d", 'nuno_sarmento_ccj_lock', time() - 5 * MINUTE_IN_SECONDS ) );
	// phpcs:enable

	return false;
}
