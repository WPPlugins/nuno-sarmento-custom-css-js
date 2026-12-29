<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Describes the front-end page being viewed, for matching against snippet targets.
 *
 * @return array{front: bool, archive: bool, post_type: string, post_id: int, logged_in: bool} Current page details.
 */
function nuno_sarmento_ccj_get_context() {
	return array(
		'front'     => is_front_page(),
		'archive'   => is_home() || is_archive(),
		'post_type' => is_singular() ? (string) get_post_type( get_queried_object_id() ) : '',
		'post_id'   => nuno_sarmento_ccj_get_current_post_id(),
		'logged_in' => is_user_logged_in(),
	);
}
