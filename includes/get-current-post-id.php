<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Finds the post or page being viewed.
 *
 * WordPress treats the page chosen to show the blog as an archive, and WooCommerce does the same with
 * its Shop page. Both are still pages that people edit, so their own IDs are returned.
 *
 * @return int Post ID, or 0 when no single post or page is being viewed.
 */
function nuno_sarmento_ccj_get_current_post_id() {
	if ( is_singular() || ( is_home() && ! is_front_page() ) ) {
		return (int) get_queried_object_id();
	}

	if ( function_exists( 'is_shop' ) && function_exists( 'wc_get_page_id' ) && is_shop() ) {
		return max( 0, (int) wc_get_page_id( 'shop' ) );
	}

	return 0;
}
