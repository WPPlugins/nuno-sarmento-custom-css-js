<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checks whether code was entered together with its HTML tags.
 *
 * That means it starts with a tag, or closes its own tag part-way through to open another one.
 * Code that only mentions a tag, such as in a string, is not affected.
 *
 * @param string $type Code type: css or js.
 * @param string $code Code.
 * @return bool True when the code includes its own tags.
 */
function nuno_sarmento_ccj_has_pasted_tag( $type, $code ) {
	$starts = 'css' === $type ? 'style|link' : 'script|noscript';
	$closes = 'css' === $type ? 'style' : 'script';

	return 1 === preg_match( '#^\s*(<!--.*?-->\s*)*<(' . $starts . ')\b#is', $code )
		|| 1 === preg_match( '#</' . $closes . '\s*>\s*<(script|noscript|style|link|!--)#i', $code );
}
