<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gives up the conversion lock.
 *
 * @return void
 */
function nuno_sarmento_ccj_release_lock() {
	global $wpdb;

	$wpdb->delete( $wpdb->options, array( 'option_name' => 'nuno_sarmento_ccj_lock' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Matches the direct insert in nuno_sarmento_ccj_acquire_lock().
}
