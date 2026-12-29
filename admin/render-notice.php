<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows the result of the last action, on the plugin's own screens only.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_notice() {
	if ( ! nuno_sarmento_ccj_is_plugin_screen() ) {
		return;
	}

	if ( defined( 'NUNO_SARMENTO_CCJ_DISABLE' ) && NUNO_SARMENTO_CCJ_DISABLE ) {
		wp_admin_notice(
			esc_html__( 'All custom code is switched off, because NUNO_SARMENTO_CCJ_DISABLE is set in wp-config.php.', 'nuno-sarmento-custom-css-js' ),
			array( 'type' => 'warning' )
		);
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Only picks a message to display.
	$notice = isset( $_GET['ccj_notice'] ) ? sanitize_key( $_GET['ccj_notice'] ) : '';
	$count  = isset( $_GET['ccj_count'] ) ? absint( $_GET['ccj_count'] ) : 0;
	// The list form carries the old address along, so a notice here would belong to the action before this one.
	$is_stale = isset( $_GET['trashed'] ) || isset( $_GET['untrashed'] ) || isset( $_GET['deleted'] ) || isset( $_GET['locked'] );
	// phpcs:enable

	$notices = array(
		'activated'    => array( 'success', __( 'Snippet switched on.', 'nuno-sarmento-custom-css-js' ) ),
		'deactivated'  => array( 'success', __( 'Snippet switched off.', 'nuno-sarmento-custom-css-js' ) ),
		'duplicated'   => array( 'success', __( 'Snippet duplicated. The copy is switched off.', 'nuno-sarmento-custom-css-js' ) ),
		'failed'       => array( 'error', __( 'WordPress could not save the snippet. Please try again.', 'nuno-sarmento-custom-css-js' ) ),
		'settings'     => array( 'success', __( 'Settings saved.', 'nuno-sarmento-custom-css-js' ) ),
		/* translators: %d: number of snippets. */
		'updated'      => array( 'success', sprintf( _n( '%d snippet updated.', '%d snippets updated.', $count, 'nuno-sarmento-custom-css-js' ), $count ) ),
		/* translators: %d: number of snippets. */
		'imported'     => array( 'success', sprintf( _n( '%d snippet imported. It is switched off until you check it.', '%d snippets imported. They are switched off until you check them.', $count, 'nuno-sarmento-custom-css-js' ), $count ) ),
		'no_file'      => array( 'error', __( 'Choose a JSON file smaller than 2 MB, then import again.', 'nuno-sarmento-custom-css-js' ) ),
		'invalid_file' => array( 'error', __( 'That file has no snippets in it. Choose a JSON file exported from this plugin.', 'nuno-sarmento-custom-css-js' ) ),
	);

	if ( ! $is_stale && isset( $notices[ $notice ] ) ) {
		wp_admin_notice(
			esc_html( $notices[ $notice ][1] ),
			array(
				'type'        => $notices[ $notice ][0],
				'dismissible' => true,
			)
		);
	}
}
