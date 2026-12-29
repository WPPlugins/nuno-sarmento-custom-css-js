<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows a warning next to the field it is about.
 *
 * @param string $text Plain text warning. Nothing is shown when it is empty.
 * @return void
 */
function nuno_sarmento_ccj_render_warning( $text ) {
	if ( '' === $text ) {
		return;
	}

	printf( '<div class="notice notice-warning inline ns-ccj-warning"><p>%s</p></div>', esc_html( $text ) );
}
