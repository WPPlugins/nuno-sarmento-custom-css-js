<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checks whether the current user may change the custom code of a post.
 *
 * @param int $post_id Post ID.
 * @return bool True when the user can edit the post and is trusted with unfiltered HTML.
 */
function nuno_sarmento_ccj_can_edit_post_code( $post_id ) {
	return current_user_can( 'unfiltered_html' ) && current_user_can( 'edit_post', $post_id );
}
