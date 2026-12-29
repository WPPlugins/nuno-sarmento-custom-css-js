<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the post meta key used for each type of per-post code.
 *
 * The "tend" prefix dates from version 1 and is kept so existing code carries on working.
 *
 * @return array<string, string> Meta keys keyed by code type.
 */
function nuno_sarmento_ccj_get_meta_keys() {
	return array(
		'css'     => '_tend_ccj_custom_css',
		'js'      => '_tend_ccj_custom_js',
		'css_url' => '_tend_ccj_custom_css_external',
		'js_url'  => '_tend_ccj_custom_js_external',
	);
}
