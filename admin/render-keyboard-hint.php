<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Explains how to leave the code editor with the keyboard, when syntax highlighting is on.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_keyboard_hint() {
	if ( 'false' === wp_get_current_user()->syntax_highlighting ) {
		return;
	}
	?>
	<p class="description"><?php esc_html_e( 'The Tab key adds an indent in the code editor. To move on, press Esc and then Tab.', 'nuno-sarmento-custom-css-js' ); ?></p>
	<?php
}
