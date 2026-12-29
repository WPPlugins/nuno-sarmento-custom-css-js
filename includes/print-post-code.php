<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints some of the code saved on the post being viewed.
 *
 * @param string[] $types Code types to print, in order.
 * @return void
 */
function nuno_sarmento_ccj_print_post_code( $types ) {
	$post_id = nuno_sarmento_ccj_get_current_post_id();

	if ( ! $post_id || ( defined( 'NUNO_SARMENTO_CCJ_DISABLE' ) && NUNO_SARMENTO_CCJ_DISABLE ) ) {
		return;
	}

	$settings = nuno_sarmento_ccj_get_settings();

	if ( ! in_array( get_post_type( $post_id ), $settings['post_types'], true ) ) {
		return;
	}

	$meta_keys = nuno_sarmento_ccj_get_meta_keys();

	foreach ( $types as $type ) {
		$code   = trim( (string) get_post_meta( $post_id, $meta_keys[ $type ], true ) );
		$output = $type;

		// Version 1 accepted inline code in the URL box and a URL in the JavaScript box, so both still work.
		if ( 'js_url' === $type && ! preg_match( '#^\s*https?://\S+\s*$#im', $code ) ) {
			$output = 'js';
		} elseif ( 'js' === $type && preg_match( '#^https?://\S+$#i', $code ) ) {
			$output = 'js_url';
		}

		nuno_sarmento_ccj_print_code( $output, $code, 'ns-ccj-post-' . str_replace( '_', '-', $type ) );
	}
}
