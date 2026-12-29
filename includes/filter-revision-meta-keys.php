<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Leaves custom code out of revisions and autosaves handled for users who may not change it.
 *
 * WordPress copies revisioned fields to and from autosaves without checking who is allowed to edit
 * them, so without this an author could add a script by restoring their own autosave.
 *
 * @param string[] $meta_keys Meta keys that are kept in revisions.
 * @return string[] Meta keys the current user may revise.
 */
function nuno_sarmento_ccj_filter_revision_meta_keys( $meta_keys ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		return $meta_keys;
	}

	return array_values( array_diff( $meta_keys, nuno_sarmento_ccj_get_meta_keys() ) );
}
