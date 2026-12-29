<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the fields that decide where and how a snippet runs.
 *
 * @param WP_Post $post Snippet being edited.
 * @return void
 */
function nuno_sarmento_ccj_render_snippet_settings_box( $post ) {
	$settings = nuno_sarmento_ccj_get_snippet_settings( $post->ID );

	nuno_sarmento_ccj_render_select( 'target', __( 'Show on', 'nuno-sarmento-custom-css-js' ), $settings['target'] );
	?>
	<fieldset class="ns-ccj-field" data-ccj-target="post_types">
		<legend><?php esc_html_e( 'Content types', 'nuno-sarmento-custom-css-js' ); ?></legend>
		<?php foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $post_type ) : ?>
			<label>
				<input type="checkbox" name="ns_ccj[post_types][]" value="<?php echo esc_attr( $post_type->name ); ?>" <?php checked( in_array( $post_type->name, $settings['post_types'], true ) ); ?>>
				<?php echo esc_html( $post_type->labels->name ); ?>
			</label>
		<?php endforeach; ?>
	</fieldset>
	<p class="ns-ccj-field" data-ccj-target="post_ids">
		<label for="ns-ccj-post-ids"><?php esc_html_e( 'Post or page IDs', 'nuno-sarmento-custom-css-js' ); ?></label>
		<input type="text" id="ns-ccj-post-ids" name="ns_ccj[post_ids]" value="<?php echo esc_attr( implode( ', ', $settings['post_ids'] ) ); ?>" aria-describedby="ns-ccj-post-ids-help">
		<span id="ns-ccj-post-ids-help" class="description"><?php esc_html_e( 'Separate IDs with commas. The ID is the number after "post=" in the address of the edit screen.', 'nuno-sarmento-custom-css-js' ); ?></span>
	</p>
	<?php
	nuno_sarmento_ccj_render_select( 'location', __( 'Position on the page', 'nuno-sarmento-custom-css-js' ), $settings['location'] );
	?>
	<p class="description"><?php esc_html_e( 'A few older themes do not support the position after the opening body tag. If nothing appears there, use the header or footer.', 'nuno-sarmento-custom-css-js' ); ?></p>
	<?php
	nuno_sarmento_ccj_render_select( 'visitors', __( 'Show to', 'nuno-sarmento-custom-css-js' ), $settings['visitors'] );
	?>
	<div data-ccj-for="js_url">
		<?php nuno_sarmento_ccj_render_select( 'loading', __( 'Script loading', 'nuno-sarmento-custom-css-js' ), $settings['loading'] ); ?>
	</div>
	<p class="ns-ccj-field">
		<label for="ns-ccj-priority"><?php esc_html_e( 'Priority', 'nuno-sarmento-custom-css-js' ); ?></label>
		<input type="number" id="ns-ccj-priority" name="ns_ccj[priority]" min="0" max="999" value="<?php echo esc_attr( (string) $settings['priority'] ); ?>" aria-describedby="ns-ccj-priority-help">
		<span id="ns-ccj-priority-help" class="description"><?php esc_html_e( 'Lower numbers are output first.', 'nuno-sarmento-custom-css-js' ); ?></span>
	</p>
	<p class="ns-ccj-field" data-ccj-for="css">
		<label>
			<input type="checkbox" name="ns_ccj[editor]" value="1" <?php checked( $settings['editor'] ); ?>>
			<?php esc_html_e( 'Also apply in the block editor', 'nuno-sarmento-custom-css-js' ); ?>
		</label>
	</p>
	<p class="ns-ccj-field" data-ccj-for="css css_url">
		<label>
			<input type="checkbox" name="ns_ccj[login]" value="1" <?php checked( $settings['login'] ); ?>>
			<?php esc_html_e( 'Also apply on the login page', 'nuno-sarmento-custom-css-js' ); ?>
		</label>
	</p>
	<?php
}
