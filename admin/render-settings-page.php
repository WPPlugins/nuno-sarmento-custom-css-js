<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the settings page.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_settings_page() {
	$settings = nuno_sarmento_ccj_get_settings();
	?>
	<div class="wrap ns-ccj-page">
		<h1><?php esc_html_e( 'Settings', 'nuno-sarmento-custom-css-js' ); ?></h1>
		<form class="ns-ccj-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<fieldset class="ns-ccj-field">
				<legend><h2><?php esc_html_e( 'Code on posts and pages', 'nuno-sarmento-custom-css-js' ); ?></h2></legend>
				<p><?php esc_html_e( 'Choose the content types that can have their own code, including custom post types. Switching one off hides its code but does not delete it.', 'nuno-sarmento-custom-css-js' ); ?></p>
				<?php foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $post_type ) : ?>
					<?php
					if ( 'attachment' === $post_type->name ) {
						continue;
					}
					?>
					<label>
						<input type="checkbox" name="post_types[]" value="<?php echo esc_attr( $post_type->name ); ?>" <?php checked( in_array( $post_type->name, $settings['post_types'], true ) ); ?>>
						<?php echo esc_html( $post_type->labels->name ); ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<fieldset class="ns-ccj-field">
				<legend><h2><?php esc_html_e( 'If you delete the plugin', 'nuno-sarmento-custom-css-js' ); ?></h2></legend>
				<label>
					<input type="checkbox" name="delete_data" value="1" <?php checked( $settings['delete_data'] ); ?>>
					<?php esc_html_e( 'Also delete all snippets, settings and code added to posts, pages and other content. This cannot be undone.', 'nuno-sarmento-custom-css-js' ); ?>
				</label>
			</fieldset>
			<input type="hidden" name="action" value="nuno_sarmento_ccj_settings">
			<?php wp_nonce_field( 'nuno_sarmento_ccj_settings' ); ?>
			<?php submit_button( __( 'Save settings', 'nuno-sarmento-custom-css-js' ), 'primary', 'submit', false ); ?>
		</form>
		<div class="ns-ccj-card">
			<h2><?php esc_html_e( 'If a snippet breaks your site', 'nuno-sarmento-custom-css-js' ); ?></h2>
			<p><?php esc_html_e( 'Snippets never run in the WordPress admin, so you can always switch one off here. To turn off all custom code at once, add this line to wp-config.php:', 'nuno-sarmento-custom-css-js' ); ?></p>
			<p><code>define( 'NUNO_SARMENTO_CCJ_DISABLE', true );</code></p>
		</div>
	</div>
	<?php
}
