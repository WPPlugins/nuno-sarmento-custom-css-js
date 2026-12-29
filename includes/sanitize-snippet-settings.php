<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reduces raw snippet settings to known keys and allowed values.
 *
 * @param array<string, mixed> $raw Unslashed settings from a form, an import or the database.
 * @return array<string, mixed> Complete and safe settings.
 */
function nuno_sarmento_ccj_sanitize_snippet_settings( $raw ) {
	$settings = array(
		'type'     => 'css',
		'location' => 'header',
		'target'   => 'site',
		'visitors' => 'all',
		'loading'  => 'none',
	);

	if ( isset( $raw['type'] ) && in_array( $raw['type'], array( 'js', 'js_url' ), true ) ) {
		$settings['location'] = 'footer';
	}

	foreach ( array_keys( $settings ) as $key ) {
		if ( isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) && array_key_exists( $raw[ $key ], nuno_sarmento_ccj_get_choices( $key ) ) ) {
			$settings[ $key ] = $raw[ $key ];
		}
	}

	$priority             = isset( $raw['priority'] ) && is_numeric( $raw['priority'] ) ? (int) $raw['priority'] : 10;
	$settings['priority'] = max( 0, min( 999, $priority ) );
	$settings['editor']   = ! empty( $raw['editor'] );
	$settings['login']    = ! empty( $raw['login'] );

	$post_types             = isset( $raw['post_types'] ) && is_array( $raw['post_types'] ) ? array_filter( $raw['post_types'], 'is_string' ) : array();
	$settings['post_types'] = array_values( array_unique( array_filter( array_map( 'sanitize_key', $post_types ) ) ) );

	$post_ids             = isset( $raw['post_ids'] ) && ( is_array( $raw['post_ids'] ) || is_string( $raw['post_ids'] ) ) ? $raw['post_ids'] : array();
	$settings['post_ids'] = array_values( array_filter( wp_parse_id_list( $post_ids ) ) );

	return $settings;
}
