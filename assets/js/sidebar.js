/* Block editor sidebar for code on a single post. Plain JavaScript: there is no build step. */
( function ( wp, data ) {
	'use strict';

	var el = wp.element.createElement;
	var useState = wp.element.useState;
	var useRef = wp.element.useRef;
	var useEffect = wp.element.useEffect;
	var __ = wp.i18n.__;
	var components = wp.components;
	var types = Object.keys( data.metaKeys );

	/**
	 * The NS monogram, in the editor's own icon colour.
	 *
	 * @return {Object} SVG element.
	 */
	function Icon() {
		return el(
			wp.primitives.SVG,
			{ viewBox: '-2 -23 150 150', width: 24, height: 24, fill: 'none', stroke: 'currentColor', strokeWidth: 15, strokeLinecap: 'round', strokeLinejoin: 'round', className: 'ns-ccj-icon' },
			el( wp.primitives.Path, { fill: 'none', d: 'M134 30C129 18 119 13 109 13C95 13 86 21 86 32M110 51C124 54 135 58 135 71C135 84 124 90 110 90M14 88V30C14 14 30 11 38 25L64 78C71 92 88 89 88 73V14' } )
		);
	}

	/**
	 * Explains why a piece of code will not work as entered. PHP has the same checks for the classic editor.
	 *
	 * @param {string} type Code type.
	 * @param {string} code Current code.
	 * @return {string} Warning, or an empty string.
	 */
	function getWarning( type, code ) {
		if ( type === 'css_url' || type === 'js_url' ) {
			var isInvalid = code.split( /\r\n|\r|\n/ ).some( function ( line ) {
				line = line.trim();
				return line !== '' && ! /^(https?:)?\/\/[^\s\/]+\S*$/i.test( line );
			} );

			return isInvalid ? __( 'Some lines are not full URLs. Each line must start with https:// and contain nothing else.', 'nuno-sarmento-custom-css-js' ) : '';
		}

		var tag = type === 'css' ? /^\s*(<!--[\s\S]*?-->\s*)*<(style|link)\b/i : /^\s*(<!--[\s\S]*?-->\s*)*<(script|noscript)\b/i;

		var closing = type === 'css' ? /<\/style\s*>\s*<(script|noscript|style|link|!--)/i : /<\/script\s*>\s*<(script|noscript|style|link|!--)/i;

		return tag.test( code ) || closing.test( code ) ? __( 'This includes HTML tags, so some of it may not work. Remove the tags, and add any files they load as an external script or stylesheet.', 'nuno-sarmento-custom-css-js' ) : '';
	}

	/**
	 * A code field that uses the editor bundled with WordPress, or a plain textarea without it.
	 *
	 * @param {Object}   props          Component properties.
	 * @param {string}   props.type     Code type.
	 * @param {string}   props.value    Current code.
	 * @param {Function} props.onChange Called with the new code.
	 * @param {string}   props.id       Unique HTML id.
	 * @return {Object} Element.
	 */
	function CodeField( props ) {
		var textarea = useRef( null );
		var editor = useRef( null );
		var onChange = useRef( props.onChange );
		var settings = data.editors[ props.type ];

		onChange.current = props.onChange;

		useEffect( function () {
			if ( ! settings || ! wp.codeEditor ) {
				return undefined;
			}

			var options = window.jQuery.extend( true, {}, settings, window.nunoSarmentoCcjLeaveEditor );
			var instance = wp.codeEditor.initialize( textarea.current, options ).codemirror;
			var label = data.labels[ props.type ];

			instance.getInputField().setAttribute( 'aria-label', label );
			instance.on( 'change', function ( cm, change ) {
				if ( change.origin !== 'setValue' ) {
					onChange.current( cm.getValue() );
				}
			} );
			editor.current = instance;

			// The sidebar slides in, so measure again once it has settled.
			var timer = window.setTimeout( function () {
				instance.refresh();
			}, 250 );

			return function () {
				window.clearTimeout( timer );
				instance.toTextArea();
				editor.current = null;
			};
		}, [] );

		// Follow changes made elsewhere, such as undo or the larger editor.
		useEffect( function () {
			if ( editor.current && editor.current.getValue() !== props.value ) {
				editor.current.setValue( props.value );
			}
		}, [ props.value ] );

		// CodeMirror adds its own element next to the textarea. The wrapper keeps both together, so
		// React can remove them as one without tripping over markup it did not create.
		return el( 'div', { className: 'ns-ccj-field-wrap' }, el( 'textarea', {
			id: props.id,
			ref: textarea,
			className: 'ns-ccj-code',
			rows: 14,
			spellCheck: false,
			'aria-label': data.labels[ props.type ],
			value: props.value,
			onChange: function ( event ) {
				props.onChange( event.target.value );
			},
		} ) );
	}

	/**
	 * The sidebar itself.
	 *
	 * @return {Object} Element.
	 */
	function Sidebar() {
		var expanded = useState( false );
		var chosen = useState( types[ 0 ] );
		var type = chosen[ 0 ];
		var key = data.metaKeys[ type ];
		var isUrl = type === 'css_url' || type === 'js_url';
		var post = wp.data.useSelect( function ( select ) {
			var store = select( 'core/editor' );
			return { type: store.getCurrentPostType(), id: store.getCurrentPostId() };
		}, [] );
		var entity = wp.coreData.useEntityProp( 'postType', post.type, 'meta', post.id );
		var meta = entity[ 0 ] || {};
		var value = meta[ key ] || '';

		function setValue( next ) {
			var change = {};
			change[ key ] = next;
			entity[ 1 ]( Object.assign( {}, meta, change ) );
		}

		var warning = getWarning( type, value );
		var notice = warning && el( components.Notice, { status: 'warning', isDismissible: false, className: 'ns-ccj-warning' }, warning );
		var keyboardHint = data.editors[ type ] && el( 'p', { className: 'ns-ccj-help' }, __( 'The Tab key adds an indent in the code editor. To move on, press Esc and then Tab.', 'nuno-sarmento-custom-css-js' ) );
		var help = isUrl
			? __( 'Enter one full URL per line, starting with https://.', 'nuno-sarmento-custom-css-js' )
			: __( 'Enter the code on its own, without style or script tags.', 'nuno-sarmento-custom-css-js' );

		return el(
			wp.editor.PluginSidebar,
			{ name: 'code', title: __( 'Custom CSS & JS', 'nuno-sarmento-custom-css-js' ), icon: el( Icon ), className: 'ns-ccj-sidebar' },
			el(
				components.PanelBody,
				{},
				el( components.SelectControl, {
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
					label: __( 'Type', 'nuno-sarmento-custom-css-js' ),
					value: type,
					options: types.map( function ( name ) {
						return { value: name, label: data.labels[ name ] + ( meta[ data.metaKeys[ name ] ] ? ' •' : '' ) };
					} ),
					onChange: chosen[ 1 ],
				} ),
				! expanded[ 0 ] && notice,
				! expanded[ 0 ] && el( CodeField, { key: type, id: 'ns-ccj-sidebar-code', type: type, value: value, onChange: setValue } ),
				el( 'p', { className: 'ns-ccj-help' }, help ),
				keyboardHint,
				el(
					components.Button,
					{
						variant: 'secondary',
						__next40pxDefaultSize: true,
						onClick: function () {
							expanded[ 1 ]( true );
						},
					},
					__( 'Open larger editor', 'nuno-sarmento-custom-css-js' )
				),
				el( 'p', { className: 'ns-ccj-help' }, __( 'This code only runs on this page, and goes live when you save it.', 'nuno-sarmento-custom-css-js' ) )
			),
			expanded[ 0 ] && el(
				components.Modal,
				{
					title: data.labels[ type ],
					className: 'ns-ccj-modal',
					size: 'fill',
					onRequestClose: function () {
						expanded[ 1 ]( false );
					},
				},
				notice,
				el( CodeField, { key: type, id: 'ns-ccj-modal-code', type: type, value: value, onChange: setValue } ),
				el( 'p', { className: 'ns-ccj-help' }, help ),
				keyboardHint
			)
		);
	}

	wp.plugins.registerPlugin( 'nuno-sarmento-ccj', { render: Sidebar, icon: el( Icon ) } );
}( window.wp, window.nunoSarmentoCcjSidebar ) );
