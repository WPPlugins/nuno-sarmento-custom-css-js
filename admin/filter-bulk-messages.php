<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replaces the standard messages about binning posts with ones about snippets.
 *
 * @param array<string, array<string, string>> $messages Messages by post type.
 * @param array<string, int>                   $counts   Number of items for each message.
 * @return array<string, array<string, string>> Messages by post type.
 */
function nuno_sarmento_ccj_filter_bulk_messages( $messages, $counts ) {
	$messages[ NUNO_SARMENTO_CCJ_POST_TYPE ] = array(
		/* translators: %s: number of snippets. */
		'updated'   => _n( '%s snippet updated.', '%s snippets updated.', $counts['updated'], 'nuno-sarmento-custom-css-js' ),
		/* translators: %s: number of snippets. */
		'locked'    => _n( '%s snippet not updated, somebody is editing it.', '%s snippets not updated, somebody is editing them.', $counts['locked'], 'nuno-sarmento-custom-css-js' ),
		/* translators: %s: number of snippets. */
		'deleted'   => _n( '%s snippet permanently deleted.', '%s snippets permanently deleted.', $counts['deleted'], 'nuno-sarmento-custom-css-js' ),
		/* translators: %s: number of snippets. */
		'trashed'   => _n( '%s snippet moved to the bin.', '%s snippets moved to the bin.', $counts['trashed'], 'nuno-sarmento-custom-css-js' ),
		/* translators: %s: number of snippets. */
		'untrashed' => _n( '%s snippet restored from the bin.', '%s snippets restored from the bin.', $counts['untrashed'], 'nuno-sarmento-custom-css-js' ),
	);

	return $messages;
}
