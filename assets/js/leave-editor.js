/* Lets keyboard users leave the code editor: Esc, then Tab or Shift+Tab. */
( function ( wp ) {
	'use strict';

	/**
	 * Moves the focus to the control before or after a code editor.
	 *
	 * @param {Object} editor CodeMirror instance.
	 * @param {Event}  event  Key press.
	 * @param {number} step   1 for the next control, -1 for the previous one.
	 */
	function moveFocus( editor, event, step ) {
		var input = editor.getInputField();
		var wrapper = editor.getWrapperElement();
		// Inside a dialog, the focus has to stay in it.
		var scope = wrapper.closest( '[role="dialog"]' ) || wrapper.ownerDocument.body;
		var controls = wp.dom.focus.tabbable.find( scope ).filter( function ( control ) {
			return control === input || ! wrapper.contains( control );
		} );
		var index = controls.indexOf( input );
		var target = controls[ ( index + step + controls.length ) % controls.length ];

		if ( index !== -1 && target ) {
			event.preventDefault();
			target.focus();
		}
	}

	/**
	 * Settings for wp.codeEditor.initialize(), which calls them when Tab is pressed after Esc.
	 */
	window.nunoSarmentoCcjLeaveEditor = {
		onTabNext: function ( editor, event ) {
			moveFocus( editor, event, 1 );
		},
		onTabPrevious: function ( editor, event ) {
			moveFocus( editor, event, -1 );
		},
	};
}( window.wp ) );
