<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lets WordPress drop the plugin's notice from the address bar, so it is not shown again.
 *
 * @param string[] $args Query arguments that WordPress removes.
 * @return string[] Query arguments that WordPress removes.
 */
function nuno_sarmento_ccj_filter_removable_args( $args ) {
	return array_merge( $args, array( 'ccj_notice', 'ccj_count' ) );
}
