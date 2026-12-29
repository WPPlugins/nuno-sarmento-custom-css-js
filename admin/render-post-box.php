<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the custom code box for a single post.
 *
 * @param WP_Post $post Post being edited.
 * @return void
 */
function nuno_sarmento_ccj_render_post_box( $post ) {
	wp_nonce_field( 'nuno_sarmento_ccj_save_post_' . $post->ID, 'nuno_sarmento_ccj_post_nonce' );
	$choices = nuno_sarmento_ccj_get_choices( 'type' );
	?>
	<div class="ns-ccj-tabs">
		<?php foreach ( nuno_sarmento_ccj_get_meta_keys() as $type => $meta_key ) : ?>
			<div class="ns-ccj-tabs__panel" data-ccj-panel="<?php echo esc_attr( $type ); ?>" data-ccj-label="<?php echo esc_attr( $choices[ $type ] ); ?>">
				<?php nuno_sarmento_ccj_render_warning( nuno_sarmento_ccj_get_code_warning( $type, (string) get_post_meta( $post->ID, $meta_key, true ) ) ); ?>
				<label for="ns-ccj-post-<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $choices[ $type ] ); ?></label>
				<textarea id="ns-ccj-post-<?php echo esc_attr( $type ); ?>" name="ns_ccj_post[<?php echo esc_attr( $type ); ?>]" class="ns-ccj-code large-text code" rows="10" spellcheck="false"><?php echo esc_textarea( (string) get_post_meta( $post->ID, $meta_key, true ) ); ?></textarea>
				<p class="description">
					<?php
					if ( in_array( $type, array( 'css_url', 'js_url' ), true ) ) {
						esc_html_e( 'Enter one full URL per line, starting with https://.', 'nuno-sarmento-custom-css-js' );
					} else {
						esc_html_e( 'Enter the code on its own, without style or script tags.', 'nuno-sarmento-custom-css-js' );
					}
					?>
				</p>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	nuno_sarmento_ccj_render_keyboard_hint();
}
