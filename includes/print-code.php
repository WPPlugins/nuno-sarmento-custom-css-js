<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints one piece of custom code.
 *
 * The CSS and JavaScript cannot be escaped without breaking it. It can only be saved by users with
 * the unfiltered_html capability, and closing tags inside it are neutralised here.
 *
 * Code entered with its own tags is the exception. It is printed as it is, as version 1 did, because some
 * sites rely on the parts after the first closing tag. The editors ask for the tags to be removed.
 *
 * @param string $type    Code type: css, js, css_url or js_url.
 * @param string $code    Code, or URLs with one per line.
 * @param string $handle  Unique handle, used for the HTML id.
 * @param string $loading How external scripts load: none, defer or async.
 * @return void
 */
function nuno_sarmento_ccj_print_code( $type, $code, $handle, $loading = 'none' ) {
	if ( '' === trim( $code ) ) {
		return;
	}

	if ( in_array( $type, array( 'css', 'js' ), true ) && nuno_sarmento_ccj_has_pasted_tag( $type, $code ) ) {
		$tag = 'css' === $type ? 'style' : 'script';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted code and a fixed tag name, see above.
		printf( "<%1\$s id=\"%2\$s\">\n%3\$s\n</%1\$s>\n", $tag, esc_attr( $handle ), $code );
		return;
	}

	if ( 'css' === $type ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted CSS, see above.
		printf( "<style id=\"%s\">\n%s\n</style>\n", esc_attr( $handle ), preg_replace( '#</(style)#i', '<\\/$1', $code ) );
		return;
	}

	if ( 'js' === $type ) {
		wp_print_inline_script_tag( (string) preg_replace( '#</(script)#i', '<\\/$1', $code ), array( 'id' => $handle ) );
		return;
	}

	foreach ( nuno_sarmento_ccj_parse_urls( $code ) as $index => $url ) {
		$item = $handle . '-' . ( $index + 1 );

		// Printed straight away, because a snippet can sit anywhere in the page. The null version leaves the URL untouched.
		if ( 'css_url' === $type ) {
			wp_register_style( $item, $url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
			wp_print_styles( $item );
		} else {
			wp_register_script( $item, $url, array(), null, 'none' === $loading ? array() : array( 'strategy' => $loading ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion, WordPress.WP.EnqueuedResourceParameters.NotInFooter
			wp_print_scripts( $item );
		}
	}
}
