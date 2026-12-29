<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Names the title field on the snippet edit screen.
 *
 * @param string  $text Placeholder text.
 * @param WP_Post $post Post being edited.
 * @return string Placeholder text.
 */
function nuno_sarmento_ccj_filter_title_placeholder( $text, $post ) {
	return NUNO_SARMENTO_CCJ_POST_TYPE === $post->post_type ? __( 'Snippet name', 'nuno-sarmento-custom-css-js' ) : $text;
}
