<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up the boxes on the snippet edit screen.
 *
 * @return void
 */
function nuno_sarmento_ccj_add_snippet_boxes() {
	remove_meta_box( 'submitdiv', NUNO_SARMENTO_CCJ_POST_TYPE, 'side' );
	remove_meta_box( 'slugdiv', NUNO_SARMENTO_CCJ_POST_TYPE, 'normal' );

	add_meta_box( 'ns-ccj-code', __( 'Code', 'nuno-sarmento-custom-css-js' ), 'nuno_sarmento_ccj_render_snippet_code_box', NUNO_SARMENTO_CCJ_POST_TYPE, 'normal', 'high' );
	add_meta_box( 'ns-ccj-status', __( 'Status', 'nuno-sarmento-custom-css-js' ), 'nuno_sarmento_ccj_render_snippet_status_box', NUNO_SARMENTO_CCJ_POST_TYPE, 'side', 'high' );
	add_meta_box( 'ns-ccj-settings', __( 'Where it runs', 'nuno-sarmento-custom-css-js' ), 'nuno_sarmento_ccj_render_snippet_settings_box', NUNO_SARMENTO_CCJ_POST_TYPE, 'side', 'high' );
}
