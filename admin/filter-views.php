<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renames the Published and Draft filters to Active and Inactive.
 *
 * @param array<string, string> $views Filter links.
 * @return array<string, string> Filter links.
 */
function nuno_sarmento_ccj_filter_views( $views ) {
	$labels = array(
		'publish' => __( 'Active', 'nuno-sarmento-custom-css-js' ),
		'draft'   => __( 'Inactive', 'nuno-sarmento-custom-css-js' ),
	);

	unset( $views['mine'] );

	foreach ( $labels as $status => $label ) {
		if ( isset( $views[ $status ] ) ) {
			$views[ $status ] = (string) preg_replace( '#>[^<]*<span class="count"#', '>' . esc_html( $label ) . ' <span class="count"', $views[ $status ] );
		}
	}

	return $views;
}
