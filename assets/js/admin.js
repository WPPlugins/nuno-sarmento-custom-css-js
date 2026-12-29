/* Snippet editor, and the custom code box in the classic editor. */
( function ( $ ) {
	'use strict';

	var editors = window.nunoSarmentoCcjEditors || {};

	/**
	 * Turns a textarea into a code editor, keeping the textarea up to date as the user types.
	 *
	 * @param {HTMLElement} textarea Field to enhance.
	 * @param {string}      type     Language: css or js.
	 * @return {Object|null} CodeMirror instance, or null when syntax highlighting is off.
	 */
	function createEditor( textarea, type ) {
		if ( ! textarea || ! editors[ type ] || ! window.wp || ! wp.codeEditor ) {
			return null;
		}

		var editor = wp.codeEditor.initialize( textarea, $.extend( true, {}, editors[ type ], window.nunoSarmentoCcjLeaveEditor ) ).codemirror;

		var input = editor.getInputField();

		if ( textarea.labels && textarea.labels.length ) {
			input.setAttribute( 'aria-label', textarea.labels[ 0 ].textContent );
		}
		if ( textarea.hasAttribute( 'aria-describedby' ) ) {
			input.setAttribute( 'aria-describedby', textarea.getAttribute( 'aria-describedby' ) );
		}

		editor.on( 'change', function () {
			editor.save();
		} );

		// An editor created inside a closed box measures itself as empty, so measure again once it is shown.
		if ( window.ResizeObserver ) {
			var element = editor.getWrapperElement();
			var width = element.offsetWidth;

			new ResizeObserver( function () {
				if ( ! width && element.offsetWidth ) {
					editor.refresh();
				}
				width = element.offsetWidth;
			} ).observe( element );
		}

		return editor;
	}

	/**
	 * Shows the fields that apply to the chosen snippet type and target.
	 */
	function initSnippetForm() {
		var $type = $( '#ns-ccj-type' );
		var $target = $( '#ns-ccj-target' );
		var $location = $( '#ns-ccj-location' );
		var isNew = $( '#original_post_status' ).val() === 'auto-draft';
		var editor = null;

		if ( ! $type.length ) {
			return;
		}

		function update() {
			var type = $type.val();
			var isUrl = type === 'css_url' || type === 'js_url';

			$( '[data-ccj-for]' ).each( function () {
				$( this ).toggle( $( this ).data( 'ccj-for' ).split( ' ' ).indexOf( type ) !== -1 );
			} );
			$( '[data-ccj-target]' ).each( function () {
				$( this ).toggle( $( this ).data( 'ccj-target' ) === $target.val() );
			} );

			// Each language has its own linting rules, so the editor is rebuilt when the type changes.
			if ( editor ) {
				editor.toTextArea();
				editor = null;
			}
			if ( ! isUrl ) {
				editor = createEditor( document.getElementById( 'content' ), type );
			}
		}

		// The warnings describe the saved snippet, so they no longer apply once its type or target changes.
		$type.add( $target ).on( 'change', function () {
			$( '#ns-ccj-code .ns-ccj-warning' ).remove();
		} );
		$type.on( 'change', function () {
			if ( isNew ) {
				$location.val( $type.val().indexOf( 'js' ) === 0 ? 'footer' : 'header' );
			}
			update();
		} );
		$location.on( 'change', function () {
			isNew = false;
		} );
		$target.on( 'change', function () {
			$( '[data-ccj-target]' ).each( function () {
				$( this ).toggle( $( this ).data( 'ccj-target' ) === $target.val() );
			} );
		} );

		update();
	}

	/**
	 * Turns the panels in the classic editor box into tabs.
	 */
	function initTabs() {
		$( '.ns-ccj-tabs' ).each( function () {
			var $box = $( this );
			var $panels = $box.find( '.ns-ccj-tabs__panel' );
			var $list = $( '<div class="ns-ccj-tabs__list" role="tablist"></div>' );
			var created = {};

			function select( index, focus ) {
				var $tabs = $list.children();
				var type = $panels.eq( index ).data( 'ccj-panel' );

				$tabs.attr( { 'aria-selected': 'false', tabindex: '-1' } );
				$tabs.eq( index ).attr( { 'aria-selected': 'true', tabindex: '0' } );
				$panels.prop( 'hidden', true ).eq( index ).prop( 'hidden', false );

				if ( focus ) {
					$tabs.eq( index ).trigger( 'focus' );
				}

				// CodeMirror can only measure itself while visible, so each editor is created on first view.
				if ( ! created[ type ] ) {
					created[ type ] = createEditor( $panels.eq( index ).find( 'textarea' )[ 0 ], type );
				}
			}

			$panels.each( function ( index ) {
				var id = 'ns-ccj-tab-' + $( this ).data( 'ccj-panel' );

				$( '<button type="button" role="tab"></button>' )
					.attr( { id: id, 'aria-controls': id + '-panel' } )
					.text( $( this ).data( 'ccj-label' ) )
					.on( 'click', function () {
						select( index );
					} )
					.appendTo( $list );
				$( this ).attr( { id: id + '-panel', role: 'tabpanel', 'aria-labelledby': id } );
			} );

			$list.on( 'keydown', function ( event ) {
				var step = { ArrowRight: 1, ArrowLeft: -1 }[ event.key ];
				var index = $list.children( '[aria-selected="true"]' ).index();

				if ( step ) {
					event.preventDefault();
					select( ( index + step + $panels.length ) % $panels.length, true );
				}
			} );

			$box.prepend( $list ).addClass( 'is-ready' );
			select( 0 );
		} );
	}

	$( function () {
		initSnippetForm();
		initTabs();
	} );
}( jQuery ) );
