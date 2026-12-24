/**
 * Marks the entry of a menu that leads to the part of the page the visitor is reading. The server cannot know it, because an address such as /visit/#parties arrives there without its end.
 */
import { getElement, store } from '@wordpress/interactivity';

// The place whose start has passed the upper part of the window last.
const nearest = ( places ) => {
	let found;
	let last = -Infinity;
	for ( const place of places ) {
		const { top } = place.target.getBoundingClientRect();
		if ( top <= window.innerHeight * 0.4 && top > last ) {
			last = top;
			found = place;
		}
	}
	return found;
};

store( 'uwp-kerbit/places', {
	callbacks: {
		watch() {
			const places = [];
			for ( const link of getElement().ref.querySelectorAll( 'a[href*="#"]' ) ) {
				const target =
					link.pathname === window.location.pathname &&
					document.getElementById( decodeURIComponent( link.hash.slice( 1 ) ) );
				if ( target ) {
					places.push( { link, target } );
				}
			}
			if ( places.length === 0 ) {
				return;
			}

			// The entry just chosen stays marked until the visitor scrolls on by hand.
			let chosen = window.location.hash;
			let isWaiting = false;

			const mark = () => {
				isWaiting = false;
				const current =
					places.find( ( { link } ) => link.hash === chosen ) ?? nearest( places );
				for ( const { link } of places ) {
					if ( link.hash === current?.link.hash ) {
						link.setAttribute( 'aria-current', 'location' );
					} else {
						link.removeAttribute( 'aria-current' );
					}
				}
			};
			const update = () => {
				if ( ! isWaiting ) {
					isWaiting = true;
					window.requestAnimationFrame( mark );
				}
			};
			const choose = ( hash ) => {
				chosen = hash;
				update();
			};
			const click = ( { target } ) => {
				const link = target.closest?.( 'a[href*="#"]' );
				if ( link ) {
					choose( link.hash );
				}
			};
			const release = ( { type, key } ) => {
				if ( type !== 'keydown' || /^(Arrow|Page|Home|End| )/.test( key ) ) {
					choose( '' );
				}
			};
			const away = new window.AbortController();
			const options = { passive: true, signal: away.signal };

			document.addEventListener( 'click', click, options );
			window.addEventListener( 'hashchange', () => choose( window.location.hash ), options );
			window.addEventListener( 'scroll', update, options );
			for ( const type of [ 'wheel', 'touchmove', 'keydown' ] ) {
				window.addEventListener( type, release, options );
			}
			mark();

			return () => away.abort();
		},
	},
} );
