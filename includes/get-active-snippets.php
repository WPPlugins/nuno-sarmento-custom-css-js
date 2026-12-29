<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the active snippets in the order they should be output.
 *
 * @return array<int, array{id: int, code: string, settings: array<string, mixed>}> Active snippets.
 */
function nuno_sarmento_ccj_get_active_snippets() {
	static $snippets = null;

	if ( null !== $snippets ) {
		return $snippets;
	}

	$snippets = array();
	$posts    = get_posts(
		array(
			'post_type'              => NUNO_SARMENTO_CCJ_POST_TYPE,
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => 'ID',
			'order'                  => 'ASC',
			'update_post_term_cache' => false,
		)
	);

	foreach ( $posts as $post ) {
		if ( '' !== trim( $post->post_content ) ) {
			$snippets[] = array(
				'id'       => $post->ID,
				'code'     => $post->post_content,
				'settings' => nuno_sarmento_ccj_get_snippet_settings( $post->ID ),
			);
		}
	}

	usort(
		$snippets,
		static function ( $a, $b ) {
			return array( $a['settings']['priority'], $a['id'] ) <=> array( $b['settings']['priority'], $b['id'] );
		}
	);

	return $snippets;
}
