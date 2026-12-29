<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the branded header and navigation on the plugin's screens.
 *
 * @return void
 */
function nuno_sarmento_ccj_render_header() {
	if ( ! nuno_sarmento_ccj_is_plugin_screen() ) {
		return;
	}

	$screen = get_current_screen();
	$list   = 'edit.php?post_type=' . NUNO_SARMENTO_CCJ_POST_TYPE;
	$tabs   = array(
		''                           => __( 'Snippets', 'nuno-sarmento-custom-css-js' ),
		'nuno-sarmento-ccj-posts'    => __( 'Code on posts and pages', 'nuno-sarmento-custom-css-js' ),
		'nuno-sarmento-ccj-transfer' => __( 'Import and export', 'nuno-sarmento-custom-css-js' ),
		'nuno-sarmento-ccj-settings' => __( 'Settings', 'nuno-sarmento-custom-css-js' ),
	);
	?>
	<div class="ns-ccj-header">
		<div class="ns-ccj-header__brand">
			<img src="<?php echo esc_url( NUNO_SARMENTO_CCJ_URL . 'assets/images/ns-monogram.svg' ); ?>" width="64" height="64" alt="">
			<p class="ns-ccj-header__title"><?php esc_html_e( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ); ?></p>
		</div>
		<nav class="ns-ccj-header__nav" aria-label="<?php esc_attr_e( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ); ?>">
			<?php
			foreach ( $tabs as $page => $label ) {
				$current = $page ? false !== strpos( $screen->id, $page ) : NUNO_SARMENTO_CCJ_POST_TYPE === $screen->post_type && false === strpos( $screen->id, 'nuno-sarmento-ccj' );
				printf(
					'<a href="%1$s"%2$s>%3$s</a>',
					esc_url( admin_url( $page ? $list . '&page=' . $page : $list ) ),
					$current ? ' aria-current="page"' : '',
					esc_html( $label )
				);
			}
			?>
		</nav>
	</div>
	<?php
}
