<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Records that a revision includes the post's code fields, even if they were all empty.
 *
 * Without this mark, a revision with no code looks the same as one made before version 2.
 *
 * @param int $revision_id Revision ID.
 * @param int $post_id     ID of the post it belongs to.
 * @return void
 */
function nuno_sarmento_ccj_mark_revision( $revision_id, $post_id ) {
	// An autosave may hold only some of the fields.
	if ( wp_is_post_autosave( $revision_id ) ) {
		return;
	}

	$meta_keys = nuno_sarmento_ccj_get_meta_keys();

	if ( array_intersect( $meta_keys, wp_post_revision_meta_keys( (string) get_post_type( $post_id ) ) ) ) {
		update_metadata( 'post', $revision_id, '_nuno_sarmento_ccj_revised', 1 );
	}
}
