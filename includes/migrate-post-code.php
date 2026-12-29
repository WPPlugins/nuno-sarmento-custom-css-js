<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prepares code that version 1 saved on individual posts, so that it keeps running exactly as before.
 *
 * Version 1 removed one level of backslashes when it printed JavaScript, so some people doubled them.
 * Those scripts are stored here the way version 1 printed them, with the original kept in a backup field.
 * Content types that already have code are switched on, because version 1 did not check the type.
 *
 * @return void
 */
function nuno_sarmento_ccj_migrate_post_code() {
	global $wpdb;

	$meta_keys = nuno_sarmento_ccj_get_meta_keys();

	// phpcs:disable WordPress.DB.DirectDatabaseQuery -- Runs once per site, straight after updating.
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT post_id, meta_key FROM $wpdb->postmeta WHERE meta_key IN ( %s, %s ) AND INSTR( meta_value, %s ) > 0",
			$meta_keys['js'],
			$meta_keys['js_url'],
			'\\\\'
		)
	);

	$post_types = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT p.post_type FROM $wpdb->posts p INNER JOIN $wpdb->postmeta m ON m.post_id = p.ID WHERE m.meta_key IN ( %s, %s, %s ) AND m.meta_value <> ''",
			$meta_keys['css'],
			$meta_keys['js'],
			$meta_keys['js_url']
		)
	);
	// phpcs:enable

	foreach ( $rows as $row ) {
		$post_id    = (int) $row->post_id;
		$backup_key = '_nuno_sarmento_ccj_v1' . $row->meta_key;

		$code = (string) get_metadata( 'post', $post_id, $row->meta_key, true );

		// The backup is written first. If the code no longer matches it, the code was already converted and may have been edited since.
		if ( ! metadata_exists( 'post', $post_id, $backup_key ) ) {
			add_metadata( 'post', $post_id, $backup_key, wp_slash( $code ), true );
		} elseif ( get_metadata( 'post', $post_id, $backup_key, true ) !== $code ) {
			continue;
		}

		// Updating the field removes one level of slashes, which is exactly what version 1 did on output.
		update_metadata( 'post', $post_id, $row->meta_key, $code );
	}

	$settings = nuno_sarmento_ccj_get_settings();
	$missing  = array_diff( array_intersect( $post_types, get_post_types( array( 'public' => true ) ) ), $settings['post_types'], array( 'attachment' ) );

	if ( $missing ) {
		$settings['post_types'] = array_values( array_merge( $settings['post_types'], $missing ) );
		update_option( 'nuno_sarmento_ccj_settings', $settings );
	}
}
