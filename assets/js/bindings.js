( function( { blocks }, values ) {
	// PHP registers the source. This adds the real values to the preview in the editor.
	blocks.registerBlockBindingsSource( {
		name: 'uwp-kerbit/venue',
		getValues( { bindings } ) {
			return Object.fromEntries(
				Object.entries( bindings ).map( ( [ attribute, { args } ] ) => [
					attribute,
					values[ args.key ] ?? '',
				] ),
			);
		},
	} );
}( window.wp, window.uwpKerbitVenue ) );
