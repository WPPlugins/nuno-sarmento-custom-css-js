<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets the columns of the snippet list.
 *
 * @param array<string, string> $columns Default columns.
 * @return array<string, string> Columns.
 */
function nuno_sarmento_ccj_filter_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Name', 'nuno-sarmento-custom-css-js' ),
		'ccj_active'   => __( 'Active', 'nuno-sarmento-custom-css-js' ),
		'ccj_type'     => __( 'Type', 'nuno-sarmento-custom-css-js' ),
		'ccj_target'   => __( 'Show on', 'nuno-sarmento-custom-css-js' ),
		'ccj_location' => __( 'Position', 'nuno-sarmento-custom-css-js' ),
		'ccj_modified' => __( 'Last changed', 'nuno-sarmento-custom-css-js' ),
	);
}
