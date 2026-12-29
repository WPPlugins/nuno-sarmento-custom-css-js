<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the import and export page.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_transfer_page() {
	?>
	<div class="wrap ns-ccj-page">
		<h1><?php esc_html_e( 'Import and export', 'nuno-sarmento-custom-css-js' ); ?></h1>
		<div class="ns-ccj-columns">
			<form class="ns-ccj-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<h2><?php esc_html_e( 'Export', 'nuno-sarmento-custom-css-js' ); ?></h2>
				<p><?php esc_html_e( 'Download every snippet, with its settings, as one JSON file. Code added to individual posts is not included.', 'nuno-sarmento-custom-css-js' ); ?></p>
				<input type="hidden" name="action" value="nuno_sarmento_ccj_export">
				<?php wp_nonce_field( 'nuno_sarmento_ccj_export' ); ?>
				<?php submit_button( __( 'Export snippets', 'nuno-sarmento-custom-css-js' ), 'primary', 'submit', false ); ?>
			</form>
			<form class="ns-ccj-card" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<h2><?php esc_html_e( 'Import', 'nuno-sarmento-custom-css-js' ); ?></h2>
				<p><?php esc_html_e( 'Only import files you trust. Imported snippets stay switched off until you turn them on.', 'nuno-sarmento-custom-css-js' ); ?></p>
				<p>
					<label for="ns-ccj-file"><?php esc_html_e( 'JSON file', 'nuno-sarmento-custom-css-js' ); ?></label>
					<input type="file" id="ns-ccj-file" name="ccj_file" accept=".json,application/json" required>
				</p>
				<input type="hidden" name="action" value="nuno_sarmento_ccj_import">
				<?php wp_nonce_field( 'nuno_sarmento_ccj_import' ); ?>
				<?php submit_button( __( 'Import snippets', 'nuno-sarmento-custom-css-js' ), 'primary', 'submit', false ); ?>
			</form>
		</div>
	</div>
	<?php
}
