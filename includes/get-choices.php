<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the allowed values, with labels, for one of the snippet settings.
 *
 * @param string $group Setting name: type, location, target, visitors or loading.
 * @return array<string, string> Labels keyed by stored value.
 */
function nuno_sarmento_ccj_get_choices( $group ) {
	$choices = array(
		'type'     => array(
			'css'     => __( 'CSS', 'nuno-sarmento-custom-css-js' ),
			'js'      => __( 'JavaScript', 'nuno-sarmento-custom-css-js' ),
			'css_url' => __( 'External stylesheet', 'nuno-sarmento-custom-css-js' ),
			'js_url'  => __( 'External script', 'nuno-sarmento-custom-css-js' ),
		),
		'location' => array(
			'header' => __( 'Header', 'nuno-sarmento-custom-css-js' ),
			'body'   => __( 'After the opening body tag', 'nuno-sarmento-custom-css-js' ),
			'footer' => __( 'Footer', 'nuno-sarmento-custom-css-js' ),
		),
		'target'   => array(
			'site'       => __( 'Whole site', 'nuno-sarmento-custom-css-js' ),
			'front'      => __( 'Front page', 'nuno-sarmento-custom-css-js' ),
			'post_types' => __( 'Chosen content types', 'nuno-sarmento-custom-css-js' ),
			'post_ids'   => __( 'Chosen posts or pages', 'nuno-sarmento-custom-css-js' ),
			'archives'   => __( 'Blog and archives', 'nuno-sarmento-custom-css-js' ),
		),
		'visitors' => array(
			'all'        => __( 'Everyone', 'nuno-sarmento-custom-css-js' ),
			'logged_in'  => __( 'Logged-in users', 'nuno-sarmento-custom-css-js' ),
			'logged_out' => __( 'Logged-out visitors', 'nuno-sarmento-custom-css-js' ),
		),
		'loading'  => array(
			'none'  => __( 'Normal', 'nuno-sarmento-custom-css-js' ),
			'defer' => __( 'Defer', 'nuno-sarmento-custom-css-js' ),
			'async' => __( 'Async', 'nuno-sarmento-custom-css-js' ),
		),
	);

	return isset( $choices[ $group ] ) ? $choices[ $group ] : array();
}
