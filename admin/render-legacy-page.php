<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Explains to administrators without the unfiltered_html capability why they can no longer edit the code.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_legacy_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ); ?></h1>
		<p><?php esc_html_e( 'Your existing code is still running, but your account can no longer change it. Since version 2.0, WordPress must allow you to add unfiltered HTML before you can edit custom code.', 'nuno-sarmento-custom-css-js' ); ?></p>
		<p>
			<?php
			if ( is_multisite() ) {
				esc_html_e( 'On a multisite network, only super admins have that permission. Ask your network administrator to make the change.', 'nuno-sarmento-custom-css-js' );
			} else {
				esc_html_e( 'If DISALLOW_UNFILTERED_HTML is set in wp-config.php, remove it to manage your code here. Otherwise, ask whoever manages user roles on this site.', 'nuno-sarmento-custom-css-js' );
			}
			?>
		</p>
	</div>
	<?php
}
