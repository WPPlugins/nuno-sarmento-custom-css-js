<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Creates a snippet. Callers are responsible for checking permissions.
 *
 * @param string               $title    Snippet title.
 * @param string               $code     Code, or URLs with one per line. Unslashed.
 * @param array<string, mixed> $settings Raw snippet settings.
 * @param bool                 $active   Whether the snippet should be live straight away.
 * @param string               $slug     Optional. Fixed slug, for finding the snippet again.
 * @return int|WP_Error New snippet ID, or an error.
 */
function nuno_sarmento_ccj_create_snippet( $title, $code, $settings, $active, $slug = '' ) {
	$settings = nuno_sarmento_ccj_sanitize_snippet_settings( $settings );

	if ( in_array( $settings['type'], array( 'css_url', 'js_url' ), true ) ) {
		$code = nuno_sarmento_ccj_sanitize_urls( $code );
	}

	// The migration can run without a logged-in user, when KSES would strip characters from the code.
	kses_remove_filters();

	$snippet_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => NUNO_SARMENTO_CCJ_POST_TYPE,
				'post_title'   => sanitize_text_field( $title ),
				'post_content' => $code,
				'post_name'    => $slug,
				'post_status'  => $active ? 'publish' : 'draft',
				'meta_input'   => array( '_nuno_sarmento_ccj_snippet' => $settings ),
			)
		),
		true
	);

	kses_init();

	return $snippet_id;
}
