<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hides the "Draft" label in the snippet list, where the switch already shows the status.
 *
 * @param array<string, string> $states Post state labels.
 * @param WP_Post               $post   Post shown in the row.
 * @return array<string, string> Post state labels.
 */
function nuno_sarmento_ccj_filter_post_states( $states, $post ) {
	return NUNO_SARMENTO_CCJ_POST_TYPE === $post->post_type ? array() : $states;
}
