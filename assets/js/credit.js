/**
 * The name of the photographer comes with the mouse, the keyboard or a tap, and leaves with Escape.
 */
import { getContext, getElement, store } from '@wordpress/interactivity';

const TOUCH = 'touch';

store( 'uwp/credit', {
	actions: {
		open( { pointerType } ) {
			if ( pointerType !== TOUCH ) {
				getContext().isOpen = true;
			}
		},
		leave( { pointerType } ) {
			if ( pointerType !== TOUCH && ! getElement().ref.querySelector( ':focus-visible' ) ) {
				getContext().isOpen = false;
			}
		},
		focus( { target } ) {
			if ( target.matches( ':focus-visible' ) ) {
				getContext().isOpen = true;
			}
		},
		close() {
			getContext().isOpen = false;
		},
		// With the mouse it is open already, a click must not take it away.
		toggle( { pointerType } ) {
			const context = getContext();
			context.isOpen = pointerType === 'mouse' || ! context.isOpen;
		},
	},
	callbacks: {
		press( { key } ) {
			if ( key === 'Escape' ) {
				getContext().isOpen = false;
			}
		},
		point( { target } ) {
			if ( ! getElement().ref.contains( target ) ) {
				getContext().isOpen = false;
			}
		},
	},
} );
