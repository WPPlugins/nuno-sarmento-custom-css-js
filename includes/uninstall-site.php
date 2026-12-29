<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deletes everything the plugin stored on one site, if the site owner asked for that in Settings.
 *
 * @return void
 */
function nuno_sarmento_ccj_uninstall_site() {
	$settings = get_option( 'nuno_sarmento_ccj_settings', array() );

	if ( empty( $settings['delete_data'] ) ) {
		return;
	}

	$snippet_ids = get_posts(
		array(
			'post_type'      => 'nuno_sarmento_ccj',
			'post_status'    => array( 'publish', 'draft', 'auto-draft', 'pending', 'private', 'future', 'trash' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $snippet_ids as $snippet_id ) {
		wp_delete_post( $snippet_id, true );
	}

	foreach ( array( 'css', 'js', 'css_external', 'js_external' ) as $field ) {
		delete_post_meta_by_key( '_tend_ccj_custom_' . $field );
		delete_option( '_tend_ccj_custom_' . $field );
		delete_post_meta_by_key( '_nuno_sarmento_ccj_v1_tend_ccj_custom_' . $field );
	}

	delete_post_meta_by_key( '_nuno_sarmento_ccj_revised' );

	foreach ( array( 'settings', 'version', 'migrated', 'lock' ) as $name ) {
		delete_option( 'nuno_sarmento_ccj_' . $name );
	}
}
