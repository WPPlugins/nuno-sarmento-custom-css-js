<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a cell in the snippet list.
 *
 * @param string $column  Column name.
 * @param int    $post_id Snippet ID.
 * @return void
 */
function nuno_sarmento_ccj_render_column( $column, $post_id ) {
	$settings = nuno_sarmento_ccj_get_snippet_settings( $post_id );
	$status   = get_post_status( $post_id );

	switch ( $column ) {
		case 'ccj_active':
			if ( 'trash' === $status ) {
				echo '&mdash;';
				break;
			}
			$label = 'publish' === $status
				/* translators: %s: snippet name. */
				? __( 'Switch off %s', 'nuno-sarmento-custom-css-js' )
				/* translators: %s: snippet name. */
				: __( 'Switch on %s', 'nuno-sarmento-custom-css-js' );
			printf(
				'<a class="ns-ccj-toggle%1$s" href="%2$s" aria-label="%3$s"><span class="ns-ccj-switch__track" aria-hidden="true"></span></a>',
				'publish' === $status ? ' is-on' : '',
				esc_url( nuno_sarmento_ccj_get_action_url( 'toggle', $post_id ) ),
				esc_attr( sprintf( $label, get_the_title( $post_id ) ) )
			);
			break;

		case 'ccj_type':
		case 'ccj_target':
		case 'ccj_location':
			$name    = substr( $column, 4 );
			$choices = nuno_sarmento_ccj_get_choices( $name );
			printf( '<span class="ns-ccj-%1$s ns-ccj-%1$s--%2$s">%3$s</span>', esc_attr( $name ), esc_attr( $settings[ $name ] ), esc_html( $choices[ $settings[ $name ] ] ) );
			break;

		case 'ccj_modified':
			echo esc_html( (string) get_the_modified_date( '', $post_id ) );
			break;
	}
}
