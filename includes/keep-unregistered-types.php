<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds back content types that were saved earlier but are not registered at the moment.
 *
 * They cannot be shown on a form, so without this, saving the form while the plugin that provides
 * a content type is switched off would forget the choice.
 *
 * @param string[] $chosen Content types ticked on the form.
 * @param string[] $saved  Content types saved before.
 * @return string[] Content types to save.
 */
function nuno_sarmento_ccj_keep_unregistered_types( $chosen, $saved ) {
	$hidden = array_filter(
		$saved,
		static function ( $post_type ) {
			return ! post_type_exists( $post_type );
		}
	);

	return array_values( array_unique( array_merge( $chosen, $hidden ) ) );
}
