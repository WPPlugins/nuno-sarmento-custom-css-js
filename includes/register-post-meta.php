<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the per-post code fields so the block editor can read, save and revise them.
 *
 * The fields are only exposed over REST to users who may change them. The block editor sends every
 * exposed field back when it saves, so exposing them to anyone else would make their saves fail.
 *
 * @return void
 */
function nuno_sarmento_ccj_register_post_meta() {
	$settings     = nuno_sarmento_ccj_get_settings();
	$show_in_rest = current_user_can( 'unfiltered_html' ) ? array( 'schema' => array( 'context' => array( 'edit' ) ) ) : false;

	foreach ( $settings['post_types'] as $post_type ) {
		if ( ! post_type_exists( $post_type ) ) {
			continue;
		}

		foreach ( nuno_sarmento_ccj_get_meta_keys() as $type => $meta_key ) {
			$args = array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => $show_in_rest,
				'revisions_enabled' => post_type_supports( $post_type, 'revisions' ),
				'auth_callback'     => static function ( $allowed, $key, $post_id ) {
					return nuno_sarmento_ccj_can_edit_post_code( $post_id );
				},
			);

			if ( in_array( $type, array( 'css_url', 'js_url' ), true ) ) {
				$args['sanitize_callback'] = 'nuno_sarmento_ccj_sanitize_urls';
			}

			register_post_meta( $post_type, $meta_key, $args );
		}
	}
}
