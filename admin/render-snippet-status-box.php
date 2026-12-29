<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the on/off switch and the save button.
 *
 * @param WP_Post $post Snippet being edited.
 * @return void
 */
function nuno_sarmento_ccj_render_snippet_status_box( $post ) {
	$is_new = 'auto-draft' === $post->post_status;
	?>
	<input type="hidden" name="post_status" value="draft">
	<label class="ns-ccj-switch">
		<input type="checkbox" role="switch" name="post_status" value="publish" <?php checked( $is_new || 'publish' === $post->post_status ); ?>>
		<span class="ns-ccj-switch__track" aria-hidden="true"></span>
		<?php esc_html_e( 'Active', 'nuno-sarmento-custom-css-js' ); ?>
	</label>
	<p class="description"><?php esc_html_e( 'Active snippets go live as soon as you save.', 'nuno-sarmento-custom-css-js' ); ?></p>
	<p class="ns-ccj-actions">
		<?php submit_button( __( 'Save snippet', 'nuno-sarmento-custom-css-js' ), 'primary', 'save', false ); ?>
		<?php if ( ! $is_new ) : ?>
			<a class="submitdelete" href="<?php echo esc_url( (string) get_delete_post_link( $post->ID ) ); ?>"><?php esc_html_e( 'Move to bin', 'nuno-sarmento-custom-css-js' ); ?></a>
		<?php endif; ?>
	</p>
	<?php
}
