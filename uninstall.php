<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/includes/uninstall-site.php';

if ( is_multisite() ) {
	$nuno_sarmento_ccj_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $nuno_sarmento_ccj_sites as $nuno_sarmento_ccj_site ) {
		switch_to_blog( $nuno_sarmento_ccj_site );
		nuno_sarmento_ccj_uninstall_site();
		restore_current_blog();
	}
} else {
	nuno_sarmento_ccj_uninstall_site();
}
