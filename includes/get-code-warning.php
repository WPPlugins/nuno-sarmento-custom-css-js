<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Explains why a piece of code will not work as entered.
 *
 * The block editor sidebar makes the same checks in assets/js/sidebar.js.
 *
 * @param string $type Code type: css, js, css_url or js_url.
 * @param string $code Code, or URLs with one per line.
 * @return string Plain text warning, or an empty string when nothing looks wrong.
 */
function nuno_sarmento_ccj_get_code_warning( $type, $code ) {
	if ( in_array( $type, array( 'css_url', 'js_url' ), true ) ) {
		return nuno_sarmento_ccj_has_invalid_urls( $code ) ? __( 'Some lines are not full URLs. Each line must start with https:// and contain nothing else.', 'nuno-sarmento-custom-css-js' ) : '';
	}

	return nuno_sarmento_ccj_has_pasted_tag( $type, $code ) ? __( 'This includes HTML tags, so some of it may not work. Remove the tags, and add any files they load as an external script or stylesheet.', 'nuno-sarmento-custom-css-js' ) : '';
}
