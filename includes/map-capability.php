<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Maps the plugin's own capability to the core ones it needs.
 *
 * Snippets can hold any script, so the user must be an administrator who is also trusted with
 * unfiltered HTML. This respects DISALLOW_UNFILTERED_HTML and multisite's super admin rule.
 *
 * @param string[] $caps    Primitive capabilities required so far.
 * @param string   $cap     Capability being checked.
 * @param int      $user_id User being checked.
 * @return string[] Primitive capabilities required.
 */
function nuno_sarmento_ccj_map_capability( $caps, $cap, $user_id ) {
	if ( ! in_array( NUNO_SARMENTO_CCJ_CAPABILITY, $caps, true ) ) {
		return $caps;
	}

	$caps = array_diff( $caps, array( NUNO_SARMENTO_CCJ_CAPABILITY ) );

	return array_values( array_merge( $caps, array( 'manage_options' ), map_meta_cap( 'unfiltered_html', $user_id ) ) );
}
