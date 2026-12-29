<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the snippet type and code fields.
 *
 * The textarea is named "content", so WordPress saves it as the post content and keeps revisions.
 *
 * @param WP_Post $post Snippet being edited.
 * @return void
 */
function nuno_sarmento_ccj_render_snippet_code_box( $post ) {
	$settings = nuno_sarmento_ccj_get_snippet_settings( $post->ID );

	wp_nonce_field( 'nuno_sarmento_ccj_save_snippet', 'nuno_sarmento_ccj_snippet_nonce' );
	nuno_sarmento_ccj_render_select( 'type', __( 'Type', 'nuno-sarmento-custom-css-js' ), $settings['type'] );

	foreach ( nuno_sarmento_ccj_get_snippet_warnings( $post ) as $warning ) {
		nuno_sarmento_ccj_render_warning( $warning );
	}
	?>
	<label for="content" class="screen-reader-text"><?php esc_html_e( 'Code', 'nuno-sarmento-custom-css-js' ); ?></label>
	<textarea id="content" name="content" class="ns-ccj-code large-text code" rows="20" spellcheck="false" aria-describedby="ns-ccj-code-help ns-ccj-url-help"><?php echo esc_textarea( $post->post_content ); ?></textarea>
	<p id="ns-ccj-code-help" class="description" data-ccj-for="css js"><?php esc_html_e( 'Enter the code on its own, without style or script tags.', 'nuno-sarmento-custom-css-js' ); ?></p>
	<p id="ns-ccj-url-help" class="description" data-ccj-for="css_url js_url"><?php esc_html_e( 'Enter one full URL per line, starting with https://.', 'nuno-sarmento-custom-css-js' ); ?></p>
	<?php
	nuno_sarmento_ccj_render_keyboard_hint();
}
