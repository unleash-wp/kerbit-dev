import { store, getContext, withScope } from '@wordpress/interactivity';

// The page may come from a cache, so the browser picks the status that fits its clock.
function refresh() {
	const context = getContext();
	const now = Date.now() / 1000;
	const current = context.changes.filter( ( { at } ) => at <= now ).pop();
	if ( current ) {
		context.text = current.text;
		context.isOpen = current.open;
	}
}

store( 'uwp-kerbit/status', {
	callbacks: {
		follow() {
			refresh();
			const timer = setInterval( withScope( refresh ), 60000 );
			return () => clearInterval( timer );
		},
	},
} );
