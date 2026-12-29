<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sends every snippet as a JSON download.
 *
 * @return void
 */
function nuno_sarmento_ccj_handle_export() {
	check_admin_referer( 'nuno_sarmento_ccj_export' );

	if ( ! current_user_can( NUNO_SARMENTO_CCJ_CAPABILITY ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to export snippets.', 'nuno-sarmento-custom-css-js' ), '', array( 'response' => 403 ) );
	}

	$snippets = array();
	$posts    = get_posts(
		array(
			'post_type'      => NUNO_SARMENTO_CCJ_POST_TYPE,
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	foreach ( $posts as $post ) {
		$snippets[] = array(
			'title'    => $post->post_title,
			'code'     => $post->post_content,
			'settings' => nuno_sarmento_ccj_get_snippet_settings( $post->ID ),
		);
	}

	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="custom-css-js-' . gmdate( 'Y-m-d' ) . '.json"' );

	echo wp_json_encode(
		array(
			'plugin'   => 'nuno-sarmento-custom-css-js',
			'version'  => NUNO_SARMENTO_CCJ_VERSION,
			'snippets' => $snippets,
		),
		JSON_PRETTY_PRINT | JSON_HEX_TAG
	);
	exit;
}
