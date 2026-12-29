<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the private post type that stores snippets.
 *
 * An active snippet is a published post and an inactive one is a draft, so revisions, the bin
 * and list filters all come from WordPress.
 *
 * @return void
 */
function nuno_sarmento_ccj_register_post_type() {
	// WordPress recolours menu icons by changing their fill, so the monogram is drawn as solid shapes.
	$icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -23 150 150"><path fill="black" d="M142 27L138 20L133 14L127 9L120 6L112 5L104 5L97 6L90 10L83 16L79 23L78 32A8.5 8.5 0 0 0 94 32L95 29L96 26L99 24L102 22L106 22L111 22L115 22L118 24L122 26L124 29L126 33A8.5 8.5 0 0 0 142 27ZM104 58L110 60L115 61L119 63L123 64L125 66L126 68L126 72L126 75L125 77L122 79L119 80L115 81L110 82A8.5 8.5 0 0 0 110 98L117 98L124 97L131 93L137 88L142 81L143 72L143 64L139 56L132 50L126 47L120 45L114 43L108 42A8.5 8.5 0 0 0 104 58ZM22 88L23 82L23 76L23 70L23 64L23 58L23 52L23 47L23 41L23 35L23 29L23 26L24 25L25 25L26 25L29 27L31 29L33 34L36 40L38 45L41 50L44 56L46 61L49 66L51 72L54 77L57 83L62 89L70 94L80 95L90 90L95 82L96 73L97 67L97 61L97 55L97 50L97 44L97 38L97 32L97 26L97 20L97 14A8.5 8.5 0 0 0 80 14L80 20L80 26L80 32L80 38L80 44L80 50L80 55L80 61L80 67L79 73L79 76L78 78L77 78L76 78L74 77L72 75L69 69L67 64L64 59L61 54L59 48L56 43L54 38L51 32L48 27L46 22L41 15L33 9L23 8L13 12L7 20L6 28L6 35L6 41L6 47L6 52L6 58L6 64L6 70L6 76L6 82L6 88A8.5 8.5 0 0 0 22 88Z"/></svg>';

	register_post_type(
		NUNO_SARMENTO_CCJ_POST_TYPE,
		array(
			'labels'              => array(
				'name'                  => __( 'Snippets', 'nuno-sarmento-custom-css-js' ),
				'singular_name'         => __( 'Snippet', 'nuno-sarmento-custom-css-js' ),
				'menu_name'             => __( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ),
				'all_items'             => __( 'Snippets', 'nuno-sarmento-custom-css-js' ),
				'add_new'               => __( 'Add snippet', 'nuno-sarmento-custom-css-js' ),
				'add_new_item'          => __( 'Add snippet', 'nuno-sarmento-custom-css-js' ),
				'new_item'              => __( 'New snippet', 'nuno-sarmento-custom-css-js' ),
				'edit_item'             => __( 'Edit snippet', 'nuno-sarmento-custom-css-js' ),
				'search_items'          => __( 'Search snippets', 'nuno-sarmento-custom-css-js' ),
				'not_found'             => __( 'No snippets yet. Add one to get started.', 'nuno-sarmento-custom-css-js' ),
				'not_found_in_trash'    => __( 'No snippets in the bin.', 'nuno-sarmento-custom-css-js' ),
				'filter_items_list'     => __( 'Filter snippets list', 'nuno-sarmento-custom-css-js' ),
				'items_list_navigation' => __( 'Snippets list navigation', 'nuno-sarmento-custom-css-js' ),
				'items_list'            => __( 'Snippets list', 'nuno-sarmento-custom-css-js' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_admin_bar'   => false,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'query_var'           => false,
			'rewrite'             => false,
			'has_archive'         => false,
			'menu_position'       => 61,
			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- WordPress expects SVG menu icons as a base64 data URI.
			'menu_icon'           => 'data:image/svg+xml;base64,' . base64_encode( $icon ),
			'supports'            => array( 'title', 'revisions', 'author' ),
			'map_meta_cap'        => false,
			'capabilities'        => array_fill_keys(
				array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'delete_posts', 'publish_posts', 'read_private_posts', 'create_posts' ),
				NUNO_SARMENTO_CCJ_CAPABILITY
			),
		)
	);

	// Kept in revisions, so restoring old code also restores the type and targeting it was written for.
	register_post_meta(
		NUNO_SARMENTO_CCJ_POST_TYPE,
		'_nuno_sarmento_ccj_snippet',
		array(
			'type'              => 'object',
			'single'            => true,
			'show_in_rest'      => false,
			'revisions_enabled' => true,
		)
	);
}
