/*
 * The blocks of the theme in the editor: icons in color, our logo beside the name of the category, and buttons in the toolbar.
 */
( ( { blocks, element, hooks }, { logo } ) => {
	hooks.addFilter(
		'blocks.registerBlockType',
		'uwp-kerbit/icon',
		( settings, name ) => {
			if ( ! name.startsWith( 'uwp-kerbit/' ) ) {
				return settings;
			}
			const src = settings.icon?.src ?? settings.icon;
			return {
				...settings,
				icon: { src, background: '#363950', foreground: '#ffd952' },
			};
		},
	);

	blocks.updateCategory( 'unleashwp', {
		icon: element.createElement( 'img', {
			src: logo,
			alt: '',
			width: 24,
			height: 24,
		} ),
	} );
} )( window.wp, window.uwpKerbit );

// Add before, add after and delete in the toolbar of every block, and in the sidebar of a block with icons which plugin its picker belongs to.
( ( { blockEditor, components, compose, data, element, hooks, i18n }, icons ) => {
	const { createElement, Fragment } = element;

	function Buttons( { clientId } ) {
		const { canAdd, canRemove } = data.useSelect(
			( select ) => {
				const editor = select( 'core/block-editor' );
				const isFree = editor.getBlockEditingMode( clientId ) === 'default';
				return {
					canAdd: isFree && editor.canInsertBlockType( 'core/paragraph', editor.getBlockRootClientId( clientId ) ),
					canRemove: isFree && editor.canRemoveBlock( clientId ),
				};
			},
			[ clientId ],
		);
		const { insertBeforeBlock, insertAfterBlock, removeBlock } = data.useDispatch( 'core/block-editor' );
		const button = ( icon, label, action ) => createElement( components.ToolbarButton, { icon, label, onClick: () => action( clientId ) } );

		if ( ! canAdd && ! canRemove ) {
			return null;
		}
		return createElement(
			blockEditor.BlockControls,
			null,
			createElement(
				components.ToolbarGroup,
				null,
				canAdd && button( 'insert-before', i18n.__( 'Add before' ), insertBeforeBlock ),
				canAdd && button( 'insert-after', i18n.__( 'Add after' ), insertAfterBlock ),
				canRemove && button( 'trash', i18n.__( 'Delete' ), removeBlock ),
			),
		);
	}

	function Notice() {
		return createElement(
			blockEditor.InspectorControls,
			null,
			createElement(
				components.PanelBody,
				{ title: icons.title },
				createElement( 'p', null, icons.text ),
				createElement( components.ExternalLink, { href: icons.url }, icons.link ),
			),
		);
	}

	hooks.addFilter(
		'editor.BlockEdit',
		'uwp-kerbit/toolbar',
		compose.createHigherOrderComponent(
			( BlockEdit ) => ( props ) =>
				createElement(
					Fragment,
					null,
					createElement( BlockEdit, props ),
					props.isSelected && props.name.startsWith( 'uwp-kerbit/' ) && createElement( Buttons, props ),
					icons.blocks.includes( props.name ) && createElement( Notice ),
				),
			'withToolbarButtons',
		),
		20, // After Easy Fields, so the note stands below its button.
	);
} )( window.wp, window.uwpKerbit.icons );
