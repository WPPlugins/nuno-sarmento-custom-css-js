<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the custom code box to posts of the enabled types.
 *
 * Where the block editor sidebar is available, the box is marked as a fallback and WordPress only
 * shows it in the classic editor.
 *
 * @param string         $post_type Post type of the current screen.
 * @param WP_Post|object $post      Post being edited.
 * @return void
 */
function nuno_sarmento_ccj_add_post_box( $post_type, $post ) {
	$settings = nuno_sarmento_ccj_get_settings();

	if ( ! $post instanceof WP_Post || ! in_array( $post_type, $settings['post_types'], true ) || ! nuno_sarmento_ccj_can_edit_post_code( $post->ID ) ) {
		return;
	}

	add_meta_box(
		'ns-ccj-post-code',
		__( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ),
		'nuno_sarmento_ccj_render_post_box',
		$post_type,
		'normal',
		'default',
		array( '__back_compat_meta_box' => post_type_supports( $post_type, 'custom-fields' ) )
	);
}
