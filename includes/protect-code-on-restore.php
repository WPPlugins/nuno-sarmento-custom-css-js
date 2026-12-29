<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stops WordPress deleting code when it restores a revision that never recorded any.
 *
 * Runs just before WordPress restores the fields, which it does by deleting each one and then copying
 * it from the revision. Fields the revision does not have are left alone.
 *
 * @param int $post_id     Post being restored.
 * @param int $revision_id Revision it is being restored from.
 * @return void
 */
function nuno_sarmento_ccj_protect_code_on_restore( $post_id, $revision_id ) {
	$missing = array();
	$fields  = array( '_nuno_sarmento_ccj_snippet' );

	if ( ! metadata_exists( 'post', $revision_id, '_nuno_sarmento_ccj_revised' ) ) {
		$fields = array_merge( $fields, array_values( nuno_sarmento_ccj_get_meta_keys() ) );
	}

	foreach ( $fields as $meta_key ) {
		if ( ! metadata_exists( 'post', $revision_id, $meta_key ) ) {
			$missing[] = $meta_key;
		}
	}

	$filter = static function ( $meta_keys ) use ( $missing ) {
		return array_values( array_diff( $meta_keys, $missing ) );
	};

	add_filter( 'wp_post_revision_meta_keys', $filter );
	add_action(
		'wp_restore_post_revision',
		static function () use ( $filter ) {
			remove_filter( 'wp_post_revision_meta_keys', $filter );
		},
		11
	);
}
