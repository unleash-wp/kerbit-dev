import { store, getElement, withSyncEvent } from '@wordpress/interactivity';

const { state } = store( 'uwp-kerbit/menu', {
	state: { isLoading: false },
	actions: {
		filter: withSyncEvent( function* ( event ) {
			// A new tab or window is the visitor's choice.
			if ( event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ) {
				return;
			}
			event.preventDefault();
			const { href } = getElement().ref;
			state.isLoading = true;
			try {
				const { actions } = yield import( '@wordpress/interactivity-router' );
				yield actions.navigate( href, { loadingAnimation: false } );
			} finally {
				state.isLoading = false;
			}
		} ),
	},
} );
