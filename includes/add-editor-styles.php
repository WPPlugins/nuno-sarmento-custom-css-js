<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the chosen CSS snippets to the block editor canvas, so it looks like the front end.
 *
 * WordPress scopes these styles to the canvas, so they do not affect the editor's own interface.
 *
 * @param array<string, mixed>    $editor_settings Block editor settings.
 * @param WP_Block_Editor_Context $editor_context  What is being edited.
 * @return array<string, mixed> Block editor settings.
 */
function nuno_sarmento_ccj_add_editor_styles( $editor_settings, $editor_context ) {
	if ( defined( 'NUNO_SARMENTO_CCJ_DISABLE' ) && NUNO_SARMENTO_CCJ_DISABLE ) {
		return $editor_settings;
	}

	$post    = isset( $editor_context->post ) ? $editor_context->post : null;
	$context = array(
		'front'     => $post && 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post->ID,
		'archive'   => false,
		'post_type' => $post ? $post->post_type : '',
		'post_id'   => $post ? $post->ID : 0,
		'logged_in' => true,
	);

	foreach ( nuno_sarmento_ccj_get_active_snippets() as $snippet ) {
		$settings             = $snippet['settings'];
		$settings['visitors'] = 'all';

		if ( 'css' === $settings['type'] && $settings['editor'] && nuno_sarmento_ccj_matches_context( $settings, $context ) ) {
			$editor_settings['styles'][] = array( 'css' => $snippet['code'] );
		}
	}

	return $editor_settings;
}
