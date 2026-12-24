/**
 * Hides the notice after its last day. The page may come from a cache and may stay open for long.
 */
import { getContext, store, withScope } from '@wordpress/interactivity';

store( 'uwp-kerbit/notice', {
	callbacks: {
		end() {
			const context = getContext();
			const check = () => {
				context.isOver = Date.now() / 1000 >= context.end;
			};
			check();
			const timer = setInterval( withScope( check ), 60000 );
			return () => clearInterval( timer );
		},
	},
} );
