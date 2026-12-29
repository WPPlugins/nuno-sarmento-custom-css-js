<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Converts the global code saved by version 1 into snippets.
 *
 * Runs once per site. Each field is recorded as soon as it is converted, so an interrupted run
 * carries on where it stopped. Each snippet also has a fixed slug, so one that was created just before
 * a crash is found again and not duplicated. The old options stay as a backup.
 *
 * @return void
 */
function nuno_sarmento_ccj_migrate() {
	if ( get_option( 'nuno_sarmento_ccj_version' ) ) {
		return;
	}

	if ( ! nuno_sarmento_ccj_acquire_lock() ) {
		return;
	}

	// Another request may have finished the job since this one loaded its options.
	foreach ( array( 'alloptions', 'notoptions', 'nuno_sarmento_ccj_version', 'nuno_sarmento_ccj_migrated' ) as $cache_key ) {
		wp_cache_delete( $cache_key, 'options' );
	}

	if ( get_option( 'nuno_sarmento_ccj_version' ) ) {
		nuno_sarmento_ccj_release_lock();
		return;
	}

	$done   = (array) get_option( 'nuno_sarmento_ccj_migrated', array() );
	$failed = false;
	$fields = array(
		'css'         => array( __( 'Site-wide CSS', 'nuno-sarmento-custom-css-js' ), 'css' ),
		'js_external' => array( __( 'Site-wide external scripts', 'nuno-sarmento-custom-css-js' ), 'js_url' ),
		'js'          => array( __( 'Site-wide JavaScript', 'nuno-sarmento-custom-css-js' ), 'js' ),
	);

	foreach ( $fields as $field => $details ) {
		// Version 1 stored these options with the extra slashes WordPress adds to form data.
		$code = trim( wp_unslash( (string) get_option( '_tend_ccj_custom_' . $field, '' ) ) );

		if ( '' === $code || isset( $done[ $field ] ) ) {
			continue;
		}

		$type = $details[1];

		// Version 1 decided between a URL and inline code by looking at the text, whichever box it was in.
		if ( 'css' !== $type ) {
			$type = preg_match( '#^https?://#i', $code ) ? 'js_url' : 'js';
		}

		$slug  = 'ns-ccj-version-1-' . str_replace( '_', '-', $field );
		$found = get_posts(
			array(
				'post_type'      => NUNO_SARMENTO_CCJ_POST_TYPE,
				'post_status'    => 'any',
				'name'           => $slug,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		// Without its settings, a snippet was only half created.
		if ( $found && ! metadata_exists( 'post', $found[0], '_nuno_sarmento_ccj_snippet' ) ) {
			wp_delete_post( $found[0], true );
			$found = array();
		}

		// Version 1 also applied its CSS to the login page.
		$snippet_id = $found ? $found[0] : nuno_sarmento_ccj_create_snippet(
			$details[0],
			$code,
			array(
				'type'  => $type,
				'login' => 'css' === $type,
			),
			true,
			$slug
		);

		if ( is_wp_error( $snippet_id ) ) {
			$failed = true;
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Runs unattended, so the log is the only place to report this.
			error_log( 'Nuno Sarmento Custom CSS - JS: could not convert ' . $field . ': ' . $snippet_id->get_error_message() );
			continue;
		}

		$done[ $field ] = $snippet_id;
		update_option( 'nuno_sarmento_ccj_migrated', $done, false );
	}

	// Recorded separately, so it does not run again if one of the fields above could not be converted.
	if ( ! isset( $done['posts'] ) ) {
		// The code is already on the site, so converting it must not depend on who is visiting.
		remove_filter( 'add_post_metadata', 'nuno_sarmento_ccj_protect_post_code' );
		remove_filter( 'update_post_metadata', 'nuno_sarmento_ccj_protect_post_code' );
		nuno_sarmento_ccj_migrate_post_code();
		add_filter( 'add_post_metadata', 'nuno_sarmento_ccj_protect_post_code', 10, 3 );
		add_filter( 'update_post_metadata', 'nuno_sarmento_ccj_protect_post_code', 10, 3 );
		$done['posts'] = 1;
		update_option( 'nuno_sarmento_ccj_migrated', $done, false );
	}

	if ( ! $failed ) {
		update_option( 'nuno_sarmento_ccj_version', NUNO_SARMENTO_CCJ_VERSION );
	}

	nuno_sarmento_ccj_release_lock();
}
